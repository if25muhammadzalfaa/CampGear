<?php
class PenyimpananFoto
{
    private const UKURAN_MAKS = 5 * 1024 * 1024;   // 5 MB
    private const JENIS       = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public function __construct(private string $folder) {}

    public function simpan(?array $file): ?string
    {
        $kode = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($kode === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($kode !== UPLOAD_ERR_OK || $file['size'] > self::UKURAN_MAKS) {
            throw new InvalidArgumentException('Foto gagal diunggah. Ukuran maksimal 5 MB.');
        }

        $info  = @getimagesize($file['tmp_name']);
        $jenis = $info['mime'] ?? '';
        if (!isset(self::JENIS[$jenis])) {
            throw new InvalidArgumentException('Foto harus berformat JPG, PNG, atau WEBP.');
        }

        if (!is_dir($this->folder)) {
            mkdir($this->folder, 0755, true);
        }
        $nama = bin2hex(random_bytes(8)) . '.' . self::JENIS[$jenis];
        if (!move_uploaded_file($file['tmp_name'], $this->folder . '/' . $nama)) {
            throw new DomainException('Foto tidak bisa disimpan di server.');
        }
        return $nama;
    }

    public function hapus(?string $nama): void
    {
        if ($nama) {
            @unlink($this->folder . '/' . basename($nama));
        }
    }
}