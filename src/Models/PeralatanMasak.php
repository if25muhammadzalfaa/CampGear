<?php
class PeralatanMasak extends Alat
{
    private const BIAYA_KEBERSIHAN = 5000;

    public function hitungBiaya(int $hari, int $jumlah): float
    {
        return $this->biayaDasar($hari, $jumlah) + self::BIAYA_KEBERSIHAN * $jumlah;
    }
}