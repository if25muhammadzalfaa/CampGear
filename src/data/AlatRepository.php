<?php

class AlatRepository
{
    public function __construct(private PDO $pdo) {}



    public function semua(bool $aktif = true): array
    {
        $st = $this->pdo->prepare(
            'SELECT a.*, k.nama_kategori
             FROM alat a
             JOIN kategori k
                ON k.id_kategori = a.id_kategori
             WHERE a.aktif = ?
             ORDER BY a.id_alat'
        );

        $st->execute([(int) $aktif]);

        return array_map(
            fn($r) => $this->buatObjek($r),
            $st->fetchAll()
        );
    }



    public function cariById(int $id): ?Alat
    {
        $st = $this->pdo->prepare(
            'SELECT a.*, k.nama_kategori
             FROM alat a
             JOIN kategori k
                ON k.id_kategori = a.id_kategori
             WHERE a.id_alat = ?
             AND a.aktif = 1'
        );

        $st->execute([$id]);

        $r = $st->fetch();

        return $r
            ? $this->buatObjek($r)
            : null;
    }



    public function popularitas(): array
    {
        $st = $this->pdo->query(
            "SELECT d.id_alat, COUNT(*)
             FROM detail_transaksi d
             JOIN transaksi t
                ON t.id_transaksi = d.id_transaksi
             WHERE t.status IN (
                'berjalan',
                'selesai'
             )
             GROUP BY d.id_alat"
        );

        return array_map(
            'intval',
            $st->fetchAll(PDO::FETCH_KEY_PAIR)
        );
    }



    public function stokTersedia(
        string $mulai,
        string $selesai,
        array $ids = []
    ): array {

        $hariIni = date('Y-m-d');

        $filter = '';


        if ($ids) {

            $tanda = implode(
                ',',
                array_fill(
                    0,
                    count($ids),
                    '?'
                )
            );

            $filter = " AND a.id_alat IN ($tanda)";
        }


        $st = $this->pdo->prepare(
            "SELECT
                a.id_alat,
                a.stok_total,
                p.jumlah,
                TO_DAYS(p.awal) AS awal,
                TO_DAYS(p.akhir) + 1 AS kembali

             FROM alat a

             LEFT JOIN (

                SELECT
                    d.id_alat,
                    d.jumlah,
                    t.tgl_mulai AS awal,

                    CASE

                        WHEN t.status = 'berjalan'
                        AND t.tgl_selesai < ?

                        THEN CAST(? AS DATE)

                        ELSE t.tgl_selesai

                    END AS akhir

                FROM detail_transaksi d

                JOIN transaksi t
                    ON t.id_transaksi = d.id_transaksi

                WHERE t.status IN (
                    'menunggu',
                    'dikonfirmasi',
                    'berjalan'
                )

                AND t.tgl_kembali IS NULL

                AND t.tgl_mulai <= ?

             ) p

             ON p.id_alat = a.id_alat

             AND p.akhir >= ?

             WHERE a.aktif = 1

             $filter"
        );

        $st->execute(
            array_merge(
                [
                    $hariIni,
                    $selesai,
                    $selesai,
                    $mulai
                ],
                array_values($ids)
            )
        );

        $stok = [];

        $perubahan = [];



        while ($r = $st->fetch(PDO::FETCH_ASSOC)) {

            $id = (int) $r['id_alat'];

            $stok[$id] = (int) $r['stok_total'];


            if ($r['jumlah'] === null) {
                continue;
            }

            $awal = (int) $r['awal'];

            $akhir = (int) $r['kembali'];

            $jumlah = (int) $r['jumlah'];


            $perubahan[$id][$awal] =
                ($perubahan[$id][$awal] ?? 0)
                + $jumlah;


            $perubahan[$id][$akhir] =
                ($perubahan[$id][$akhir] ?? 0)
                - $jumlah;
        }



        foreach ($perubahan as $id => $jadwal) {


            ksort(
                $jadwal,
                SORT_NUMERIC
            );

            $pakai = 0;

            $puncak = 0;

            foreach ($jadwal as $selisih) {

                $pakai += $selisih;

                $puncak = max(
                    $puncak,
                    $pakai
                );
            }


            $stok[$id] = max(
                0,
                $stok[$id] - $puncak
            );
        }

        return $stok;
    }



    public function kunciBaris(array $ids): void
    {
        if (!$ids) {
            return;
        }

        $tanda = implode(
            ',',
            array_fill(
                0,
                count($ids),
                '?'
            )
        );

        $st = $this->pdo->prepare(
            "SELECT id_alat
             FROM alat
             WHERE id_alat IN ($tanda)
             ORDER BY id_alat
             FOR UPDATE"
        );

        $st->execute(
            array_values($ids)
        );
    }



    public function semuaKategori(): array
    {
        return $this->pdo->query(
            'SELECT nama_kategori
             FROM kategori
             ORDER BY nama_kategori'
        )->fetchAll(PDO::FETCH_COLUMN);
    }



    public function idKategori(string $nama): int
    {
        $nama = trim($nama);

        $st = $this->pdo->prepare(
            'SELECT id_kategori
             FROM kategori
             WHERE nama_kategori = ?'
        );

        $st->execute([$nama]);

        $id = $st->fetchColumn();

        if ($id !== false) {
            return (int) $id;
        }

        $st = $this->pdo->prepare(
            'INSERT INTO kategori (
                nama_kategori
             )
             VALUES (?)'
        );

        $st->execute([$nama]);

        return (int) $this->pdo->lastInsertId();
    }



    public function tambah(
        int $idKategori,
        string $nama,
        float $harga,
        int $stok,
        ?string $foto = null,
        string $deskripsi = ''
    ): int {

        $st = $this->pdo->prepare(
            'INSERT INTO alat (
                id_kategori,
                nama_alat,
                deskripsi,
                harga_per_hari,
                stok_total,
                foto
             )
             VALUES (?, ?, ?, ?, ?, ?)'
        );

        $st->execute([
            $idKategori,
            $nama,
            $deskripsi,
            $harga,
            $stok,
            $foto
        ]);

        return (int) $this->pdo->lastInsertId();
    }



    public function ubah(
        int $id,
        float $harga,
        int $stok
    ): bool {

        $st = $this->pdo->prepare(
            'UPDATE alat
             SET harga_per_hari = ?,
                 stok_total = ?
             WHERE id_alat = ?'
        );

        return $st->execute([
            $harga,
            $stok,
            $id
        ]);
    }



    public function ubahDeskripsi(
        int $id,
        string $deskripsi
    ): void {

        $st = $this->pdo->prepare(
            'UPDATE alat
             SET deskripsi = ?
             WHERE id_alat = ?'
        );

        $st->execute([
            $deskripsi,
            $id
        ]);
    }



    public function ubahFoto(
        int $id,
        string $foto
    ): bool {

        $st = $this->pdo->prepare(
            'UPDATE alat
             SET foto = ?
             WHERE id_alat = ?'
        );

        return $st->execute([
            $foto,
            $id
        ]);
    }



    public function nonaktifkan(int $id): bool
    {
        $st = $this->pdo->prepare(
            'UPDATE alat
             SET aktif = 0
             WHERE id_alat = ?'
        );

        return $st->execute([$id]);
    }



    public function aktifkan(int $id): bool
    {
        $st = $this->pdo->prepare(
            'UPDATE alat
             SET aktif = 1
             WHERE id_alat = ?
             AND aktif = 0'
        );

        $st->execute([$id]);

        return $st->rowCount() === 1;
    }



    private function buatObjek(array $baris): Alat
    {
        $argumen = [

            (int) $baris['id_alat'],

            $baris['nama_alat'],

            (float) $baris['harga_per_hari'],

            (int) $baris['stok_total'],

            $baris['nama_kategori'],

            $baris['foto'] ?? null,

            $baris['deskripsi'] ?? ''

        ];

        return match ($baris['nama_kategori']) {

            'Tenda' =>
                new Tenda(...$argumen),

            'Peralatan Masak' =>
                new PeralatanMasak(...$argumen),

            default =>
                new AlatUmum(...$argumen)

        };
    }
}