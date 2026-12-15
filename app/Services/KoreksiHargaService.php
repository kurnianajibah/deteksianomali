<?php

namespace App\Services;

use App\Models\DataHarga;
use App\Models\HasilDeteksi;
use App\Models\RiwayatAnalisis;
use App\Models\RiwayatKoreksi;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Throwable;

class KoreksiHargaService
{
    public function __construct(
        protected DeteksiAnomaliRunner $runner
    ) {
    }

    /**
     * Koreksi harga dari satu baris hasil deteksi, lalu jalankan deteksi ulang.
     *
     * Tahap 1 (satu transaksi): riwayat koreksi + update harga + tandai baris hasil lama.
     * Tahap 2 (di luar transaksi): deteksi ulang. Bila gagal, koreksi tetap tersimpan.
     *
     * @return array{riwayat: RiwayatKoreksi, run: ?RiwayatAnalisis, error: ?string}
     */
    public function koreksi(
        HasilDeteksi $hasilDeteksi,
        float $hargaBaru,
        string $kategori,
        ?string $catatan,
        User $operator,
    ): array {
        $riwayat = DB::transaction(function () use ($hasilDeteksi, $hargaBaru, $kategori, $catatan, $operator) {
            // Kunci baris agar dua operator tidak mengoreksi data yang sama bersamaan
            $hasil = HasilDeteksi::lockForUpdate()->findOrFail($hasilDeteksi->id);
            $data  = DataHarga::lockForUpdate()->findOrFail($hasil->data_harga_id);

            if ((float) $data->harga === $hargaBaru) {
                throw new InvalidArgumentException('Harga koreksi sama dengan harga saat ini.');
            }

            $riwayat = RiwayatKoreksi::create([
                'data_harga_id'          => $data->id,
                'hasil_deteksi_id'       => $hasil->id,
                'user_id'                => $operator->id,
                'harga_lama'             => $data->harga,
                'harga_baru'             => $hargaBaru,
                'alasan_kategori'        => $kategori,
                'alasan_catatan'         => $catatan,
                'skor_sebelum'           => $hasil->skor_anomali,
                'status_anomali_sebelum' => $hasil->status_anomali,
            ]);

            // Nilai asli disimpan hanya pada koreksi pertama
            $data->forceFill([
                'harga_awal'      => $data->harga_awal ?? $data->harga,
                'harga'           => $hargaBaru,
                'sudah_dikoreksi' => true,
            ])->save();

            // Baris pada proses deteksi LAMA ditandai sudah ditindaklanjuti.
            // Pemeriksaan berikutnya dilakukan pada baris proses deteksi BARU.
            $hasil->update([
                'status_pemeriksaan'  => 'sudah_dikoreksi',
                'catatan_pemeriksaan' => $this->ringkasanCatatan($kategori, $catatan),
                'diperiksa_oleh'      => $operator->id,
                'tanggal_pemeriksaan' => now(),
            ]);

            return $riwayat;
        });

        // Deteksi ulang: komoditas yang sama, periode yang sama dengan proses deteksi asal
        try {
            $asal = $hasilDeteksi->riwayatAnalisis;

            $run = $this->runner->jalankan(
                komoditasId: $riwayat->dataHarga->komoditas_id,
                startDate: Carbon::parse($asal->periode_awal)->toDateString(),
                endDate: Carbon::parse($asal->periode_akhir)->toDateString(),
                contamination: DeteksiAnomaliRunner::DEFAULT_CONTAMINATION,
                userId: $operator->id,
                keterangan: "Deteksi ulang setelah koreksi harga (data harga #{$riwayat->data_harga_id})",
            );

            $riwayat->update(['riwayat_analisis_ulang_id' => $run->id]);

            return ['riwayat' => $riwayat, 'run' => $run, 'error' => null];
        } catch (Throwable $e) {
            return ['riwayat' => $riwayat, 'run' => null, 'error' => $e->getMessage()];
        }
    }

    private function ringkasanCatatan(string $kategori, ?string $catatan): string
    {
        $label = RiwayatKoreksi::KATEGORI[$kategori] ?? $kategori;

        return trim("Dikoreksi ({$label}). " . ($catatan ?? ''));
    }
}