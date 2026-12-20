<?php

class TransaksiRepository
{
    public function __construct(private PDO $pdo) {}

    public function simpanPelanggan(Pelanggan $p): int
    {
        $st = $this->pdo->prepare(
            'SELECT id_pelanggan
             FROM pelanggan
             WHERE email = ?'
        );

        $st->execute([
            $p->getEmail()
        ]);

        $id = $st->fetchColumn();

        if ($id !== false) {
            return (int) $id;
        }

        $st = $this->pdo->prepare(
            'INSERT INTO pelanggan (
                nama,
                email,
                no_hp
            ) VALUES (?, ?, ?)'
        );

        $st->execute([
            $p->getNama(),
            $p->getEmail(),
            $p->getNoHp(),
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function simpan(
        int $idPelanggan,
        Transaksi $t,
        string $kesepakatan
    ): int {

        $st = $this->pdo->prepare(
            'INSERT INTO transaksi (
                id_pelanggan,
                tgl_mulai,
                tgl_selesai,
                total_biaya,
                kesepakatan_pengambilan,
                disetujui_pada,
                wajib_verifikasi
            ) VALUES (?, ?, ?, ?, ?, CURRENT_TIMESTAMP, 1)'
        );

        $st->execute([
            $idPelanggan,
            $t->getTglMulai(),
            $t->getTglSelesai(),
            $t->getTotal(),
            $kesepakatan,
        ]);

        $idTransaksi = (int) $this->pdo->lastInsertId();

        $st = $this->pdo->prepare(
            'INSERT INTO detail_transaksi (
                id_transaksi,
                id_alat,
                jumlah,
                harga_satuan,
                subtotal
            ) VALUES (?, ?, ?, ?, ?)'
        );

        foreach ($t->getDetail() as $detail) {

            $alat = $detail->getAlat();

            $st->execute([
                $idTransaksi,
                $alat->getId(),
                $detail->getJumlah(),
                $alat->getHargaPerHari(),
                $detail->getSubtotal(),
            ]);
        }

        return $idTransaksi;
    }
}