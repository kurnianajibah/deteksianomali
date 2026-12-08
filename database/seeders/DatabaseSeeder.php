<?php

namespace Database\Seeders;

use App\Models\DataHarga;
use App\Models\Komoditas;
use App\Models\Pasar;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Pengguna (peran: operator dan kepala_seksi)
        $operator = User::firstOrCreate(
            ['username' => 'petugas'],
            [
                'nama' => 'Operator (Petugas Lapangan)',
                'password' => Hash::make('petugas123'),
                'role' => 'operator',
            ]
        );

        $kasi = User::firstOrCreate(
            ['username' => 'kasi'],
            [
                'nama' => 'Supervisor (Kepala Seksi Distribusi)',
                'password' => Hash::make('kasi123'),
                'role' => 'kepala_seksi',
            ]
        );
        // 2. Master Pasar di Kota Palembang
        $daftarPasar = [
            'Pasar Induk Jakabaring',
            'Pasar 16 Ilir',
            'Pasar Cinde',
            'Pasar KM 5 (Palimo)',
            'Pasar Lemabang',
            'Pasar Sekip Ujung',
        ];

        $pasarModels = [];
        foreach ($daftarPasar as $namaPasar) {
            $pasarModels[] = Pasar::firstOrCreate(['nama_pasar' => $namaPasar]);
        }

        // 3. Master Komoditas Bahan Pokok
        $daftarKomoditas = [
            ['nama' => 'Beras Premium (kg)', 'ket' => 'Kualitas super / pulen kemasan 1 kg'],
            ['nama' => 'Beras Medium (kg)', 'ket' => 'Kualitas standar konsumsi harian'],
            ['nama' => 'Minyak Goreng Kemasan (liter)', 'ket' => 'Minyak goreng kelapa sawit kemasan 1 liter'],
            ['nama' => 'Minyak Goreng Curah (liter)', 'ket' => 'Minyak goreng curah pasar'],
            ['nama' => 'Gula Pasir (kg)', 'ket' => 'Gula kristal putih konsumsi'],
            ['nama' => 'Cabai Merah Keriting (kg)', 'ket' => 'Cabai merah segar keriting'],
            ['nama' => 'Cabai Rawit Merah (kg)', 'ket' => 'Cabai rawit merah pedas'],
            ['nama' => 'Bawang Merah (kg)', 'ket' => 'Bawang merah lokal Brebes/Sumsel'],
            ['nama' => 'Bawang Putih (kg)', 'ket' => 'Bawang putih honan'],
            ['nama' => 'Daging Ayam Ras (kg)', 'ket' => 'Daging ayam broiler segar utuh'],
            ['nama' => 'Telur Ayam Ras (kg)', 'ket' => 'Telur ayam negeri konsumsi per kg'],
            ['nama' => 'Daging Sapi Segar (kg)', 'ket' => 'Daging sapi segar bagian paha belakang'],
        ];

        $komoditasModels = [];
        foreach ($daftarKomoditas as $item) {
            $komoditasModels[] = Komoditas::firstOrCreate(
                ['nama_bahan' => $item['nama']],
                ['keterangan' => $item['ket']]
            );
        }

        // 4. Data Harga Sampel Realistis (14 hari terakhir)
        // Patokan harga dasar normal per komoditas
        $basePrices = [
            'Beras Premium (kg)' => 15500,
            'Beras Medium (kg)' => 13500,
            'Minyak Goreng Kemasan (liter)' => 18500,
            'Minyak Goreng Curah (liter)' => 15500,
            'Gula Pasir (kg)' => 17500,
            'Cabai Merah Keriting (kg)' => 48000,
            'Cabai Rawit Merah (kg)' => 55000,
            'Bawang Merah (kg)' => 36000,
            'Bawang Putih (kg)' => 38000,
            'Daging Ayam Ras (kg)' => 34000,
            'Telur Ayam Ras (kg)' => 28000,
            'Daging Sapi Segar (kg)' => 140000,
        ];

        // Buat data selama 14 hari ke belakang
        for ($day = 13; $day >= 0; $day--) {
            $date = Carbon::now()->subDays($day)->format('Y-m-d');

            foreach ($komoditasModels as $km) {
                $base = $basePrices[$km->nama_bahan] ?? 20000;

                foreach ($pasarModels as $pIndex => $pm) {
                    // Cek apakah sudah ada data
                    $existing = DataHarga::where('komoditas_id', $km->id)
                        ->where('pasar_id', $pm->id)
                        ->whereDate('tanggal', $date)
                        ->first();

                    if (!$existing) {
                        // Variasi harga normal antar pasar (+- 3%)
                        $marketBias = ($pIndex - 2) * 0.015; // variasi pasar
                        $dailyNoise = (mt_rand(-20, 20) / 1000); // variasi harian
                        $price = round($base * (1 + $marketBias + $dailyNoise), -2);

                        // Masukkan beberapa anomali buatan untuk komoditas tertentu pada tanggal tertentu
                        // Anomali 1: Cabai Merah di Pasar 16 Ilir 3 hari yang lalu melonjak 80% (lonjakan ekstrem)
                        if ($km->nama_bahan === 'Cabai Merah Keriting (kg)' && $pm->nama_pasar === 'Pasar 16 Ilir' && $day === 3) {
                            $price = round($base * 1.85, -2); // 88.800
                        }

                        // Anomali 2: Beras Premium di Pasar Cinde 5 hari yang lalu anjlok drastis (kemungkinan salah catat / outlier)
                        if ($km->nama_bahan === 'Beras Premium (kg)' && $pm->nama_pasar === 'Pasar Cinde' && $day === 5) {
                            $price = round($base * 0.45, -2); // 7.000
                        }

                        // Anomali 3: Bawang Merah di Pasar Sekip Ujung 1 hari yang lalu naik drastis
                        if ($km->nama_bahan === 'Bawang Merah (kg)' && $pm->nama_pasar === 'Pasar Sekip Ujung' && $day === 1) {
                            $price = round($base * 1.70, -2); // 61.200
                        }

                        // Anomali 4: Daging Ayam Ras di Pasar KM 5 (Palimo) 2 hari yang lalu melonjak
                        if ($km->nama_bahan === 'Daging Ayam Ras (kg)' && $pm->nama_pasar === 'Pasar KM 5 (Palimo)' && $day === 2) {
                            $price = round($base * 1.65, -2);
                        }

                        DataHarga::create([
                            'komoditas_id' => $km->id,
                            'pasar_id' => $pm->id,
                            'tanggal' => $date,
                            'harga' => $price,
                            'sumber_data' => 'Survei Mingguan BPS',
                            'created_by' => $operator->id,
                        ]);
                    }
                }
            }
        }
    }
}
