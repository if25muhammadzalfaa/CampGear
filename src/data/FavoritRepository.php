<?php

class FavoritRepository
{
    public function __construct(private PDO $pdo) {}


    public function daftar(int $akun): array
    {
        $st = $this->pdo->prepare(
            'SELECT f.id_alat
             FROM favorit_alat f
             JOIN alat a ON a.id_alat = f.id_alat
             WHERE f.id_pelanggan = ?
             AND a.aktif = 1'
        );

        $st->execute([$akun]);

        return array_fill_keys(
            $st->fetchAll(PDO::FETCH_COLUMN),
            true
        );
    }


    public function atur(
        int $akun,
        int $alat,
        bool $simpan
    ): void {

        if ($simpan) {

            $st = $this->pdo->prepare(
                'INSERT INTO favorit_alat (
                    id_pelanggan,
                    id_alat
                 )
                 SELECT ?, a.id_alat
                 FROM alat a
                 WHERE a.id_alat = ?
                 AND a.aktif = 1
                 ON DUPLICATE KEY UPDATE id_pelanggan = ?'
            );

            $st->execute([
                $akun,
                $alat,
                $akun
            ]);

        } else {

            $st = $this->pdo->prepare(
                'DELETE FROM favorit_alat
                 WHERE id_pelanggan = ?
                 AND id_alat = ?'
            );

            $st->execute([
                $akun,
                $alat
            ]);
        }
    }
}