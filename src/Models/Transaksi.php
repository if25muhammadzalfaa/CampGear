<?php
class Transaksi
{
    private ?int $id = null;
    private array $detail = [];

    public function __construct(
        private Pelanggan $pelanggan,
        private string $tglMulai,
        private string $tglSelesai,
        private int $durasi
    ) {}

    public function tambahItem(Alat $alat, int $jumlah): void
    {
        $subtotal = $alat->hitungBiaya($this->durasi, $jumlah);
        $this->detail[] = new DetailTransaksi($alat, $jumlah, $subtotal);
    }

    public function getTotal(): float
    {
        $total = 0.0;
        foreach ($this->detail as $d) {
            $total += $d->getSubtotal();
        }
        return $total;
    }

    public function getId(): ?int             { return $this->id; }
    public function setId(int $id): void      { $this->id = $id; }
    public function getPelanggan(): Pelanggan { return $this->pelanggan; }
    public function getTglMulai(): string     { return $this->tglMulai; }
    public function getTglSelesai(): string   { return $this->tglSelesai; }
    public function getDurasi(): int          { return $this->durasi; }
    public function getDetail(): array        { return $this->detail; }
}