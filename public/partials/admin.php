<?php

require_once __DIR__ . '/../../bootstrap.php';

if (
    empty($_SESSION['admin_id']) &&
    basename($_SERVER['SCRIPT_FILENAME']) !== 'admin-login.php'
) {
    header('Location: admin-login.php');
    exit;
}

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function tokenAdmin(): string
{
    return '<input type="hidden" name="csrf" value="'
        . e($_SESSION['csrf'])
        . '">';
}

function cekAdmin(): void
{
    $token = $_POST['csrf'] ?? null;

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf'], $token)
    ) {
        throw new DomainException(
            'Sesi formulir berakhir. Muat ulang halaman.'
        );
    }
}

function bukaAdmin(string $judul): void
{
    $file = basename($_SERVER['SCRIPT_NAME']);

    $login = $file === 'admin-login.php';

    $nama = trim(
        $_SESSION['admin_nama'] ?? 'Admin'
    );

    $css = basename($file, '.php');

    $js = $login
        ? 'reset-password'
        : 'admin';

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
            <?= e($judul) ?> · Admin CampGear
        </title>

        <link
            rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&amp;family=Plus+Jakarta+Sans:wght@400;500;700&amp;display=swap"
        >

        <?php foreach ([
            'dasar',
            'panel-admin',
            $css
        ] as $gaya): ?>

            <link
                rel="stylesheet"
                href="assets/css/<?= e($gaya) ?>.css?v=<?= filemtime(__DIR__ . "/../assets/css/$gaya.css") ?>"
            >

        <?php endforeach; ?>

        <script
            defer
            src="assets/js/<?= e($js) ?>.js?v=<?= filemtime(__DIR__ . "/../assets/js/$js.js") ?>"
        ></script>

    </head>

    <body class="<?= $login ? 'masuk' : 'panel-admin' ?>">

    <?php if (!$login): ?>


        <aside class="sisi">

            <a class="logo" href="admin-alat.php">
                CampGear
            </a>

            <small>Panel admin</small>

            <nav aria-label="Menu admin">

                <?php foreach ([

                    'admin-alat.php' => [
                        'Kelola Barang',
                        'M3 7l9-5 9 5v10l-9 5-9-5zM3 7l9 5 9-5M12 12v10'
                    ],

                    'admin-pesanan.php' => [
                        'Pesanan Masuk',
                        'M5 3h14v18l-3-2-4 2-4-2-3 2zM9 8h6M9 13h6'
                    ]

                ] as $url => [$teks, $ikon]): ?>

                    <a
                        href="<?= e($url) ?>"
                        <?= $file === $url
                            ? 'aria-current="page"'
                            : ''
                        ?>
                    >

                        <svg
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="<?= e($ikon) ?>"/>
                        </svg>

                        <?= e($teks) ?>

                    </a>

                <?php endforeach; ?>

            </nav>


            <div class="akun">

                <span><?= e($nama) ?></span>

                <a href="admin-keluar.php">
                    Keluar
                </a>

            </div>

        </aside>

    <?php endif; ?>

    <main>

        <?php if (!$login): ?>

            <header class="atas">

                <div>

                    <small>
                        Administrasi CampGear
                    </small>

                    <h1><?= e($judul) ?></h1>

                </div>

                <a
                    href="index.php"
                    target="_blank"
                    rel="noopener"
                >
                    Lihat katalog
                </a>

            </header>

        <?php endif;

}

function ringkasan(array $angka): void
{
    echo '<div class="stat">';

    foreach ($angka as $teks => $nilai) {

        echo '<div><span>'
            . e($teks)
            . '</span><b>'
            . (int) $nilai
            . '</b></div>';
    }

    echo '</div>';
}

function filterAdmin(
    string $petunjuk,
    array $opsi
): void {

    ?>

    <div class="filter-admin" hidden>

        <input
            id="cari"
            type="search"
            placeholder="<?= e($petunjuk) ?>"
            aria-label="<?= e($petunjuk) ?>"
        >

        <select
            id="saring"
            aria-label="Filter daftar"
        >

            <?php foreach ($opsi as $nilai => $teks): ?>

                <option value="<?= e((string) $nilai) ?>">
                    <?= e($teks) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <span id="jumlah" role="status"></span>

    </div>

    <p id="kosong" class="panel" hidden>

        Tidak ada hasil.
        Coba kata kunci atau filter lain.

    </p>

    <?php
}

function tutupAdmin(): void
{
    echo '</main></body></html>';
}