<?php

use PHPMailer\PHPMailer\PHPMailer;

require __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../vendor/autoload.php';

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

$urlForm = 'lupa-password.php' . $query;



if (isset($_SESSION['pelanggan_id'])) {

    header('Location: ' . $urlLogin, true, 303);

    exit;
}



function urlResetCampGear(): string
{
    $url = rtrim(
        trim(envCampGear('APP_URL')),
        '/'
    );

    $lokal = envCampGear('APP_ENV') === 'local';

    $skema = $lokal
        ? ['http', 'https']
        : ['https'];

    if (
        !filter_var($url, FILTER_VALIDATE_URL) ||
        !in_array(
            parse_url($url, PHP_URL_SCHEME),
            $skema,
            true
        ) ||
        parse_url($url, PHP_URL_USER) !== null ||
        strpbrk($url, '?#') !== false
    ) {

        throw new RuntimeException(
            'APP_URL tidak valid.'
        );
    }

    return $url . '/reset-password.php';
}



function kirimEmailReset(
    string $email,
    string $tautan
): void {

    $mail = new PHPMailer(true);


    $mail->isSMTP();

    $mail->Host = trim(
        envCampGear('MAIL_HOST')
    );

    $mail->Port = (int) envCampGear(
        'MAIL_PORT'
    );

    $mail->SMTPAuth = true;

    $mail->Username = trim(
        envCampGear('MAIL_USERNAME')
    );

    $mail->Password = trim(
        envCampGear('MAIL_PASSWORD')
    );

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

    $mail->Timeout = 15;

    $mail->CharSet = PHPMailer::CHARSET_UTF8;



    if (
        $mail->Host === '' ||
        $mail->Port < 1 ||
        $mail->Username === '' ||
        $mail->Password === '' ||
        strtolower(
            trim(envCampGear('MAIL_ENCRYPTION'))
        ) !== 'tls'
    ) {

        throw new RuntimeException(
            'Cek konfigurasi SMTP.'
        );
    }



    $mail->setFrom(
        trim(envCampGear('MAIL_FROM_ADDRESS')),
        trim(envCampGear('MAIL_FROM_NAME', 'CampGear'))
    );



    $mail->addAddress($email);



    $mail->Subject = 'Atur ulang kata sandi CampGear';

    $mail->isHTML(true);

    $link = e($tautan);



    $mail->Body = <<<HTML
    <div style="
        font-family:Arial,sans-serif;
        color:#193e30;
        line-height:1.6;
    ">

        <h2>Atur ulang kata sandi CampGear</h2>

        <p>
            Tautan ini berlaku selama 15 menit
            dan hanya bisa digunakan sekali.
        </p>

        <p>
            <a
                href="{$link}"
                style="
                    display:inline-block;
                    padding:12px 20px;
                    background:#22533e;
                    color:white;
                    border-radius:8px;
                    text-decoration:none;
                "
            >
                Buat kata sandi baru
            </a>
        </p>

        <p>
            Jika tombol tidak berfungsi,
            salin alamat ini ke browser.
        </p>

        <p style="word-break:break-all">
            {$link}
        </p>

        <p>
            Jangan bagikan tautan ini.
            Abaikan email ini jika Anda tidak
            meminta perubahan kata sandi.
        </p>

    </div>
    HTML;



    $mail->AltBody =
        "Buat kata sandi baru di CampGear\n\n"
        . $tautan
        . "\n\nTautan berlaku 15 menit dan hanya bisa digunakan sekali. "
        . "Abaikan email ini jika Anda tidak meminta perubahan kata sandi.";



    $mail->send();
}



$email = '';

$error = '';

$cekEmail = !empty(
    $_SESSION['reset_diminta']
);

unset($_SESSION['reset_diminta']);



if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $cekEmail = false;

    $email = is_string($_POST['email'] ?? null)
        ? trim($_POST['email'])
        : '';



    if (!tokenPelangganValid()) {

        http_response_code(403);

        $error = 'Sesi formulir berakhir. Silakan coba lagi.';

    } elseif (
        strlen($email) > 100 ||
        !filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        )
    ) {

        $error = 'Masukkan alamat email yang valid.';

    } else {

        $mulai = microtime(true);

        $_SESSION['reset_diminta'] = true;

        session_write_close();

        header(
            'Location: ' . $urlForm,
            true,
            303
        );

        if (function_exists('fastcgi_finish_request')) {
            fastcgi_finish_request();
        }

        $tahap = 'pembuatan tautan';

        try {


            $urlReset = urlResetCampGear();



            $repo = new ResetPasswordRepository(
                Database::koneksi()
            );



            $data = str_ends_with(
                strtolower($email),
                '.test'
            )
                ? null
                : $repo->buatToken($email);



            if ($data !== null) {

                $parameter = [
                    'token' => $data['token']
                ] + $pilihan;

                $tautan = $urlReset
                    . '?'
                    . http_build_query($parameter);



                $tahap = 'pengiriman email';

                kirimEmailReset(
                    $data['email'],
                    $tautan
                );
            }

        } catch (Throwable $e) {


            error_log(
                'CampGear gagal pada tahap '
                . $tahap
                . ' ('
                . get_class($e)
                . ').'
            );
        }



        $durasi = (int) (
            (microtime(true) - $mulai) * 1000000
        );

        usleep(
            max(0, 400000 - $durasi)
        );

        exit;
    }
}



$judul = 'Lupa kata sandi';

require __DIR__ . '/partials/header.php';

?>


<section class="panel akun-panel akun-reset">

    <?php if ($cekEmail): ?>


        <h1>Cek email</h1>

        <p role="status">

            Jika email terdaftar, kami akan mengirim
            tautan untuk membuat kata sandi baru.

        </p>

        <p>

            Tautan berlaku
            <strong>15 menit</strong>.

            Periksa juga folder spam.

        </p>

        <p>

            Belum menerima email?

            Tunggu 60 detik sebelum mencoba lagi.

        </p>


        <a
            class="tombol sekunder akun-kirim"
            href="<?= e($urlForm) ?>"
        >

            Minta tautan lagi

        </a>

    <?php else: ?>


        <h1>Lupa kata sandi?</h1>

        <p>

            Masukkan email yang digunakan
            saat mendaftar di CampGear.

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
            action="<?= e($urlForm) ?>"
        >


            <input
                type="hidden"
                name="csrf"
                value="<?= e(tokenPelanggan()) ?>"
            >


            <label for="email">

                Email

                <input
                    type="email"
                    id="email"
                    name="email"
                    autocomplete="email"
                    placeholder="nama@email.com"
                    maxlength="100"
                    value="<?= e($email) ?>"
                    required
                >

            </label>


            <button
                type="submit"
                class="akun-kirim"
            >

                Kirim tautan reset

            </button>

        </form>

    <?php endif; ?>


    <p class="akun-ganti">

        <a href="<?= e($urlLogin) ?>">

            Kembali ke halaman masuk

        </a>

    </p>

</section>

<?php require __DIR__ . '/partials/footer.php'; ?>