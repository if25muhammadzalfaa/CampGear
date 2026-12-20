<?php

class PelangganRepository
{
    public function __construct(private PDO $pdo) {}

    public function daftar(Pelanggan $pelanggan, string $sandi): int
    {
        if (!preg_match('/^.{1,100}$/usD', $pelanggan->getNama())
            || strlen($pelanggan->getEmail()) > 100) {
            throw new InvalidArgumentException(
                'Nama dan email masing-masing maksimal 100 karakter.'
            );
        }

        if (!preg_match('/^.{8,}$/usD', $sandi)
            || strlen($sandi) > 72
            || str_contains($sandi, "\0")) {
            throw new InvalidArgumentException(
                'Gunakan kata sandi minimal 8 karakter dan maksimal 72 byte.'
            );
        }

        $stmt = $this->pdo->prepare(
            'INSERT INTO pelanggan (nama, email, no_hp, password_hash)
             VALUES (?, ?, ?, ?)'
        );

        try {
            $stmt->execute([
                $pelanggan->getNama(),
                $pelanggan->getEmail(),
                $pelanggan->getNoHp(),
                password_hash($sandi, PASSWORD_DEFAULT),
            ]);
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                throw new DomainException(
                    'Email ini sudah terdaftar. Silakan masuk dengan akunmu.'
                );
            }
            throw $e;
        }

        return (int) $this->pdo->lastInsertId();
    }

    public function periksaLogin(string $email, string $sandi): ?int
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_pelanggan, password_hash
             FROM pelanggan WHERE email_akun = ?'
        );
        $stmt->execute([strtolower(trim($email))]);
        $akun = $stmt->fetch();

        if (!$akun || strlen($sandi) > 72 || str_contains($sandi, "\0")
            || !password_verify($sandi, $akun['password_hash'])) {
            return null;
        }

        return (int) $akun['id_pelanggan'];
    }

    public function cariAkun(int $id): ?Pelanggan
    {
        $stmt = $this->pdo->prepare(
            'SELECT id_pelanggan, nama, email, no_hp
             FROM pelanggan
             WHERE id_pelanggan = ? AND password_hash IS NOT NULL'
        );
        $stmt->execute([$id]);
        $akun = $stmt->fetch();

        if (!$akun) {
            return null;
        }

        return new Pelanggan(
            (int) $akun['id_pelanggan'],
            $akun['nama'],
            $akun['email'],
            $akun['no_hp']
        );
    }
}