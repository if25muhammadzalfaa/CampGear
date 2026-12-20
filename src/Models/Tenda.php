<?php
class Tenda extends Alat
{
    private const MIN_HARI_DISKON = 3;
    private const DISKON          = 0.10;

    public function hitungBiaya(int $hari, int $jumlah): float
    {
        $biaya = $this->biayaDasar($hari, $jumlah);
        return $hari >= self::MIN_HARI_DISKON ? round($biaya * (1 - self::DISKON), 2) : $biaya;
    }
}