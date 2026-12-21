<div align="center">

<img src="public/assets/img/kemah.png" alt="CampGear" width="350">

# CampGear

### Sistem Informasi Penyewaan Peralatan Camping Berbasis Web

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Composer](https://img.shields.io/badge/Composer-885630?style=for-the-badge&logo=composer&logoColor=white)

**Final Project Pemrograman Berorientasi Objek**

Sewa perlengkapan camping untuk perjalanan berikutnya.

</div>

---

## Daftar Isi

- [Tentang Aplikasi](#tentang-aplikasi)
- [Tujuan Aplikasi](#tujuan-aplikasi)
- [Fitur Aplikasi](#fitur-aplikasi)
- [Teknologi](#teknologi)
- [Implementasi PBO](#implementasi-pbo)
- [Implementasi Algoritma](#implementasi-algoritma)
- [Struktur Project](#struktur-project)
- [Struktur Database](#struktur-database)
- [Alur Penyewaan](#alur-penyewaan)
- [Aturan Penyewaan](#aturan-penyewaan)
- [Instalasi](#instalasi)
- [Akses Aplikasi](#akses-aplikasi)
- [Keamanan](#keamanan)
- [Konfigurasi Hosting](#konfigurasi-hosting)
- [Informasi Project](#informasi-project)

---

## Tentang Aplikasi

**CampGear** merupakan aplikasi penyewaan peralatan camping
berbasis web yang dikembangkan untuk mempermudah pelanggan dalam
mencari, memilih, dan menyewa perlengkapan kegiatan luar ruangan.

Aplikasi ini menyediakan informasi ketersediaan alat berdasarkan
tanggal penyewaan, perhitungan biaya otomatis, pengelolaan transaksi,
verifikasi identitas, pembayaran QRIS, serta pemantauan status pesanan.

CampGear dikembangkan menggunakan PHP Native dengan menerapkan
konsep Pemrograman Berorientasi Objek (PBO) tanpa menggunakan
framework PHP.

Aplikasi memiliki dua peran pengguna utama.

| Pengguna | Hak Akses |
|---|---|
| Admin | Mengelola perlengkapan, stok, pembayaran, dan transaksi penyewaan |
| Pelanggan | Mencari perlengkapan, melakukan penyewaan, dan mengelola pesanan pribadi |

---

## Tujuan Aplikasi

- Mempermudah proses penyewaan peralatan camping.
- Menyediakan informasi ketersediaan alat berdasarkan tanggal sewa.
- Membantu pelanggan mengetahui estimasi biaya penyewaan.
- Mempermudah admin dalam mengelola inventaris dan transaksi.
- Mengurangi kesalahan dalam perhitungan biaya penyewaan.
- Mengelola riwayat transaksi secara terstruktur.
- Mendukung proses verifikasi identitas pelanggan.
- Menerapkan konsep Pemrograman Berorientasi Objek dalam pengembangan aplikasi.

---

## Fitur Aplikasi

### Pelanggan

| No. | Fitur | Keterangan |
|---:|---|---|
| 1 | Registrasi | Membuat akun pelanggan |
| 2 | Login | Masuk menggunakan email dan kata sandi |
| 3 | Lupa Kata Sandi | Mengatur ulang kata sandi melalui email |
| 4 | Katalog | Menampilkan daftar perlengkapan camping |
| 5 | Pencarian | Mencari alat berdasarkan kata kunci |
| 6 | Filter Kategori | Menampilkan alat berdasarkan kategori |
| 7 | Filter Harga | Menentukan batas minimum dan maksimum harga |
| 8 | Filter Ketersediaan | Memeriksa stok berdasarkan tanggal penyewaan |
| 9 | Pengurutan | Mengurutkan alat berdasarkan nama, harga, stok, dan popularitas |
| 10 | Detail Alat | Melihat foto, deskripsi, harga, dan ketersediaan stok |
| 11 | Favorit | Menyimpan dan menghapus alat favorit |
| 12 | Penyewaan | Memilih alat, jumlah unit, dan tanggal penyewaan |
| 13 | Perhitungan Biaya | Menghitung estimasi biaya secara otomatis |
| 14 | Verifikasi Identitas | Mengambil foto identitas dan selfie melalui kamera |
| 15 | Kesepakatan Pengambilan | Menyetujui ketentuan pengambilan alat |
| 16 | Pembayaran QRIS | Melihat informasi dan kode QRIS pembayaran |
| 17 | Konfirmasi Pembayaran | Mengirim bukti pembayaran melalui WhatsApp |
| 18 | Riwayat Pesanan | Melihat transaksi dan status penyewaan |
| 19 | Edit Pesanan | Mengubah pesanan yang memenuhi ketentuan |
| 20 | Pembatalan Pesanan | Membatalkan pesanan sesuai ketentuan |
| 21 | Profil Pelanggan | Melihat informasi akun dan statistik pesanan |
| 22 | Edit Profil | Mengubah nama lengkap dan nomor HP |
| 23 | Pusat Bantuan | Mengakses cara sewa, syarat sewa, dan FAQ |
| 24 | Logout | Keluar dari akun pelanggan |

### Admin

| No. | Fitur | Keterangan |
|---:|---|---|
| 1 | Login Admin | Mengakses panel administrasi |
| 2 | Ringkasan Inventaris | Melihat jumlah alat, unit, dan kategori |
| 3 | Tambah Barang | Menambahkan perlengkapan baru |
| 4 | Edit Harga | Memperbarui tarif penyewaan |
| 5 | Edit Stok | Memperbarui jumlah stok barang |
| 6 | Edit Deskripsi | Memperbarui informasi barang |
| 7 | Ganti Foto | Mengunggah dan mengganti foto barang |
| 8 | Kategori Barang | Menambahkan kategori saat membuat barang baru |
| 9 | Nonaktifkan Barang | Menyembunyikan barang dari katalog |
| 10 | Aktifkan Barang | Menampilkan kembali barang di katalog |
| 11 | Pencarian dan Filter | Mencari barang berdasarkan nama dan kategori |
| 12 | Pesanan Masuk | Melihat daftar transaksi pelanggan |
| 13 | Detail Pesanan | Memeriksa rincian alat dan biaya penyewaan |
| 14 | Verifikasi Identitas | Memeriksa foto identitas dan selfie secara manual |
| 15 | Verifikasi Pembayaran | Memeriksa penerimaan pembayaran QRIS |
| 16 | Konfirmasi Pesanan | Menyetujui permintaan penyewaan |
| 17 | Pengambilan Alat | Mencatat alat yang sudah diambil pelanggan |
| 18 | Pengembalian Alat | Mencatat pengembalian perlengkapan |
| 19 | Perhitungan Denda | Menghitung denda keterlambatan secara otomatis |
| 20 | Pembatalan Pesanan | Membatalkan pesanan sesuai ketentuan |
| 21 | Pesanan Tidak Diambil | Menutup pesanan yang melewati periode pengambilan |
| 22 | Logout | Keluar dari panel administrasi |

---

## Teknologi

| Teknologi | Kegunaan |
|---|---|
| PHP Native | Pemrosesan logika aplikasi |
| MySQL / MariaDB | Penyimpanan dan pengelolaan database |
| HTML5 | Struktur halaman website |
| CSS3 | Desain dan tampilan antarmuka |
| JavaScript | Interaksi pengguna dan akses kamera |
| PDO | Koneksi dan pengolahan database |
| PHPMailer | Pengiriman email pemulihan kata sandi |
| SMTP | Layanan pengiriman email |
| Composer | Pengelolaan dependensi PHP |
| Apache | Web server |
| Laragon | Lingkungan pengembangan lokal |
| phpMyAdmin | Pengelolaan database |
| Visual Studio Code | Editor source code |
| Git | Pengelolaan versi source code |
| GitHub | Penyimpanan repository project |

---

## Implementasi PBO

CampGear menerapkan konsep Object-Oriented Programming (OOP)
atau Pemrograman Berorientasi Objek (PBO) dalam pengelolaan
data dan proses bisnis penyewaan.

### 1. Class dan Object

Class digunakan sebagai rancangan untuk membentuk objek yang
merepresentasikan entitas dalam aplikasi.

| Class | Tanggung Jawab |
|---|---|
| `User` | Class induk pengguna |
| `Admin` | Merepresentasikan administrator |
| `Pelanggan` | Merepresentasikan pelanggan |
| `Alat` | Class induk perlengkapan camping |
| `Tenda` | Mengelola aturan biaya penyewaan tenda |
| `AlatUmum` | Mengelola biaya penyewaan alat umum |
| `PeralatanMasak` | Mengelola biaya penyewaan alat masak |
| `Transaksi` | Mengelola transaksi penyewaan |
| `DetailTransaksi` | Mengelola rincian barang dalam transaksi |
| `Database` | Mengelola koneksi database |
| `SewaService` | Mengelola proses pembuatan pesanan |
| `PembatasLogin` | Membatasi percobaan masuk untuk admin dan pelanggan |

### 2. Encapsulation

Encapsulation diterapkan dengan membatasi akses langsung terhadap
atribut objek menggunakan access modifier `private` dan `protected`.

Atribut objek diakses dan diperbarui melalui method yang telah
disediakan.

Contoh method yang digunakan:

- `getNama()`
- `getEmail()`
- `getNoHp()`
- `getHargaPerHari()`
- `getStokTotal()`
- `setNama()`
- `setEmail()`
- `setNoHp()`
- `setHargaPerHari()`
- `setStokTotal()`

Lokasi implementasi:

- [User.php](src/Models/User.php)
- [Pelanggan.php](src/Models/Pelanggan.php)
- [Alat.php](src/Models/Alat.php)
- [Transaksi.php](src/Models/Transaksi.php)

### 3. Inheritance

Inheritance digunakan untuk mewariskan atribut dan method
dari class induk kepada class turunannya.

```mermaid
classDiagram
    User <|-- Admin
    User <|-- Pelanggan

    Alat <|-- Tenda
    Alat <|-- AlatUmum
    Alat <|-- PeralatanMasak

    class User {
        <<abstract>>
        +getId()
        +getNama()
        +getEmail()
        +getHakAkses()
    }

    class Alat {
        <<abstract>>
        +getNama()
        +getHargaPerHari()
        +getStokTotal()
        +hitungBiaya()
    }
```

Class `Admin` dan `Pelanggan` mewarisi class `User`.

Class `Tenda`, `AlatUmum`, dan `PeralatanMasak` mewarisi
class `Alat`.

### 4. Polymorphism

Polymorphism diterapkan melalui method `hitungBiaya()` yang
memiliki implementasi berbeda pada setiap jenis perlengkapan.

| Class | Aturan Perhitungan |
|---|---|
| `AlatUmum` | Harga per hari dikalikan durasi dan jumlah unit |
| `Tenda` | Diskon 10% untuk durasi minimal tiga hari |
| `PeralatanMasak` | Tambahan biaya kebersihan Rp5.000 per unit |

#### Contoh Perhitungan

Pelanggan menyewa satu tenda dan satu kompor selama tiga hari.

| Nama Alat | Harga per Hari | Durasi | Jumlah | Subtotal |
|---|---:|---:|---:|---:|
| Tenda Dome 2 Orang | Rp40.000 | 3 hari | 1 | Rp108.000 |
| Kompor Portable | Rp15.000 | 3 hari | 1 | Rp50.000 |
| **Total** | | | | **Rp158.000** |

Lokasi implementasi:

- [Tenda.php](src/Models/Tenda.php)
- [AlatUmum.php](src/Models/AlatUmum.php)
- [PeralatanMasak.php](src/Models/PeralatanMasak.php)

### 5. Abstraction

Abstraction diterapkan melalui abstract class yang menentukan
struktur dasar dan tanggung jawab class turunannya.

Abstract class yang digunakan:

- `User`
- `Alat`

Class `Alat` menyediakan abstract method `hitungBiaya()` yang
harus diimplementasikan oleh setiap class turunannya.

Class `User` menyediakan abstract method `getHakAkses()` untuk
menentukan hak akses masing-masing jenis pengguna.

### 6. Constructor

Constructor digunakan untuk menginisialisasi atribut ketika
objek pertama kali dibuat.

Setiap objek pelanggan, alat, dan transaksi memiliki data awal
yang ditentukan melalui constructor.

### 7. Method Overriding

Method overriding diterapkan ketika class turunan memberikan
implementasi khusus terhadap method yang diwarisi dari class induk.

Contoh penerapan:

- `Tenda::hitungBiaya()`
- `AlatUmum::hitungBiaya()`
- `PeralatanMasak::hitungBiaya()`
- `Admin::getHakAkses()`
- `Pelanggan::getHakAkses()`

### 8. Exception Handling

Exception handling digunakan untuk menangani kesalahan selama
proses aplikasi berlangsung.

Penerapannya meliputi:

- Validasi data pelanggan.
- Validasi harga dan stok barang.
- Validasi tanggal penyewaan.
- Validasi ketersediaan perlengkapan.
- Validasi foto verifikasi.
- Penanganan kesalahan database.
- Pembatalan perubahan database apabila transaksi gagal.
- Penanganan kesalahan unggahan gambar.

### 9. Repository dan Service

Pemisahan tanggung jawab diterapkan untuk mempermudah
pengelolaan kode dan pengembangan aplikasi.

| Komponen | Tanggung Jawab |
|---|---|
| Model | Merepresentasikan objek dan aturan bisnis |
| Repository | Mengelola akses data ke database |
| Service | Mengelola proses bisnis penyewaan |
| Algoritma | Menangani perhitungan dan pengolahan data |
| Public | Menyediakan halaman dan interaksi pengguna |
| Config | Mengelola konfigurasi database |

---

## Implementasi Algoritma

CampGear menggunakan beberapa algoritma untuk mendukung proses
pencarian, pengurutan, dan perhitungan penyewaan.

| Algoritma | Implementasi | Kompleksitas Waktu |
|---|---|---|
| Linear Search | Pencarian perlengkapan berdasarkan nama | O(n) untuk panjang teks terbatas |
| Merge Sort | Pengurutan perlengkapan | O(n log n) |
| Perhitungan Durasi | Menghitung jumlah hari penyewaan | O(1) |
| Perhitungan Denda | Menghitung biaya keterlambatan | O(1) |

### Ketersediaan Stok

Ketersediaan alat dihitung berdasarkan jumlah unit yang digunakan
secara bersamaan selama periode penyewaan.

Sistem memperhitungkan pesanan dengan status berikut.

- `menunggu`
- `dikonfirmasi`
- `berjalan`

Perlengkapan yang terlambat dikembalikan tetap diperhitungkan
sebagai unit yang sedang digunakan sampai pengembalian dicatat.

Admin tidak dapat mengurangi stok hingga berada di bawah jumlah
unit yang dibutuhkan pesanan aktif.

### Lokasi Implementasi

- [AlgoritmaAlat.php](src/algoritma/AlgoritmaAlat.php)
- [KalkulatorSewa.php](src/algoritma/KalkulatorSewa.php)
- [AlatRepository.php](src/data/AlatRepository.php)

---

## Struktur Project

```text
campgear/
│
├── config/
│   └── database.php
│
├── database/
│   └── campgear_uji.sql
│
├── public/
│   ├── assets/
│   │   ├── css/
│   │   ├── img/
│   │   └── js/
│   │
│   ├── partials/
│   │   ├── admin.php
│   │   ├── detail-alat.php
│   │   ├── footer.php
│   │   ├── header.php
│   │   └── panduan.php
│   │
│   ├── uploads/
│   │
│   ├── admin-alat.php
│   ├── admin-keluar.php
│   ├── admin-login.php
│   ├── admin-pesanan.php
│   ├── cara-sewa.php
│   ├── faq.php
│   ├── index.php
│   ├── kelola-pesanan.php
│   ├── lupa-password.php
│   ├── pelanggan-keluar.php
│   ├── pelanggan-login.php
│   ├── pembayaran.php
│   ├── pesanan-saya.php
│   ├── profil-saya.php
│   ├── proses_sewa.php
│   ├── reset-password.php
│   ├── sewa.php
│   ├── sukses.php
│   └── syarat.php
│
├── src/
│   ├── algoritma/
│   │   ├── AlgoritmaAlat.php
│   │   └── KalkulatorSewa.php
│   │
│   ├── data/
│   │   ├── AlatRepository.php
│   │   ├── FavoritRepository.php
│   │   ├── PelangganRepository.php
│   │   ├── ResetPasswordRepository.php
│   │   └── TransaksiRepository.php
│   │
│   ├── Models/
│   │   ├── Admin.php
│   │   ├── Alat.php
│   │   ├── AlatUmum.php
│   │   ├── DetailTransaksi.php
│   │   ├── Pelanggan.php
│   │   ├── PeralatanMasak.php
│   │   ├── Tenda.php
│   │   ├── Transaksi.php
│   │   └── User.php
│   │
│   └── proses/
│       ├── KesepakatanPengambilan.php
│       ├── PembatasLogin.php
│       ├── PenyimpananFoto.php
│       ├── sesi_pelanggan.php
│       └── SewaService.php
│
├── .env.example
├── .gitignore
├── .htaccess
├── bootstrap.php
├── composer.json
├── composer.lock
└── README.md
```

### Keterangan Direktori

| Direktori/File | Fungsi |
|---|---|
| `config/` | Konfigurasi koneksi database |
| `database/` | Struktur database dan data dummy |
| `public/` | Halaman yang diakses melalui browser |
| `public/assets/css/` | Pengaturan tampilan website |
| `public/assets/js/` | Interaksi pengguna melalui JavaScript |
| `public/assets/img/` | Gambar dan aset aplikasi |
| `public/uploads/` | Penyimpanan foto perlengkapan |
| `public/partials/` | Komponen tampilan yang digunakan bersama |
| `src/Models/` | Class dan objek aplikasi |
| `src/data/` | Repository pengelolaan data |
| `src/proses/` | Proses bisnis aplikasi |
| `src/algoritma/` | Algoritma dan perhitungan |
| `bootstrap.php` | Inisialisasi aplikasi, session, dan autoload |
| `.env.example` | Contoh konfigurasi aplikasi |
| `.gitignore` | Pengaturan file yang dikecualikan dari Git |
| `.htaccess` | Pengaturan akses pada Apache |
| `composer.json` | Daftar dependensi PHP |
| `composer.lock` | Informasi versi dependensi yang digunakan |

Folder `vendor` akan dibuat secara otomatis setelah menjalankan
perintah `composer install`.

---

## Struktur Database

CampGear menggunakan database relasional dengan 11 tabel, termasuk tabel pembatasan percobaan login.

| No. | Nama Tabel | Fungsi |
|---:|---|---|
| 1 | `admin` | Menyimpan data administrator |
| 2 | `pelanggan` | Menyimpan data akun pelanggan |
| 3 | `kategori` | Menyimpan kategori perlengkapan |
| 4 | `alat` | Menyimpan data perlengkapan camping |
| 5 | `transaksi` | Menyimpan transaksi penyewaan |
| 6 | `detail_transaksi` | Menyimpan rincian alat yang disewa |
| 7 | `pembayaran` | Menyimpan informasi pembayaran |
| 8 | `favorit_alat` | Menyimpan alat favorit pelanggan |
| 9 | `reset_password` | Menyimpan hash token pemulihan kata sandi |
| 10 | `verifikasi_sewa` | Menyimpan foto verifikasi penyewaan |
| 11 | `batas_login` | Mencatat jumlah percobaan masuk yang gagal dan batas waktu pembatasan |

### Relasi Database

```mermaid
erDiagram
    ADMIN o|--o{ TRANSAKSI : memproses
    PELANGGAN ||--o{ TRANSAKSI : melakukan
    KATEGORI ||--o{ ALAT : mengelompokkan
    TRANSAKSI ||--o{ DETAIL_TRANSAKSI : memiliki
    ALAT ||--o{ DETAIL_TRANSAKSI : disewa
    TRANSAKSI ||--o{ PEMBAYARAN : menerima
    PELANGGAN ||--o{ FAVORIT_ALAT : menyimpan
    ALAT ||--o{ FAVORIT_ALAT : dipilih
    PELANGGAN ||--o| RESET_PASSWORD : meminta
    TRANSAKSI ||--o| VERIFIKASI_SEWA : memiliki
    BATAS_LOGIN {
        char kunci PK
        smallint gagal
        bigint sampai
    }
```

Tabel `batas_login` berdiri sendiri tanpa foreign key. Sistem menyimpan hash pengenal akun dan alamat IP secara terpisah untuk setiap peran.

### File Database

File instalasi database tersedia pada:

**[database/campgear_uji.sql](database/campgear_uji.sql)**

Gunakan file tersebut untuk instalasi awal aplikasi di lingkungan
lokal maupun hosting.

### Data Awal

| Data | Jumlah |
|---|---:|
| Tabel database | 11 |
| Akun Admin | 1 |
| Akun Pelanggan | 1 |
| Kategori | 5 |
| Jenis perlengkapan | 11 |
| Total unit perlengkapan | 98 |
| Transaksi contoh | 2 |
| Detail transaksi | 3 |
| Pembayaran contoh | 1 |
| Data favorit | 1 |

Database pengumpulan hanya berisi struktur database dan data dummy.

Foto identitas asli, foto selfie pelanggan, kredensial layanan
eksternal, dan token pemulihan kata sandi aktif tidak disertakan
dalam file instalasi database.

---

## Alur Penyewaan

```mermaid
flowchart TD
    A[Melihat katalog] --> B[Memilih perlengkapan]
    B --> C[Login atau registrasi]
    C --> D[Menentukan tanggal dan jumlah]
    D --> E{Stok tersedia?}

    E -->|Tidak| D
    E -->|Ya| F[Perhitungan biaya]

    F --> G[Verifikasi identitas]
    G --> H[Persetujuan penyewaan]
    H --> I[Pembuatan pesanan]
    I --> J[Pembayaran QRIS]
    J --> K[Pemeriksaan admin]

    K --> L{Pesanan disetujui?}

    L -->|Tidak| M[Periksa atau batalkan pesanan]
    L -->|Ya| N[Konfirmasi pesanan]

    N --> O{Alat diambil?}

    O -->|Ya| P[Penyewaan berjalan]
    O -->|Tidak| Q[Evaluasi setelah periode sewa]

    Q --> R[Admin menandai tidak diambil]

    P --> S[Pengembalian alat]
    S --> T[Perhitungan denda]
    T --> U[Transaksi selesai]
```

### Status Transaksi

| Status | Keterangan |
|---|---|
| `menunggu` | Pesanan menunggu pemeriksaan admin |
| `dikonfirmasi` | Pesanan telah disetujui dan menunggu pengambilan |
| `berjalan` | Perlengkapan sudah diambil pelanggan |
| `selesai` | Perlengkapan telah dikembalikan |
| `dibatalkan` | Transaksi telah dibatalkan |

### Status Pembayaran

| Status | Keterangan |
|---|---|
| `menunggu` | Pembayaran menunggu pemeriksaan |
| `lunas` | Pembayaran telah dikonfirmasi |
| `ditolak` | Pembayaran ditolak |

---

## Aturan Penyewaan

### 1. Durasi Penyewaan

Tanggal mulai dan tanggal selesai sama-sama dihitung sebagai
bagian dari durasi penyewaan.

```text
Durasi = Selisih tanggal + 1 hari
```

Contoh penyewaan tanggal 1 sampai 3 Desember memiliki durasi
tiga hari.

### 2. Perhitungan Biaya

Biaya dasar penyewaan dihitung menggunakan rumus berikut.

```text
Biaya dasar = Harga per hari × Durasi × Jumlah unit
```

Diskon dan biaya tambahan diterapkan berdasarkan jenis alat.

### 3. Diskon Tenda

Penyewaan tenda selama minimal tiga hari mendapatkan
diskon sebesar 10%.

```text
Harga per hari = Rp40.000
Durasi         = 3 hari
Biaya dasar    = Rp120.000
Diskon 10%     = Rp12.000
Total biaya    = Rp108.000
```

### 4. Biaya Kebersihan

Penyewaan peralatan masak dikenakan biaya kebersihan
sebesar Rp5.000 per unit untuk setiap transaksi penyewaan.

```text
Harga per hari   = Rp15.000
Durasi           = 3 hari
Biaya dasar      = Rp45.000
Biaya kebersihan = Rp5.000
Total biaya      = Rp50.000
```

### 5. Denda Keterlambatan

Denda keterlambatan sebesar 50% dari total tarif dasar
per hari untuk setiap hari keterlambatan.

```text
Denda = Hari keterlambatan × 50% × Total tarif harian
```

Contoh keterlambatan pengembalian selama satu hari dengan
total tarif dasar Rp55.000 per hari.

```text
Denda = 1 × 50% × Rp55.000
Denda = Rp27.500
```

### 6. Verifikasi Identitas

Pelanggan melakukan verifikasi identitas dengan mengambil
foto identitas dan selfie melalui kamera.

Admin melakukan pemeriksaan secara manual terhadap kelengkapan
identitas dan kecocokan wajah.

Foto verifikasi disimpan selama proses penyewaan dan dihapus
ketika pengembalian dicatat atau pesanan dibatalkan.

### 7. Pembayaran

CampGear menggunakan QRIS statis dengan pemeriksaan pembayaran
secara manual oleh admin.

Pelanggan dapat mengirimkan bukti pembayaran melalui WhatsApp.

Admin memeriksa penerimaan dana sebelum mengonfirmasi pesanan.

### 8. Perubahan dan Pembatalan Pesanan

Pelanggan dapat mengubah atau membatalkan pesanan selama
status transaksi masih menunggu dan belum terdapat catatan
pembayaran berstatus menunggu atau lunas.

Pelanggan yang sudah melakukan pembayaran perlu menghubungi
admin untuk penyelesaian lebih lanjut.

### 9. Pesanan Tidak Diambil

Pesanan yang melewati tanggal selesai penyewaan dan belum
diambil dapat ditutup oleh admin setelah dilakukan pemeriksaan.

Transaksi kemudian menggunakan status `dibatalkan`.

Riwayat pembayaran tetap tersimpan. Pengembalian dana dilakukan
secara manual apabila diperlukan.

---

## Instalasi

### 1. Persyaratan Sistem

Lingkungan pengembangan yang direkomendasikan:

- PHP 8.4.
- MySQL 8 atau MariaDB yang kompatibel.
- Apache dengan modul `mod_rewrite`.
- Composer.
- Laragon.
- phpMyAdmin.
- Browser yang mendukung JavaScript dan akses kamera.

Ekstensi PHP yang perlu tersedia:

- PDO.
- PDO MySQL.
- GD.
- OpenSSL.

### 2. Mengunduh Project

Unduh source code melalui repository GitHub dengan memilih
menu **Code → Download ZIP**.

Ekstrak project dan ubah nama folder menjadi `campgear`.

Letakkan folder tersebut pada direktori `www` di dalam
instalasi Laragon.

Contoh lokasi project:

```text
E:\laragon\www\campgear
```

Pastikan file `bootstrap.php` berada langsung di dalam
folder utama `campgear`.

### 3. Menjalankan Laragon

1. Buka Laragon.
2. Klik **Start All**.
3. Pastikan Apache dan MySQL berjalan.
4. Buka terminal Laragon.

Masuk ke direktori project.

```cmd
cd /d E:\laragon\www\campgear
```

Sesuaikan lokasi direktori dengan instalasi Laragon
pada komputer masing-masing.

### 4. Instalasi Dependensi

Jalankan perintah berikut melalui terminal.

```bash
composer install
```

Composer akan menginstal dependensi berdasarkan file
`composer.json` dan `composer.lock`.

Pastikan folder `vendor` dan file `vendor/autoload.php`
berhasil dibuat.

Dependensi PHPMailer digunakan untuk mendukung pengiriman
email pemulihan kata sandi melalui SMTP.

### 5. Membuat Database

Buka phpMyAdmin melalui browser.

```text
http://localhost/phpmyadmin/
```

Pilih menu **SQL**, kemudian jalankan perintah berikut.

```sql
CREATE DATABASE campgear_uji
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Gunakan database kosong untuk instalasi awal.

### 6. Import Database

1. Pilih database `campgear_uji`.
2. Buka menu **Import**.
3. Klik **Choose File**.
4. Pilih file `database/campgear_uji.sql`.
5. Klik **Import**.
6. Pastikan seluruh 11 tabel berhasil dibuat.

Apabila aplikasi sudah berjalan menggunakan database
yang sama, proses pembuatan dan import database dapat dilewati.

### 7. Konfigurasi Environment

Salin file `.env.example` menjadi `.env` pada direktori utama
project.

Untuk instalasi baru, jalankan perintah berikut melalui
terminal CMD atau Laragon.

```cmd
if not exist .env copy .env.example .env
```

Sesuaikan konfigurasi aplikasi pada file `.env`.

```dotenv
APP_NAME=CampGear
APP_ENV=local
APP_DEBUG=false
APP_URL=http://localhost/campgear/public
APP_TIMEZONE=Asia/Jakarta

DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=campgear_uji
DB_USERNAME=""
DB_PASSWORD=""
DB_CHARSET=utf8mb4
```

Isi `DB_USERNAME` dan `DB_PASSWORD` sesuai konfigurasi
MySQL pada komputer masing-masing.

Pertahankan bagian konfigurasi email yang tersedia
pada file `.env.example` dan sesuaikan nilainya pada `.env`.

Jangan mengunggah file `.env` ke repository publik.

### 8. Konfigurasi Email

CampGear menggunakan PHPMailer dan SMTP untuk mengirimkan
tautan pemulihan kata sandi kepada pelanggan.

Konfigurasi yang diperlukan meliputi:

- SMTP host.
- SMTP port.
- Alamat email pengirim.
- Username SMTP.
- Password aplikasi SMTP.
- Metode enkripsi.
- Nama pengirim.

Apabila menggunakan Gmail SMTP, konfigurasi yang dapat
digunakan adalah sebagai berikut.

| Konfigurasi | Nilai |
|---|---|
| SMTP Host | `smtp.gmail.com` |
| SMTP Port | `587` |
| Enkripsi | STARTTLS |
| Autentikasi | Aktif |
| Password | Google App Password |

Simpan seluruh kredensial SMTP pada file `.env`.

Gunakan akun pengujian dengan alamat email yang dapat
menerima pesan untuk menguji fitur lupa kata sandi.

### 9. Menjalankan Aplikasi

Buka browser dan akses halaman berikut.

#### Halaman Utama

```text
http://localhost/campgear/public/
```

#### Login Pelanggan

```text
http://localhost/campgear/public/pelanggan-login.php
```

#### Login Admin

```text
http://localhost/campgear/public/admin-login.php
```

#### Lupa Kata Sandi

```text
http://localhost/campgear/public/lupa-password.php
```

---

## Akses Aplikasi

CampGear memiliki dua peran pengguna dengan hak akses berbeda.

| Hak Akses | Admin | Pelanggan |
|---|:---:|:---:|
| Melihat katalog | ✅ | ✅ |
| Mengelola data barang | ✅ | ❌ |
| Mengubah harga barang | ✅ | ❌ |
| Mengubah stok barang | ✅ | ❌ |
| Mengelola foto barang | ✅ | ❌ |
| Mengelola seluruh pesanan | ✅ | ❌ |
| Memeriksa identitas penyewa | ✅ | ❌ |
| Mengonfirmasi pembayaran | ✅ | ❌ |
| Mencatat pengambilan alat | ✅ | ❌ |
| Mencatat pengembalian alat | ✅ | ❌ |
| Melakukan penyewaan | ❌ | ✅ |
| Menyimpan favorit | ❌ | ✅ |
| Mengelola profil pelanggan | ❌ | ✅ |
| Melihat riwayat pribadi | ❌ | ✅ |
| Mengelola pesanan pribadi | ❌ | ✅ |
| Mengatur ulang kata sandi pelanggan | ❌ | ✅ |

### Akun Pengujian

Akun dummy untuk setiap peran telah disediakan dalam
database pengujian.

| No. | Role | Halaman Login |
|---:|---|---|
| 1 | Admin | `admin-login.php` |
| 2 | Pelanggan | `pelanggan-login.php` |

Informasi email dan kata sandi akun dummy disampaikan
secara terpisah melalui sistem pengumpulan Final Project.

Akun pengujian digunakan untuk mengakses fitur aplikasi
sesuai dengan hak akses masing-masing.

Pengujian fitur pemulihan kata sandi dapat dilakukan
menggunakan akun tambahan dengan alamat email aktif.

### Ketentuan Demonstrasi

- Gunakan data fiktif selama demonstrasi akademik.
- Gunakan dokumen identitas contoh untuk pengujian verifikasi.
- Hindari penggunaan dokumen identitas pribadi asli.
- Pengujian pembayaran dilakukan tanpa melakukan transfer dana sebenarnya.
- Pertahankan kredensial akun dummy selama proses penilaian berlangsung.

---

## Keamanan

CampGear menerapkan beberapa mekanisme keamanan dalam
pengembangan aplikasi.

| Mekanisme | Implementasi |
|---|---|
| Password Hashing | `password_hash()` |
| Verifikasi Password | `password_verify()` |
| Prepared Statement | PDO |
| Perlindungan CSRF | Token formulir |
| Pembatasan percobaan login | `PembatasLogin` menerapkan jeda 60 detik setelah 5 kegagalan per akun atau 30 kegagalan per alamat IP untuk peran yang sama. |
| Pengamanan Output HTML | `htmlspecialchars()` |
| Manajemen Session | PHP Session |
| Regenerasi Session | `session_regenerate_id()` |
| Validasi Input | Pemeriksaan data pada sisi server |
| Validasi Upload | Pemeriksaan tipe dan ukuran gambar |
| Token Reset Password | Token acak dengan hash SHA-256 |
| Masa Berlaku Token | 15 menit |
| Konfigurasi Database | File `.env` |
| Pengiriman Email | PHPMailer dan SMTP |
| Penanganan Error | Exception handling dan error log |
| Pembatasan Akses File | Konfigurasi `.htaccess` pada Apache |
| Konsistensi Transaksi | Database transaction dan rollback |
| Penguncian Data | `SELECT FOR UPDATE` pada proses terkait |

### Perlindungan Data Pengguna

- Kata sandi disimpan dalam bentuk hash.
- Kredensial database dikelola melalui konfigurasi `.env`.
- Kredensial SMTP dikelola melalui konfigurasi `.env`.
- Informasi akun pribadi diakses berdasarkan sesi pelanggan.
- Foto verifikasi disimpan dalam database.
- Pemeriksaan foto identitas dilakukan melalui halaman admin.
- Foto verifikasi dihapus setelah pengembalian atau pembatalan.
- Token pemulihan kata sandi memiliki batas waktu penggunaan.
- Token pemulihan kata sandi hanya dapat digunakan satu kali.
- Kesalahan internal dicatat melalui log server.

### File yang Dikecualikan dari Repository

File dan data berikut harus disimpan di luar repository publik.

- File `.env` berisi konfigurasi asli.
- Kredensial database server.
- Kredensial SMTP.
- Google App Password.
- API key dan access token.
- Kredensial hosting.
- File cadangan database yang berisi data pribadi.
- Foto identitas dan selfie pelanggan.
- File log dan file sementara.
- File arsip pengembangan.
- File pengujian internal.

File `.env.example` disediakan sebagai contoh konfigurasi
aplikasi tanpa kredensial asli.

---

## Konfigurasi Hosting

### 1. Konfigurasi Production

Pada server hosting, sesuaikan file `.env` menggunakan
konfigurasi production.

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-aplikasi.example
APP_TIMEZONE=Asia/Jakarta
```

Ganti alamat contoh dengan alamat website yang sebenarnya.

Pastikan `APP_URL` sesuai dengan alamat utama aplikasi
agar tautan pemulihan kata sandi mengarah ke website hosting.

### 2. Konfigurasi Database

Buat database baru melalui panel hosting.

Import file berikut ke database yang telah disiapkan.

```text
database/campgear_uji.sql
```

Sesuaikan konfigurasi database pada file `.env` di server.

```dotenv
DB_HOST=""
DB_PORT=3306
DB_NAME=""
DB_USERNAME=""
DB_PASSWORD=""
DB_CHARSET=utf8mb4
```

Isi setiap nilai sesuai informasi yang diberikan oleh
penyedia hosting.

### 3. Instalasi Dependensi

Apabila hosting menyediakan akses terminal dan Composer,
jalankan perintah berikut dari direktori utama project.

```bash
composer install --no-dev --optimize-autoloader
```

Apabila hosting tidak menyediakan Composer, instal dependensi
pada komputer lokal menggunakan versi PHP yang kompatibel,
kemudian unggah folder `vendor` ke direktori utama aplikasi
pada hosting.

### 4. Konfigurasi Web Server

- Arahkan document root website ke direktori `public` apabila didukung hosting.
- Simpan file konfigurasi dan source code internal di luar direktori publik.
- Sesuaikan aturan `.htaccess` dengan struktur direktori hosting.
- Sesuaikan pengalihan lokal `/campgear/public/` sebelum digunakan di hosting.
- Aktifkan HTTPS agar fitur kamera dapat digunakan.
- Pastikan ekstensi PDO MySQL, GD, dan OpenSSL tersedia.
- Pastikan direktori `public/uploads/` dapat ditulis oleh aplikasi.
- Batasi akses langsung terhadap file internal.
- Nonaktifkan tampilan kesalahan PHP kepada pengunjung.
- Pastikan versi source code pada hosting sesuai dengan repository GitHub.

### 5. Konfigurasi Email

Sesuaikan konfigurasi SMTP pada file `.env` di server hosting.

Pastikan penyedia hosting mendukung koneksi SMTP yang digunakan.

Lakukan pengujian pengiriman email pemulihan kata sandi
menggunakan akun pengujian dengan alamat email aktif.

Pastikan tautan pemulihan mengarah ke alamat website hosting
dan dapat digunakan sebelum masa berlaku token berakhir.

---

## Informasi Project

| Keterangan | Informasi |
|---|---|
| Nama Aplikasi | CampGear |
| Jenis Aplikasi | Sistem Informasi Penyewaan Peralatan Camping |
| Platform | Website |
| Mata Kuliah | Pemrograman Berorientasi Objek |
| Jenis Tugas | Final Project |
| Bahasa Pemrograman Utama | PHP |
| Metode Pemrograman | Object-Oriented Programming |
| Database | MySQL / MariaDB |
| Framework PHP | Tanpa Framework |
| Library Email | PHPMailer |
| Dependency Manager | Composer |
| Jumlah Role | 2 |
| Jumlah Tabel Database | 11 |
| Jumlah Kategori Awal | 5 |
| Jumlah Perlengkapan Awal | 11 |

---

<div align="center">

## CampGear

**Sewa Perlengkapan Camping untuk Perjalanan Berikutnya**

Final Project Pemrograman Berorientasi Objek

© 2026 CampGear

</div>