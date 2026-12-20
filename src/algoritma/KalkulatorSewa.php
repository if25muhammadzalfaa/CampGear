<?php
class KalkulatorSewa
{
    private const PERSEN_DENDA_PER_HARI = 0.5;   // 50% dari biaya sewa per hari

    public static function durasi(string $mulai, string $selesai): int
    {
        $awal  = self::parse($mulai);
        $akhir = self::parse($selesai);
        if ($akhir < $awal) {
            throw new InvalidArgumentException('Tanggal selesai tidak boleh sebelum tanggal mulai.');
        }
        return $awal->diff($akhir)->days + 1;
    }

    public static function denda(string $tglSelesai, string $tglKembali, float $biayaHarian): float
    {
        $selisih = self::parse($tglSelesai)->diff(self::parse($tglKembali));
        $telat   = $selisih->invert ? 0 : $selisih->days;
        return $telat * self::PERSEN_DENDA_PER_HARI * $biayaHarian;
    }

    private static function parse(string $tgl): DateTimeImmutable
    {
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $tgl);
        if (!$d || $d->format('Y-m-d') !== $tgl) {
            throw new InvalidArgumentException("Tanggal tidak valid: $tgl (format YYYY-MM-DD).");
        }
        return $d;
    }
}