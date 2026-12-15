<?php

namespace App\Http\Controllers;

use App\Exceptions\DataTidakMencukupiException;
use App\Models\DataHarga;
use App\Models\HasilDeteksi;
use App\Models\Komoditas;
use App\Models\RiwayatAnalisis;
use App\Services\DeteksiAnomaliRunner;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\PemeriksaanRequest;
use App\Services\KoreksiHargaService;

class DeteksiAnomaliController extends Controller
{
    public function __construct(
        protected DeteksiAnomaliRunner $runner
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

        try {
            $riwayat = $this->runner->jalankan(
                komoditasId: $validated['komoditas_id'] ?? null,
                startDate: $validated['start_date'] ?? null,
                endDate: $validated['end_date'] ?? null,
                contamination: (float) ($validated['contamination'] ?? DeteksiAnomaliRunner::DEFAULT_CONTAMINATION),
                userId: Auth::id(),
            );
        } catch (DataTidakMencukupiException $e) {
            return back()->with('error', $e->getMessage());
        } catch (Exception $e) {
            return back()->with('error', 'Proses deteksi anomali gagal: ' . $e->getMessage());
        }

        return redirect()->route('deteksi.show', $riwayat->id)
            ->with('success', "Deteksi Isolation Forest berhasil dijalankan! Ditemukan {$riwayat->total_anomali} indikasi anomali dari {$riwayat->total_data} data.");
    }

    public function show(Request $request, RiwayatAnalisis $deteksi)
    {
        $filterStatus = $request->get('filter_status', 'semua');
        $filterPemeriksaan = $request->get('filter_pemeriksaan', 'semua');

        $query = HasilDeteksi::with(['dataHarga.komoditas', 'dataHarga.pasar', 'pemeriksa', 'riwayatKoreksi'])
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
                $barPasarAvg[$pasar->nama_pasar] = round($pasarRecords->avg('harga_tampil'), 0);
            }

            foreach ($chartDates as $tgl) {
                $item = $pasarRecords->first(fn($h) => $h->dataHarga->tanggal->format('Y-m-d') === $tgl);
                if ($item) {
                    $prices[] = $item->harga_tampil;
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

    public function updatePemeriksaan(
        PemeriksaanRequest $request,
        HasilDeteksi $hasilDeteksi,
        KoreksiHargaService $koreksi,
    ) {
        $v = $request->validated();

        // Jalur A: harga dikoreksi -> riwayat, update harga, deteksi ulang
        if (filled($v['harga_koreksi'] ?? null)) {
            $hasil = $koreksi->koreksi(
                $hasilDeteksi,
                (float) $v['harga_koreksi'],
                $v['alasan_kategori'],
                $v['alasan_catatan'] ?? null,
                $request->user(),
            );

            if ($hasil['run']) {
                return redirect()->route('deteksi.show', $hasil['run']->id)
                    ->with('success', 'Harga dikoreksi dan deteksi ulang selesai. Silakan periksa hasil deteksi yang baru.');
            }

            return back()->with('error', 'Harga berhasil dikoreksi, tetapi deteksi ulang gagal: '
                . $hasil['error'] . ' Jalankan ulang deteksi lewat menu Deteksi Anomali.');
        }

        // Jalur B: hanya menyimpan hasil pemeriksaan (sama seperti sebelumnya)
        $hasilDeteksi->update([
            'status_pemeriksaan' => $v['status_pemeriksaan'],
            'catatan_pemeriksaan' => $v['catatan_pemeriksaan'] ?? null,
            'diperiksa_oleh' => Auth::id(),
            'tanggal_pemeriksaan' => now(),
        ]);

        return back()->with('success', 'Hasil pemeriksaan dan catatan petugas berhasil disimpan.');
    }
}