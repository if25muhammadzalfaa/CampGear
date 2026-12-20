<?php
class DetailTransaksi
{
    public function __construct(
        private Alat $alat,
        private int $jumlah,
        private float $subtotal
    ) {}

    public function getAlat(): Alat      { return $this->alat; }
    public function getJumlah(): int     { return $this->jumlah; }
    public function getSubtotal(): float { return $this->subtotal; }
}