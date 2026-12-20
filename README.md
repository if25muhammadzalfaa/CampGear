<div align="center">

<img src="public/assets/img/kemah.png" alt="CampGear" width="280">

# CampGear

### Sistem Informasi Penyewaan Perlengkapan Camping Berbasis Web

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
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
- [Instalasi di Laragon](#instalasi-di-laragon)
- [Konfigurasi Email](#konfigurasi-email)
- [Akses Aplikasi](#akses-aplikasi)
- [Keamanan](#keamanan)
- [Konfigurasi Hosting](#konfigurasi-hosting)
- [Pengujian](#pengujian)
- [Informasi Project](#informasi-project)

---

## Tentang Aplikasi

**CampGear** merupakan aplikasi penyewaan perlengkapan camping
berbasis web yang membantu pelanggan mencari, memilih, dan
menyewa perlengkapan kegiatan luar ruangan.

Aplikasi menyediakan informasi ketersediaan alat berdasarkan
tanggal penyewaan, perhitungan biaya otomatis, verifikasi
identitas, pembayaran QRIS, serta pemantauan status pesanan.

CampGear dikembangkan menggunakan PHP Native dengan menerapkan
konsep Pemrograman Berorientasi Objek (PBO) tanpa menggunakan
framework PHP.

Aplikasi memiliki dua role pengguna utama.

| Role | Keterangan |
|---|---|
| Admin | Mengelola inventaris, stok, pembayaran, verifikasi identitas, dan transaksi penyewaan |
| Pelanggan | Mencari perlengkapan, melakukan penyewaan, dan mengelola pesanan pribadi |

---

## Tujuan Aplikasi

- Mempermudah proses penyewaan perlengkapan camping.
- Menyediakan informasi ketersediaan alat berdasarkan tanggal sewa.
- Membantu pelanggan mengetahui estimasi biaya penyewaan.
- Mempermudah admin dalam mengelola inventaris.
- Mengurangi kesalahan perhitungan biaya penyewaan.
- Mengelola transaksi dan riwayat penyewaan secara terstruktur.
- Mendukung proses verifikasi identitas pelanggan.
- Menyediakan pemulihan kata sandi melalui email.
- Menerapkan konsep Pemrograman Berorientasi Objek.

---

## Fitur Aplikasi

### Pelanggan

| No. | Fitur | Keterangan |
|---:|---|---|
| 1 | Registrasi | Membuat akun pelanggan |
| 2 | Login | Masuk menggunakan email dan kata sandi |
| 3 | Lupa Kata Sandi | Mengirim tautan pemulihan melalui email |
| 4 | Reset Kata Sandi | Membuat kata sandi baru melalui tautan pemulihan |
| 5 | Katalog | Menampilkan perlengkapan camping |
| 6 | Pencarian | Mencari alat berdasarkan kata kunci |
| 7 | Filter Kategori | Menampilkan alat berdasarkan kategori |
| 8 | Filter Harga | Menentukan batas minimum dan maksimum harga |
| 9 | Pengurutan | Mengurutkan alat berdasarkan nama, harga, dan popularitas |
| 10 | Detail Alat | Melihat foto, deskripsi, harga, dan stok |
| 11 | Favorit | Menyimpan dan menghapus alat favorit |
| 12 | Penyewaan | Memilih alat, jumlah unit, dan tanggal sewa |
| 13 | Perhitungan Biaya | Menghitung estimasi biaya secara otomatis |
| 14 | Verifikasi Identitas | Mengambil foto identitas dan selfie melalui kamera |
| 15 | Kesepakatan Pengambilan | Menyetujui ketentuan penyewaan |
| 16 | Pembayaran QRIS | Melihat informasi pembayaran dan kode QRIS |
| 17 | Konfirmasi Pembayaran | Menghubungi admin melalui WhatsApp |
| 18 | Riwayat Pesanan | Melihat transaksi dan status penyewaan |
| 19 | Edit Pesanan | Mengubah pesanan sesuai ketentuan |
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
| 8 | Kategori Barang | Menambahkan kategori saat membuat barang |
| 9 | Nonaktifkan Barang | Menyembunyikan barang dari katalog |
| 10 | Aktifkan Barang | Menampilkan kembali barang di katalog |
| 11 | Pencarian dan Filter | Mencari barang berdasarkan nama dan kategori |
| 12 | Lihat Katalog | Membuka tampilan katalog pelanggan |
| 13 | Pesanan Masuk | Melihat daftar transaksi pelanggan |
| 14 | Detail Pesanan | Memeriksa rincian alat dan biaya |
| 15 | Verifikasi Identitas | Memeriksa foto identitas dan selfie secara manual |
| 16 | Verifikasi Pembayaran | Memeriksa penerimaan pembayaran secara manual |
| 17 | Konfirmasi Pesanan | Menyetujui permintaan penyewaan |
| 18 | Pengambilan Alat | Mencatat alat yang telah diambil |
| 19 | Pengembalian Alat | Mencatat pengembalian perlengkapan |
| 20 | Perhitungan Denda | Menghitung denda keterlambatan |
| 21 | Pembatalan Pesanan | Membatalkan pesanan sesuai ketentuan |
| 22 | Pesanan Tidak Diambil | Menutup pesanan yang melewati periode pengambilan |
| 23 | Logout | Keluar dari panel administrasi |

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
| Apache | Web server |
| Laragon | Lingkungan pengembangan lokal |
| phpMyAdmin | Pengelolaan database |
| Composer | Pengelolaan dependensi PHP |
| PHPMailer | Pengiriman email pemulihan kata sandi |
| SMTP Gmail | Layanan pengiriman email |
| Visual Studio Code | Editor source code |
| Git | Pengelolaan versi source code |
| GitHub | Penyimpanan repository project |

### Dependensi

CampGear menggunakan PHPMailer sebagai library pengiriman email.

| Library | Versi yang digunakan | Fungsi |
|---|---|---|
| PHPMailer | 7.5.0 | Mengirim email melalui SMTP |

Dependensi dikelola menggunakan Composer melalui file
`composer.json` dan `composer.lock`.

CampGear tetap menggunakan PHP Native dengan implementasi PBO
tanpa framework PHP.

---

## Implementasi PBO

CampGear menerapkan konsep Object-Oriented Programming (OOP)
untuk mengelola struktur data dan logika bisnis penyewaan.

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
| `Transaksi` | Mengelola data transaksi penyewaan |
| `DetailTransaksi` | Mengelola rincian barang dalam transaksi |

### 2. Encapsulation

Encapsulation diterapkan dengan membatasi akses langsung
terhadap atribut objek menggunakan access modifier `private`
dan `protected`.

Atribut objek diakses melalui method yang telah disediakan.

Beberapa method yang digunakan meliputi:

- `getNama()`
- `getEmail()`
- `getNoHp()`
- `getHargaPerHari()`
- `getStokTotal()`
- `setNama()`
- `setNoHp()`
- `setHargaPerHari()`
- `setStokTotal()`

Contoh implementasi dapat dilihat pada file berikut.

- [User.php](src/Models/User.php)
- [Pelanggan.php](src/Models/Pelanggan.php)
- [Alat.php](src/Models/Alat.php)
- [Transaksi.php](src/Models/Transaksi.php)

### 3. Inheritance

Inheritance digunakan untuk mewariskan atribut dan method dari
class induk kepada class turunannya.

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

Perhitungan biaya tenda menggunakan diskon 10%.

```text
Biaya dasar = Rp40.000 × 3 × 1
            = Rp120.000

Diskon      = Rp120.000 × 10%
            = Rp12.000

Subtotal    = Rp108.000
```

Perhitungan biaya kompor menggunakan biaya kebersihan.

```text
Biaya dasar       = Rp15.000 × 3 × 1
                  = Rp45.000

Biaya kebersihan  = Rp5.000

Subtotal          = Rp50.000
```

### 5. Abstraction

Abstraction diterapkan melalui abstract class yang menentukan
struktur dasar dan tanggung jawab class turunannya.

Abstract class yang digunakan meliputi:

- `User`
- `Alat`

Class `Alat` menyediakan abstract method `hitungBiaya()`.

Class `User` menyediakan abstract method `getHakAkses()`.

Setiap class turunan memberikan implementasi sesuai dengan
tanggung jawabnya.

### 6. Constructor

Constructor digunakan untuk menginisialisasi atribut ketika
objek pertama kali dibuat.

Penerapannya terdapat pada objek pelanggan, perlengkapan,
transaksi, repository, dan service.

### 7. Method Overriding

Method overriding diterapkan ketika class turunan memberikan
implementasi khusus terhadap method yang diwarisi.

Contohnya terdapat pada method berikut.

- `Tenda::hitungBiaya()`
- `AlatUmum::hitungBiaya()`
- `PeralatanMasak::hitungBiaya()`
- `Admin::getHakAkses()`
- `Pelanggan::getHakAkses()`

### 8. Exception Handling

Exception handling digunakan untuk menangani kesalahan
selama proses aplikasi berlangsung.

Penerapannya meliputi:

- Validasi data pelanggan.
- Validasi harga dan stok.
- Validasi tanggal penyewaan.
- Validasi ketersediaan barang.
- Validasi foto verifikasi.
- Penanganan kesalahan database.
- Rollback apabila transaksi gagal.
- Penanganan kesalahan unggahan gambar.
- Penanganan kesalahan pengiriman email.

### 9. Repository dan Service

| Komponen | Tanggung Jawab |
|---|---|
| Model | Merepresentasikan objek dan aturan bisnis |
| Repository | Mengelola akses data ke database |
| Service | Mengelola proses bisnis penyewaan |
| Algoritma | Menangani perhitungan dan pengolahan data |
| Public | Menyediakan halaman dan interaksi pengguna |
| Config | Mengelola konfigurasi koneksi database |

#### Implementasi Repository

| Class | Fungsi |
|---|---|
| `AlatRepository` | Mengelola perlengkapan dan ketersediaan stok |
| `PelangganRepository` | Mengelola akun pelanggan |
| `TransaksiRepository` | Mengelola data transaksi penyewaan |
| `FavoritRepository` | Mengelola favorit pelanggan |
| `ResetPasswordRepository` | Mengelola token pemulihan kata sandi |

#### Implementasi Service

Class `SewaService` bertanggung jawab terhadap proses pembuatan
pesanan, validasi ketersediaan alat, perhitungan biaya,
penyimpanan transaksi, dan penyimpanan foto verifikasi.

---

## Implementasi Algoritma

| Algoritma | Implementasi | Kompleksitas Waktu |
|---|---|---|
| Linear Search | Pencarian nama perlengkapan | O(n) dengan panjang teks terbatas |
| Merge Sort | Pengurutan perlengkapan | O(n log n) |
| Perhitungan Durasi | Menghitung jumlah hari penyewaan | O(1) |
| Perhitungan Denda | Menghitung biaya keterlambatan | O(1) |

### Ketersediaan Stok

Ketersediaan alat dihitung berdasarkan jumlah maksimum unit
yang digunakan secara bersamaan selama periode penyewaan.

Sistem memperhitungkan pesanan dengan status berikut.

- `menunggu`
- `dikonfirmasi`
- `berjalan`

Barang yang terlambat dikembalikan tetap diperhitungkan sebagai
barang yang digunakan sampai admin mencatat pengembalian.

Admin tidak dapat mengurangi stok hingga berada di bawah
jumlah unit yang dibutuhkan pesanan aktif.

### Lokasi Implementasi

- [AlgoritmaAlat.php](src/algoritma/AlgoritmaAlat.php)
- [KalkulatorSewa.php](src/algoritma/KalkulatorSewa.php)
- [AlatRepository.php](src/data/AlatRepository.php)

---

## Struktur Project

| Direktori atau File | Fungsi |
|---|---|
| `config/` | Konfigurasi koneksi database |
| `database/` | Struktur database dan data dummy |
| `public/` | Halaman yang diakses pengguna |
| `public/assets/css/` | Stylesheet aplikasi |
| `public/assets/js/` | JavaScript aplikasi |
| `public/assets/img/` | Gambar dan aset aplikasi |
| `public/uploads/` | Penyimpanan foto perlengkapan |
| `public/partials/` | Komponen tampilan yang digunakan bersama |
| `src/Models/` | Class dan objek aplikasi |
| `src/data/` | Repository pengelolaan data |
| `src/proses/` | Logika bisnis aplikasi |
| `src/algoritma/` | Algoritma dan perhitungan |
| `vendor/` | Dependensi yang dihasilkan Composer |
| `bootstrap.php` | Inisialisasi aplikasi, session, dan autoload |
| `composer.json` | Daftar dependensi PHP |
| `composer.lock` | Versi dependensi yang digunakan |
| `.env` | Konfigurasi privat aplikasi |
| `.env.example` | Contoh konfigurasi aplikasi |
| `.gitignore` | Pengaturan file yang dikecualikan dari Git |
| `.htaccess` | Pengaturan akses Apache |
| `README.md` | Dokumentasi aplikasi |

### Halaman Utama Aplikasi

| File | Fungsi |
|---|---|
| `index.php` | Katalog perlengkapan |
| `pelanggan-login.php` | Login dan registrasi pelanggan |
| `pelanggan-keluar.php` | Logout pelanggan |
| `lupa-password.php` | Permintaan pemulihan kata sandi |
| `reset-password.php` | Pembuatan kata sandi baru |
| `profil-saya.php` | Profil pelanggan |
| `sewa.php` | Formulir penyewaan |
| `proses_sewa.php` | Pemrosesan pesanan |
| `sukses.php` | Informasi keberhasilan pemesanan |
| `pembayaran.php` | Informasi pembayaran QRIS |
| `pesanan-saya.php` | Riwayat pesanan pelanggan |
| `kelola-pesanan.php` | Perubahan dan pembatalan pesanan |
| `admin-login.php` | Login administrator |
| `admin-alat.php` | Pengelolaan inventaris |
| `admin-pesanan.php` | Pengelolaan transaksi |
| `admin-keluar.php` | Logout administrator |
| `cara-sewa.php` | Panduan penyewaan |
| `syarat.php` | Ketentuan penyewaan |
| `faq.php` | Pertanyaan umum |

---

## Struktur Database

CampGear menggunakan database relasional dengan 10 tabel utama.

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
```

### File Database

File database instalasi tersedia pada:

[database/campgear_uji.sql](database/campgear_uji.sql)

### Data Awal Database

| Keterangan | Jumlah |
|---|---:|
| Tabel | 10 |
| Foreign Key | 10 |
| Kategori | 5 |
| Jenis perlengkapan | 11 |
| Total unit perlengkapan | 98 |
| Akun Admin | 1 |
| Akun Pelanggan | 1 |
| Contoh transaksi | 2 |
| Contoh pembayaran | 1 |
| Contoh favorit | 1 |
| Foto verifikasi | 0 |
| Token reset password | 0 |

Database instalasi hanya berisi struktur database dan data
dummy untuk keperluan pengujian.

### Pengelolaan Data

Perubahan barang, harga, stok, pelanggan, dan transaksi
disimpan secara otomatis ke database aktif setelah proses
penyimpanan berhasil.

File `campgear_uji.sql` digunakan untuk instalasi awal.

Perubahan data melalui aplikasi tidak mengubah isi file SQL
tersebut secara otomatis.

Jangan mengganti file SQL pengumpulan dengan hasil ekspor
database yang telah berisi data pribadi pengguna.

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
| `dikonfirmasi` | Pesanan disetujui dan menunggu pengambilan |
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

Tanggal mulai dan tanggal selesai sama-sama diperhitungkan.

```text
Durasi = Selisih tanggal + 1 hari
```

Penyewaan tanggal 1 sampai 3 Desember memiliki durasi tiga hari.

### 2. Biaya Penyewaan

```text
Biaya dasar = Harga per hari × Durasi × Jumlah unit
```

Diskon dan biaya tambahan diterapkan berdasarkan jenis alat.

### 3. Diskon Tenda

Penyewaan tenda selama minimal tiga hari mendapatkan
diskon sebesar 10%.

### 4. Biaya Kebersihan

Penyewaan peralatan masak dikenakan biaya kebersihan sebesar
Rp5.000 per unit dalam satu transaksi penyewaan.

### 5. Denda Keterlambatan

Denda keterlambatan sebesar 50% dari total tarif dasar harian
untuk setiap hari keterlambatan.

```text
Denda = Hari keterlambatan × 50% × Total tarif harian
```

Contoh keterlambatan satu hari dengan total tarif dasar
Rp55.000 per hari.

```text
Denda = 1 × 50% × Rp55.000

Denda = Rp27.500
```

### 6. Verifikasi Identitas

Pelanggan melakukan verifikasi identitas dengan mengambil foto
identitas dan selfie melalui kamera.

Admin memeriksa kelengkapan identitas dan kecocokan wajah
secara manual.

Foto verifikasi disimpan dalam database selama proses penyewaan.

Foto dihapus ketika admin mencatat pengembalian alat atau
ketika pesanan dibatalkan.

Selama demonstrasi akademik, gunakan dokumen identitas fiktif
dan gambar simulasi untuk melindungi data pribadi.

### 7. Pembayaran

CampGear menggunakan QRIS statis dengan pemeriksaan pembayaran
secara manual oleh admin.

Pelanggan dapat menghubungi admin melalui WhatsApp untuk
menyampaikan bukti pembayaran.

Admin memeriksa penerimaan dana sebelum mengonfirmasi pesanan.

Untuk demonstrasi akademik, gunakan simulasi pembayaran
tanpa melakukan transfer dana sebenarnya.

### 8. Perubahan dan Pembatalan Pesanan

Pelanggan dapat mengubah atau membatalkan pesanan selama
status transaksi masih menunggu dan belum terdapat catatan
pembayaran berstatus menunggu atau lunas.

Pelanggan yang telah melakukan pembayaran perlu menghubungi
admin untuk penyelesaian lebih lanjut.

### 9. Pesanan Tidak Diambil

Pesanan yang melewati tanggal selesai penyewaan dan belum
diambil dapat ditutup oleh admin setelah pemeriksaan.

Transaksi tersebut menggunakan status `dibatalkan`.

Riwayat pembayaran tetap tersimpan dan pengembalian dana
dilakukan secara manual apabila diperlukan.

---

## Instalasi di Laragon

### 1. Persyaratan Sistem

Lingkungan pengembangan yang direkomendasikan:

- PHP 8.4.
- MySQL 8 atau MariaDB yang kompatibel.
- Apache dengan modul `mod_rewrite`.
- Composer 2.
- Laragon.
- phpMyAdmin.
- Browser yang mendukung JavaScript dan akses kamera.
- Koneksi internet untuk pengiriman email melalui Gmail.

Ekstensi PHP yang perlu tersedia:

- PDO.
- PDO MySQL.
- GD.
- OpenSSL.
- Ctype.
- Filter.
- Hash.

### 2. Mengunduh Project

Unduh source code melalui repository GitHub dengan memilih
menu **Code → Download ZIP**.

Ekstrak project dan letakkan di dalam direktori `www` Laragon.

Contoh lokasi instalasi:

```text
E:\laragon\www\campgear
```

Sesuaikan lokasi dengan direktori instalasi Laragon.

Pastikan file `bootstrap.php` dan `composer.json` berada
langsung di dalam folder utama `campgear`.

### 3. Menjalankan Laragon

1. Buka Laragon.
2. Klik **Start All**.
3. Pastikan Apache dan MySQL berjalan.
4. Buka Terminal Laragon.

### 4. Instalasi Dependensi

Masuk ke direktori utama project melalui Terminal Laragon.

```cmd
cd /d E:\laragon\www\campgear
```

Periksa versi PHP dan Composer.

```bash
php --version
composer --version
```

Jalankan perintah berikut untuk memasang dependensi.

```bash
composer install
```

Pastikan folder `vendor` dan file `vendor/autoload.php`
berhasil dibuat.

Periksa instalasi PHPMailer dengan menjalankan perintah berikut.

```bash
composer show phpmailer/phpmailer
```

Folder `vendor` dihasilkan oleh Composer dan dikecualikan
dari repository GitHub melalui `.gitignore`.

### 5. Membuat Database

Buka phpMyAdmin, kemudian pilih menu SQL.

Jalankan perintah berikut untuk instalasi baru.

```sql
CREATE DATABASE campgear_uji
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Apabila database `campgear_uji` sudah tersedia dan aplikasi
telah berjalan, lewati proses pembuatan dan impor ulang database.

### 6. Import Database

1. Buka phpMyAdmin.
2. Pilih database `campgear_uji`.
3. Buka menu **Import**.
4. Klik **Choose File**.
5. Pilih file `database/campgear_uji.sql`.
6. Klik **Import**.
7. Pastikan seluruh 10 tabel berhasil dibuat.

Gunakan database kosong untuk instalasi awal.

### 7. Konfigurasi Environment

Salin file `.env.example` menjadi `.env` pada direktori utama
project.

Pada Terminal Laragon menggunakan CMD, jalankan perintah berikut.

```cmd
if not exist .env copy .env.example .env
```

Pertahankan file `.env` yang sudah dikonfigurasi sebelumnya.

Contoh konfigurasi aplikasi tersedia di bawah ini.

```dotenv
APP_NAME=CampGear
APP_ENV=local
APP_DEBUG=false
APP_URL=http://localhost/campgear/public
APP_TIMEZONE=Asia/Jakarta

DB_HOST=localhost
DB_PORT=3306
DB_NAME=campgear_uji
DB_USERNAME=""
DB_PASSWORD=""
DB_CHARSET=utf8mb4

MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_ENCRYPTION=tls
MAIL_USERNAME=""
MAIL_PASSWORD=""
MAIL_FROM_ADDRESS=""
MAIL_FROM_NAME=CampGear
```

Sesuaikan nilai `DB_USERNAME` dan `DB_PASSWORD` dengan
konfigurasi database lokal.

Konfigurasi email diisi menggunakan akun pengirim yang
telah disiapkan.

Seluruh kredensial asli hanya disimpan dalam file `.env`.

### 8. Menjalankan Aplikasi

Buka browser dan akses halaman berikut.

| Halaman | Alamat Lokal |
|---|---|
| Beranda | [CampGear](http://localhost/campgear/public/) |
| Login Pelanggan | [Masuk Pelanggan](http://localhost/campgear/public/pelanggan-login.php) |
| Registrasi | [Daftar Pelanggan](http://localhost/campgear/public/pelanggan-login.php?mode=daftar) |
| Login Admin | [Masuk Admin](http://localhost/campgear/public/admin-login.php) |
| Lupa Kata Sandi | [Pemulihan Akun](http://localhost/campgear/public/lupa-password.php) |
| Cara Sewa | [Panduan Penyewaan](http://localhost/campgear/public/cara-sewa.php) |
| Syarat Sewa | [Ketentuan Penyewaan](http://localhost/campgear/public/syarat.php) |
| FAQ | [Pertanyaan Umum](http://localhost/campgear/public/faq.php) |

---

## Konfigurasi Email

CampGear menggunakan PHPMailer dan SMTP Gmail untuk mengirim
tautan pemulihan kata sandi langsung ke alamat email pelanggan
yang terdaftar.

### 1. Menyiapkan Akun Pengirim

1. Siapkan akun Gmail khusus pengiriman email aplikasi.
2. Aktifkan Verifikasi 2 Langkah pada akun Google.
3. Buka halaman Sandi Aplikasi Google apabila tersedia.
4. Buat sandi aplikasi dengan nama CampGear.
5. Simpan sandi aplikasi secara privat.
6. Masukkan konfigurasi pengirim ke file `.env`.

### 2. Konfigurasi SMTP

| Variabel | Keterangan |
|---|---|
| `MAIL_HOST` | smtp.gmail.com |
| `MAIL_PORT` | 587 |
| `MAIL_ENCRYPTION` | tls |
| `MAIL_USERNAME` | Alamat Gmail pengirim |
| `MAIL_PASSWORD` | Sandi aplikasi Google |
| `MAIL_FROM_ADDRESS` | Alamat Gmail pengirim yang sama |
| `MAIL_FROM_NAME` | CampGear |

Gunakan sandi aplikasi Google pada `MAIL_PASSWORD`.

Jangan memasukkan kata sandi utama akun Google ke dalam
source code aplikasi.

### 3. Alur Pemulihan Kata Sandi

```mermaid
flowchart TD
    A[Pelanggan membuka Lupa Kata Sandi]
    A --> B[Memasukkan email]
    B --> C{Email terdaftar dan memenuhi syarat?}

    C -->|Ya| D[Membuat token acak]
    D --> E[Menyimpan hash token]
    E --> F[Mengirim tautan melalui PHPMailer]

    C -->|Tidak| G[Menampilkan pemberitahuan umum]
    F --> H[Pelanggan membuka tautan]
    H --> I{Token valid?}

    I -->|Tidak| J[Permintaan ditolak]
    I -->|Ya| K[Membuat kata sandi baru]

    K --> L[Menyimpan hash kata sandi baru]
    L --> M[Menonaktifkan token]
    M --> N[Login dengan kata sandi baru]
```

### 4. Ketentuan Pemulihan Kata Sandi

- Tautan pemulihan berlaku selama 15 menit.
- Tautan hanya dapat digunakan satu kali.
- Permintaan token baru memiliki jeda minimal 60 detik.
- Token dibuat menggunakan `random_bytes()`.
- Token disimpan dalam bentuk hash SHA-256.
- Kata sandi baru disimpan menggunakan `password_hash()`.
- Pemberitahuan permintaan reset dibuat sama untuk menjaga privasi akun.
- Akun dummy dengan domain `.test` tidak menerima email pemulihan.

### 5. Pengujian Email

1. Daftar menggunakan email aktif untuk pengujian.
2. Logout dari akun pelanggan.
3. Buka halaman **Lupa Kata Sandi**.
4. Masukkan alamat email yang telah terdaftar.
5. Klik **Kirim tautan reset**.
6. Periksa kotak masuk dan folder spam.
7. Buka tautan pemulihan.
8. Masukkan dan konfirmasi kata sandi baru.
9. Login menggunakan kata sandi baru.
10. Pastikan tautan sebelumnya tidak dapat digunakan kembali.

Untuk pengujian lokal, buka tautan melalui perangkat yang
menjalankan Laragon.

Gunakan akun pengujian tambahan agar kredensial akun dummy
penilaian tetap sesuai dengan informasi pengumpulan.

### 6. File yang Berkaitan

- [lupa-password.php](public/lupa-password.php)
- [reset-password.php](public/reset-password.php)
- [ResetPasswordRepository.php](src/data/ResetPasswordRepository.php)
- [.env.example](.env.example)
- [composer.json](composer.json)
- [composer.lock](composer.lock)

### Dokumentasi Referensi

- [PHPMailer](https://github.com/PHPMailer/PHPMailer)
- [Composer](https://getcomposer.org/)
- [Verifikasi 2 Langkah Google](https://support.google.com/accounts/answer/185839)
- [Sandi Aplikasi Google](https://support.google.com/accounts/answer/185833)

---

## Akses Aplikasi

CampGear memiliki dua role pengguna dengan hak akses berbeda.

| Hak Akses | Admin | Pelanggan |
|---|:---:|:---:|
| Melihat katalog | ✅ | ✅ |
| Mengelola barang | ✅ | ❌ |
| Mengubah harga barang | ✅ | ❌ |
| Mengelola stok | ✅ | ❌ |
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

Akun dummy untuk setiap role tersedia dalam database pengujian.

| No. | Role | Halaman Login |
|---:|---|---|
| 1 | Admin | `admin-login.php` |
| 2 | Pelanggan | `pelanggan-login.php` |

Informasi email dan kata sandi akun dummy disampaikan
secara terpisah melalui sistem pengumpulan Final Project.

Akun pengujian hanya digunakan untuk mengakses fitur aplikasi.

Kredensial hosting, database server, Gmail pengirim,
dan layanan eksternal tidak disertakan dalam repository.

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
| Pengamanan Output HTML | `htmlspecialchars()` |
| Manajemen Session | PHP Session |
| Regenerasi Session | `session_regenerate_id()` |
| Validasi Input | Pemeriksaan data pada sisi server |
| Validasi Upload | Pemeriksaan tipe dan ukuran gambar |
| Token Reset Password | Token acak dengan hash SHA-256 |
| Masa Berlaku Token | 15 menit dan satu kali penggunaan |
| Pembatasan Permintaan Reset | Jeda minimal 60 detik |
| Pengiriman Email | SMTP dengan STARTTLS |
| Konfigurasi Rahasia | File `.env` |
| Penanganan Error | Exception handling dan error log |
| Pembatasan Akses File | Konfigurasi `.htaccess` pada Apache |
| Konsistensi Transaksi | Database transaction dan rollback |
| Penguncian Data | `SELECT FOR UPDATE` pada proses terkait |

### Perlindungan Data Pengguna

- Kata sandi pelanggan dan admin disimpan dalam bentuk hash.
- Kredensial database disimpan melalui file `.env`.
- Sandi aplikasi Gmail disimpan melalui file `.env`.
- Informasi akun pribadi diakses berdasarkan sesi pelanggan.
- Foto verifikasi disimpan dalam database.
- Foto verifikasi diperiksa melalui halaman admin.
- Foto verifikasi dihapus setelah pengembalian atau pembatalan.
- Token pemulihan memiliki batas waktu penggunaan.
- Kesalahan internal dicatat melalui log server.

### File yang Dikecualikan dari Repository

- File `.env` berisi konfigurasi asli.
- Kredensial database server.
- Sandi aplikasi Gmail.
- API key dan access token.
- Kredensial hosting.
- File cadangan database yang berisi data pribadi.
- Foto identitas dan selfie pelanggan.
- File log dan file sementara.
- File arsip pengembangan.
- File pengujian internal.
- Folder `vendor`.

File `.env.example`, `composer.json`, dan `composer.lock`
disertakan untuk mendukung instalasi ulang aplikasi.

Sebelum publikasi, periksa seluruh file dan riwayat Git
untuk memastikan tidak ada kredensial asli atau data pribadi
yang ikut tersimpan.

---

## Konfigurasi Hosting

### 1. Persyaratan Hosting

- PHP dengan versi yang kompatibel.
- MySQL atau MariaDB.
- Dukungan PDO MySQL.
- Dukungan GD dan OpenSSL.
- Dukungan HTTPS.
- Akses pengiriman SMTP keluar melalui port 587.
- Direktori penyimpanan foto yang dapat ditulis aplikasi.
- Dukungan Composer atau instalasi dependensi secara lokal.

### 2. Instalasi Dependensi Production

Apabila hosting mendukung Terminal dan Composer, jalankan
perintah berikut dari direktori utama project.

```bash
composer install --no-dev --optimize-autoloader
```

Apabila hosting tidak menyediakan Composer, jalankan perintah
tersebut pada lingkungan lokal dengan versi PHP dan ekstensi
yang sesuai dengan server hosting.

Unggah folder `vendor` yang dihasilkan ke direktori utama
aplikasi pada hosting.

Pastikan file `vendor/autoload.php` tersedia.

### 3. Konfigurasi Environment Production

Buat file `.env` secara privat pada server hosting.

Gunakan konfigurasi dasar berikut.

```dotenv
APP_NAME=CampGear
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-aplikasi.example
APP_TIMEZONE=Asia/Jakarta

DB_HOST=""
DB_PORT=3306
DB_NAME=""
DB_USERNAME=""
DB_PASSWORD=""
DB_CHARSET=utf8mb4

MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_ENCRYPTION=tls
MAIL_USERNAME=""
MAIL_PASSWORD=""
MAIL_FROM_ADDRESS=""
MAIL_FROM_NAME=CampGear
```

Ganti `APP_URL` dengan alamat HTTPS aplikasi yang sebenarnya.

Sesuaikan konfigurasi database dengan informasi dari penyedia
hosting.

Isi konfigurasi SMTP menggunakan akun pengirim yang telah
disiapkan.

### 4. Konfigurasi Database Hosting

1. Buat database kosong melalui panel hosting.
2. Siapkan pengguna database beserta hak akses yang diperlukan.
3. Buka phpMyAdmin hosting.
4. Pilih database yang telah dibuat.
5. Import file `database/campgear_uji.sql`.
6. Pastikan seluruh 10 tabel berhasil dibuat.
7. Sesuaikan konfigurasi database pada file `.env`.

Nama database hosting mengikuti ketentuan penyedia hosting.

### 5. Konfigurasi Web Server

- Arahkan document root website ke direktori `public` apabila didukung.
- Simpan file konfigurasi dan source code internal di luar direktori publik.
- Sesuaikan aturan `.htaccess` dengan struktur direktori hosting.
- Sesuaikan pengalihan lokal `/campgear/public/` sebelum digunakan di hosting.
- Aktifkan HTTPS untuk mendukung akses kamera.
- Pastikan direktori `public/uploads/` dapat ditulis oleh aplikasi.
- Batasi akses langsung terhadap file internal.
- Cegah eksekusi skrip PHP di dalam direktori unggahan.
- Nonaktifkan tampilan kesalahan PHP kepada pengunjung.
- Pastikan file `.env` tidak dapat diakses melalui browser.

### 6. Pemeriksaan Sebelum Publikasi

- [ ] Source code GitHub sesuai dengan versi hosting.
- [ ] Repository GitHub berstatus Public.
- [ ] File `.env` tidak masuk ke repository.
- [ ] File `.env.example` tersedia.
- [ ] File `.gitignore` tersedia.
- [ ] File `composer.json` tersedia.
- [ ] File `composer.lock` tersedia.
- [ ] File `database/campgear_uji.sql` tersedia.
- [ ] Folder `vendor` tersedia pada hosting.
- [ ] File pengujian internal tidak dipublikasikan.
- [ ] Database pengumpulan hanya berisi struktur dan data dummy.
- [ ] Tidak ada foto identitas asli dalam repository.
- [ ] Tidak ada kredensial SMTP dalam repository.
- [ ] Nomor kontak dan aset QRIS sesuai untuk demonstrasi.
- [ ] Debug mode sudah dinonaktifkan.
- [ ] Website dapat diakses melalui HTTPS.
- [ ] Seluruh foto perlengkapan dapat ditampilkan.
- [ ] Akun dummy Admin dapat digunakan.
- [ ] Akun dummy Pelanggan dapat digunakan.
- [ ] Fitur pemulihan kata sandi dapat mengirim email.
- [ ] Tautan pemulihan mengarah ke domain hosting.
- [ ] Kamera dapat digunakan melalui website hosting.
- [ ] Seluruh fitur utama sudah diuji pada hosting.

---

## Pengujian

### Pengujian Fungsional

Tabel berikut merupakan skenario pengujian dan hasil yang
diharapkan dari setiap fitur aplikasi.

| No. | Fitur | Hasil yang Diharapkan |
|---:|---|---|
| 1 | Registrasi | Akun pelanggan berhasil dibuat |
| 2 | Login Admin | Admin berhasil masuk ke panel administrasi |
| 3 | Login Pelanggan | Pelanggan berhasil masuk ke aplikasi |
| 4 | Katalog | Seluruh alat dan foto berhasil ditampilkan |
| 5 | Pencarian | Hasil sesuai kata kunci |
| 6 | Filter | Produk sesuai kategori dan rentang harga |
| 7 | Pengurutan | Urutan produk sesuai pilihan pengguna |
| 8 | Favorit | Produk dapat ditambahkan dan dihapus |
| 9 | Detail Barang | Informasi barang ditampilkan dengan benar |
| 10 | Edit Profil | Nama dan nomor HP berhasil diperbarui |
| 11 | Penyewaan | Transaksi berhasil dibuat |
| 12 | Ketersediaan Stok | Jumlah alat sesuai periode penyewaan |
| 13 | Perhitungan Biaya | Total sesuai durasi dan jenis alat |
| 14 | Diskon Tenda | Diskon diterapkan untuk minimal tiga hari |
| 15 | Biaya Kebersihan | Biaya tambahan sesuai jumlah alat masak |
| 16 | Verifikasi Identitas | Foto pengujian berhasil diproses |
| 17 | Pembayaran | Informasi QRIS berhasil ditampilkan |
| 18 | Edit Pesanan | Perubahan pesanan sesuai ketentuan |
| 19 | Pembatalan | Pesanan dapat dibatalkan sesuai ketentuan |
| 20 | Riwayat Pesanan | Transaksi pelanggan berhasil ditampilkan |
| 21 | Tambah Barang | Barang baru tersimpan dalam database |
| 22 | Edit Harga | Harga terbaru ditampilkan pada katalog |
| 23 | Edit Stok | Perubahan stok tersimpan dalam database |
| 24 | Edit Deskripsi | Deskripsi berhasil diperbarui |
| 25 | Ganti Foto | Foto barang berhasil diperbarui |
| 26 | Nonaktifkan Barang | Barang tidak tampil di katalog |
| 27 | Aktifkan Barang | Barang kembali tampil di katalog |
| 28 | Konfirmasi Pesanan | Status berubah menjadi dikonfirmasi |
| 29 | Pengambilan Alat | Status berubah menjadi berjalan |
| 30 | Pengembalian Alat | Status berubah menjadi selesai |
| 31 | Denda Keterlambatan | Denda dihitung sesuai lama keterlambatan |
| 32 | Pesanan Tidak Diambil | Admin dapat menutup pesanan sesuai ketentuan |
| 33 | Penghapusan Foto | Foto verifikasi dihapus setelah selesai atau dibatalkan |
| 34 | Lupa Kata Sandi | Email pemulihan diterima pelanggan |
| 35 | Reset Kata Sandi | Kata sandi baru berhasil disimpan |
| 36 | Login Password Baru | Pelanggan dapat masuk menggunakan password baru |
| 37 | Password Lama | Password lama tidak dapat digunakan |
| 38 | Token Sekali Pakai | Tautan yang telah digunakan ditolak |
| 39 | Logout Admin | Admin kembali ke halaman login admin |
| 40 | Logout Pelanggan | Pelanggan berhasil keluar dari akun |

### Pengujian Validasi

| Skenario | Hasil yang Diharapkan |
|---|---|
| Nama pelanggan kosong | Data ditolak |
| Format email tidak sesuai | Data ditolak |
| Nomor HP tidak valid | Data ditolak |
| Harga barang negatif | Data ditolak |
| Stok barang negatif | Data ditolak |
| Stok lebih kecil dari kebutuhan pesanan aktif | Perubahan ditolak |
| Tanggal mulai di masa lalu | Penyewaan ditolak |
| Tanggal selesai sebelum tanggal mulai | Penyewaan ditolak |
| Jumlah sewa melebihi stok | Penyewaan ditolak |
| Foto verifikasi belum lengkap | Penyewaan ditolak |
| Ketentuan penyewaan belum disetujui | Penyewaan ditolak |
| Pengambilan di luar periode sewa | Pengambilan ditolak |
| Pengembalian terlambat | Denda dihitung otomatis |
| Konfirmasi password tidak sesuai | Perubahan ditolak |

### Pengujian Keamanan

| Skenario | Hasil yang Diharapkan |
|---|---|
| Akses langsung file `.env` | Isi file tidak dapat diakses |
| Akses langsung file database SQL | Isi file tidak dapat diakses |
| Akses langsung konfigurasi database | Isi konfigurasi tidak dapat diakses |
| Akses halaman admin tanpa login | Dialihkan ke login admin |
| Akses profil tanpa login | Dialihkan ke login pelanggan |
| Login dengan kata sandi salah | Login ditolak |
| Token reset kedaluwarsa | Permintaan ditolak |
| Token reset yang sudah digunakan | Permintaan ditolak |
| Permintaan reset berulang dalam 60 detik | Token baru tidak dibuat |
| Formulir dengan token CSRF tidak valid | Permintaan ditolak |
| Akses pesanan pelanggan lain | Akses ditolak |
| Akses foto setelah transaksi selesai | Foto tidak tersedia |

### Pengujian Demonstrasi

Selama demonstrasi akademik, gunakan data fiktif untuk
pengujian identitas dan transaksi penyewaan.

Gunakan akun email pengujian yang dapat diakses untuk
mencoba fitur pemulihan kata sandi.

Pengujian pembayaran dilakukan menggunakan skenario simulasi
tanpa melakukan transfer dana sebenarnya.

---

## Informasi Project

| Keterangan | Informasi |
|---|---|
| Nama Aplikasi | CampGear |
| Jenis Aplikasi | Sistem Informasi Penyewaan |
| Platform | Website |
| Mata Kuliah | Pemrograman Berorientasi Objek |
| Jenis Tugas | Final Project |
| Bahasa Pemrograman Utama | PHP |
| Metode Pemrograman | Object-Oriented Programming |
| Database | MySQL / MariaDB |
| Framework PHP | Tanpa Framework |
| Library Email | PHPMailer |
| Layanan Email | SMTP Gmail |
| Dependency Manager | Composer |
| Jumlah Role | 2 |
| Jumlah Tabel Database | 10 |
| Jumlah Kategori Awal | 5 |
| Jumlah Jenis Perlengkapan Awal | 11 |
| Total Unit Perlengkapan Awal | 98 |

---

<div align="center">

## CampGear

**Sewa Perlengkapan Camping untuk Perjalanan Berikutnya**

Final Project Pemrograman Berorientasi Objek

© 2026 CampGear

</div>