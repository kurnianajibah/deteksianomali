<?php

namespace App\Http\Controllers;

use App\Models\DataHarga;
use App\Models\HasilDeteksi;
use App\Models\Komoditas;
use App\Models\Pasar;
use App\Models\RiwayatAnalisis;
use App\Services\AnomalyDetectionService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DeteksiAnomaliController extends Controller
{
    public function __construct(
        protected AnomalyDetectionService $detectionService
    ) {}

    public function index()
    {
        $komoditasList = Komoditas::orderBy('nama_bahan')->get();
        $riwayatList = RiwayatAnalisis::with('user')
            ->orderBy('id', 'desc')
            ->paginate(15);

        // Hitung ketersediaan total data harga
        $totalDataHarga = DataHarga::count();

        return view('deteksi.index', compact('komoditasList', 'riwayatList', 'totalDataHarga'));
    }

    public function run(Request $request)
    {
        $validated = $request->validate([
            'komoditas_id' => ['nullable', 'exists:komoditas,id'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'contamination' => ['nullable', 'numeric', 'min:0.01', 'max:0.40'],
        ]);

        $query = DataHarga::with(['komoditas', 'pasar']);

        if (!empty($validated['komoditas_id'])) {
            $query->where('komoditas_id', $validated['komoditas_id']);
        }

        if (!empty($validated['start_date'])) {
            $query->whereDate('tanggal', '>=', $validated['start_date']);
        }

        if (!empty($validated['end_date'])) {
            $query->whereDate('tanggal', '<=', $validated['end_date']);
        }

        $dataHargaCollection = $query->orderBy('tanggal', 'asc')->get();

        if ($dataHargaCollection->count() < 4) {
            return back()->with('error', 'Jumlah data harga tidak mencukupi untuk analisis Isolation Forest (minimal diperlukan 4 titik data antar pasar). Silakan perlebar rentang tanggal atau tambahkan data terlebih dahulu.');
        }

        $startDate = $dataHargaCollection->min('tanggal')->format('Y-m-d');
        $endDate = $dataHargaCollection->max('tanggal')->format('Y-m-d');

        $contamination = (float)($validated['contamination'] ?? 0.10);

        // Catat riwayat analisis dengan status 'berjalan'
        $riwayat = RiwayatAnalisis::create([
            'user_id' => Auth::id(),
            'nama_model' => 'Isolation Forest (scikit-learn)',
            'tanggal_mulai' => now(),
            'periode_awal' => $startDate,
            'periode_akhir' => $endDate,
            'total_data' => $dataHargaCollection->count(),
            'total_anomali' => 0,
            'status' => 'berjalan',
            'keterangan' => 'Proses deteksi anomali harga komoditas antar pasar.',
        ]);

        // Siapkan baris data untuk dikirim ke Python
        $payloadData = [];
        foreach ($dataHargaCollection as $dh) {
            $payloadData[] = [
                'id' => $dh->id,
                'komoditas_id' => $dh->komoditas_id,
                'komoditas_nama' => $dh->komoditas?->nama_bahan ?? '',
                'pasar_id' => $dh->pasar_id,
                'pasar_nama' => $dh->pasar?->nama_pasar ?? '',
                'tanggal' => $dh->tanggal->format('Y-m-d'),
                'harga' => (float)$dh->harga,
            ];
        }

        try {
            // Panggil Service Python
            $result = $this->detectionService->detect($payloadData, $contamination);

            DB::beginTransaction();

            $totalAnomali = 0;
            $now = now();

            foreach ($result['results'] as $item) {
                $statusAnomali = $item['status_anomali'] === 'anomali' ? 'anomali' : 'normal';
                if ($statusAnomali === 'anomali') {
                    $totalAnomali++;
                }

                HasilDeteksi::create([
                    'riwayat_analisis_id' => $riwayat->id,
                    'data_harga_id' => $item['data_harga_id'],
                    'status_anomali' => $statusAnomali,
                    'skor_anomali' => $item['skor_anomali'] ?? 0.0,
                    'status_pemeriksaan' => 'belum_diperiksa',
                    'catatan_pemeriksaan' => null,
                    'diperiksa_oleh' => null,
                    'tanggal_pemeriksaan' => null,
                ]);
            }

            // Perbarui riwayat analisis
            $riwayat->update([
                'status' => 'berhasil',
                'tanggal_selesai' => $now,
                'total_anomali' => $totalAnomali,
                'keterangan' => "Deteksi selesai: {$result['total_data']} data diproses, {$totalAnomali} data terindikasi anomali.",
            ]);

            DB::commit();

            return redirect()->route('deteksi.show', $riwayat->id)
                ->with('success', "Deteksi Isolation Forest berhasil dijalankan! Ditemukan {$totalAnomali} indikasi anomali dari {$result['total_data']} data.");

        } catch (Exception $e) {
            DB::rollBack();

            $riwayat->update([
                'status' => 'gagal',
                'tanggal_selesai' => now(),
                'keterangan' => 'Gagal: ' . substr($e->getMessage(), 0, 500),
            ]);

            return back()->with('error', 'Proses deteksi anomali gagal: ' . $e->getMessage());
        }
    }

    public function show(Request $request, RiwayatAnalisis $deteksi)
    {
        $filterStatus = $request->get('filter_status', 'semua');
        $filterPemeriksaan = $request->get('filter_pemeriksaan', 'semua');

        $query = HasilDeteksi::with(['dataHarga.komoditas', 'dataHarga.pasar', 'pemeriksa'])
            ->where('riwayat_analisis_id', $deteksi->id);

        if ($filterStatus === 'anomali') {
            $query->where('status_anomali', 'anomali');
        } elseif ($filterStatus === 'normal') {
            $query->where('status_anomali', 'normal');
        }

        if ($filterPemeriksaan !== 'semua') {
            $query->where('status_pemeriksaan', $filterPemeriksaan);
        }

        $hasilDeteksiList = $query->paginate(25)->withQueryString();

        // Ambil seluruh hasil untuk menyusun grafik
        $allResults = HasilDeteksi::with(['dataHarga.komoditas', 'dataHarga.pasar'])
            ->where('riwayat_analisis_id', $deteksi->id)
            ->get();

        // Siapkan data grafik: kelompokkan per komoditas & pasar
        // Daftar komoditas dalam riwayat ini
        $distinctKomoditas = $allResults->pluck('dataHarga.komoditas')->unique('id')->values();
        
        // Pilihan komoditas untuk visualisasi grafik (default komoditas pertama)
        $chartKomoditasId = $request->get('chart_komoditas_id', $distinctKomoditas->first()?->id);
        $chartKomoditas = $distinctKomoditas->firstWhere('id', $chartKomoditasId) ?? $distinctKomoditas->first();

        // Filter data hasil untuk komoditas terpilih dalam chart
        $chartResults = $allResults->filter(fn($h) => $h->dataHarga?->komoditas_id == ($chartKomoditas?->id ?? null));

        // Tanggal unik untuk sumbu X
        $chartDates = $chartResults->pluck('dataHarga.tanggal')
            ->map(fn($d) => $d->format('Y-m-d'))
            ->unique()
            ->sort()
            ->values()
            ->all();

        // Datasets per pasar dengan penanda anomali
        $pasarInChart = $chartResults->pluck('dataHarga.pasar')->unique('id')->values();
        $lineDatasets = [];
        $colorPalette = [
            '#0d6efd', '#198754', '#fd7e14', '#6f42c1', '#20c997', 
            '#0dcaf0', '#d63384', '#6610f2', '#ffc107', '#343a40'
        ];

        $barPasarAvg = [];

        foreach ($pasarInChart as $idx => $pasar) {
            $prices = [];
            $pointBackgroundColors = [];
            $pointBorderColors = [];
            $pointRadii = [];

            $pasarRecords = $chartResults->where('dataHarga.pasar_id', $pasar->id);
            if ($pasarRecords->count() > 0) {
                $barPasarAvg[$pasar->nama_pasar] = round($pasarRecords->avg('dataHarga.harga'), 0);
            }

            foreach ($chartDates as $tgl) {
                $item = $pasarRecords->first(fn($h) => $h->dataHarga->tanggal->format('Y-m-d') === $tgl);
                if ($item) {
                    $prices[] = (float)$item->dataHarga->harga;
                    if ($item->status_anomali === 'anomali') {
                        $pointBackgroundColors[] = '#dc3545'; // Merah mencolok untuk titik anomali
                        $pointBorderColors[] = '#b02a37';
                        $pointRadii[] = 8; // Ukuran titik lebih besar
                    } else {
                        $pointBackgroundColors[] = $colorPalette[$idx % count($colorPalette)];
                        $pointBorderColors[] = $colorPalette[$idx % count($colorPalette)];
                        $pointRadii[] = 4;
                    }
                } else {
                    $prices[] = null;
                    $pointBackgroundColors[] = 'transparent';
                    $pointBorderColors[] = 'transparent';
                    $pointRadii[] = 0;
                }
            }

            $color = $colorPalette[$idx % count($colorPalette)];
            $lineDatasets[] = [
                'label' => $pasar->nama_pasar,
                'data' => $prices,
                'borderColor' => $color,
                'backgroundColor' => $color,
                'pointBackgroundColor' => $pointBackgroundColors,
                'pointBorderColor' => $pointBorderColors,
                'pointRadius' => $pointRadii,
                'fill' => false,
                'tension' => 0.2,
                'spanGaps' => true,
            ];
        }

        $barLabels = array_keys($barPasarAvg);
        $barValues = array_values($barPasarAvg);

        return view('deteksi.show', compact(
            'deteksi',
            'hasilDeteksiList',
            'distinctKomoditas',
            'chartKomoditas',
            'chartDates',
            'lineDatasets',
            'barLabels',
            'barValues',
            'filterStatus',
            'filterPemeriksaan'
        ));
    }

    public function updatePemeriksaan(Request $request, HasilDeteksi $hasilDeteksi)
    {
        $validated = $request->validate([
            'status_pemeriksaan' => ['required', 'in:sesuai,perlu_tindak_lanjut,belum_diperiksa'],
            'catatan_pemeriksaan' => ['nullable', 'string', 'max:1000'],
        ], [
            'status_pemeriksaan.required' => 'Pilih status tindak lanjut pemeriksaan.',
        ]);

        $hasilDeteksi->update([
            'status_pemeriksaan' => $validated['status_pemeriksaan'],
            'catatan_pemeriksaan' => $validated['catatan_pemeriksaan'],
            'diperiksa_oleh' => Auth::id(),
            'tanggal_pemeriksaan' => now(),
        ]);

        return back()->with('success', 'Hasil pemeriksaan dan catatan petugas berhasil disimpan.');
    }
}

