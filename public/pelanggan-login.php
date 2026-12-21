<?php

require __DIR__ . '/../bootstrap.php';

header('Cache-Control: no-store');

$daftar = ($_GET['mode'] ?? '') === 'daftar';

$dariSewa = ($_GET['sewa'] ?? '') === '1';

$pilihan = $dariSewa
    ? pilihanSewa($_GET)
    : [];

$tujuan = $dariSewa
    ? 'sewa.php'
    : 'index.php';

if ($pilihan) {

    $tujuan .= '?' . http_build_query($pilihan);
}

if (isset($_SESSION['pelanggan_id'])) {

    header(
        'Location: ' . $tujuan,
        true,
        303
    );

    exit;
}

$parameter = $dariSewa
    ? ['sewa' => 1] + $pilihan
    : [];

$tautanLupa = 'lupa-password.php';

if ($parameter) {

    $tautanLupa .= '?'
        . http_build_query($parameter);
}

if (!$daftar) {

    $parameter['mode'] = 'daftar';
}

$tautanGanti = 'pelanggan-login.php';

if ($parameter) {

    $tautanGanti .= '?'
        . http_build_query($parameter);
}

$nama = '';
$email = '';
$noHp = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!tokenPelangganValid()) {

        http_response_code(403);

        $error = 'Sesi formulir berakhir. Silakan isi kembali.';

    } else {

        $nama = is_string($_POST['nama'] ?? null)
            ? trim($_POST['nama'])
            : '';

        $email = is_string($_POST['email'] ?? null)
            ? trim($_POST['email'])
            : '';

        $noHp = is_string($_POST['no_hp'] ?? null)
            ? trim($_POST['no_hp'])
            : '';

        $sandi = is_string($_POST['password'] ?? null)
            ? $_POST['password']
            : '';

        try {

            $db = Database::koneksi();

            $repo = new PelangganRepository($db);

            if ($daftar) {

                $pelanggan = new Pelanggan(
                    null,
                    $nama,
                    $email,
                    $noHp
                );

                $id = $repo->daftar(
                    $pelanggan,
                    $sandi
                );

            } else {

                $pembatas = new PembatasLogin($db);

                $id = $pembatas->coba(
                    'pelanggan',
                    $email,
                    static fn($alamat) =>
                        $repo->periksaLogin(
                            $alamat,
                            $sandi
                        )
                );
            }

            session_regenerate_id(true);

            unset(
                $_SESSION['csrf_pelanggan'],
                $_SESSION['reset_sandi'],
                $_SESSION['reset_diminta'],
                $_SESSION['reset_berhasil'],
                $_SESSION['sukses'],
                $_SESSION['error']
            );

            $_SESSION['pelanggan_id'] = $id;

            header(
                'Location: ' . $tujuan,
                true,
                303
            );

            exit;

        } catch (LogicException $e) {

            $error = $e->getMessage();

        } catch (Throwable $e) {

            error_log(
                'CampGear akun pelanggan '
                . get_class($e)
            );

            $error = 'Akun belum dapat diproses. Silakan coba lagi.';
        }
    }
}

$judul = $daftar
    ? 'Daftar pelanggan'
    : 'Masuk pelanggan';

include __DIR__ . '/partials/header.php';

?>

<section class="panel akun-panel">

    <h1>

        <?= $daftar
            ? 'Buat akun CampGear'
            : 'Masuk ke CampGear'
        ?>

    </h1>

    <?php if ($dariSewa): ?>

        <p>

            <?= $daftar
                ? 'Buat akun untuk melanjutkan penyewaan alat.'
                : 'Masuk untuk melanjutkan penyewaan alat.'
            ?>

        </p>

    <?php endif; ?>

    <?php if ($error !== ''): ?>

        <p
            class="alert"
            role="alert"
        >

            <?= e($error) ?>

        </p>

    <?php endif; ?>

    <form method="post">

        <input
            type="hidden"
            name="csrf"
            value="<?= e(tokenPelanggan()) ?>"
        >

        <?php if ($daftar): ?>

            <label>

                Nama lengkap

                <input
                    type="text"
                    name="nama"
                    autocomplete="name"
                    maxlength="100"
                    value="<?= e($nama) ?>"
                    required
                >

            </label>

        <?php endif; ?>

        <label>

            Email

            <input
                type="email"
                name="email"
                maxlength="100"
                autocomplete="<?= $daftar
                    ? 'email'
                    : 'username'
                ?>"
                value="<?= e($email) ?>"
                required
            >

        </label>

        <?php if ($daftar): ?>

            <label>

                Nomor HP

                <input
                    type="tel"
                    name="no_hp"
                    autocomplete="tel"
                    pattern="[+]?[0-9]{9,15}"
                    maxlength="16"
                    placeholder="081234567890"
                    value="<?= e($noHp) ?>"
                    required
                >

            </label>

        <?php endif; ?>

        <label for="sandi">

            Kata sandi

        </label>

        <div class="akun-sandi">

            <input
                id="sandi"
                type="password"
                name="password"
                autocomplete="<?= $daftar
                    ? 'new-password'
                    : 'current-password'
                ?>"
                <?= $daftar
                    ? 'minlength="8" aria-describedby="petunjuk-sandi"'
                    : ''
                ?>
                required
            >

            <button
                type="button"
                id="lihat-sandi"
                data-lihat-sandi
                aria-controls="sandi"
                hidden
            >

                Lihat

            </button>

        </div>

        <?php if ($daftar): ?>

            <small id="petunjuk-sandi">

                Minimal 8 karakter, maksimal 72 byte.

            </small>

        <?php else: ?>

            <a
                class="lupa-sandi"
                href="<?= e($tautanLupa) ?>"
            >

                Lupa kata sandi?

            </a>

        <?php endif; ?>

        <button
            type="submit"
            class="akun-kirim"
        >

            <?= $daftar
                ? 'Buat akun'
                : 'Masuk'
            ?>

        </button>

    </form>

    <p class="akun-ganti">

        <?= $daftar
            ? 'Sudah punya akun?'
            : 'Belum punya akun?'
        ?>

        <a href="<?= e($tautanGanti) ?>">

            <?= $daftar
                ? 'Masuk'
                : 'Daftar sekarang'
            ?>

        </a>

    </p>

</section>

<script
    defer
    src="assets/js/reset-password.js"
></script>

<?php include __DIR__ . '/partials/footer.php'; ?>