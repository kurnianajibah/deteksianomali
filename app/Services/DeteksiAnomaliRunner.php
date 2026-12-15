<?php

namespace App\Services;

use App\Exceptions\DataTidakMencukupiException;
use App\Models\DataHarga;
use App\Models\HasilDeteksi;
use App\Models\RiwayatAnalisis;
use Exception;
use Illuminate\Support\Facades\DB;

class DeteksiAnomaliRunner
{
    public const DEFAULT_CONTAMINATION = 0.10;

    public function __construct(
        protected AnomalyDetectionService $detectionService
    ) {
    }

    /**
     * @throws DataTidakMencukupiException bila data < 4 titik
     * @throws Exception bila service Python gagal (riwayat ditandai 'gagal' lebih dulu)
     */
    public function jalankan(
        ?int $komoditasId,
        ?string $startDate,
        ?string $endDate,
        float $contamination = self::DEFAULT_CONTAMINATION,
        ?int $userId = null,
        ?string $keterangan = null,
    ): RiwayatAnalisis {
        $query = DataHarga::with(['komoditas', 'pasar']);

        if (!empty($komoditasId)) {
            $query->where('komoditas_id', $komoditasId);
        }
        if (!empty($startDate)) {
            $query->whereDate('tanggal', '>=', $startDate);
        }
        if (!empty($endDate)) {
            $query->whereDate('tanggal', '<=', $endDate);
        }

        $dataHargaCollection = $query->orderBy('tanggal', 'asc')->get();

        if ($dataHargaCollection->count() < 4) {
            throw new DataTidakMencukupiException(
                'Jumlah data harga tidak mencukupi untuk analisis Isolation Forest (minimal diperlukan 4 titik data antar pasar). Silakan perlebar rentang tanggal atau tambahkan data terlebih dahulu.'
            );
        }

        $periodeAwal  = $dataHargaCollection->min('tanggal')->format('Y-m-d');
        $periodeAkhir = $dataHargaCollection->max('tanggal')->format('Y-m-d');

        $riwayat = RiwayatAnalisis::create([
            'user_id'       => $userId,
            'nama_model'    => 'Isolation Forest (scikit-learn)',
            'tanggal_mulai' => now(),
            'periode_awal'  => $periodeAwal,
            'periode_akhir' => $periodeAkhir,
            'total_data'    => $dataHargaCollection->count(),
            'total_anomali' => 0,
            'status'        => 'berjalan',
            'keterangan'    => $keterangan ?? 'Proses deteksi anomali harga komoditas antar pasar.',
        ]);

        $payloadData = [];
        foreach ($dataHargaCollection as $dh) {
            $payloadData[] = [
                'id'             => $dh->id,
                'komoditas_id'   => $dh->komoditas_id,
                'komoditas_nama' => $dh->komoditas?->nama_bahan ?? '',
                'pasar_id'       => $dh->pasar_id,
                'pasar_nama'     => $dh->pasar?->nama_pasar ?? '',
                'tanggal'        => $dh->tanggal->format('Y-m-d'),
                'harga'          => (float) $dh->harga,
            ];
        }

        $hargaPerId = $dataHargaCollection->pluck('harga', 'id');

        try {
            $result = $this->detectionService->detect($payloadData, $contamination);

            DB::transaction(function () use ($result, $riwayat, $hargaPerId, $keterangan) {
                $totalAnomali = 0;

                foreach ($result['results'] as $item) {
                    $statusAnomali = $item['status_anomali'] === 'anomali' ? 'anomali' : 'normal';
                    if ($statusAnomali === 'anomali') {
                        $totalAnomali++;
                    }

                    HasilDeteksi::create([
                        'riwayat_analisis_id' => $riwayat->id,
                        'data_harga_id'       => $item['data_harga_id'],
                        'status_anomali'      => $statusAnomali,
                        'skor_anomali'        => $item['skor_anomali'] ?? 0.0,
                        'harga_saat_deteksi'  => $hargaPerId[$item['data_harga_id']] ?? null,
                        'status_pemeriksaan'  => 'belum_diperiksa',
                        'catatan_pemeriksaan' => null,
                        'diperiksa_oleh'      => null,
                        'tanggal_pemeriksaan' => null,
                    ]);
                }

                $riwayat->update([
                    'status'          => 'berhasil',
                    'tanggal_selesai' => now(),
                    'total_anomali'   => $totalAnomali,
                    'keterangan'      => "Deteksi selesai: {$result['total_data']} data diproses, {$totalAnomali} data terindikasi anomali."
                        . ($keterangan ? " ({$keterangan})" : ''),
                ]);
            });

            return $riwayat->fresh();
        } catch (Exception $e) {
            $riwayat->update([
                'status'          => 'gagal',
                'tanggal_selesai' => now(),
                'keterangan'      => 'Gagal: ' . substr($e->getMessage(), 0, 500),
            ]);

            throw $e;
        }
    }
}