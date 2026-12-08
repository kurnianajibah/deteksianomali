# Aplikasi Deteksi Anomali Harga Bahan Pokok Antar Pasar
### Badan Pusat Statistik (BPS) Kota Palembang

Aplikasi web terintegrasi untuk membantu petugas BPS Kota Palembang mengidentifikasi data harga bahan pokok yang terindikasi menyimpang/anomali dari pola umum dengan membandingkan harga komoditas yang sama antar pasar yang berbeda di Kota Palembang.

---

## 🚀 Fitur Utama

1. **Dashboard Publik (Tanpa Login):**
   - Menampilkan visualisasi perbandingan harga komoditas pangan antar pasar.
   - Pilihan komoditas melalui *dropdown list* & filter rentang tanggal.
   - *Line chart* pergerakan tren harga dan diagram batang perbandingan rata-rata harga pasar.
   - Aman dan transparan: tidak menampilkan data internal atau hasil pemeriksaan indikasi anomali.

2. **Pengolahan Data Harga (Petugas & Admin):**
   - Unggah data survei harga pasar massal via berkas Microsoft Excel (`.xlsx` / `.xls`).
   - Unduh template standar Excel resmi BPS.
   - Input, edit, dan hapus harga secara manual.
   - Validasi struktur kolom, konsistensi tanggal, dan nilai harga.

3. **Deteksi Anomali Machine Learning (Isolation Forest):**
   - Pemrosesan cerdas menggunakan Python 3.11 dan library `scikit-learn`.
   - Menggunakan algoritma *Isolation Forest* berbasis deviasi harga antar pasar pada periode survei yang sama.
   - Pengaturan *contamination rate* (5%, 10%, 15%, 20%).
   - Indikasi anomali disajikan sebagai rujukan pemeriksaan (bukan penetapan mutlak kesalahan data).
   - Nilai harga sumber asli tetap terjaga dan tidak diubah/dihapus otomatis oleh algoritma.

4. **Visualisasi Interaktif & Pemeriksaan (Petugas):**
   - *Line chart* harga antar pasar dengan penanda khusus (titik merah) untuk rekaman yang terindikasi anomali.
   - Diagram batang rata-rata harga pasar.
   - Form tindak lanjut / pemeriksaan hasil survei lapangan (*Sesuai Pasar* atau *Perlu Tindak Lanjut* beserta catatan petugas).

5. **Rekapitulasi & Laporan (Petugas, Supervisor/Kepala Seksi, Admin):**
   - Rekapitulasi lengkap hasil deteksi dan verifikasi tindak lanjut.
   - Filter komprehensif berdasarkan riwayat deteksi, komoditas, pasar, status model, dan status pemeriksaan.
   - Fitur cetak ramah cetakan (*print-friendly view*) lengkap dengan lembar pengesahan Kepala Seksi Distribusi.

6. **Manajemen Pengguna & Hak Akses (Admin):**
   - Pengelolaan akun pengguna, penetapan peran (Admin, Petugas, Kepala Seksi/Supervisor).

---

## 🛠️ Spesifikasi Teknologi (Tech Stack)

- **Backend Website:** Laravel 11 (PHP 8.2+)
- **Machine Learning Engine:** Python 3.11 (`scikit-learn`, `pandas`, `numpy`, `openpyxl`)
- **Algoritma Deteksi:** *Isolation Forest* (`sklearn.ensemble.IsolationForest`)
- **Database:** MySQL / MariaDB (XAMPP)
- **Spreadsheet Engine:** `phpoffice/phpspreadsheet`
- **Frontend / Visualisasi:** Blade, Bootstrap 5.3, Bootstrap Icons, Chart.js 4.4

---

## 👥 Akun Akses Pengujian (Demo)

| Peran (Role) | Username | Password | Wewenang |
|---|---|---|---|
| **Administrator** | `admin` | `admin123` | Kelola akun pengguna, konfigurasi sistem, dan seluruh fitur |
| **Petugas Pendata** | `petugas` | `petugas123` | Unggah Excel, input harga, jalankan deteksi ML, periksa anomali |
| **Kepala Seksi / Supervisor** | `kasi` | `kasi123` | Melihat hasil deteksi, memantau rekapitulasi pemeriksaan |
| **Masyarakat Umum** | *(Tanpa Login)* | *(Tanpa Login)* | Melihat grafik harga & perbandingan komoditas antar pasar |

---

## 🌐 Alamat Akses (URL)

Melalui Apache XAMPP yang sedang aktif:
- **Dashboard Publik:** `http://localhost/deteksianomalibps/public/`
- **Halaman Masuk (Login):** `http://localhost/deteksianomalibps/public/login`
- **Dashboard Internal:** `http://localhost/deteksianomalibps/public/dashboard`

Atau jika dijalankan mandiri melalui artisan:
```bash
php artisan serve
```
Akses di: `http://localhost:8000/`

---

## 📁 Struktur Direktori Utama

```
deteksianomalibps/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── PublicDashboardController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── DataHargaController.php
│   │   │   ├── DeteksiAnomaliController.php
│   │   │   ├── RekapitulasiController.php
│   │   │   ├── UserController.php
│   │   │   ├── PasarController.php
│   │   │   └── KomoditasController.php
│   │   └── Middleware/
│   │       └── RoleMiddleware.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Pasar.php
│   │   ├── Komoditas.php
│   │   ├── DataHarga.php
│   │   ├── RiwayatAnalisis.php
│   │   └── HasilDeteksi.php
│   └── Services/
│       └── AnomalyDetectionService.php
├── database/
│   ├── migrations/
│   └── seeders/
│       └── DatabaseSeeder.php
├── python/
│   └── detect_anomaly.py
├── resources/
│   └── views/
│       ├── layouts/
│       ├── auth/
│       ├── public/
│       ├── dashboard/
│       ├── data-harga/
│       ├── deteksi/
│       ├── rekapitulasi/
│       ├── master/
│       └── users/
└── routes/
    └── web.php
```
