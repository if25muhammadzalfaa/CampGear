<?php

final class PembatasLogin
{
    private const PERIODE = 600;
    private const JEDA = 60;

    public function __construct(private PDO $db)
    {
    }

    public function coba(
        string $role,
        string $email,
        callable $cek
    ): int|array {

        $email = strtolower(trim($email));

        $ip = $_SERVER['REMOTE_ADDR'] ?? 'lokal';

        $akun = hash(
            'sha256',
            "akun|$role|$email"
        );

        $jaringan = hash(
            'sha256',
            "ip|$role|$ip"
        );

        $batas = [
            $jaringan => 30,
            $akun => 5
        ];

        $data = [];
        $jumlah = [];
        $tunggu = 0;

        if (random_int(1, 50) === 1) {

            $this->db->prepare(
                'DELETE FROM batas_login
                 WHERE sampai <= ?
                 LIMIT 200'
            )->execute([time()]);
        }

        $this->db->beginTransaction();

        try {

            $buat = $this->db->prepare(
                'INSERT INTO batas_login (kunci)
                 VALUES (?)
                 ON DUPLICATE KEY UPDATE
                 kunci = kunci'
            );

            $baca = $this->db->prepare(
                'SELECT gagal, sampai
                 FROM batas_login
                 WHERE kunci = ?
                 FOR UPDATE'
            );

            foreach (array_keys($batas) as $kunci) {

                $buat->execute([$kunci]);

                $baca->execute([$kunci]);

                $data[$kunci] = $baca->fetch(
                    PDO::FETCH_ASSOC
                );
            }

            $now = time();

            foreach ($batas as $kunci => $maks) {

                $sampai = (int) $data[$kunci]['sampai'];

                $gagal = $sampai > $now
                    ? (int) $data[$kunci]['gagal']
                    : 0;

                $jumlah[$kunci] = $gagal;

                if ($gagal >= $maks) {

                    $tunggu = max(
                        $tunggu,
                        $sampai - $now
                    );
                }
            }

            if ($tunggu > 0) {

                $this->db->rollBack();

            } else {

                $hasil = strlen($email) <= 100
                    && filter_var(
                        $email,
                        FILTER_VALIDATE_EMAIL
                    )
                    ? $cek($email)
                    : null;

                if ($hasil !== null) {

                    $this->db->prepare(
                        'DELETE FROM batas_login
                         WHERE kunci = ?
                         OR (
                            kunci = ?
                            AND gagal = 0
                         )'
                    )->execute([
                        $akun,
                        $jaringan
                    ]);

                    $this->db->commit();

                    return $hasil;
                }

                $simpan = $this->db->prepare(
                    'UPDATE batas_login
                     SET gagal = ?,
                         sampai = ?
                     WHERE kunci = ?'
                );

                $now = time();

                foreach ($batas as $kunci => $maks) {

                    $n = $jumlah[$kunci] + 1;

                    $akhir = $n === 1
                        ? $now + self::PERIODE
                        : (int) $data[$kunci]['sampai'];

                    if ($n >= $maks) {

                        $akhir = $now + self::JEDA;

                        $tunggu = self::JEDA;
                    }

                    $simpan->execute([
                        $n,
                        $akhir,
                        $kunci
                    ]);
                }

                $this->db->commit();
            }

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {

                $this->db->rollBack();
            }

            throw $e;
        }

        if ($tunggu > 0) {

            http_response_code(429);

            header('Retry-After: ' . $tunggu);

            throw new DomainException(
                "Terlalu banyak percobaan masuk. "
                . "Coba lagi dalam $tunggu detik."
            );
        }

        throw new DomainException(
            'Email atau kata sandi salah.'
        );
    }
}