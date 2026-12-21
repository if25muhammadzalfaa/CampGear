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

// Pilih foto dari inventaris aktif. Kategori tanpa foto tidak ditampilkan di pintasan.
$unggulan = [];
foreach ($semua as $barang) {
    $namaKat = $barang->getKategori();
    if (isset($unggulan[$namaKat])) continue;
    $gambar = 'uploads/' . basename((string) $barang->getFoto());
    if (is_file(__DIR__ . '/' . $gambar)) {
        $unggulan[$namaKat] = $gambar;
    }
}
$utama = array_flip(['Tenda', 'Tas & Carrier', 'Peralatan Masak']);
$unggulan = array_slice(array_replace(array_intersect_key($utama, $unggulan), $unggulan), 0, 3, true);
$disaring = $kategori !== '' || $hanyaFavorit || $q !== '' || $buka || $urut !== 'nama';

include __DIR__ . '/partials/header.php';

$chat = $nomorWa !== '6281234567890' && preg_match('/^62[0-9]{8,13}$/D', $nomorWa);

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
            <h1 class="logo-katalog" aria-label="CampGear – Sewa Alat Camping">CampGear</h1>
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

        <a class="pintas-hp" href="index.php#hasil"<?= $hanyaFavorit ? '' : ' aria-current="page"' ?>>
            <svg aria-hidden="true" viewBox="0 0 24 24">
                <path d="m3 20 10-17m8 17L11 3M1 20h22l-4-8M8 20l4-7 4 7"/>
            </svg>
            Katalog
        </a>
        <div class="daftar-kategori" id="pilihan-hp">
            <div class="judul-panel-hp">
                <strong>Pilih kategori</strong>
                <button type="button" popovertarget="pilihan-hp" popovertargetaction="hide" aria-label="Tutup kategori">×</button>
            </div>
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
        </div>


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

                <span class="teks-favorit">Favorit saya</span>
                <span class="nama-hp">Favorit</span>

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

                <span class="teks-favorit">Masuk untuk menyimpan favorit</span>
                <span class="nama-hp">Favorit</span>

            </a>

        <?php endif; ?>

        <a class="pintas-hp" href="cara-sewa.php">
            <svg aria-hidden="true" viewBox="0 0 24 24">
                <path d="M12 6Q7 3 2 5v14q5-2 10 1 5-3 10-1V5q-5-2-10 1v14M6 9l2 .3M6 13l2 .3m8-4 2-.3m-2 4.3 2-.3"/>
            </svg>
            Cara sewa
        </a>
        <a class="pintas-hp" href="syarat.php">
            <svg aria-hidden="true" viewBox="0 0 24 24">
                <path d="M9 5H5v16h14V5h-4M9 3h6v4H9ZM8 13l3 3 5-5"/>
            </svg>
            Syarat
        </a>
        <a class="pintas-hp" href="faq.php">
            <svg aria-hidden="true" viewBox="0 0 24 24">
                <path d="M21 11a9 9 0 0 1-12 8.5L3 21l1.4-5.2A9 9 0 1 1 21 11ZM9.5 9a2.5 2.5 0 1 1 4 2c-1 .7-1.5 1-1.5 2.2M12 16h.01"/>
            </svg>
            FAQ
        </a>
    </div>

    <?php if ($unggulan): ?>
        <div class="unggulan-hp" role="group" aria-label="Pintasan kategori">
            <?php foreach ($unggulan as $namaKat => $gambar): ?>
                <button type="submit" name="pilih" value="<?= e($namaKat) ?>"
                        aria-pressed="<?= $kategori === $namaKat ? 'true' : 'false' ?>">
                    <strong><?= e($namaKat) ?></strong>
                    <img src="<?= e($gambar) ?>" loading="lazy" alt="">
                    <span>Cek alat <span aria-hidden="true">→</span></span>
                </button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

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

            <span>Filter<span class="teks-lengkap"> harga, tanggal &amp; stok</span></span>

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

    <div class="hasil-alat">
        <div id="hasil" data-filter="<?= (int) $disaring ?>">
            <h2>
                <span class="judul-katalog"><?= $hanyaFavorit ? 'Favorit saya' : ($kategori !== '' ? e($kategori) : 'Koleksi sewa') ?></span>
                <span class="jumlah-hasil">
                    <?= $error !== ''
                        ? 'Periksa filter'
                        : count($daftar)
                            . ($hanyaFavorit ? ' alat favorit' : ' alat')
                    ?>
                    <?= $q !== '' ? 'untuk “' . e($q) . '”' : '' ?>
                </span>
            </h2>
            <a href="index.php#cari" aria-label="Reset filter">
                Reset<span class="teks-lengkap"> filter</span>
            </a>

            <button type="button" class="pisah-hp" aria-pressed="false" hidden>
                Per kategori
            </button>
        </div>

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
        id="daftar-alat"
        data-jumlah="<?= count($daftar) ?>"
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

                    <span class="pita-sewa" aria-hidden="true">Sewa</span>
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

                    <?php
                    $teksSewa = !$sisa
                        ? 'Cek tanggal lain'
                        : ($hari ? 'Lanjut sewa' : 'Sewa sekarang');
                    ?>

                    <a
                        class="tombol"
                        href="<?= e($urlSewa) ?>"
                        aria-label="<?= e($teksSewa . ' untuk ' . $alat->getNama()) ?>"
                        title="<?= e($teksSewa) ?>"
                    >
                        <span><?= $teksSewa ?></span>
                        <svg aria-hidden="true" width="21" height="21" viewBox="0 0 24 24">
                            <?php if ($sisa): ?>
                                <path d="M2 3h3l3 13h11l3-9H6"/>
                                <circle cx="10" cy="20" r="1.3"/>
                                <circle cx="18" cy="20" r="1.3"/>
                            <?php else: ?>
                                <rect x="3" y="5" width="18" height="16" rx="3"/>
                                <path d="M7 3v4m10-4v4M3 10h18m-12 6h6m-3-3v6"/>
                            <?php endif; ?>
                        </svg>
                    </a>

                </div>

            </article>

        <?php endforeach; ?>

    </section>

<?php endif; ?>


<nav class="menu-hp" aria-label="Navigasi katalog">
    <button type="button" popovertarget="pilihan-hp">
        <svg aria-hidden="true" viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" rx="1.5"/>
            <rect x="14" y="3" width="7" height="7" rx="1.5"/>
            <rect x="3" y="14" width="7" height="7" rx="1.5"/>
            <rect x="14" y="14" width="7" height="7" rx="1.5"/>
        </svg>
        Kategori
    </button>
    <a href="<?= $chat ? 'https://wa.me/' . e($nomorWa) : 'faq.php' ?>"
       <?= $chat ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
        <svg aria-hidden="true" viewBox="0 0 24 24">
            <path d="M21 11.5A9 9 0 0 1 8 19.6L3 21l1.3-5A9 9 0 1 1 21 11.5Z"/>
            <path d="M9 7 8 8c-1 3 5 9 8 8l1-1-3-2-1 .8a8 8 0 0 1-3-3l.9-1Z"/>
        </svg>
        <?= $chat ? 'Admin' : 'Bantuan' ?>
    </a>
    <a href="index.php" class="beranda-hp" aria-label="Beranda CampGear" aria-current="page"></a>
    <?php if ($akun): ?>
        <button type="button" popovertarget="akun-hp">
    <?php else: ?>
        <a href="pelanggan-login.php">
    <?php endif; ?>
        <svg aria-hidden="true" viewBox="0 0 24 24">
            <circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>
        </svg>
    <?php if ($akun): ?>
        Akun</button>
    <?php else: ?>
        Masuk</a>
    <?php endif; ?>
    <a href="sewa.php">
        <svg aria-hidden="true" viewBox="0 0 24 24">
            <path d="M2 3h3l3 13h11l3-9H6M14 6v6m-3-3h6"/>
            <circle cx="10" cy="20" r="1.3"/><circle cx="18" cy="20" r="1.3"/>
        </svg>
        Sewa
    </a>
</nav>
<?php if ($akun): ?>
    <div id="akun-hp" popover>
        <div class="judul-panel-hp">
            <strong><?= e($navAkun['nama']) ?></strong>
            <button type="button" popovertarget="akun-hp" popovertargetaction="hide" aria-label="Tutup akun">×</button>
        </div>
        <a href="profil-saya.php">Profil saya</a>
        <a href="pesanan-saya.php">Pesanan saya</a>
        <a href="index.php?favorit=1#hasil">Favorit saya</a>
        <form method="post" action="pelanggan-keluar.php">
            <input type="hidden" name="csrf" value="<?= e(tokenPelanggan()) ?>">
            <button type="submit">Keluar</button>
        </form>
    </div>
<?php endif; ?>

<script>
(() => {
    const kecil = matchMedia('(max-width: 660px)');
    const pilihan = document.getElementById('pilihan-hp');
    const daftar = document.getElementById('daftar-alat');
    const pisah = document.querySelector('.pisah-hp');
    const akun = document.getElementById('akun-hp');
    let urutan = null;

    // Gunakan kartu yang sama agar tombol favorit dan dialog detail tetap unik.
    function satukan() {
        if (!urutan) return;
        daftar.replaceChildren(...urutan);
        daftar.classList.remove('terbagi');
        urutan = null;
        pisah.setAttribute('aria-pressed', 'false');
        pisah.textContent = 'Per kategori';
    }

    function kelompokkan() {
        urutan = [...daftar.children];
        const kelompok = new Map();
        for (const kartu of urutan) {
            if (kartu.hidden) continue;
            const nama = kartu.querySelector('.gambar-alat .label').textContent.trim();
            if (!kelompok.has(nama)) kelompok.set(nama, []);
            kelompok.get(nama).push(kartu);
        }
        daftar.classList.add('terbagi');
        daftar.replaceChildren();
        for (const [nama, kartu] of kelompok) {
            const bagian = document.createElement('section');
            const judul = document.createElement('h3');
            judul.textContent = nama;
            const baris = document.createElement('div');
            baris.className = 'baris-hp';
            baris.dataset.jumlah = kartu.length;
            baris.append(...kartu);
            bagian.append(judul, baris);
            daftar.append(bagian);
        }
        pisah.setAttribute('aria-pressed', 'true');
        pisah.textContent = 'Satu baris';
    }

    function sesuaikan() {
        if (kecil.matches && 'showPopover' in pilihan) {
            pilihan.setAttribute('popover', 'auto');
        } else {
            pilihan.removeAttribute('popover');
            if (akun && 'hidePopover' in akun) akun.hidePopover();
            satukan();
        }
        const kategori = new Set([...document.querySelectorAll('.kartu:not([hidden]) .gambar-alat .label')]
            .map(label => label.textContent.trim()));
        pisah.hidden = !kecil.matches || kategori.size < 2;
    }

    pisah.addEventListener('click', () => urutan ? satukan() : kelompokkan());
    kecil.addEventListener('change', sesuaikan);
    sesuaikan();
})();
</script>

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