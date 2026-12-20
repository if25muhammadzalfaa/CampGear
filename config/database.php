<?php

class Database
{
    private static ?PDO $koneksi = null;

    public static function koneksi(): PDO
    {
        if (self::$koneksi !== null) {
            return self::$koneksi;
        }

        $file = dirname(__DIR__) . '/.env';

        $env = is_readable($file)
            ? @parse_ini_file(
                $file,
                false,
                INI_SCANNER_RAW
            )
            : false;

        if (
            !is_array($env) ||
            empty($env['DB_HOST']) ||
            empty($env['DB_NAME']) ||
            empty($env['DB_USERNAME'])
        ) {
            throw new RuntimeException(
                'Konfigurasi database belum lengkap.'
            );
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $env['DB_HOST'],
            $env['DB_PORT'] ?? 3306,
            $env['DB_NAME'],
            $env['DB_CHARSET'] ?? 'utf8mb4'
        );

        try {
            self::$koneksi = new PDO(
                $dsn,
                $env['DB_USERNAME'],
                $env['DB_PASSWORD'] ?? '',
                [
                    PDO::ATTR_ERRMODE =>
                        PDO::ERRMODE_EXCEPTION,

                    PDO::ATTR_DEFAULT_FETCH_MODE =>
                        PDO::FETCH_ASSOC,

                    PDO::ATTR_EMULATE_PREPARES =>
                        false,
                ]
            );

        } catch (PDOException $e) {

            error_log(
                'Koneksi database gagal. Kode '
                . $e->getCode()
            );

            throw new RuntimeException(
                'Koneksi database gagal.'
            );
        }

        return self::$koneksi;
    }
}