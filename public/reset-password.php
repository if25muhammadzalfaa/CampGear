<?php

require __DIR__ . '/../bootstrap.php';

header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');
header('X-Robots-Tag: noindex, nofollow');


$pilihan = ($_GET['sewa'] ?? '') === '1'
    ? ['sewa' => 1] + pilihanSewa($_GET)
    : [];

$query = $pilihan
    ? '?' . http_build_query($pilihan)
    : '';

$urlLogin = 'pelanggan-login.php' . $query;

$urlLupa = 'lupa-password.php' . $query;

$urlReset = 'reset-password.php' . $query;


if (isset($_SESSION['pelanggan_id'])) {

    header('Location: ' . $urlLogin, true, 303);

    exit;
}


$post = $_SERVER['REQUEST_METHOD'] === 'POST';

$idForm = is_string($_GET['form'] ?? null)
    ? $_GET['form']
    : '';

$berhasil = !$post
    && !isset($_GET['token'])
    && !isset($_GET['form'])
    && !empty($_SESSION['reset_berhasil']);

unset($_SESSION['reset_berhasil']);

$valid = false;

$gangguan = false;

$error = '';


try {

    if (!$berhasil) {

        $repo = new ResetPasswordRepository(
            Database::koneksi()
        );


        if (!$post && isset($_GET['token'])) {

            $token = is_string($_GET['token'])
                ? $_GET['token']
                : '';

            if ($repo->tokenValid($token)) {

                session_regenerate_id(true);

                unset($_SESSION['csrf_pelanggan']);


                $idForm = bin2hex(random_bytes(16));


                $_SESSION['reset_sandi'] = [
                    'id' => $idForm,
                    'token' => $token
                ];


                $urlReset = 'reset-password.php?'
                    . http_build_query(
                        ['form' => $idForm] + $pilihan
                    );
            }

            header('Location: ' . $urlReset, true, 303);

            exit;
        }


        $sesi = $_SESSION['reset_sandi'] ?? null;

        if ($sesi && $idForm === $sesi['id']) {

            $token = $sesi['token'];

            $valid = $repo->tokenValid($token);


            if ($valid && $post) {

                $sandi = is_string($_POST['password'] ?? null)
                    ? $_POST['password']
                    : '';

                $konfirmasi = is_string($_POST['konfirmasi'] ?? null)
                    ? $_POST['konfirmasi']
                    : '';


                if (!tokenPelangganValid()) {

                    http_response_code(403);

                    $error = 'Sesi formulir berubah. Silakan coba lagi.';

                } elseif (
                    $sandi === '' ||
                    $konfirmasi === ''
                ) {

                    $error = 'Isi kedua kolom kata sandi.';

                } elseif ($sandi !== $konfirmasi) {

                    $error = 'Konfirmasi kata sandi belum cocok.';

                } elseif (
                    $repo->resetPassword($token, $sandi)
                ) {


                    unset(
                        $_SESSION['reset_sandi'],
                        $_SESSION['csrf_pelanggan']
                    );

                    session_regenerate_id(true);

                    $_SESSION['reset_berhasil'] = true;

                    header(
                        'Location: ' . $urlReset,
                        true,
                        303
                    );

                    exit;

                } else {

                    $valid = false;
                }
            }


            if (!$valid) {

                unset($_SESSION['reset_sandi']);
            }
        }
    }

} catch (InvalidArgumentException $e) {

    $error = $e->getMessage();

} catch (Throwable $e) {

    http_response_code(503);

    $gangguan = true;

    error_log(
        'CampGear: reset kata sandi gagal ('
        . get_class($e)
        . ').'
    );
}


if (!$berhasil && !$valid && !$gangguan) {

    http_response_code(410);
}


$judul = 'Atur ulang kata sandi';

include __DIR__ . '/partials/header.php';

?>


<section class="panel akun-panel akun-reset">

    <?php if ($berhasil): ?>


        <h1>
            Kata sandi berhasil diubah
        </h1>

        <p role="status">

            Silakan masuk dengan kata sandi baru.

        </p>

        <a
            class="tombol akun-kirim"
            href="<?= e($urlLogin) ?>"
        >

            Masuk ke CampGear

        </a>

    <?php elseif ($gangguan): ?>


        <h1>
            Terjadi gangguan
        </h1>

        <p
            class="alert"
            role="alert"
        >

            Coba buka kembali tautan di email
            beberapa saat lagi.

        </p>

    <?php elseif (!$valid): ?>


        <h1>
            Tautan tidak berlaku
        </h1>

        <p>

            Tautan mungkin sudah digunakan
            atau kedaluwarsa.

            Buka tautan dari email terbaru
            atau minta tautan baru.

        </p>

        <a
            class="tombol akun-kirim"
            href="<?= e($urlLupa) ?>"
        >

            Minta tautan baru

        </a>

    <?php else: ?>


        <h1>
            Buat kata sandi baru
        </h1>

        <p>

            Pilih kata sandi yang mudah diingat
            dan sulit ditebak.

        </p>


        <?php if ($error !== ''): ?>

            <p
                class="alert"
                role="alert"
            >

                <?= e($error) ?>

            </p>

        <?php endif; ?>

        <form
            method="post"
            id="form-reset"
        >


            <input
                type="hidden"
                name="csrf"
                value="<?= e(tokenPelanggan()) ?>"
            >


            <label for="sandi-baru">

                Kata sandi baru

            </label>

            <div class="akun-sandi">

                <input
                    type="password"
                    id="sandi-baru"
                    name="password"
                    autocomplete="new-password"
                    minlength="8"
                    aria-describedby="petunjuk-sandi"
                    required
                >

                <button
                    type="button"
                    data-lihat-sandi
                    aria-controls="sandi-baru"
                    hidden
                >

                    Lihat

                </button>

            </div>

            <small id="petunjuk-sandi">

                Minimal 8 karakter, maksimal 72 byte.

            </small>


            <label for="konfirmasi">

                Konfirmasi kata sandi

            </label>

            <div class="akun-sandi">

                <input
                    type="password"
                    id="konfirmasi"
                    name="konfirmasi"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >

                <button
                    type="button"
                    data-lihat-sandi
                    aria-controls="konfirmasi"
                    hidden
                >

                    Lihat

                </button>

            </div>


            <button
                type="submit"
                class="akun-kirim"
            >

                Simpan kata sandi baru

            </button>

        </form>

    <?php endif; ?>


    <?php if (!$berhasil): ?>

        <p class="akun-ganti">

            <a href="<?= e($urlLogin) ?>">

                Kembali ke halaman masuk

            </a>

        </p>

    <?php endif; ?>

</section>


<?php if (
    is_file(__DIR__ . '/assets/js/reset-password.js')
): ?>

    <script
        defer
        src="assets/js/reset-password.js"
    ></script>

<?php endif; ?>


<?php include __DIR__ . '/partials/footer.php'; ?>