<?php
abstract class User
{
    private ?int $id;
    private string $nama;
    private string $email;

    public function __construct(?int $id, string $nama, string $email)
    {
        $this->id = $id;
        $this->setNama($nama);
        $this->setEmail($email);
    }

    public function getId(): ?int      { return $this->id; }
    public function getNama(): string  { return $this->nama; }
    public function getEmail(): string { return $this->email; }

    public function setNama(string $nama): void
    {
        if (trim($nama) === '') {
            throw new InvalidArgumentException('Nama tidak boleh kosong.');
        }
        $this->nama = trim($nama);
    }

    public function setEmail(string $email): void
    {
        $email = strtolower(trim($email));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Format email tidak valid.');
        }
        $this->email = $email;
    }

    abstract public function getHakAkses(): array;

    public function punyaAkses(string $hak): bool
    {
        return in_array($hak, $this->getHakAkses(), true);
    }
}