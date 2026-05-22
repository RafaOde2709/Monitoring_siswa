# SAMS — Student Activity Monitoring System
### 🚀 Sistem Monitoring Kegiatan Siswa Berbasis Web Native

SAMS (Student Activity Monitoring System) adalah aplikasi monitoring kegiatan siswa berbasis web yang dirancang secara khusus untuk membantu pembina dan instruktur melacak, merekam, dan mengevaluasi seluruh rangkaian aktivitas pembinaan siswa secara terpusat. Aplikasi ini mengintegrasikan pemantauan Rapat Mingguan (Rabuan), Sesi Mentoring (Bahan Ajar), Latihan Fisik (Bina Jasmani), hingga manajemen logistik dan perlengkapan untuk Kegiatan Lapangan (Operasional) secara responsif dan aman.

Aplikasi ini dibangun menggunakan arsitektur **PHP Native berorientasi prosedural yang modular** dengan koneksi database berbasis **PDO MySQL** dan antarmuka premium berkonsep **dark-mode glassmorphism** menggunakan CSS murni (Vanilla CSS) tanpa framework eksternal untuk menjamin performa maksimal dan fleksibilitas kontrol penuh.

---

## 📸 Antarmuka Aplikasi (UI Previews)

Untuk memberikan gambaran visual mengenai desain premium dan estetika modern dari aplikasi SAMS, berikut adalah tampilan antarmuka utama sistem:

### 1. Halaman Login (Glassmorphic Dark-Mode UI)
Halaman masuk sistem dilengkapi dengan efek latar belakang gradien dinamis yang berpendar, efek kartu kaca tembus pandang (glassmorphism), validasi form, dan tombol visibilitas kata sandi.

![SAMS Login Preview](assets/img/login_preview.png)

### 2. Dashboard Utama (Analytics & Interactive Data Visualization)
Dashboard administrator menampilkan ringkasan data statistik real-time (jumlah siswa aktif, persentase kehadiran bulanan, total sesi kegiatan) yang dikombinasikan dengan grafik interaktif Chart.js untuk mempermudah visualisasi data tren absensi dan distribusi kegiatan siswa.

![SAMS Dashboard Preview](assets/img/dashboard_preview.png)

---

## 🎯 Tujuan Pembelajaran & Produksi

Proyek ini dikembangkan dengan tujuan utama sebagai berikut:
1. **Penerapan Arsitektur Native Modular**: Memahami bagaimana membagi fungsionalitas aplikasi PHP prosedural ke dalam modul-modul yang rapi dan terorganisir tanpa ketergantungan pada framework besar.
2. **Koneksi Database Aman dengan PDO**: Menguasai interaksi database relational menggunakan *PHP Data Objects* (PDO) dengan *Prepared Statements* untuk mencegah celah keamanan SQL Injection.
3. **Pengelolaan State & Autentikasi**: Mengimplementasikan sistem autentikasi berbasis PHP Session yang aman dilengkapi enkripsi kata sandi menggunakan algoritma modern (Bcrypt).
4. **Desain UI/UX Mandiri Berstandar Premium**: Melatih kemampuan menyusun sistem desain antarmuka responsif menggunakan Vanilla CSS dengan variabel CSS (custom properties), tata letak Flexbox/Grid, efek visual modern, dan transisi mikro.
5. **Pemodelan Logika Bisnis Kompleks**: Menerapkan logika bisnis dunia nyata ke dalam kode program, seperti kalkulasi predikat kelayakan fisik (Bina Jasmani) dan pelacakan inventaris sebelum/sesudah kegiatan (Pra & Pasca Operasional).

---

## 🛠️ Spesifikasi Teknologi (Tech Stack)

Sistem ini dikembangkan menggunakan teknologi-teknologi web standar industri terkini untuk memastikan kompatibilitas yang luas dan kemudahan pemeliharaan:

| Lapisan (Layer) | Teknologi / Pustaka | Deskripsi & Kegunaan | Versi Rekomendasi |
| :--- | :--- | :--- | :--- |
| **Backend Core** | PHP (Native Prosedural) | Bahasa pemrograman utama penanganan logika bisnis dan routing modul. | `PHP >= 8.0` |
| **Database** | MySQL / MariaDB | Penyimpanan data relasional dengan 14 tabel terstruktur secara efisien. | `MySQL >= 5.7` / `MariaDB >= 10.4` |
| **Database Driver** | PDO (PHP Data Objects) | Antarmuka interaksi database yang aman, konsisten, dan mendukung *prepared statements*. | *Bawaan PHP* |
| **Frontend Style** | Vanilla CSS3 (Custom) | CSS murni dengan variabel warna HSL, efek glassmorphism, dan tata letak responsif. | *Standar CSS3* |
| **Frontend Script** | Vanilla JavaScript | Skrip kontrol interaksi dinamis (seperti toggle password, inisialisasi grafik, konfirmasi delete). | *ECMAScript 6* |
| **Visualisasi Data** | Chart.js (CDN) | Pustaka grafik interaktif berbasis canvas untuk memvisualisasikan kehadiran dan distribusi data. | `v4.4.1` |
| **Icon Library** | FontAwesome 6 (CDN) | Koleksi ikon vektor premium untuk memperkaya kejelasan antarmuka visual. | `v6.5.1` |
| **Web Server** | Apache (melalui XAMPP) | Server lokal untuk menjalankan eksekusi skrip PHP di lingkungan lokal. | `XAMPP >= 8.1` |

---

## 📂 Struktur Direktori Proyek

SAMS dirancang secara modular agar kode program mudah dipahami oleh pengembang lain. Berikut adalah struktur folder utama aplikasi:

```text
Challange-siswa-rafa/
├── assets/                     # Aset statis untuk antarmuka pengguna
│   ├── css/
│   │   └── style.css           # Sistem desain utama, grid responsif, & tema dark mode
│   ├── js/
│   │   └── app.js              # Script pembantu global
│   ├── img/
│   │   ├── login_preview.png   # Tangkapan layar antarmuka login
│   │   └── dashboard_preview.png # Tangkapan layar antarmuka dashboard
│   └── uploads/                # Direktori penyimpanan file yang diunggah sistem
│       ├── bahan_ajar/         # File PDF materi ajar mentoring
│       ├── laporan/            # Laporan kegiatan operasional lapangan
│       └── notulensi/          # File hasil rapat mingguan (Rabuan)
├── config/                     # Konfigurasi inti dan fungsi pembantu (Core)
│   ├── auth.php                # Kontrol sesi (Session), autentikasi, enkripsi & otorisasi peran
│   ├── database.php            # Konfigurasi koneksi PDO MySQL dengan penanganan error terpusat
│   └── helpers.php             # Kumpulan helper: sanitasi input, format tanggal Indo, flash message, pagination
├── includes/                   # Potongan layout UI global yang reusable
│   ├── header.php              # Tag pembuka HTML, metadata, CSS, dan wrapper header
│   ├── sidebar.php             # Navigasi utama dengan hak akses dinamis (Admin & Super Admin)
│   └── footer.php              # Tag penutup HTML, integrasi Chart.js, & script inisialisasi
├── modules/                    # Modul-modul fitur aplikasi (Memiliki CRUD tersendiri)
│   ├── binjas/                 # Modul Bina Jasmani (Sesi latihan, standar nilai, & entry nilai siswa)
│   ├── kehadiran/              # Modul Kehadiran (Rekap presensi siswa untuk Rabuan, Mentoring, & Binjas)
│   ├── mentoring/              # Modul Mentoring (CRUD jadwal, pemateri, catatan, & upload bahan ajar)
│   ├── operasional/            # Modul Operasional (Manajemen logistik Pra/Pasca acara, perbekalan, perlengkapan & daftar peserta)
│   ├── rabuan/                 # Modul Rapat Rabuan (Jadwal rapat, link drive, upload notulensi PDF)
│   ├── siswa/                  # Modul Siswa (CRUD Data Master Siswa: NIS, Kelas, Regu, dsb.)
│   ├── timeline/               # Modul Linimasa (Kalender penjadwalan visual kegiatan mendatang)
│   ├── users/                  # Modul Administrator (CRUD manajemen akun admin khusus Super Admin)
│   └── visualisasi/            # Modul Grafik (Halaman visualisasi detail statistik)
├── sql/
│   └── schema.sql              # Skema database MySQL lengkap + data awal (seed) default
├── .gitignore                  # File konfigurasi Git untuk mengabaikan file yang tidak diperlukan
├── dashboard.php               # Halaman utama ringkasan statistik & visualisasi grafik
├── index.php                   # Halaman masuk (Login) sistem dengan validasi form
└── logout.php                  # Skrip penghancur sesi (Session Destroy) untuk keluar sistem
```

---

## 🔄 Alur Kerja Data (Request Lifecycle)

Untuk memahami bagaimana data mengalir di dalam aplikasi SAMS, berikut adalah visualisasi dan penjelasan singkat mengenai alur permintaan pengguna (*Request Flow*):

### Diagram Alur Data:
```mermaid
graph TD
    A[Pengguna / Browser] -->|Kirim Request / URL / POST Data| B[Module / Controller Halaman]
    B -->|Mengecek Status Sesi / Hak Akses| C[config/auth.php]
    C -->|Akses Ditolak| D[Redirection ke index.php / Login]
    C -->|Akses Diizinkan| E[Halaman Proses Logika]
    E -->|Sanitasi Data Input| F[config/helpers.php - sanitize]
    F -->|Kueri PDO Aman| G[config/database.php - getDB]
    G -->|Ambil / Tulis Data| H[(Database MySQL)]
    H -->|Kembalikan Kumpulan Record| G
    G -->|Kembalikan Objek / Array| E
    E -->|Siapkan Variabel View| I[Render UI: includes/header + sidebar]
    I -->|Tampilkan HTML + CSS Modern| A
```

1. **Request Halaman**: Pengguna mengakses suatu modul (misalnya `modules/siswa/create.php`).
2. **Autentikasi**: Modul langsung mengeksekusi fungsi `requireLogin()` dari `config/auth.php`. Jika sesi tidak aktif, pengguna diredireksi paksa ke `index.php` (Halaman Login).
3. **Validasi & Sanitasi**: Saat form diserahkan (HTTP POST), input disaring menggunakan fungsi `sanitize()` di `config/helpers.php` untuk mencegah serangan Cross-Site Scripting (XSS).
4. **Operasi Database**: Logika bisnis memanggil koneksi database `getDB()` dari `config/database.php` dan menjalankan kueri SQL menggunakan PDO Prepared Statements untuk mengeliminasi SQL Injection.
5. **Render Layout**: Setelah data berhasil diproses, halaman memuat `includes/header.php` dan `includes/sidebar.php` secara dinamis untuk merender navigasi, kemudian menampilkan data ke dalam tag HTML semantik, dan ditutup dengan `includes/footer.php` yang menginisialisasi skrip Javascript.

---

## 🛠️ Langkah Instalasi & Konfigurasi Lingkungan (Setup Guide)

Ikuti panduan berikut langkah-demi-langkah untuk menjalankan aplikasi SAMS di komputer lokal Anda menggunakan XAMPP:

### 📋 Prasyarat (Prerequisites)
1. Pastikan Anda telah menginstal aplikasi **XAMPP** (disarankan menggunakan versi PHP minimal `8.0`).
2. Aplikasi Git (jika ingin melakukan manajemen versi).

---

### ⚙️ Cara Menjalankan Aplikasi di Komputer Lokal

#### Langkah 1: Kloning atau Salin Proyek
Pindahkan direktori `Challange-siswa-rafa` ke dalam folder root server lokal Anda (`htdocs`):
* Pada Windows, jalankan perintah git di terminal, atau salin folder langsung ke:
  `C:\xampp\htdocs\Challange-siswa-rafa`

#### Langkah 2: Nyalakan Control Panel XAMPP
1. Buka aplikasi **XAMPP Control Panel**.
2. Klik tombol **Start** pada modul **Apache** dan **MySQL** hingga indikator berwarna hijau.

#### Langkah 3: Impor Skema Database
1. Buka browser internet Anda, lalu akses alamat: [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. Buat database baru dengan nama `sams_db` melalui menu **New** -> **Create Database**.
3. Pilih database `sams_db` tersebut, lalu klik tab **Import** pada menu bar atas.
4. Klik tombol **Choose File**, lalu cari file skema SQL yang terletak di dalam direktori proyek Anda:
   `C:\xampp\htdocs\Challange-siswa-rafa\sql\schema.sql`
5. Gulir ke bawah dan klik tombol **Import** (atau **Go**). Tunggu hingga seluruh 14 tabel berhasil dibuat dan data bawaan terisi.

#### Langkah 4: Sesuaikan Konfigurasi Koneksi Database
Buka file `config/database.php` menggunakan editor teks Anda (seperti VS Code atau Notepad). Pastikan parameter database sudah sesuai dengan setelan XAMPP default Anda:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'sams_db');
define('DB_USER', 'root');      // Username default MySQL XAMPP
define('DB_PASS', '');          // Password default MySQL XAMPP (kosong)
define('DB_CHARSET', 'utf8mb4');
```

#### Langkah 5: Jalankan Aplikasi melalui Browser
Buka tab baru di browser Anda dan akses aplikasi menggunakan URL berikut:
👉 [http://localhost/Challange-siswa-rafa](http://localhost/Challange-siswa-rafa)

🔑 **Kredensial Login Bawaan (Default Account):**
* **Username**: `superadmin`
* **Password**: `superadmin123`
*(Gunakan akun ini untuk masuk pertama kali ke sistem dengan akses tertinggi sebagai Super Admin).*

---

## 📊 Pemetaan Fitur Terhadap Rubrik Penilaian

Aplikasi SAMS dirancang secara matang guna memenuhi seluruh aspek teknis dalam standar rubrik penilaian pengembangan aplikasi web modern:

| Aspek Rubrik | Penjelasan Implementasi dalam SAMS | File Sumber Terkait |
| :--- | :--- | :--- |
| **HTML Semantik** | Menggunakan struktur HTML5 semantik (`<header>`, `<nav>`, `<main>`, `<section>`, `<aside>`, `<footer>`, `<article>`) untuk meningkatkan keterbacaan kode dan keramahan SEO. | `includes/header.php`<br>`includes/sidebar.php`<br>`includes/footer.php` |
| **Validasi Form & Input** | Kehadiran validasi berlapis: Validasi sisi klien dengan HTML5 atribut (`required`, `type`, `pattern`) dan Javascript, serta sanitasi ketat di sisi server menggunakan *htmlspecialchars* untuk mencegah serangan injeksi naskah (XSS). | `index.php`<br>`config/helpers.php`<br>`modules/siswa/create.php` |
| **Responsivitas Antarmuka** | Tampilan web sepenuhnya responsif di semua ukuran layar (Desktop, Tablet, Ponsel Pintar) menggunakan teknik *CSS Grid*, *Flexbox*, dan kueri media (*Media Queries*) murni tanpa ketergantungan pada bootstrap atau tailwind. | `assets/css/style.css` |
| **Operasi CRUD Terintegrasi** | Pemenuhan fitur CRUD yang aman dan lengkap di hampir seluruh modul (Siswa, Rabuan, Mentoring, Kehadiran, Operasional, Binjas). Menjamin *create* tervalidasi, *read* terorganisir dengan pagination, *update* dengan form terisi otomatis (*pre-filled*), dan *delete* aman. | `modules/siswa/`<br>`modules/mentoring/`<br>`modules/rabuan/` |
| **Autentikasi & Multi-role** | Sistem login tangguh berbasis sesi PHP. Dilengkapi pemisahan otorisasi peran dinamis antara `admin` (bisa mengelola absensi dan kegiatan) dan `super_admin` (bisa mengelola data master sensitif dan akun administrator lain). | `config/auth.php`<br>`index.php`<br>`modules/users/` |
| **Pengelolaan Berkas (File Uploads)** | Sistem upload bahan ajar dan notulensi berupa dokumen PDF dengan pemeriksaan ukuran maksimum file, filter ekstensi bertipe MIME, enkripsi nama file unik otomatis, dan penghapusan fisik file dari server saat data dihapus. | `config/helpers.php`<br>`modules/mentoring/create.php`<br>`modules/rabuan/delete.php` |
| **Visualisasi Data Statistik** | Dashboard interaktif yang mengolah rekapan data presensi kehadiran dan jenis aktivitas dari MySQL untuk dirender ke dalam bentuk Grafik Batang (*Bar Chart*) dan Grafik Donat (*Doughnut Chart*). | `dashboard.php`<br>`modules/visualisasi/` |

---

## 💡 Mengapa Operasi CRUD Sangat Krusial dalam Aplikasi Web?

Dalam dunia pengembangan perangkat lunak, **CRUD** (Create, Read, Update, Delete) adalah empat fungsi dasar penyimpanan persisten yang membentuk fondasi utama dari hampir seluruh sistem informasi di dunia. Berikut adalah alasan mengapa pemahaman dan penerapan CRUD yang tepat sangat krusial dalam aplikasi web seperti SAMS:

1. **Manajemen Siklus Hidup Data secara Utuh (Data Lifecycle Management)**  
   Setiap entitas informasi nyata (seperti data siswa baru) memiliki siklus hidup: lahir (**Create**), diakses untuk dianalisis (**Read**), disesuaikan karena perubahan kondisi (**Update**), dan dibersihkan saat tidak lagi relevan (**Delete**). Tanpa keempat fungsi ini, aplikasi web hanya akan menjadi media statis satu arah tanpa interaksi dinamis.
2. **Menjaga Integritas Data (Data Integrity & Consistency)**  
   Melalui mekanisme CRUD yang terstruktur menggunakan database relasional, kita dapat menegakkan aturan validasi data. Misalnya, ketika membuat (*Create*) data siswa baru, sistem memastikan NIS bersifat unik dan tidak duplikat. Saat memperbarui (*Update*), data lama digantikan secara bersih tanpa merusak relasi tabel lain.
3. **Pilar Utama Logika Bisnis & Keamanan (Business Logic & Security Core)**  
   Proses CRUD menjadi jembatan utama untuk menerapkan aturan bisnis (*business rules*) dan otorisasi keamanan. Tidak semua pengguna dapat melakukan operasi CRUD secara bebas. Contohnya pada SAMS:
   * Pengguna umum hanya memiliki hak membaca data (**Read**).
   * Akun dengan peran `admin` diizinkan mengisi (**Create**) dan mengedit (**Update**) absensi.
   * Hanya akun `super_admin` yang diberikan wewenang mutlak untuk menghapus data sensitif (**Delete**).
4. **Efisiensi Pengambilan Data (Query Optimization)**  
   Operasi **Read** dalam CRUD menuntut pengembang merancang struktur penyimpanan yang optimal, memanfaatkan pengindeksan (*indexing*), filter pencarian, dan pembagian halaman (*pagination*). Hal ini mencegah beban berlebih pada server lokal saat data bertambah hingga ribuan baris, menjamin aplikasi web tetap berjalan dengan cepat dan andal.

---

## ⚠️ Isu yang Diketahui (Known Issues) & Rencana Pengembangan Masa Depan

Pengembangan aplikasi web adalah proses iteratif yang berkelanjutan. Berikut adalah beberapa catatan jujur mengenai batasan sistem saat ini dan rencana peningkatan di fase selanjutnya:

### 🧩 Isu yang Diketahui (Known Issues):
1. **Full-Page Reload**: Sebagian besar transaksi form CRUD dan pergantian halaman masih menggunakan reload halaman penuh (*traditional form submission*) daripada menggunakan request AJAX asynchronous. Hal ini dapat dioptimalkan di masa depan menggunakan API `Fetch` untuk pengalaman pengguna yang lebih mulus.
2. **Ketergantungan CDN Eksternal**: FontAwesome dan Chart.js dimuat secara langsung melalui jaringan CDN. Aplikasi memerlukan koneksi internet aktif pada browser saat pertama kali memuat visualisasi grafik dan ikon antarmuka.
3. **Batas Ukuran Upload Gambar**: Unggahan foto siswa pada profil belum terintegrasi secara otomatis dengan kompresi ukuran file di sisi server, sehingga disarankan mengunggah gambar berukuran di bawah 2MB agar hemat penyimpanan.

### 🗺️ Rencana Pengembangan Fase Selanjutnya:
* [ ] **Integrasi Fitur AJAX/Fetch**: Mengubah form pendaftaran siswa dan pengisian absensi menjadi asinkronus (tanpa memuat ulang halaman).
* [ ] **Ekspor Dokumen Laporan**: Menambahkan fitur unduh otomatis rekap kehadiran siswa dan nilai Bina Jasmani ke dalam format berkas PDF (*DomPDF*) dan Excel (*PhpSpreadsheet*).
* [ ] **Sistem Notifikasi WhatsApp (Gateway)**: Mengirimkan pesan notifikasi izin/absen otomatis ke nomor orang tua siswa saat kehadiran dicatat sebagai 'Alpha' oleh instruktur.
* [ ] **Pemberian Hak Akses Akun Siswa (Multi-tenant)**: Membuat login khusus siswa agar mereka dapat melihat rapot kehadiran fisik (Binjas) dan mengunduh bahan ajar mentoring mereka masing-masing secara mandiri.

---

## 🏆 Checklist Mandiri Siswa (Sebelum Finalisasi)

Gunakan daftar centang mandiri ini untuk memastikan kualitas kode Anda sudah sesuai standar profesional sebelum melakukan penyerahan final (*final submission*):

- [x] **Kemudahan Re-run**: Pastikan file `sql/schema.sql` bebas dari referensi path direktori absolut lokal tertentu sehingga orang lain dapat mengimpor database dalam sekali klik.
- [x] **Sanitasi Kredensial**: Periksa kembali file konfigurasi `config/database.php` agar tidak mengandung kata sandi rahasia server produksi asli atau data personal sensitif.
- [x] **Kelengkapan Rubrik**: Seluruh fungsionalitas CRUD telah diuji menyeluruh (proses *create* menolak NIS ganda, form *update* memuat data lama secara otomatis, *delete* meminta konfirmasi pencegahan ketidaksengajaan).
- [x] **Kekonsistenan Berkas**: Struktur penamaan folder modul menggunakan format huruf kecil (*lowercase*) yang seragam dan penamaan file konsisten (`create.php`, `edit.php`, `delete.php`, `list.php`).
- [x] **Riwayat Git yang Rapi**: Seluruh riwayat komit (*commit messages*) ditulis secara jelas menggunakan struktur standar seperti *Conventional Commits* untuk mencerminkan riwayat pengerjaan yang profesional.
