<?php
class Pelanggan extends User
{
    private string $noHp;

    public function __construct(?int $id, string $nama, string $email, string $noHp)
    {
        parent::__construct($id, $nama, $email);
        $this->setNoHp($noHp);
    }

    public function getNoHp(): string { return $this->noHp; } 
    
    public function setNoHp(string $noHp): void 
    {
        $noHp = trim($noHp);

    if (!preg_match('/^\+?[0-9]{9,15}$/D', $noHp)) {
        throw new InvalidArgumentException(
            'Nomor HP harus 9-15 digit, boleh diawali +.'
        );
    }

    $this->noHp = $noHp;
}

    public function getHakAkses(): array
    {
        return ['lihat_katalog', 'sewa_alat', 'lihat_riwayat'];
    }
}