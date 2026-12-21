<?php

require __DIR__ . '/partials/admin.php';

header('Cache-Control: no-store');

if (!empty($_SESSION['admin_id'])) {

    header('Location: admin-alat.php', true, 303);

    exit;
}

$error = '';

$email = is_string($_POST['email'] ?? null)
    ? trim($_POST['email'])
    : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        cekAdmin();

        $db = Database::koneksi();

        $sandi = $_POST['password'] ?? '';

        $pembatas = new PembatasLogin($db);

        $admin = $pembatas->coba(
            'admin',
            $email,
            static function ($alamat) use ($db, $sandi) {

                $st = $db->prepare(
                    'SELECT
                        id_admin,
                        nama,
                        password_hash
                     FROM admin
                     WHERE email = ?'
                );

                $st->execute([$alamat]);

                $akun = $st->fetch(PDO::FETCH_ASSOC);

                if (
                    !$akun ||
                    !is_string($sandi) ||
                    str_contains($sandi, "\0") ||
                    !password_verify(
                        $sandi,
                        $akun['password_hash']
                    )
                ) {
                    return null;
                }

                return $akun;
            }
        );

        session_regenerate_id(true);

        $_SESSION['admin_id'] =
            (int) $admin['id_admin'];

        $_SESSION['admin_nama'] =
            $admin['nama'];

        $_SESSION['csrf'] =
            bin2hex(random_bytes(32));

        header(
            'Location: admin-alat.php',
            true,
            303
        );

        exit;

    } catch (DomainException $e) {

        $error = $e->getMessage();

    } catch (Throwable $e) {

        error_log(
            'CampGear login admin '
            . get_class($e)
        );

        $error = 'Gagal masuk. Silakan coba lagi.';
    }
}

bukaAdmin('Masuk Admin');

?>

<section class="akses">

    <div class="ilustrasi">

        <a class="logo" href="index.php">
            CampGear
        </a>

    </div>

    <form method="post">

        <?= tokenAdmin() ?>

        <small>Panel admin</small>

        <h1>Masuk ke CampGear</h1>

        <p>
            Kelola perlengkapan dan pesanan sewa.
        </p>

        <?php if ($error !== ''): ?>

            <div class="alert" role="alert">

                <?= e($error) ?>

            </div>

        <?php endif; ?>

        <label for="email">
            Email admin
        </label>

        <input
            id="email"
            name="email"
            type="email"
            autocomplete="username"
            maxlength="100"
            value="<?= e($email) ?>"
            required
        >

        <label for="sandi">
            Kata sandi
        </label>

        <div class="sandi">

            <input
                id="sandi"
                name="password"
                type="password"
                autocomplete="current-password"
                required
            >

            <button
                type="button"
                data-lihat-sandi
                aria-controls="sandi"
                hidden
            >
                Lihat
            </button>

        </div>

        <button type="submit">
            Masuk
        </button>

        <a href="index.php">
            Kembali ke katalog
        </a>

    </form>

</section>

<?php tutupAdmin(); ?>