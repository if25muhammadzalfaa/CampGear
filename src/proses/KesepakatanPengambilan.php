<?php

final class KesepakatanPengambilan
{
    public const KEHADIRAN =
        'Pemilik akun yang memesan wajib hadir. Teman boleh ikut.';

    public const BAWA =
        'Tunjukkan nomor pesanan dan KTP asli milikmu langsung kepada admin.';

    public const PEMERIKSAAN =
        'Admin mencocokkan nama dan foto, lalu langsung mengembalikan KTP.';

    public const PENUNDAAN =
        'Pengambilan ditunda jika pemesan belum hadir atau identitas tidak cocok.';

    public const VERIFIKASI =
        'Penyewa wajib mengirim foto KTP asli dan selfie. '
        . 'Nama, NIK, alamat, dan foto wajah pada KTP harus terlihat jelas '
        . 'tanpa ditutup. Admin memeriksa kedua foto secara manual '
        . 'untuk memverifikasi identitas penyewa. '
        . 'CampGear menyimpan kedua foto selama masa sewa '
        . 'dan menghapusnya ketika admin mencatat pengembalian alat '
        . 'atau ketika pesanan dibatalkan.';

    public const TEKS =
        self::KEHADIRAN . "\n"
        . self::BAWA . "\n"
        . self::PEMERIKSAAN . "\n"
        . self::PENUNDAAN . "\n"
        . self::VERIFIKASI;

    public static function versi(): string
    {
        return hash('sha256', self::TEKS);
    }
}