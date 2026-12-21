<?php

$nomorWa = trim(envCampGear('WHATSAPP_NUMBER', ''));

$halaman = basename($_SERVER['SCRIPT_NAME']);

$areaAdmin = str_starts_with($halaman, 'admin-');

$adminMasuk = !empty($_SESSION['admin_id']);

$navAktif = static fn($file) =>
    $halaman === $file ? 'aria-current="page"' : '';

$navAkun = null;

if (!$areaAdmin && !empty($_SESSION['pelanggan_id'])) {

    $navUser = $pelanggan ?? $profil ?? wajibMasukPelanggan();

    $navNama = trim($navUser->getNama());

    preg_match_all(
        '/(?:^|\s)(\S)/u',
        $navNama,
        $navHuruf
    );

    $navAkun = [
        'nama' => $navNama,

        'depan' => explode(' ', $navNama)[0],

        'inisial' => implode(
            '',
            array_slice($navHuruf[1], 0, 2)
        ),

        'foto' => 'assets/img/avatar/'
            . (int) $navUser->getId()
            . '.jpg'
    ];
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>
        <?= e($judul ?? 'Beranda') ?> ·
        <?= $areaAdmin ? 'Admin CampGear' : 'CampGear' ?>
    </title>

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Plus+Jakarta+Sans:wght@400;500;700&display=swap"
    >

    <?php if ($areaAdmin): ?>

        <link
            rel="stylesheet"
            href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>"
        >

    <?php else: ?>

        <?php


        $gayaHalaman = match ($halaman) {

            'index.php' => [
                'katalog',
                'pencarian',
                'favorit'
            ],

            'pelanggan-login.php',
            'lupa-password.php',
            'reset-password.php' => [
                'login',
                'reset-password'
            ],

            'sewa.php' => [
                'produk',
                'sewa',
                'verifikasi'
            ],

            'pembayaran.php' => [
                'pembayaran'
            ],

            'profil-saya.php' => [
                'profil-saya'
            ],

            'pesanan-saya.php' => [
                'pesanan-saya'
            ],

            'kelola-pesanan.php' => [
                'kelola-pesanan'
            ],

            'cara-sewa.php',
            'syarat.php',
            'faq.php' => [
                'bantuan'
            ],

            default => [],
        };

        $daftarCss = array_merge(
            ['dasar', 'layout'],
            $gayaHalaman
        );

        foreach ($daftarCss as $gaya):

            $berkasCss = 'assets/css/' . $gaya . '.css';

            $lokasiCss = __DIR__ . '/../' . $berkasCss;

            if (!is_file($lokasiCss)) {
                continue;
            }

        ?>

            <link
                rel="stylesheet"
                href="<?= e($berkasCss) ?>?v=<?= filemtime($lokasiCss) ?>"
            >

        <?php endforeach; ?>

        <?php if (is_file(__DIR__ . '/../assets/js/navbar.js')): ?>

            <script
                defer
                src="assets/js/navbar.js?v=<?= filemtime(__DIR__ . '/../assets/js/navbar.js') ?>"
            ></script>

        <?php endif; ?>

    <?php endif; ?>

</head>

<body class="<?= $areaAdmin ? 'area-admin' : 'area-pelanggan' ?>">

<?php if ($areaAdmin): ?>


    <header class="menu-admin">

        <h1>Panel Admin CampGear</h1>

        <nav aria-label="Menu admin">

            <?php if ($adminMasuk): ?>

                <a
                    href="admin-alat.php"
                    <?= $navAktif('admin-alat.php') ?>
                >
                    Kelola Barang
                </a>

                <a
                    href="admin-pesanan.php"
                    <?= $navAktif('admin-pesanan.php') ?>
                >
                    Pesanan Masuk
                </a>

                <a href="admin-keluar.php">
                    Keluar admin
                </a>

            <?php endif; ?>

        </nav>

    </header>

<?php else: ?>


    <a class="lewati" href="#utama">
        Langsung ke isi halaman
    </a>

    <header class="navbar" id="atas">


        <a class="brand" href="index.php">
            CampGear
        </a>


        <nav
            class="cg-links"
            aria-label="Menu pelanggan"
        >

            <button
                type="button"
                id="cg-buka"
                aria-label="Menu utama"
                aria-controls="cg-menu"
                aria-expanded="false"
                hidden
            >

                <svg
                    aria-hidden="true"
                    viewBox="0 0 24 24"
                >

                    <path d="M3 5h18M3 12h18M3 19h18"/>

                    <path d="M5 5l14 14M19 5L5 19"/>

                </svg>

            </button>

            <div id="cg-menu">

                <?php foreach ([

                    'index.php' => 'Katalog',
                    'cara-sewa.php' => 'Cara Sewa',
                    'syarat.php' => 'Syarat Sewa',
                    'faq.php' => 'FAQ'

                ] as $navUrl => $navLabel): ?>

                    <a
                        href="<?= e($navUrl) ?>"
                        <?= $navAktif($navUrl) ?>
                    >
                        <?= e($navLabel) ?>
                    </a>

                <?php endforeach; ?>

            </div>

        </nav>


        <a
            id="cg-sewa"
            href="sewa.php"
            aria-label="Sewa Alat"
            <?= $navAktif('sewa.php') ?>
        >

            <svg
                aria-hidden="true"
                viewBox="0 0 24 24"
            >

                <path d="M2 3h3l3 13h11l3-9H6"/>

                <circle cx="10" cy="20" r="1.3"/>

                <circle cx="18" cy="20" r="1.3"/>

            </svg>

            <span>Sewa Alat</span>

            <b hidden></b>

        </a>

        <?php if ($navAkun !== null): ?>


            <details class="cg-akun">

                <summary
                    aria-label="Menu akun <?= e($navAkun['nama']) ?>"
                >

                    <span
                        class="cg-navfoto"
                        aria-hidden="true"
                    >

                        <?php if (
                            is_file(
                                __DIR__
                                . '/../'
                                . $navAkun['foto']
                            )
                        ): ?>

                            <img
                                src="<?= e($navAkun['foto']) ?>"
                                alt=""
                            >

                        <?php else: ?>

                            <?= e($navAkun['inisial']) ?>

                        <?php endif; ?>

                    </span>

                    <span>
                        <?= e($navAkun['depan']) ?>
                    </span>

                </summary>


                <div class="cg-dropdown">

                    <strong>
                        <?= e($navAkun['nama']) ?>
                    </strong>


                    <a
                        href="profil-saya.php"
                        <?= $navAktif('profil-saya.php') ?>
                    >

                        <svg
                            aria-hidden="true"
                            viewBox="0 0 24 24"
                        >

                            <circle cx="12" cy="8" r="4"/>

                            <path d="M4 21a8 6 0 0 1 16 0"/>

                        </svg>

                        Profil Saya

                    </a>


                    <a href="index.php?favorit=1#hasil">

                        <svg
                            aria-hidden="true"
                            viewBox="0 0 24 24"
                        >

                            <path d="M12 21 3.6 12.6C-2 6.5 6.4-1.4 12 5.4c5.6-6.8 14 1.1 8.4 7.2Z"/>

                        </svg>

                        Favorit Saya

                    </a>


                    <a
                        href="pesanan-saya.php"
                        <?= $navAktif('pesanan-saya.php') ?>
                    >

                        <svg
                            aria-hidden="true"
                            viewBox="0 0 24 24"
                        >

                            <path d="M3 7l9-5 9 5v10l-9 5-9-5zM3 7l9 5 9-5M12 12v10"/>

                        </svg>

                        Pesanan Saya

                    </a>


                    <form
                        method="post"
                        action="pelanggan-keluar.php"
                    >

                        <input
                            type="hidden"
                            name="csrf"
                            value="<?= e(tokenPelanggan()) ?>"
                        >

                        <button type="submit">

                            <svg
                                aria-hidden="true"
                                viewBox="0 0 24 24"
                            >

                                <path d="M10 4H4v16h6M9 12h12m-5-5 5 5-5 5"/>

                            </svg>

                            Keluar

                        </button>

                    </form>

                </div>

            </details>

        <?php else: ?>


            <a
                class="nav-masuk"
                href="pelanggan-login.php"
                <?= $navAktif('pelanggan-login.php') ?>
            >
                Masuk
            </a>

        <?php endif; ?>

    </header>

<?php endif; ?>

<main class="wadah" id="utama">

<?php if (
    $halaman === 'sewa.php'
    || (
        $halaman === 'pembayaran.php'
        && !empty($pesanan)
    )
): ?>

    <?php

    $langkahSewa = $halaman === 'pembayaran.php'
        ? 3
        : (isset($hari) ? 2 : 1);

    ?>


    <header class="cg-kepala">

        <h1>
            <?= $langkahSewa === 3
                ? 'Pembayaran QRIS'
                : 'Sewa Alat'
            ?>
        </h1>

        <ol
            class="cg-tahap"
            aria-label="Progres sewa"
        >

            <?php foreach ([

                1 => 'Tanggal',
                2 => 'Alat',
                3 => 'Bayar'

            ] as $langkah => $teksLangkah): ?>

                <li
                    class="<?= $langkah < $langkahSewa
                        ? 'lewat'
                        : ''
                    ?>"
                    <?= $langkah === $langkahSewa
                        ? 'aria-current="step"'
                        : ''
                    ?>
                >

                    <b>
                        <?= $langkah < $langkahSewa
                            ? '✓'
                            : $langkah
                        ?>
                    </b>

                    <?= e($teksLangkah) ?>

                </li>

            <?php endforeach; ?>

        </ol>

    </header>

<?php endif; ?>