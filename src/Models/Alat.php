<?php

abstract class Alat
{
    private int $id;
    private string $nama;
    private float $hargaPerHari;
    private int $stokTotal;
    private string $kategori;
    private ?string $foto;

    public function __construct(
        int $id,
        string $nama,
        float $hargaPerHari,
        int $stokTotal,
        string $kategori,
        ?string $foto = null,
        private string $deskripsi = ''
    ) {
        $this->id = $id;
        $this->kategori = $kategori;
        $this->foto = $foto;

        $this->setNama($nama);
        $this->setHargaPerHari($hargaPerHari);
        $this->setStokTotal($stokTotal);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getHargaPerHari(): float
    {
        return $this->hargaPerHari;
    }

    public function getStokTotal(): int
    {
        return $this->stokTotal;
    }

    public function getKategori(): string
    {
        return $this->kategori;
    }

    public function getFoto(): ?string
    {
        return $this->foto;
    }

    public function getDeskripsi(): string
    {
        $tersimpan = trim($this->deskripsi);

        if ($tersimpan !== '') {
            return $tersimpan;
        }

        $nama = strtolower($this->nama);

        if (preg_match('/fly[\s-]*sheet/', $nama)) {
            return 'Peneduh tambahan untuk membuat area duduk atau menaruh perlengkapan di luar tenda.';
        }

        if (str_contains($nama, 'tenda') && preg_match('/(\d+)\s*orang\b/', $nama, $cocok)) {
            return "Tenda untuk {$cocok[1]} orang, sebagai ruang tidur dan tempat menyimpan barang pribadi saat berkemah.";
        }

        if (str_contains($nama, 'carrier') && preg_match('/(\d+)\s*(?:liter|l)\b/', $nama, $cocok)) {
            return "Ransel berkapasitas {$cocok[1]} liter untuk membawa pakaian, bekal, dan perlengkapan kemah dalam satu tas.";
        }

        $deskripsiBarang = [
            'sleeping bag' => 'Kantong tidur yang membungkus tubuh saat beristirahat di dalam tenda.',
            'matras'       => 'Alas tidur yang memberi lapisan antara tubuh dan lantai tenda agar lebih nyaman saat berbaring.',
            'kompor'       => 'Kompor yang mudah dibawa ke perkemahan untuk memasak makanan atau memanaskan air.',
            'nesting'      => 'Set peralatan masak yang bisa disusun bertumpuk agar hemat tempat di dalam tas.',
            'headlamp'     => 'Lampu yang dipakai di kepala agar kedua tangan tetap bebas saat berjalan atau menyiapkan tenda.',
            'lampu tenda'  => 'Penerangan untuk bagian dalam tenda saat mencari barang atau menata alas tidur pada malam hari.',
            'carrier'      => 'Ransel untuk membawa pakaian, bekal, dan perlengkapan selama perjalanan menuju tempat kemah.',
        ];

        foreach ($deskripsiBarang as $kata => $teks) {
            if (str_contains($nama, $kata)) {
                return $teks;
            }
        }

        return match (strtolower(trim($this->kategori))) {
            'tenda'              => 'Perlengkapan untuk menyiapkan tempat berteduh di area kemah.',
            'tas & carrier'      => 'Perlengkapan untuk mengemas dan membawa barang selama berkemah.',
            'perlengkapan tidur' => 'Perlengkapan untuk menyiapkan tempat istirahat di perkemahan.',
            'peralatan masak'    => 'Peralatan untuk menyiapkan makanan dan minuman di perkemahan.',
            'penerangan'         => 'Perlengkapan untuk menerangi area kemah saat hari mulai gelap.',
            default              => "Perlengkapan kategori {$this->kategori} yang dapat disewa per hari.",
        };
    }

    public function setNama(string $nama): void
    {
        $nama = trim($nama);

        if ($nama === '') {
            throw new InvalidArgumentException('Nama alat tidak boleh kosong.');
        }

        $this->nama = $nama;
    }

    public function setHargaPerHari(float $harga): void
    {
        if ($harga <= 0) {
            throw new InvalidArgumentException('Harga sewa harus lebih dari 0.');
        }

        $this->hargaPerHari = $harga;
    }

    public function setStokTotal(int $stok): void
    {
        if ($stok < 0) {
            throw new InvalidArgumentException('Stok tidak boleh negatif.');
        }

        $this->stokTotal = $stok;
    }

    protected function biayaDasar(int $hari, int $jumlah): float
    {
        return $this->hargaPerHari * $hari * $jumlah;
    }

    abstract public function hitungBiaya(int $hari, int $jumlah): float;
}