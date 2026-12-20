<?php

class SewaService
{
    private AlatRepository $alatRepo;
    private TransaksiRepository $trxRepo;

    public function __construct(private PDO $pdo)
    {
        $this->alatRepo = new AlatRepository($pdo);
        $this->trxRepo = new TransaksiRepository($pdo);
    }

    public function buatPesanan(
        Pelanggan $pelanggan,
        string $mulai,
        string $selesai,
        array $permintaan,
        string $versiDisetujui,
        string $fotoIdentitas,
        string $fotoSelfie
    ): Transaksi {

        $idPelanggan = $pelanggan->getId();

        if (
            $idPelanggan === null ||
            !$pelanggan->punyaAkses('sewa_alat')
        ) {
            throw new DomainException(
                'Silakan masuk sebelum melakukan penyewaan.'
            );
        }

        if ($versiDisetujui !== KesepakatanPengambilan::versi()) {
            throw new DomainException(
                'Silakan baca ketentuan pengambilan yang tampil, '
                . 'lalu centang persetujuan sebelum mengirim pesanan.'
            );
        }

        if ($fotoIdentitas === '' || $fotoSelfie === '') {
            throw new InvalidArgumentException(
                'Foto identitas dan selfie wajib dilengkapi.'
            );
        }

        $permintaan = array_filter(
            $permintaan,
            fn (int $jumlah) => $jumlah > 0
        );

        if (!$permintaan) {
            throw new InvalidArgumentException(
                'Pilih minimal satu alat.'
            );
        }

        $durasi = KalkulatorSewa::durasi(
            $mulai,
            $selesai
        );

        if ($mulai < date('Y-m-d')) {
            throw new InvalidArgumentException(
                'Tanggal mulai tidak boleh di masa lalu.'
            );
        }

        $this->pdo->beginTransaction();

        try {

            $ids = array_keys($permintaan);

            $this->alatRepo->kunciBaris($ids);

            $stok = $this->alatRepo->stokTersedia(
                $mulai,
                $selesai,
                $ids
            );

            $transaksi = new Transaksi(
                $pelanggan,
                $mulai,
                $selesai,
                $durasi
            );

            foreach ($permintaan as $idAlat => $jumlah) {

                $alat = $this->alatRepo->cariById($idAlat)
                    ?? throw new InvalidArgumentException(
                        "Alat #$idAlat tidak ditemukan."
                    );

                $tersedia = $stok[$idAlat] ?? 0;

                if ($jumlah > $tersedia) {
                    throw new DomainException(
                        "Stok {$alat->getNama()} tidak cukup "
                        . "(tersedia: $tersedia unit)."
                    );
                }

                $transaksi->tambahItem(
                    $alat,
                    $jumlah
                );
            }

            $idTransaksi = $this->trxRepo->simpan(
                $idPelanggan,
                $transaksi,
                KesepakatanPengambilan::TEKS
            );

            $foto = $this->pdo->prepare(
                'INSERT INTO verifikasi_sewa (
                    id_transaksi,
                    foto_identitas,
                    foto_selfie
                ) VALUES (?, ?, ?)'
            );

            $foto->bindValue(
                1,
                $idTransaksi,
                PDO::PARAM_INT
            );

            $foto->bindValue(
                2,
                $fotoIdentitas,
                PDO::PARAM_LOB
            );

            $foto->bindValue(
                3,
                $fotoSelfie,
                PDO::PARAM_LOB
            );

            $foto->execute();

            $transaksi->setId($idTransaksi);

            $this->pdo->commit();

            return $transaksi;

        } catch (Throwable $e) {

            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }
}