<?php

require __DIR__ . '/../bootstrap.php';

$pelanggan = wajibMasukPelanggan($_GET);

$repo = new AlatRepository(Database::koneksi());

$opsi = pilihanSewa($_GET);

$pilih = (int) ($opsi['alat'] ?? 0);

$mulai = $opsi['mulai'] ?? '';
$selesai = $opsi['selesai'] ?? '';

$hariIni = date('Y-m-d');

$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);

$hari = null;

$daftar = AlgoritmaAlat::urutkan(
    $repo->semua(),
    fn (Alat $a) => strtolower($a->getNama())
);

$namaPilihan = '';

foreach ($daftar as $a) {
    if ($a->getId() === $pilih) {
        $namaPilihan = $a->getNama();
    }
}


if ($mulai !== '' || $selesai !== '') {

    try {

        $hari = KalkulatorSewa::durasi(
            $mulai,
            $selesai
        );

        if ($mulai < $hariIni) {
            throw new InvalidArgumentException(
                'Tanggal mulai tidak boleh di masa lalu.'
            );
        }

        $stok = $repo->stokTersedia(
            $mulai,
            $selesai
        );

    } catch (InvalidArgumentException $e) {

        $hari = null;
        $error = $e->getMessage();
    }
}

$judul = 'Sewa Alat';

include __DIR__ . '/partials/header.php';

?>

<section class="sewa">

    <h1>Sewa Alat</h1>

    <?php if ($error): ?>

        <p class="alert" role="alert">
            <?= e($error) ?>
        </p>

    <?php endif; ?>


    <?php if ($hari === null): ?>

        <div class="pilih-tanggal panel">

            <div>

                <h2>Pilih tanggal sewa</h2>

                <p>
                    Tanggal mulai dan selesai ikut dihitung.
                    Misalnya, tanggal 20 hingga 22 berarti 3 hari.
                </p>

                <?php if ($namaPilihan): ?>

                    <p>
                        Pilihan awal ·
                        <strong>
                            <?= e($namaPilihan) ?>
                        </strong>
                    </p>

                <?php endif; ?>

                <form method="get">

                    <input
                        type="hidden"
                        name="alat"
                        value="<?= $pilih ?>"
                    >

                    <label>

                        Tanggal mulai

                        <input
                            type="date"
                            name="mulai"
                            min="<?= $hariIni ?>"
                            value="<?= e($mulai) ?>"
                            required
                        >

                    </label>

                    <label>

                        Tanggal selesai

                        <input
                            type="date"
                            name="selesai"
                            min="<?= $hariIni ?>"
                            value="<?= e($selesai) ?>"
                            required
                        >

                    </label>

                    <button type="submit">
                        Cek Ketersediaan
                    </button>

                </form>

            </div>

            <aside>

                <h3>Sebelum memesan</h3>

                <p>
                    Siapkan KTP asli dan perangkat berkamera.
                    Setelah memilih alat, periksa total sewa
                    sebelum mengambil foto.
                </p>

                <a href="cara-sewa.php">
                    Lihat cara sewa →
                </a>

            </aside>

        </div>

    <?php else: ?>

        <div class="kolom-sewa">


            <aside class="rekap panel">

                <h2>Ringkasan sewa</h2>

                <p>

                    <?= date('d/m/Y', strtotime($mulai)) ?>

                    –

                    <?= date('d/m/Y', strtotime($selesai)) ?>

                    · <?= $hari ?> hari

                </p>

                <a href="sewa.php?alat=<?= $pilih ?>">
                    Ubah tanggal
                </a>

                <ul id="pilihan"></ul>

                <small>Estimasi total</small>

                <strong class="nominal" aria-live="polite">
                    Rp0
                </strong>

                <small>
                    Sudah termasuk diskon dan biaya
                    kebersihan jika berlaku.
                </small>

                <a
                    class="panduan"
                    href="faq.php"
                    target="_blank"
                    rel="noopener"
                >
                    Cara menghitung biaya ↗
                </a>

            </aside>


            <form
                id="pemesanan"
                class="panel"
                action="proses_sewa.php"
                method="post"
                enctype="multipart/form-data"
            >

                <input
                    type="hidden"
                    name="csrf"
                    value="<?= e(tokenPelanggan()) ?>"
                >

                <input
                    type="hidden"
                    name="alat"
                    value="<?= $pilih ?>"
                >

                <input
                    type="hidden"
                    name="tgl_mulai"
                    value="<?= e($mulai) ?>"
                >

                <input
                    type="hidden"
                    name="tgl_selesai"
                    value="<?= e($selesai) ?>"
                >

                <h2>Pilih alat dan jumlah</h2>

                <p>
                    Harga di bawah nama alat berlaku
                    untuk <?= $hari ?> hari per unit.
                </p>

                <?php if (!$daftar): ?>

                    <p>Belum ada alat di katalog.</p>

                <?php endif; ?>


                <?php foreach ($daftar as $alat): ?>

                    <?php

                    $id = $alat->getId();

                    $sisa = max(
                        0,
                        (int) ($stok[$id] ?? 0)
                    );

                    $nama = $alat->getNama();

                    $biaya = $alat->hitungBiaya(
                        $hari,
                        1
                    );

                    ?>

                    <div class="baris-sewa">

                        <?php if ($alat->getFoto()): ?>

                            <img
                                class="mini"
                                src="uploads/<?= e($alat->getFoto()) ?>"
                                alt=""
                            >

                        <?php else: ?>

                            <span class="mini kosong">
                                —
                            </span>

                        <?php endif; ?>

                        <div>

                            <strong>
                                <?= e($nama) ?>
                            </strong>

                            <small>

                                <?= rupiah($biaya) ?>

                                ·

                                <?= $sisa
                                    ? "Tersedia $sisa unit"
                                    : 'Stok habis' ?>

                            </small>

                            <?php
                            include __DIR__
                                . '/partials/detail-alat.php';
                            ?>

                        </div>


                        <div class="kontrol-jumlah">

                            <button
                                type="button"
                                aria-label="Kurangi <?= e($nama) ?>"
                            >
                                −
                            </button>

                            <input
                                type="number"
                                name="qty[<?= $id ?>]"
                                min="0"
                                max="<?= $sisa ?>"
                                data-biaya="<?= $biaya ?>"
                                data-nama="<?= e($nama) ?>"
                                value="<?= $id === $pilih && $sisa ? 1 : 0 ?>"
                                aria-label="Jumlah <?= e($nama) ?>"
                                <?= !$sisa ? 'disabled' : '' ?>
                            >

                            <button
                                type="button"
                                aria-label="Tambah <?= e($nama) ?>"
                            >
                                +
                            </button>

                        </div>

                    </div>

                <?php endforeach; ?>


                <h2>Data penyewa</h2>

                <p class="penyewa">

                    <strong>
                        <?= e($pelanggan->getNama()) ?>
                    </strong>

                    <br>

                    <?= e($pelanggan->getEmail()) ?>

                    <br>

                    <?= e($pelanggan->getNoHp()) ?>

                </p>


                <fieldset class="kesepakatan-sewa">

                    <legend>
                        Ketentuan pengambilan alat
                    </legend>

                    <p id="ketentuan">

                        <?= nl2br(e(
                            KesepakatanPengambilan::TEKS
                        )) ?>

                    </p>

                    <label>

                        <input
                            type="checkbox"
                            name="setuju_pengambilan"
                            id="setuju-pengambilan"
                            value="<?= e(KesepakatanPengambilan::versi()) ?>"
                            aria-describedby="ketentuan"
                            required
                        >

                        Saya menyetujui ketentuan pengambilan,
                        pemeriksaan identitas, serta penyimpanan
                        foto KTP dan selfie sampai pengembalian
                        tercatat atau pesanan dibatalkan.

                    </label>

                </fieldset>


                <fieldset id="verifikasi">

                    <legend>Verifikasi wajah</legend>

                    <p>
                        Foto bagian depan KTP asli secara utuh,
                        lalu ambil selfie. Pastikan nama, NIK,
                        alamat dan foto wajah terlihat jelas.
                    </p>

                    <noscript>
                        Aktifkan JavaScript untuk menggunakan kamera.
                    </noscript>

                    <p
                        id="petunjuk-foto"
                        role="status"
                    ></p>

                    <video
                        id="kamera"
                        autoplay
                        muted
                        playsinline
                        hidden
                        aria-label="Kamera verifikasi"
                    ></video>

                    <canvas
                        id="hasil-foto"
                        hidden
                        aria-label="Pratinjau foto"
                    ></canvas>

                    <input
                        type="hidden"
                        name="foto_identitas"
                        autocomplete="off"
                    >

                    <input
                        type="hidden"
                        name="foto_selfie"
                        autocomplete="off"
                    >

                    <div class="aksi-verifikasi">

                        <button
                            type="button"
                            class="tombol"
                            id="aksi-foto"
                        >
                            Mulai verifikasi
                        </button>

                        <button
                            type="button"
                            class="tombol sekunder"
                            id="ulang-foto"
                            hidden
                        >
                            Foto ulang
                        </button>

                        <button
                            type="button"
                            class="tombol sekunder"
                            id="batal-foto"
                            hidden
                        >
                            Batalkan verifikasi
                        </button>

                    </div>

                </fieldset>


                <p
                    class="ringkasan-alat"
                    role="status"
                ></p>

                <button
                    type="submit"
                    id="kirim-sewa"
                    disabled
                >
                    Kirim Pesanan
                </button>

            </form>

        </div>


        <script
            src="assets/js/verifikasi-sewa.js?v=<?= filemtime(__DIR__ . '/assets/js/verifikasi-sewa.js') ?>"
            defer
        ></script>


        <script>
        (() => {

            const form = document.getElementById(
                'pemesanan'
            );

            const daftar = document.getElementById(
                'pilihan'
            );

            const inputs = form.querySelectorAll(
                '.kontrol-jumlah input'
            );

            const uang = n =>
                'Rp' + Math.round(n).toLocaleString('id-ID');

            function hitung() {

                let total = 0;
                let unit = 0;

                daftar.replaceChildren();

                for (const input of inputs) {

                    const n =
                        input.disabled || !input.validity.valid
                            ? 0
                            : input.valueAsNumber || 0;

                    input.previousElementSibling.disabled =
                        input.disabled || n <= 0;

                    input.nextElementSibling.disabled =
                        input.disabled ||
                        n >= Number(input.max);

                    input.closest('.baris-sewa')
                        .classList.toggle('dipilih', n > 0);

                    if (n < 1) continue;

                    const biaya =
                        n * Number(input.dataset.biaya);

                    total += biaya;
                    unit += n;

                    const li = document.createElement('li');

                    li.textContent =
                        n + ' × ' +
                        input.dataset.nama +
                        ' · ' + uang(biaya);

                    daftar.append(li);
                }

                if (!unit) {
                    daftar.textContent =
                        'Belum ada alat yang dipilih.';
                }

                document.querySelector(
                    '.nominal'
                ).textContent = uang(total);

                form.querySelector(
                    '.ringkasan-alat'
                ).textContent = unit
                    ? unit + ' unit · Estimasi ' + uang(total)
                    : 'Pilih minimal satu alat untuk melanjutkan.';

                return unit;
            }

            for (const input of inputs) {

                input.previousElementSibling.onclick = () => {
                    input.stepDown();
                    hitung();
                };

                input.nextElementSibling.onclick = () => {
                    input.stepUp();
                    hitung();
                };

                input.oninput = hitung;
            }

            form.addEventListener('submit', event => {

                if (!hitung()) {

                    event.preventDefault();

                    event.stopImmediatePropagation();

                    document.querySelector(
                        '.ringkasan-alat'
                    ).scrollIntoView({
                        block: 'center'
                    });
                }

            }, true);

            window.addEventListener(
                'pageshow',
                hitung
            );

            hitung();

        })();
        </script>

    <?php endif; ?>

</section>

<?php include __DIR__ . '/partials/footer.php'; ?>