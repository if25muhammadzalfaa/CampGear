<?php
class AlatUmum extends Alat
{
    public function hitungBiaya(int $hari, int $jumlah): float
    {
        return $this->biayaDasar($hari, $jumlah);
    }
}