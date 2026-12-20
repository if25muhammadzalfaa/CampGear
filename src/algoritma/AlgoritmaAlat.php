<?php
class AlgoritmaAlat
{
    public static function cariLinear(array $daftar, string $kata): array
    {
        $hasil = [];
        foreach ($daftar as $alat) {
            if (stripos($alat->getNama(), $kata) !== false) {
                $hasil[] = $alat;
            }
        }
        return $hasil;
    }

    public static function urutkan(array $data, callable $kunci, bool $naik = true): array
    {
        $n = count($data);
        if ($n <= 1) {
            return $data;
        }
        $tengah = intdiv($n, 2);
        $kiri   = self::urutkan(array_slice($data, 0, $tengah), $kunci, $naik);
        $kanan  = self::urutkan(array_slice($data, $tengah), $kunci, $naik);

        $hasil = [];
        $i = $j = 0;
        $nk = count($kiri);
        $nr = count($kanan);
        while ($i < $nk && $j < $nr) {
            $banding   = $kunci($kiri[$i]) <=> $kunci($kanan[$j]);
            $ambilKiri = $naik ? $banding <= 0 : $banding >= 0;
            $hasil[]   = $ambilKiri ? $kiri[$i++] : $kanan[$j++];
        }
        while ($i < $nk) { $hasil[] = $kiri[$i++]; }
        while ($j < $nr) { $hasil[] = $kanan[$j++]; }
        return $hasil;
    }
}