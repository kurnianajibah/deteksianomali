<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

class AnomalyDetectionService
{
    /**
     * Jalankan proses deteksi anomali menggunakan Python & scikit-learn
     *
     * @param array $dataRows Daftar baris harga (id, komoditas_id, pasar_id, tanggal, harga)
     * @param float $contamination Tingkat kontaminasi anomali (default 0.10)
     * @return array
     * @throws Exception
     */
    public function detect(array $dataRows, float $contamination = 0.10): array
    {
        if (empty($dataRows)) {
            throw new Exception('Data harga kosong. Tidak ada data yang dapat dikirim ke proses machine learning.');
        }

        $pythonPath = env('PYTHON_PATH', 'C:/Users/User/AppData/Local/Programs/Python/Python311/python.exe');
        if (!File::exists($pythonPath)) {
            // Coba periksa python default sistem
            $pythonPath = 'python';
        }

        $scriptPath = base_path('python/detect_anomaly.py');
        if (!File::exists($scriptPath)) {
            throw new Exception("Skrip deteksi anomali tidak ditemukan di: {$scriptPath}");
        }

        // Siapkan berkas payload JSON sementara untuk menghindari limit panjang argumen shell
        $tempDir = storage_path('app/temp');
        if (!File::isDirectory($tempDir)) {
            File::makeDirectory($tempDir, 0755, true);
        }

        $tempFile = $tempDir . '/payload_' . uniqid() . '.json';
        $payload = [
            'contamination' => $contamination,
            'data' => $dataRows,
        ];

        File::put($tempFile, json_encode($payload, JSON_UNESCAPED_UNICODE));

        try {
            $systemRoot = getenv('SystemRoot') ?: ($_SERVER['SystemRoot'] ?? 'C:\\Windows');
            $process = new Process(
                [$pythonPath, $scriptPath, $tempFile],
                base_path(),
                [
                    'SystemRoot' => $systemRoot,
                    'windir'     => $systemRoot,
                    'PATH'       => getenv('PATH') ?: ($_SERVER['PATH'] ?? $systemRoot . '\\System32'),
                    'TEMP'       => sys_get_temp_dir(),
                    'TMP'        => sys_get_temp_dir(),
                ]
            );
            $process->setTimeout(90); // Timeout 90 detik
            $process->run();

            if (!$process->isSuccessful()) {
                $errorOutput = $process->getErrorOutput();
                throw new Exception("Eksekusi proses Python gagal (kode: {$process->getExitCode()}): " . ($errorOutput ?: $process->getOutput()));
            }

            $rawOutput = trim($process->getOutput());
            if (empty($rawOutput)) {
                throw new Exception("Proses Python selesai tanpa menghasilkan keluaran (output kosong).");
            }

            $decoded = json_decode($rawOutput, true);
            if (!is_array($decoded)) {
                throw new Exception("Keluaran dari skrip Python bukan format JSON yang valid: " . substr($rawOutput, 0, 300));
            }

            if (($decoded['status'] ?? '') !== 'success') {
                $msg = $decoded['message'] ?? 'Proses machine learning mengembalikan status gagal tanpa pesan detail.';
                throw new Exception("Kesalahan algoritma deteksi: {$msg}");
            }

            return $decoded;
        } finally {
            // Selalu bersihkan file sementara
            if (File::exists($tempFile)) {
                File::delete($tempFile);
            }
        }
    }
}

