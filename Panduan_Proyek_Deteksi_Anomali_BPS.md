# Panduan Proyek --- Aplikasi Deteksi Anomali Harga Bahan Pokok Antar Pasar

> Dokumen terpadu yang menggabungkan kebutuhan produk (PRD) dan panduan
> pengembangan (AGENTS) untuk aplikasi deteksi anomali harga bahan pokok
> antar pasar pada BPS Kota Palembang. Gunakan dokumen ini sebagai acuan
> utama saat merancang, membangun, menguji, dan mengembangkan aplikasi.

------------------------------------------------------------------------

# BAGIAN I --- PRODUCT REQUIREMENTS DOCUMENT (PRD)

## 1. Tujuan & Sasaran Sistem (Goals)

1.  **Mendukung Identifikasi Anomali:** Membantu petugas
    mengidentifikasi harga bahan pokok yang memiliki pola berbeda atau
    terindikasi tidak wajar dibandingkan harga komoditas yang sama pada
    pasar lain.
2.  **Mempermudah Pemeriksaan Data:** Menyediakan proses penginputan
    data harga pasar, pelaksanaan deteksi anomali, dan peninjauan hasil
    dalam satu aplikasi.
3.  **Visualisasi Informasi:** Menyajikan data dan hasil deteksi dalam
    bentuk grafik agar perbandingan harga antar pasar lebih mudah
    dipahami.
4.  **Rekapitulasi Hasil:** Menyimpan hasil deteksi dan menyediakan
    rekapitulasi yang dapat dilihat oleh petugas serta supervisor/kepala
    bagian.
5.  **Keterbukaan Informasi Harga:** Menyediakan dashboard publik yang
    menampilkan informasi harga bahan pokok tanpa membuka fitur dan
    hasil pemeriksaan internal.

## 2. Ringkasan Proyek (Project Overview)

Aplikasi Deteksi Anomali Harga Bahan Pokok Antar Pasar merupakan
aplikasi berbasis website yang dirancang untuk membantu proses
identifikasi data harga bahan pokok yang terindikasi menyimpang dari
pola umum. Data harga dikelompokkan berdasarkan komoditas dan pasar.
Proses deteksi diarahkan pada perbandingan harga komoditas yang sama di
pasar yang berbeda.

Petugas menginput data harga pasar melalui berkas Microsoft Excel. Data
tersebut kemudian diproses menggunakan algoritma *Isolation Forest*
melalui Python dan library `scikit-learn`. Hasil deteksi disajikan dalam
bentuk *line chart* dan diagram batang, disimpan oleh sistem, serta
digunakan untuk menyusun rekapitulasi pemeriksaan.

Aplikasi memiliki area internal yang memerlukan login dan dashboard
publik yang dapat diakses tanpa login. Dashboard publik hanya
menyediakan informasi grafik harga bahan pokok dan fitur pemilihan
komoditas.

## 3. Pengguna & Hak Akses (User Roles)

Sistem memiliki empat jenis aktor:

### A. Admin

Admin bertanggung jawab terhadap pengelolaan aplikasi dan pengguna.

**Wewenang:** - Mengelola akun pengguna. - Mengatur hak akses
pengguna. - Memantau aktivitas pengguna. - Mengelola kebutuhan aplikasi
sesuai kewenangannya.

### B. Petugas/Pengguna

Petugas merupakan pengguna utama dalam proses pengolahan data dan
deteksi anomali.

**Wewenang:** - Menginput atau mengunggah data harga pasar dalam format
Excel. - Melihat data harga yang telah diinput. - Menjalankan proses
deteksi anomali. - Melihat hasil deteksi dalam bentuk grafik dan
informasi hasil. - Memeriksa data yang terindikasi anomali. - Melihat
rekapitulasi hasil pemeriksaan.

### C. Supervisor/Kepala Bagian

Supervisor/kepala bagian berperan memantau hasil proses deteksi.

**Wewenang:** - Melihat hasil deteksi anomali. - Melihat rekapitulasi
hasil pemeriksaan.

### D. Masyarakat Umum

Masyarakat dapat mengakses halaman dashboard publik tanpa login.

**Wewenang:** - Melihat informasi harga bahan pokok berdasarkan pasar. -
Memilih satu komoditas melalui fitur *dropdown list*. - Melihat grafik
harga sesuai komoditas yang dipilih.

**Batasan akses:** Masyarakat hanya dapat melihat informasi pada
dashboard publik dan tidak dapat mengakses pengelolaan data, proses
deteksi, maupun hasil pemeriksaan internal.

## 4. Alur Kerja Utama (Main Workflow)

1.  Petugas mengunggah data harga pasar dalam bentuk berkas Excel.
2.  Sistem menerima dan memeriksa berkas berdasarkan format data yang
    ditetapkan.
3.  Data yang memenuhi ketentuan diteruskan untuk diproses oleh
    algoritma *Isolation Forest* menggunakan Python dan `scikit-learn`.
4.  Sistem menerima hasil deteksi dan menampilkan informasi dalam bentuk
    *line chart* serta diagram batang.
5.  Petugas melihat hasil dan memeriksa data yang terindikasi anomali.
6.  Sistem menyimpan data dan hasil deteksi serta menyediakan
    rekapitulasi pemeriksaan.
7.  Supervisor/kepala bagian dapat melihat hasil deteksi dan
    rekapitulasi tersebut.
8.  Masyarakat dapat membuka dashboard publik untuk melihat grafik harga
    bahan pokok dan memilih komoditas yang ingin ditampilkan.

## 5. Spesifikasi Teknologi (Tech Stack)

-   **Backend Website:** Laravel + PHP.
-   **Pemrosesan Machine Learning:** Python.
-   **Library Machine Learning:** `scikit-learn`.
-   **Algoritma:** Isolation Forest.
-   **Database:** MySQL.
-   **Input Data:** Berkas Microsoft Excel.
-   **Visualisasi:** *Line chart* dan diagram batang.

Laravel/PHP bertanggung jawab terhadap antarmuka website, autentikasi,
pengelolaan data, hak akses, dan komunikasi dengan proses Python. Python
menjalankan proses deteksi anomali. MySQL digunakan untuk menyimpan data
aplikasi dan hasil deteksi.

## 6. Fitur Utama (Core Features)

### A. Dashboard Publik

1.  Menampilkan informasi harga bahan pokok berdasarkan pasar.
2.  Menampilkan grafik harga.
3.  Menyediakan pilihan komoditas melalui *dropdown list*.
4.  Memperbarui grafik berdasarkan komoditas yang dipilih.
5.  Dapat diakses tanpa login.
6.  Tidak menampilkan informasi pemeriksaan internal atau pengelolaan
    aplikasi.

### B. Dashboard Internal

1.  Menampilkan ringkasan informasi yang relevan bagi pengguna internal
    sesuai hak akses.
2.  Menyediakan navigasi menuju fitur yang dapat digunakan oleh
    masing-masing peran.
3.  Membatasi akses halaman dan tindakan berdasarkan peran pengguna.

### C. Manajemen Pengguna (Admin)

1.  Mengelola akun pengguna.
2.  Mengatur peran dan hak akses.
3.  Memantau aktivitas pengguna.

### D. Pengelolaan Data Harga (Petugas)

1.  Mengunggah data harga pasar menggunakan berkas Excel.
2.  Memvalidasi format dan kelengkapan data sebelum pemrosesan.
3.  Menampilkan data yang berhasil diinput.
4.  Menyimpan data harga ke database.

### E. Deteksi Anomali (Petugas)

1.  Menjalankan proses deteksi terhadap data harga yang telah diinput.
2.  Mengirim data yang diperlukan ke proses Python.
3.  Menggunakan algoritma *Isolation Forest* dari `scikit-learn`.
4.  Menghasilkan penandaan data yang terindikasi anomali.
5.  Menampilkan hasil deteksi kepada petugas.

### F. Visualisasi dan Pemeriksaan Hasil

1.  Menampilkan perbandingan harga komoditas yang sama antar pasar.
2.  Menampilkan hasil dalam bentuk *line chart* dan diagram batang.
3.  Memudahkan petugas meninjau nilai yang terindikasi anomali.
4.  Menyediakan informasi hasil pemeriksaan untuk kebutuhan
    rekapitulasi.

### G. Rekapitulasi dan Laporan

1.  Menyimpan hasil deteksi.
2.  Menyediakan rekapitulasi hasil pemeriksaan.
3.  Memberikan akses lihat kepada petugas dan supervisor/kepala bagian
    sesuai hak akses.

## 7. Ketentuan Data & Deteksi

1.  Objek data adalah harga bahan pokok, misalnya beras, gula, minyak
    goreng, dan komoditas lainnya sesuai data yang tersedia dari BPS
    Kota Palembang.
2.  Data dikelompokkan berdasarkan komoditas dan pasar.
3.  Perbandingan dilakukan terhadap komoditas yang sama pada pasar yang
    berbeda.
4.  Perbandingan antar pasar perlu memperhatikan kesesuaian
    periode/tanggal data.
5.  Format kolom, tipe data, satuan harga, rentang tanggal, dan
    ketentuan kelengkapan berkas Excel harus mengikuti struktur data
    yang nantinya diberikan atau disepakati dengan BPS Kota Palembang.
6.  Hasil *Isolation Forest* merupakan indikasi anomali untuk membantu
    pemeriksaan, bukan keputusan otomatis bahwa suatu harga merupakan
    kesalahan pencatatan.
7.  Perbedaan harga dapat dipengaruhi kondisi pasar. Data yang
    terindikasi anomali tetap perlu ditinjau oleh petugas yang
    berwenang.
8.  Parameter model dan kebutuhan prapemrosesan harus ditetapkan setelah
    struktur serta karakteristik data tersedia dan diuji.

## 8. Asumsi & Batasan (Assumptions & Constraints)

-   Aplikasi dikembangkan untuk mendukung kebutuhan BPS Kota Palembang.
-   Pengguna internal terdiri atas Admin, Petugas/Pengguna, dan
    Supervisor/Kepala Bagian.
-   Dashboard publik tidak memerlukan login dan hanya menyediakan
    informasi grafik harga.
-   Fitur publik tidak memberikan akses terhadap proses deteksi, data
    internal yang dibatasi, atau rekap pemeriksaan internal.
-   Data aktual dan format Excel akan mengikuti data yang disediakan
    atau disetujui oleh pihak BPS.
-   Jumlah pasar, daftar komoditas, periode data, dan struktur kolom
    belum ditetapkan dalam dokumen ini.
-   Tidak diasumsikan adanya notifikasi otomatis kepada supervisor
    karena mekanisme tersebut belum ditetapkan.
-   Hasil deteksi membutuhkan pemeriksaan manusia sebelum disimpulkan
    sebagai kesalahan data.
-   Aplikasi tidak boleh mengubah nilai harga sumber secara otomatis
    hanya karena nilai tersebut ditandai sebagai anomali.

## 9. Struktur Data Awal (Rancangan Konseptual)

Struktur berikut merupakan gambaran entitas yang mungkin diperlukan.
Nama tabel dan kolom final harus disesuaikan dengan database yang telah
dirancang dan struktur data BPS.

-   **`users`**: menyimpan akun pengguna, kredensial, dan peran.
-   **`markets`**: menyimpan informasi pasar.
-   **`commodities`**: menyimpan daftar komoditas bahan pokok.
-   **`price_records`**: menyimpan catatan harga berdasarkan komoditas,
    pasar, dan tanggal/periode.
-   **`detection_runs`**: menyimpan informasi pelaksanaan proses
    deteksi.
-   **`detection_results`**: menyimpan hasil penandaan anomali yang
    dihasilkan model.
-   **`inspection_records`**: menyimpan catatan pemeriksaan petugas
    apabila mekanisme pencatatan pemeriksaan diterapkan.
-   **`activity_logs`**: menyimpan aktivitas pengguna untuk kebutuhan
    pemantauan admin.

Entitas dan relasi final perlu ditinjau kembali setelah kebutuhan rinci
serta format data aktual dikonfirmasi.

## 10. Kriteria Penerimaan Awal (Initial Acceptance Criteria)

-   Admin dapat masuk dan mengelola akun serta hak akses pengguna.
-   Petugas dapat mengunggah berkas Excel dengan format yang telah
    ditentukan.
-   Sistem dapat menolak atau memberi informasi yang jelas ketika berkas
    tidak sesuai ketentuan.
-   Petugas dapat menjalankan proses deteksi terhadap data yang valid.
-   Proses Python dapat mengembalikan hasil deteksi ke aplikasi Laravel.
-   Hasil deteksi dapat ditampilkan dalam grafik dan informasi hasil.
-   Hasil deteksi dapat disimpan dan ditampilkan kembali sebagai
    rekapitulasi.
-   Supervisor dapat melihat hasil deteksi dan rekapitulasi tanpa
    memperoleh hak pengelolaan yang tidak diberikan.
-   Masyarakat dapat mengakses dashboard publik tanpa login, memilih
    komoditas, dan melihat grafik harga.
-   Masyarakat tidak dapat mengakses halaman internal atau hasil
    pemeriksaan internal.

## 11. Hal yang Masih Perlu Dikonfirmasi

-   Format dan contoh berkas Excel resmi dari BPS Kota Palembang.
-   Nama kolom, format tanggal, satuan harga, dan aturan nilai kosong.
-   Daftar komoditas dan pasar yang tersedia.
-   Periode dan jumlah data yang akan digunakan.
-   Cara penanganan data yang tidak lengkap atau duplikat.
-   Parameter dan skema prapemrosesan *Isolation Forest*.
-   Bentuk pencatatan tindak lanjut/pemeriksaan oleh petugas.
-   Apakah supervisor hanya melihat laporan atau memerlukan fitur
    tambahan.
-   Apakah laporan perlu diunduh atau dicetak dan dalam format apa.

------------------------------------------------------------------------

# BAGIAN II --- PANDUAN PENGEMBANGAN (AGENTS)

## 12. Ringkasan untuk AI Coding Agent

-   **Nama aplikasi:** Aplikasi Deteksi Anomali Harga Bahan Pokok Antar
    Pasar.
-   **Instansi:** Badan Pusat Statistik (BPS) Kota Palembang.
-   **Tujuan:** Membantu petugas mengidentifikasi harga bahan pokok yang
    terindikasi memiliki pola tidak biasa dengan membandingkan komoditas
    yang sama pada pasar berbeda.
-   **Jenis aplikasi:** Website dengan area internal dan dashboard
    publik.
-   **Bahasa antarmuka:** Bahasa Indonesia.
-   **Aktor:** Admin, Petugas/Pengguna, Supervisor/Kepala Bagian, dan
    Masyarakat Umum.
-   **Algoritma deteksi:** Isolation Forest.
-   **Status data:** Struktur data dan format Excel aktual perlu
    dikonfirmasi berdasarkan data yang disediakan BPS.

## 13. Prinsip Arsitektur dan Integrasi

-   Laravel/PHP menjadi aplikasi utama untuk autentikasi, otorisasi,
    pengelolaan data, penyimpanan, dan antarmuka.
-   Python menjalankan pemrosesan data dan algoritma Isolation Forest.
-   MySQL menyimpan data harga, akun, proses deteksi, dan hasil deteksi.
-   Tentukan satu kontrak pertukaran data yang konsisten antara Laravel
    dan Python.
-   Validasi data di Laravel sebelum data dikirim untuk diproses.
-   Validasi kembali masukan di sisi Python sebelum model dijalankan.
-   Tangani kondisi proses Python gagal, waktu proses habis, atau hasil
    tidak sesuai format.
-   Jangan mengirim kredensial database atau rahasia aplikasi melalui
    payload proses deteksi.
-   Jangan menyatakan proses berhasil sebelum Laravel menerima dan
    memvalidasi hasil dari Python.

## 14. Aturan Implementasi Fitur

### 14.1 Pengelolaan Data Excel

-   Validasi tipe dan ukuran berkas.
-   Validasi format, nama kolom, tipe data, dan kelengkapan data
    berdasarkan template yang disepakati.
-   Tangani nilai kosong, format tanggal yang tidak valid, dan data
    duplikat sesuai aturan yang nantinya ditetapkan.
-   Jangan mengasumsikan struktur kolom sebelum contoh data resmi
    tersedia.
-   Tampilkan pesan kesalahan yang dapat dipahami petugas.
-   Pastikan data sumber tidak berubah tanpa tindakan yang jelas dan
    sah.

### 14.2 Pemrosesan Python

-   Pisahkan kode pembacaan data, prapemrosesan, pemodelan, dan
    pembentukan hasil.
-   Gunakan Isolation Forest dari `scikit-learn`.
-   Jangan mengarang fitur model atau parameter final sebelum struktur
    data dipastikan.
-   Simpan informasi yang cukup untuk mengetahui data dan proses deteksi
    yang menghasilkan suatu hasil.
-   Perlakukan hasil model sebagai indikasi anomali, bukan bukti bahwa
    harga salah.
-   Jangan mengubah atau menghapus nilai harga sumber secara otomatis.

### 14.3 Visualisasi

-   Gunakan *line chart* untuk membantu melihat pola/pergerakan harga.
-   Gunakan diagram batang untuk membandingkan harga antar pasar.
-   Pastikan perbandingan dilakukan pada komoditas yang sama.
-   Tampilkan judul, label sumbu, satuan harga, dan periode jika
    informasinya tersedia.
-   Berikan keterangan yang jelas untuk data yang terindikasi anomali.
-   Jangan menyimpulkan bahwa data pasti salah hanya berdasarkan warna
    atau penanda grafik.

## 15. Keamanan & Otorisasi

-   Simpan kredensial dan konfigurasi sensitif pada file environment.
-   Jangan menulis password atau rahasia lain secara langsung di source
    code.
-   Gunakan autentikasi untuk seluruh fitur internal.
-   Terapkan otorisasi pada setiap tindakan yang dibatasi berdasarkan
    peran.
-   Validasi hak akses di sisi server pada route, controller,
    middleware, dan endpoint terkait.
-   Menyembunyikan menu atau tombol di antarmuka bukan pengganti
    pemeriksaan hak akses.
-   Pastikan endpoint publik hanya mengembalikan data yang memang boleh
    ditampilkan kepada masyarakat.
-   Jangan mengekspos hasil deteksi internal atau log aktivitas melalui
    dashboard publik.
-   Jangan menampilkan stack trace atau detail konfigurasi sensitif
    kepada pengguna.

## 16. Standar Pengembangan (Coding Guidelines)

-   Ikuti konvensi Laravel dan PHP yang digunakan pada versi proyek.
-   Gunakan struktur MVC Laravel secara konsisten.
-   Pisahkan validasi, business logic, akses database, dan tampilan agar
    mudah dirawat.
-   Gunakan migration, model, controller, middleware, dan service sesuai
    kebutuhan.
-   Hindari menumpuk seluruh logika pada satu controller.
-   Pisahkan kode Python untuk pembacaan data, prapemrosesan, pemodelan,
    dan pembentukan hasil.
-   Gunakan nama variabel, fungsi, class, dan file yang jelas.
-   Hindari *hardcoding* untuk konfigurasi yang dapat berubah.
-   Gunakan transaksi database ketika beberapa operasi penyimpanan harus
    berhasil atau gagal bersama.
-   Tangani error dengan pesan informatif tanpa membocorkan informasi
    sensitif.
-   Jangan menghapus atau mengganti fitur yang sudah berjalan tanpa
    memeriksa dampaknya.
-   Jangan menambahkan dependensi besar tanpa alasan yang jelas.

## 17. Struktur Data Konseptual

Entitas berikut adalah acuan konseptual, bukan ketetapan skema final:

-   **`users`**: akun, kredensial, dan peran pengguna.
-   **`markets`**: daftar pasar.
-   **`commodities`**: daftar komoditas.
-   **`price_records`**: catatan harga berdasarkan komoditas, pasar, dan
    tanggal/periode.
-   **`detection_runs`**: riwayat pelaksanaan deteksi.
-   **`detection_results`**: hasil penandaan anomali.
-   **`inspection_records`**: catatan pemeriksaan petugas jika mekanisme
    ini diterapkan.
-   **`activity_logs`**: aktivitas pengguna.

Sebelum membuat migrasi atau mengubah tabel yang sudah ada: 1. Periksa
migrasi dan model yang telah tersedia. 2. Periksa database yang
digunakan proyek. 3. Hindari membuat tabel duplikat dengan fungsi yang
sama. 4. Pertahankan data yang sudah ada. 5. Jelaskan perubahan skema
dan relasinya.

## 18. Antarmuka & Pengalaman Pengguna

-   Gunakan Bahasa Indonesia untuk label, tombol, pesan validasi, dan
    informasi kepada pengguna.
-   Bedakan secara jelas area publik dan area internal.
-   Dashboard publik hanya menampilkan informasi harga yang telah
    ditetapkan untuk publik.
-   Dashboard internal menampilkan fitur sesuai peran pengguna.
-   Pastikan grafik tetap terbaca pada layar desktop maupun perangkat
    mobile.
-   Tampilkan kondisi untuk data kosong, proses berjalan, proses gagal,
    dan hasil berhasil.
-   Gunakan keterangan yang tidak menyimpulkan bahwa data pasti salah.

## 19. Pengujian & Kriteria Selesai

Sebelum menyatakan pekerjaan selesai:

1.  Jalankan pemeriksaan sintaks dan pengujian yang tersedia untuk
    Laravel.
2.  Uji validasi unggahan Excel dengan format benar dan salah.
3.  Uji integrasi Laravel dengan proses Python.
4.  Uji hasil deteksi menggunakan data contoh yang diberi label sebagai
    data sintetis.
5.  Uji penyimpanan dan pemanggilan kembali hasil deteksi.
6.  Uji grafik untuk beberapa komoditas dan pasar yang tersedia pada
    data uji.
7.  Uji pembatasan akses untuk Admin, Petugas, Supervisor, dan
    Masyarakat.
8.  Pastikan masyarakat tidak dapat membuka route internal dengan
    mengetik URL secara langsung.
9.  Uji kondisi ketika data kosong atau proses deteksi gagal.
10. Jalankan pemeriksaan kualitas kode/build yang relevan dengan
    konfigurasi proyek.

Jangan menyatakan fitur sudah berjalan apabila baru berupa tampilan
statis atau belum diuji pada alur sebenarnya.

## 20. Urutan Pengerjaan yang Disarankan

1.  Periksa kondisi proyek Laravel, versi PHP, konfigurasi Composer, dan
    koneksi MySQL.
2.  Periksa struktur database dan migrasi yang sudah ada.
3.  Bangun autentikasi dan pembatasan hak akses.
4.  Bangun manajemen pengguna untuk Admin.
5.  Tetapkan format Excel berdasarkan contoh data yang disetujui.
6.  Bangun fitur unggah, validasi, dan penyimpanan data harga.
7.  Bangun proses Python dan uji Isolation Forest menggunakan data
    contoh.
8.  Integrasikan Laravel dengan proses Python.
9.  Bangun halaman hasil deteksi, grafik, dan rekapitulasi.
10. Bangun dashboard publik dengan filter komoditas.
11. Uji seluruh alur dan hak akses.
12. Rapikan dokumentasi dan persiapkan deployment setelah lingkungan
    target ditentukan.

## 21. Hal yang Belum Ditentukan

Jangan membuat asumsi seolah-olah hal berikut sudah diputuskan:

-   Format dan contoh file Excel resmi.
-   Nama dan tipe setiap kolom data.
-   Daftar pasar dan komoditas yang digunakan.
-   Rentang tanggal dan jumlah data.
-   Satuan harga dan aturan nilai kosong.
-   Strategi menangani data duplikat atau tidak lengkap.
-   Fitur unduh/cetak laporan.
-   Mekanisme pencatatan tindak lanjut pemeriksaan.
-   Parameter final Isolation Forest dan strategi prapemrosesan.
-   Mekanisme deployment dan server produksi.

Jika salah satu hal tersebut diperlukan untuk implementasi, gunakan
placeholder yang jelas atau minta keputusan pemilik proyek. Jangan
mengarang data operasional BPS.

## 22. Hal yang Tidak Boleh Dilakukan

-   Jangan membandingkan harga komoditas yang berbeda.
-   Jangan menyebut hasil deteksi sebagai kesalahan data yang sudah
    pasti.
-   Jangan mengubah nilai sumber secara otomatis berdasarkan hasil
    model.
-   Jangan membuka data atau laporan internal kepada masyarakat.
-   Jangan memberikan akses supervisor atau masyarakat melebihi hak yang
    ditentukan.
-   Jangan mengarang struktur data resmi BPS.
-   Jangan mengklaim model akurat tanpa pengujian yang memadai.
-   Jangan menyimpan kredensial atau rahasia di source code.
-   Jangan menghapus data atau migrasi yang sudah ada tanpa persetujuan
    dan rencana pemulihan.

------------------------------------------------------------------------

## Catatan Akhir

Dokumen ini merupakan acuan kebutuhan awal sekaligus panduan
pengembangan aplikasi. Detail yang belum tersedia---terutama struktur
data Excel, daftar pasar dan komoditas, serta parameter model---harus
dikonfirmasi bersama BPS Kota Palembang sebelum ditetapkan dalam
implementasi.

**Prinsip utama:** Bangun aplikasi secara bertahap, pertahankan
pemisahan tanggung jawab Laravel dan Python, jaga keamanan data, dan
perlakukan keluaran Isolation Forest sebagai indikasi yang tetap harus
diperiksa oleh petugas.
