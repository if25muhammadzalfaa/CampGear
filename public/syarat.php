<?php

require __DIR__ . '/../bootstrap.php';

$judul = 'Syarat Sewa';

include __DIR__ . '/partials/header.php';

include __DIR__ . '/partials/panduan.php';

?>

<div class="pusat-bantuan">

    <article class="panel ketentuan">


        <section id="identitas">

            <h2>Verifikasi identitas</h2>

            <p>
                <?= e(KesepakatanPengambilan::VERIFIKASI) ?>
            </p>

        </section>


        <section id="konfirmasi">

            <h2>Pembayaran dan perubahan</h2>

            <p>
                Pesanan sah setelah admin
                mengonfirmasi pembayaran.
            </p>

            <p>
                Selama pesanan masih menunggu,
                belum dibayar, dan belum diproses,
                gunakan
                <strong>Ubah atau batalkan</strong>
                di Pesanan Saya.
            </p>

            <p>
                Jika sudah membayar,
                sudah mengirim bukti,
                atau tombol perubahan tidak tersedia,
                hubungi admin sebelum tanggal mulai.

                Sertakan nomor pesanan
                dan bukti pembayaran jika ada.
            </p>

        </section>


        <section id="pengambilan">

            <h2>Pengambilan di basecamp</h2>

            <p>
                Ambil alat pada tanggal mulai sewa.
            </p>

            <ul>

                <li>
                    <?= e(KesepakatanPengambilan::KEHADIRAN) ?>
                </li>

                <li>
                    <?= e(KesepakatanPengambilan::BAWA) ?>
                </li>

                <li>
                    <?= e(KesepakatanPengambilan::PEMERIKSAAN) ?>
                </li>

                <li>
                    <?= e(KesepakatanPengambilan::PENUNDAAN) ?>
                </li>

            </ul>

        </section>


        <section id="pengembalian">

            <h2>Pengembalian dan denda</h2>

            <p>
                Alat harus kembali bersih
                dan lengkap paling lambat
                pada tanggal selesai.

                Peralatan masak dikenai biaya
                kebersihan Rp5.000 per unit,
                satu kali per pesanan.
            </p>

            <p>
                Keterlambatan dikenai denda
                <strong>
                    50% dari biaya sewa harian
                </strong>
                untuk setiap hari keterlambatan.
            </p>

            <p>
                Kerusakan atau kehilangan alat
                menjadi tanggung jawab penyewa.

                Penggantian disepakati bersama admin.
            </p>

        </section>

    </article>


    <aside class="bekal">

        <span class="cg-eyebrow">
            Daftar isi
        </span>

        <nav aria-label="Bagian syarat sewa">

            <a href="#identitas">
                Verifikasi identitas
            </a>

            <a href="#konfirmasi">
                Pembayaran dan perubahan
            </a>

            <a href="#pengambilan">
                Pengambilan alat
            </a>

            <a href="#pengembalian">
                Pengembalian dan denda
            </a>

        </nav>

        <a
            class="tombol"
            href="index.php#hasil"
        >
            Pilih alat →
        </a>

    </aside>

</div>

<?php include __DIR__ . '/partials/footer.php'; ?>