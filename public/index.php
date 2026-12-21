<?php

require __DIR__ . '/../bootstrap.php';

$db = Database::koneksi();

$repo = new AlatRepository($db);

$favRepo = new FavoritRepository($db);

$pelanggan = !empty($_SESSION['pelanggan_id'])
    ? wajibMasukPelanggan()
    : null;

$akun = (int) $pelanggan?->getId();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!$akun || !tokenPelangganValid()) {

        http_response_code($akun ? 403 : 401);

        exit(
            'Sesi berakhir. Muat ulang katalog dan masuk kembali.'
        );
    }

    $idAlat = filter_var(
        $_POST['alat'] ?? null,
        FILTER_VALIDATE_INT
    );

    $aksi = $_POST['aksi'] ?? '';

    if (
        !$idAlat ||
        $idAlat < 1 ||
        !in_array($aksi, ['simpan', 'hapus'], true)
    ) {
        http_response_code(400);

        exit('Pilihan tidak valid.');
    }

    $favRepo->atur(
        $akun,
        $idAlat,
        $aksi === 'simpan'
    );

    $pilihan = $favRepo->daftar($akun);

    $tersimpan = isset($pilihan[$idAlat]);

    if ($tersimpan !== ($aksi === 'simpan')) {

        http_response_code(409);

        exit(
            'Alat sudah tidak tersedia. Muat ulang katalog.'
        );
    }


    if (
        ($_SERVER['HTTP_ACCEPT'] ?? '')
        === 'application/json'
    ) {
        header('Content-Type: application/json');

        echo json_encode([
            'tersimpan' => $tersimpan,
            'jumlah' => count($pilihan)
        ]);

        exit;
    }

    header(
        'Location: index.php?'
        . http_build_query($_GET)
        . '#hasil',
        true,
        303
    );

    exit;
}


$favorit = $akun
    ? $favRepo->daftar($akun)
    : [];

$hanyaFavorit = $akun && (
    ($_GET['lihat'] ?? $_GET['favorit'] ?? '') === '1'
);

$hati = '
<svg
    width="21"
    height="21"
    viewBox="0 0 24 24"
    aria-hidden="true"
    fill="none"
    stroke="currentColor"
    stroke-width="1.8"
    stroke-linejoin="round"
>
    <path d="M12 21 3.6 12.6C-2 6.5 6.4-1.4 12 5.4c5.6-6.8 14 1.1 8.4 7.2Z"/>
</svg>';


$semua = $repo->semua();

$kategoriAlat = array_unique(
    array_map(
        fn($a) => $a->getKategori(),
        $semua
    )
);

$ambil = static fn($k) =>
    is_string($_GET[$k] ?? null)
        ? trim($_GET[$k])
        : '';

$q = $ambil('q');

$kategori = isset($_GET['pilih'])
    ? $ambil('pilih')
    : $ambil('kategori');

$mulai = $ambil('mulai');
$selesai = $ambil('selesai');

$min = $ambil('min');
$maks = $ambil('maks');

$tersedia = $ambil('tersedia') === '1';

$hariIni = date('Y-m-d');

$hari = null;
$error = '';
$daftar = [];


$opsi = [
    'nama' => 'Nama A–Z',
    'za' => 'Nama Z–A',
    'murah' => 'Harga terendah',
    'mahal' => 'Harga tertinggi',
    'stok' => 'Stok terbanyak',
    'populer' => 'Paling sering disewa'
];

$urut = $ambil('urut');

if ($urut === 'harga') {
    $urut = $ambil('arah') === 'turun'
        ? 'mahal'
        : 'murah';
}

if ($urut === 'nama' && $ambil('arah') === 'turun') {
    $urut = 'za';
}

if (!isset($opsi[$urut])) {
    $urut = 'nama';
}


$nominal = static function (string $nilai): ?int {

    if ($nilai === '') {
        return null;
    }

    $angka = str_replace('.', '', $nilai);

    if (
        strlen($angka) > 10 ||
        !preg_match(
            '/^(?:[0-9]+|[0-9]{1,3}(?:\.[0-9]{3})+)$/D',
            $nilai
        )
    ) {
        throw new InvalidArgumentException(
            'Masukkan harga dalam rupiah, misalnya 25000 atau 25.000.'
        );
    }

    return (int) $angka;
};

try {

    $bawah = $nominal($min);

    $atas = $nominal($maks);

    if (
        $atas !== null &&
        $bawah !== null &&
        $bawah > $atas
    ) {
        throw new InvalidArgumentException(
            'Harga minimum melebihi harga maksimum.'
        );
    }


    if ($mulai !== '' || $selesai !== '') {

        if ($mulai === '' || $selesai === '') {

            throw new InvalidArgumentException(
                'Isi tanggal mulai dan selesai untuk mengecek stok.'
            );
        }

        foreach ([$mulai, $selesai] as $tanggal) {

            if (
                !preg_match(
                    '/^\d{4}-\d{2}-\d{2}$/D',
                    $tanggal
                )
            ) {
                throw new InvalidArgumentException(
                    'Format tanggal tidak valid.'
                );
            }
        }

        $hari = KalkulatorSewa::durasi(
            $mulai,
            $selesai
        );

        if ($mulai < $hariIni) {

            throw new InvalidArgumentException(
                'Tanggal mulai tidak boleh di masa lalu.'
            );
        }
    }


    $stok = $repo->stokTersedia(
        $mulai ?: $hariIni,
        $selesai ?: $hariIni
    );

    $jumlahSewa = $urut === 'populer'
        ? $repo->popularitas()
        : [];


    $hasil = $q === ''
        ? $semua
        : AlgoritmaAlat::cariLinear($semua, $q);


    $hasil = array_filter(
        $hasil,
        fn(Alat $a) =>
            (
                !$hanyaFavorit ||
                isset($favorit[$a->getId()])
            )
            && (
                $kategori === '' ||
                $a->getKategori() === $kategori
            )
            && (
                $bawah === null ||
                $a->getHargaPerHari() >= $bawah
            )
            && (
                $atas === null ||
                $a->getHargaPerHari() <= $atas
            )
            && (
                !$tersedia ||
                ($stok[$a->getId()] ?? 0) > 0
            )
    );


    $kunci = match ($urut) {

        'murah', 'mahal' =>
            fn($a) => $a->getHargaPerHari(),

        'stok' =>
            fn($a) => $stok[$a->getId()] ?? 0,

        'populer' =>
            fn($a) => $jumlahSewa[$a->getId()] ?? 0,

        default =>
            fn($a) => strtolower($a->getNama())
    };

    $naik = in_array(
        $urut,
        ['nama', 'murah'],
        true
    );

    $daftar = AlgoritmaAlat::urutkan(
        array_values($hasil),
        $kunci,
        $naik
    );

} catch (InvalidArgumentException $e) {

    $error = $e->getMessage();

    $hari = null;
}

$buka = $min !== ''
    || $maks !== ''
    || $tersedia
    || $hari
    || $error !== '';

$judul = $hanyaFavorit
    ? 'Favorit saya'
    : 'Katalog';

include __DIR__ . '/partials/header.php';

?>


<link
    rel="stylesheet"
    href="assets/css/favorit.css"
>


<?php if ($akun): ?>

    <script
        defer
        src="assets/js/favorit.js"
    ></script>

    <div
        id="pesan-favorit"
        role="status"
    ></div>

<?php endif; ?>


<form
    class="katalog"
    action="index.php#hasil"
    method="get"
>

    <section class="hero">

        <div class="jalur-cari">
            <div class="pencarian-atas" id="cari" role="search">
                <svg
                    aria-hidden="true"
                    width="22"
                    height="22"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                >
                    <circle cx="10.5" cy="10.5" r="7.5"/>
                    <path d="m16 16 5 5"/>
                </svg>

                <input
                    type="search"
                    name="q"
                    value="<?= e($q) ?>"
                    aria-label="Cari alat"
                    placeholder="Cari tenda, carrier, kompor…"
                    enterkeyhint="search"
                >

                <button type="submit">Cari</button>
            </div>
        </div>

        <div class="banner-katalog">
            <h1>
                Sewa Alat Camping, Tinggal Booking
            </h1>

            <p>
                Pilih alat, tentukan tanggal, dan cek stok
                sebelum berangkat.
            </p>
        </div>

    </section>


    <div
        class="kategori"
        role="group"
        aria-label="Kategori alat"
    >

        <input
            type="hidden"
            name="kategori"
            value="<?= e($kategori) ?>"
        >

        <?php foreach (array_merge([''], $kategoriAlat) as $kat): ?>

            <button
                type="submit"
                name="pilih"
                value="<?= e($kat) ?>"
                aria-pressed="<?= $kat === $kategori ? 'true' : 'false' ?>"
            >

                <?= $kat === '' ? 'Semua' : e($kat) ?>

            </button>

        <?php endforeach; ?>


        <?php if ($akun): ?>

            <input
                type="hidden"
                name="favorit"
                value="<?= (int) $hanyaFavorit ?>"
            >

            <button
                type="submit"
                class="pilih-favorit"
                name="lihat"
                value="<?= $hanyaFavorit ? '0' : '1' ?>"
                aria-pressed="<?= $hanyaFavorit ? 'true' : 'false' ?>"
            >

                <?= $hati ?>

                Favorit saya

                <span id="jumlah-favorit">

                    <?= count($favorit) ?>

                </span>

            </button>

        <?php else: ?>

            <a
                class="pilih-favorit"
                href="pelanggan-login.php"
            >

                <?= $hati ?>

                Masuk untuk menyimpan favorit

            </a>

        <?php endif; ?>

    </div>


    <details
        class="saring"
        <?= $buka ? 'open' : '' ?>
    >

        <summary>

            <svg
                aria-hidden="true"
                width="21"
                height="21"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
            >

                <path d="M3 7h3m6 0h9M3 17h9m6 0h3"/>

                <circle cx="9" cy="7" r="3"/>

                <circle cx="15" cy="17" r="3"/>

            </svg>

            Filter harga, tanggal &amp; stok

        </summary>

        <div class="bidang">

            <label>

                Harga min. / hari

                <input
                    name="min"
                    inputmode="numeric"
                    placeholder="Rp 0"
                    value="<?= e($min) ?>"
                >

            </label>

            <label>

                Harga maks. / hari

                <input
                    name="maks"
                    inputmode="numeric"
                    placeholder="Tanpa batas"
                    value="<?= e($maks) ?>"
                >

            </label>

            <label>

                Tanggal mulai

                <input
                    type="date"
                    name="mulai"
                    min="<?= $hariIni ?>"
                    value="<?= e($mulai) ?>"
                >

            </label>

            <label>

                Tanggal selesai

                <input
                    type="date"
                    name="selesai"
                    min="<?= $hariIni ?>"
                    value="<?= e($selesai) ?>"
                >

            </label>

        </div>

        <div class="terapkan">

            <label>

                <input
                    type="checkbox"
                    name="tersedia"
                    value="1"
                    <?= $tersedia ? 'checked' : '' ?>
                >

                Hanya yang tersedia

            </label>

            <button
                type="submit"
            >

                Terapkan filter

            </button>

        </div>

    </details>

    <div class="hasil-alat" id="hasil">

        <h2>

            <?= $error !== ''
                ? 'Periksa filter'
                : count($daftar)
                    . ($hanyaFavorit ? ' alat favorit' : ' alat')
            ?>

            <?= $q !== ''
                ? 'untuk “' . e($q) . '”'
                : ''
            ?>

        </h2>

        <a href="index.php#cari">
            Reset filter
        </a>

        <div class="urut-alat">
            <svg
                aria-hidden="true"
                width="19"
                height="19"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
            >
                <path d="M7 20V4m-4 4 4-4 4 4m6-4v16m-4-4 4 4 4-4"/>
            </svg>
            <select
                name="urut"
                aria-label="Urutkan alat"
                onchange="this.form.requestSubmit()"
            >

                <?php foreach ($opsi as $key => $teks): ?>

                    <option
                        value="<?= $key ?>"
                        <?= $urut === $key ? 'selected' : '' ?>
                    >

                        <?= e($teks) ?>

                    </option>

                <?php endforeach; ?>

            </select>
            <noscript>
                <button type="submit">Urutkan</button>
            </noscript>
        </div>

    </div>

</form>


<?php if ($error !== ''): ?>

    <p class="alert" role="alert">

        <?= e($error) ?>

    </p>

<?php elseif (!$daftar): ?>


    <div class="panel kosong-alat">

        <?php if ($hanyaFavorit && !$favorit): ?>

            <h3>
                Belum ada alat favorit
            </h3>

            <p>
                Tekan ikon hati di kartu alat
                untuk menyimpannya di sini.
            </p>

        <?php else: ?>

            <h3>
                Belum ada alat yang cocok
            </h3>

            <p>
                Coba ubah kata kunci, rentang harga,
                atau tanggal sewa.
            </p>

            <?php if ($hanyaFavorit): ?>

                <a href="index.php?favorit=1#hasil">
                    Lihat semua favorit
                </a>

            <?php endif; ?>

        <?php endif; ?>

        <a
            class="tombol sekunder"
            href="index.php#cari"
        >
            Lihat semua alat
        </a>

    </div>

<?php else: ?>


    <section
        class="grid"
        aria-label="Katalog alat"
    >

        <?php foreach ($daftar as $alat): ?>

            <?php

            $id = $alat->getId();

            $sisa = $stok[$id] ?? 0;

            $foto = 'uploads/'
                . basename((string) $alat->getFoto());

            $params = [
                'alat' => $id
            ];

            if ($hari && $sisa) {

                $params += [
                    'mulai' => $mulai,
                    'selesai' => $selesai
                ];
            }

            $urlSewa = 'sewa.php?'
                . http_build_query($params);

            ?>

            <article class="kartu">


                <?php if ($akun): ?>

                    <?php $aktif = isset($favorit[$id]); ?>

                    <form
                        class="simpan-favorit"
                        method="post"
                    >

                        <input
                            type="hidden"
                            name="csrf"
                            value="<?= e(tokenPelanggan()) ?>"
                        >

                        <input
                            type="hidden"
                            name="alat"
                            value="<?= $id ?>"
                        >

                        <input
                            type="hidden"
                            name="aksi"
                            value="<?= $aktif ? 'hapus' : 'simpan' ?>"
                        >

                        <button
                            type="submit"
                            aria-label="Favorit <?= e($alat->getNama()) ?>"
                            aria-pressed="<?= $aktif ? 'true' : 'false' ?>"
                            title="<?= $aktif
                                ? 'Hapus dari favorit'
                                : 'Simpan ke favorit'
                            ?>"
                        >

                            <?= $hati ?>

                        </button>

                    </form>

                <?php endif; ?>


                <button
                    type="button"
                    class="gambar-alat"
                    popovertarget="detail-alat-<?= $id ?>"
                    aria-label="Buka informasi <?= e($alat->getNama()) ?>"
                    aria-haspopup="dialog"
                >

                    <span class="label">

                        <?= e($alat->getKategori()) ?>

                    </span>

                    <?php if (is_file(__DIR__ . '/' . $foto)): ?>

                        <img
                            class="foto"
                            src="<?= e($foto) ?>"
                            alt="<?= e($alat->getNama()) ?>"
                            loading="lazy"
                        >

                    <?php else: ?>

                        <span class="foto kosong">

                            Belum ada foto

                        </span>

                    <?php endif; ?>

                </button>


                <div class="info-alat">

                    <h3>

                        <?= e($alat->getNama()) ?>

                    </h3>

                    <p class="harga">

                        <?= rupiah($alat->getHargaPerHari()) ?>

                        <small>/ hari</small>

                    </p>

                    <span
                        class="stok-alat"
                        data-stok="<?= $sisa ?>"
                    >

                        <?= $sisa
                            ? "$sisa unit tersedia"
                            : 'Habis'
                        ?>

                        <?= $hari
                            ? 'pada tanggal pilihan'
                            : 'hari ini'
                        ?>

                    </span>


                    <?php if ($hari): ?>

                        <div class="estimasi">

                            <?= $hari ?> hari × 1 unit

                            <strong>

                                <?= rupiah(
                                    $alat->hitungBiaya($hari, 1)
                                ) ?>

                            </strong>

                        </div>

                    <?php endif; ?>

                </div>


                <div class="aksi-alat">

                    <?php
                    include __DIR__ . '/partials/detail-alat.php';
                    ?>

                    <a
                        class="tombol"
                        href="<?= e($urlSewa) ?>"
                    >

                        <?= !$sisa
                            ? 'Cek tanggal lain'
                            : ($hari
                                ? 'Lanjut sewa'
                                : 'Sewa sekarang')
                        ?>

                    </a>

                </div>

            </article>

        <?php endforeach; ?>

    </section>

<?php endif; ?>


<h2 class="judul-bagian">
    Kenapa CampGear
</h2>

<div class="ciri">

    <div>

        <h3>Alat terawat</h3>

        <p>
            Setiap alat dicek kondisinya sebelum disewakan.
        </p>

    </div>

    <div>

        <h3>Stok sesuai tanggal</h3>

        <p>
            Cek ketersediaan alat untuk seluruh periode sewa.
        </p>

    </div>

    <div>

        <h3>Bantuan admin</h3>

        <p>
            Hubungi admin lewat WhatsApp untuk mengubah pesanan.
        </p>

    </div>

</div>


<h2 class="judul-bagian">
    Cara Sewa
</h2>

<div class="langkah">

    <div>
        <b>1</b>
        Pilih alat dan tanggal sewa.
    </div>

    <div>
        <b>2</b>
        Masuk atau buat akun pelanggan.
    </div>

    <div>
        <b>3</b>
        Atur jumlah alat dan lakukan verifikasi.
    </div>

    <div>
        <b>4</b>
        Kirim pesanan, bayar lewat QRIS,
        dan kirim bukti ke admin.
    </div>

</div>

<p>

    <a href="cara-sewa.php">
        Lihat cara sewa selengkapnya
    </a>

</p>

<?php include __DIR__ . '/partials/footer.php'; ?>