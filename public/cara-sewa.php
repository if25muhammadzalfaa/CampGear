<?php

require __DIR__ . '/../bootstrap.php';

$judul = 'Cara Sewa';

include __DIR__ . '/partials/header.php';

include __DIR__ . '/partials/panduan.php';

?>

<div class="pusat-bantuan">

    <ol class="alur-sewa panel">

        <li>

            <h2>Pilih perlengkapan</h2>

            <p>
                Buka
                <a href="index.php#hasil">katalog</a>,
                cek detail alat, lalu pilih
                <strong>Sewa sekarang</strong>.

                Alat lain bisa ditambahkan
                dalam pesanan yang sama.
            </p>

        </li>

        <li>

            <h2>Masuk dan pilih tanggal</h2>

            <p>
                Masuk atau daftar dengan email
                dan nomor HP aktif.

                Isi tanggal mulai dan selesai,
                lalu pilih
                <strong>Cek Ketersediaan</strong>.

                Tanggal 20 sampai 22
                dihitung tiga hari.
            </p>

        </li>

        <li>

            <h2>Atur jumlah alat</h2>

            <p>
                Gunakan tombol
                <strong>−</strong> dan
                <strong>+</strong>
                untuk mengatur jumlah.

                Periksa estimasi total,
                termasuk diskon dan biaya kebersihan,
                di ringkasan sewa.
            </p>

        </li>

        <li>

            <h2>Lengkapi verifikasi</h2>

            <p>
                Baca
                <a href="syarat.php">
                    syarat pengambilan
                </a>.

                Jika setuju,
                centang persetujuan.

                Izinkan akses kamera,
                foto KTP asli secara utuh,
                lalu ambil selfie.

                Admin akan memeriksa kedua foto.
            </p>

        </li>

        <li>

            <h2>Kirim pesanan dan bayar</h2>

            <p>
                Pilih
                <strong>Kirim Pesanan</strong>.

                Pindai QRIS,
                cek penerima dan total,
                lalu bayar.

                Lampirkan bukti transaksi
                saat mengirim pesan
                ke WhatsApp admin.
            </p>

        </li>

        <li>

            <h2>Tunggu konfirmasi</h2>

            <p>
                Pantau
                <a href="pesanan-saya.php">
                    Pesanan Saya
                </a>.

                Kalau bukti sudah dikirim,
                tunggu pemeriksaan admin
                tanpa membayar ulang.
            </p>

        </li>

        <li>

            <h2>Ambil dan kembalikan alat</h2>

            <p>
                Setelah dikonfirmasi,
                datang ke basecamp
                pada tanggal mulai.

                Tunjukkan nomor pesanan
                dan KTP asli.

                Kembalikan alat dalam kondisi
                bersih dan lengkap paling lambat
                pada tanggal selesai.
            </p>

        </li>

    </ol>


    <aside class="bekal">

        <span class="cg-eyebrow">
            Sebelum memesan
        </span>

        <h2>Sudah siap?</h2>

        <ul>

            <li>Tanggal perjalanan</li>

            <li>KTP asli dan kamera</li>

            <li>Aplikasi pembayaran QRIS</li>

        </ul>

        <a
            class="tombol"
            href="sewa.php"
        >
            Mulai sewa →
        </a>

        <a href="faq.php#biaya">
            Cara menghitung biaya
        </a>

    </aside>

</div>

<?php include __DIR__ . '/partials/footer.php'; ?>