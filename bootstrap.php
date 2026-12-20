<?php


ini_set('display_errors', '0');
ini_set('log_errors', '1');

error_reporting(E_ALL);

set_exception_handler(static function (Throwable $e): void {

    error_log(sprintf(
        'CampGear | %s di %s baris %d',
        get_class($e),
        basename($e->getFile()),
        $e->getLine()
    ));

    if (!headers_sent()) {
        http_response_code(500);

        header(
            'Content-Type: text/plain; charset=UTF-8'
        );
    }

    echo 'Terjadi kesalahan pada sistem. Silakan coba lagi.';
});



function envCampGear(
    string $kunci,
    string $default = ''
): string {

    static $data = null;

    if ($data === null) {

        $file = __DIR__ . '/.env';

        $data = is_readable($file)
            ? @parse_ini_file(
                $file,
                false,
                INI_SCANNER_RAW
            )
            : false;

        if (!is_array($data)) {
            throw new RuntimeException(
                'File .env tidak dapat dibaca.'
            );
        }
    }

    return $data[$kunci] ?? $default;
}




if (
    envCampGear('APP_ENV', 'production') === 'local' &&
    filter_var(
        envCampGear('APP_DEBUG', 'false'),
        FILTER_VALIDATE_BOOLEAN
    )
) {
    restore_exception_handler();

    ini_set('display_errors', '1');
}



date_default_timezone_set(
    envCampGear(
        'APP_TIMEZONE',
        'Asia/Jakarta'
    )
);



if (session_status() === PHP_SESSION_NONE) {

    $https = !empty($_SERVER['HTTPS'])
        && strtolower($_SERVER['HTTPS']) !== 'off';

    $aman = $https || str_starts_with(
        strtolower(envCampGear('APP_URL')),
        'https://'
    );

    $sesiAktif = session_start([

        'use_strict_mode' => 1,

        'use_only_cookies' => 1,

        'cookie_httponly' => 1,

        'cookie_secure' => (int) $aman,

        'cookie_samesite' => 'Lax',

        'cookie_lifetime' => 0,

    ]);

    if (!$sesiAktif) {
        throw new RuntimeException(
            'Sesi gagal dimulai.'
        );
    }
}



require_once __DIR__ . '/config/database.php';




spl_autoload_register(
    static function (string $kelas): void {

        $folderKelas = glob(
            __DIR__ . '/src/*',
            GLOB_ONLYDIR
        ) ?: [];

        foreach ($folderKelas as $folder) {

            $file = $folder . '/' . $kelas . '.php';

            if (is_file($file)) {

                require_once $file;

                return;
            }
        }
    }
);



function e(string $teks): string
{
    return htmlspecialchars(
        $teks,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}



function rupiah(float $angka): string
{
    return 'Rp' . number_format(
        $angka,
        0,
        ',',
        '.'
    );
}



require_once __DIR__ . '/src/proses/sesi_pelanggan.php';