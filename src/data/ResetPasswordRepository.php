<?php

class ResetPasswordRepository
{
    public function __construct(private PDO $pdo) {}


    public function buatToken(string $email): ?array
    {
        $email = strtolower(trim($email));

        if (
            strlen($email) > 100 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            return null;
        }

        $this->pdo->beginTransaction();

        try {


            $st = $this->pdo->prepare(
                'SELECT
                    p.id_pelanggan,
                    p.email,
                    r.dibuat_pada
                 FROM pelanggan p
                 LEFT JOIN reset_password r
                    ON r.id_pelanggan = p.id_pelanggan
                 WHERE p.email_akun = ?
                 AND (
                    r.id_pelanggan IS NULL
                    OR r.dibuat_pada <= NOW() - INTERVAL 60 SECOND
                 )
                 FOR UPDATE'
            );

            $st->execute([$email]);

            $akun = $st->fetch(PDO::FETCH_ASSOC);

            if (!$akun) {

                $this->pdo->rollBack();

                return null;
            }


            $token = bin2hex(random_bytes(32));


            $hash = hash('sha256', $token);


            if ($akun['dibuat_pada'] === null) {

                $st = $this->pdo->prepare(
                    'INSERT INTO reset_password (
                        token_hash,
                        id_pelanggan
                    )
                    VALUES (?, ?)'
                );

            } else {


                $st = $this->pdo->prepare(
                    'UPDATE reset_password
                     SET token_hash = ?,
                         dibuat_pada = NOW(),
                         digunakan_pada = NULL
                     WHERE id_pelanggan = ?'
                );
            }

            $st->execute([
                $hash,
                $akun['id_pelanggan']
            ]);

            $this->pdo->commit();

            return [
                'email' => $akun['email'],
                'token' => $token
            ];

        } catch (Throwable $e) {

            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }


    public function tokenValid(string $token): bool
    {

        if (!preg_match('/^[a-f0-9]{64}$/D', $token)) {
            return false;
        }


        $st = $this->pdo->prepare(
            'SELECT 1
             FROM reset_password r
             JOIN pelanggan p
                ON p.id_pelanggan = r.id_pelanggan
             WHERE r.token_hash = ?
             AND r.digunakan_pada IS NULL
             AND r.kedaluwarsa_pada > NOW()
             AND p.password_hash IS NOT NULL'
        );

        $st->execute([
            hash('sha256', $token)
        ]);

        return $st->fetchColumn() !== false;
    }


    public function resetPassword(
        string $token,
        string $sandiBaru
    ): bool {


        if (!$this->tokenValid($token)) {
            return false;
        }


        if (
            strlen($sandiBaru) > 72 ||
            str_contains($sandiBaru, "\0") ||
            !preg_match('/^.{8,}$/usD', $sandiBaru)
        ) {
            throw new InvalidArgumentException(
                'Gunakan kata sandi minimal 8 karakter dan maksimal 72 byte.'
            );
        }


        $st = $this->pdo->prepare(
            'UPDATE pelanggan p
             JOIN reset_password r
                ON r.id_pelanggan = p.id_pelanggan
             SET p.password_hash = ?,
                 r.digunakan_pada = NOW()
             WHERE r.token_hash = ?
             AND r.digunakan_pada IS NULL
             AND r.kedaluwarsa_pada > NOW()
             AND p.password_hash IS NOT NULL'
        );

        $st->execute([
            password_hash(
                $sandiBaru,
                PASSWORD_DEFAULT
            ),

            hash('sha256', $token)
        ]);

        return $st->rowCount() > 0;
    }
}