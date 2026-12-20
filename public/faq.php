<?php

require __DIR__ . '/../bootstrap.php';

$judul = 'FAQ';

include __DIR__ . '/partials/header.php';

include __DIR__ . '/partials/panduan.php';

?>

<div class="pusat-bantuan">

    <section class="tanya">


        <div class="pencari-faq" hidden>

            <label for="cari-faq">
                Cari pertanyaan
            </label>

            <input
                id="cari-faq"
                type="search"
                placeholder="Cari QRIS, kamera, denda..."
                autocomplete="off"
            >

            <p
                role="status"
                id="hasil-faq"
            ></p>

        </div>


        <section id="akun">

            <h2>Akun dan verifikasi</h2>

            <details>

                <summary>
                    Perlu akun untuk menyewa alat?
                </summary>

                <p>
                    Katalog terbuka untuk semua orang.

                    Untuk menyimpan favorit dan memesan,
                    pelanggan harus memiliki akun.
                </p>

                <?php if (empty($_SESSION['pelanggan_id'])): ?>

                    <p>

                        <a href="pelanggan-login.php">
                            Masuk
                        </a>

                        atau

                        <a href="pelanggan-login.php?mode=daftar">
                            buat akun pelanggan
                        </a>.

                    </p>

                <?php endif; ?>

            </details>

            <details>

                <summary>
                    Bagaimana kalau lupa kata sandi?
                </summary>

                <p>

                    <?php if (!empty($_SESSION['pelanggan_id'])): ?>

                        Keluar dari akun lalu pilih
                        Lupa kata sandi di halaman masuk.

                    <?php else: ?>

                        Buka halaman
                        <a href="lupa-password.php">
                            Lupa kata sandi
                        </a>.

                    <?php endif; ?>

                    Masukkan email yang terdaftar
                    dan ikuti petunjuk pada tautan
                    yang dikirim ke email tersebut.

                </p>

            </details>

            <details>

                <summary>
                    Kenapa perlu foto KTP dan selfie?
                </summary>

                <p>
                    Admin memeriksa identitas
                    penyewa secara manual.

                    Kedua foto dihapus saat admin
                    mencatat pengembalian alat
                    atau saat pesanan dibatalkan.
                </p>

                <p>

                    <a href="syarat.php#identitas">
                        Baca syarat verifikasi
                    </a>

                </p>

            </details>

            <details>

                <summary>
                    Bagaimana jika kamera tidak terbuka?
                </summary>

                <p>
                    Izinkan akses kamera di pengaturan
                    browser dan tutup aplikasi lain
                    yang sedang menggunakan kamera.

                    Kemudian coba lagi.
                </p>

                <p>
                    Gunakan HTTPS atau localhost
                    pada perangkat yang menjalankan situs.
                </p>

            </details>

        </section>


        <section id="biaya">

            <h2>Stok dan biaya</h2>

            <details>

                <summary>
                    Kenapa ada alat bertanda Habis?
                </summary>

                <p>
                    Stok tidak tersedia untuk hari ini
                    atau periode yang dipilih.

                    Pilih
                    <strong>Cek tanggal lain</strong>
                    untuk mencoba periode berbeda.
                </p>

            </details>

            <details>

                <summary>
                    Bagaimana cara menghitung lama sewa?
                </summary>

                <p>
                    Hari pertama dan terakhir ikut dihitung.

                    Sewa tanggal 20 sampai 22
                    berarti tiga hari.

                    Sewa dan kembali pada tanggal
                    yang sama dihitung satu hari.
                </p>

            </details>

            <details>

                <summary>
                    Apakah ada diskon tenda?
                </summary>

                <p>
                    Tenda mendapatkan diskon 10%
                    untuk penyewaan minimal tiga hari.
                </p>

                <p>
                    Contohnya, tenda seharga
                    Rp60.000 per hari selama tiga hari
                    menjadi Rp162.000 setelah diskon.
                </p>

            </details>

            <details>

                <summary>
                    Berapa biaya kebersihan?
                </summary>

                <p>
                    Peralatan masak dikenai biaya
                    Rp5.000 per unit,
                    satu kali per pesanan.

                    Dua unit berarti biaya kebersihan
                    Rp10.000 untuk seluruh masa sewa.
                </p>

            </details>

        </section>


        <section id="pembayaran">

            <h2>Pesanan dan pembayaran</h2>

            <details>

                <summary>
                    Bagaimana cara membayar dari satu HP?
                </summary>

                <p>
                    Pilih Lihat QRIS di Pesanan Saya.

                    Unduh gambar QRIS,
                    lalu buka dari galeri melalui
                    aplikasi pembayaran jika tersedia.
                </p>

                <p>
                    Periksa nama penerima dan nominal.

                    Setelah berhasil, lampirkan bukti
                    saat mengirim WhatsApp ke admin.
                </p>

            </details>

            <details>

                <summary>
                    Sudah bayar, kenapa masih menunggu konfirmasi?
                </summary>

                <p>
                    Admin memeriksa pembayaran secara manual.

                    Jika bukti sudah dikirim,
                    pantau

                    <a href="pesanan-saya.php">
                        Pesanan Saya
                    </a>

                    tanpa membayar ulang.
                </p>

            </details>

            <details>

                <summary>
                    Bagaimana cara mengubah atau membatalkan pesanan?
                </summary>

                <p>
                    Jika belum membayar dan pesanan
                    belum diproses, buka

                    <a href="pesanan-saya.php">
                        Pesanan Saya
                    </a>

                    lalu pilih

                    <strong>Ubah atau batalkan</strong>.
                </p>

                <p>
                    Centang pernyataan belum membayar
                    sebelum menyimpan perubahan
                    atau mengonfirmasi pembatalan.
                </p>

                <p>
                    Jika sudah membayar,
                    hubungi admin sebelum tanggal mulai.

                    Jangan membayar pesanan
                    yang sudah dibatalkan.
                </p>

            </details>

            <details>

                <summary>
                    Apa yang harus dibawa saat mengambil alat?
                </summary>

                <p>
                    Pemesan wajib hadir membawa
                    KTP asli dan nomor pesanan.

                    Konfirmasi lokasi dan jam
                    pengambilan dengan admin
                    sebelum datang.
                </p>

            </details>

            <details>

                <summary>
                    Bagaimana kalau terlambat mengembalikan alat?
                </summary>

                <p>
                    Denda sebesar 50% dari biaya
                    sewa harian dikenakan untuk
                    setiap hari keterlambatan.
                </p>

                <p>

                    <a href="syarat.php#pengembalian">
                        Baca ketentuan pengembalian
                    </a>

                </p>

            </details>

        </section>

    </section>


    <aside class="bekal">

        <span class="cg-eyebrow">
            Bantuan pesanan
        </span>

        <h2>Masih ada pertanyaan?</h2>

        <p>
            Sertakan nomor pesanan jika ingin
            menanyakan status sewa ke admin.
        </p>

        <?php if (
            $nomorWa !== '6281234567890'
            && preg_match('/^62[0-9]{8,13}$/D', $nomorWa)
        ): ?>

            <a
                class="tombol"
                href="https://wa.me/<?= e($nomorWa) ?>"
                target="_blank"
                rel="noopener noreferrer"
            >
                Chat admin →
            </a>

        <?php endif; ?>

        <a href="cara-sewa.php">
            Baca panduan sewa
        </a>

    </aside>

</div>

<?php if (is_file(__DIR__ . '/assets/js/faq.js')): ?>

    <script
        defer
        src="assets/js/faq.js?v=<?= filemtime(__DIR__ . '/assets/js/faq.js') ?>"
    ></script>

<?php endif; ?>

<?php include __DIR__ . '/partials/footer.php'; ?>