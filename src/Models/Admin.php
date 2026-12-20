<?php
class Admin extends User
{
    public function getHakAkses(): array
    {
        return ['kelola_alat', 'konfirmasi_transaksi', 'lihat_laporan'];
    }
}