<?php
declare(strict_types=1);

/**
 * CampGear: ekspor satu arah untuk katalog dan status aktif. Hanya dipanggil
 * oleh admin-alat.php setelah autentikasi, CSRF dan commit MySQL.
 * Tidak ada endpoint publik atau permintaan ke URL dari formulir.
 */
final class SinkronKatalog
{
    private const API = 'https://api.github.com/repos/if25muhammadzalfaa/CampGear';
    private const DATA = 'katalog/hosting.json';
    private const SQL = 'database/campgear_uji.sql';
    private const BATAS = 5242880;
    private const JENIS = ['jpg'=>'image/jpeg', 'png'=>'image/png', 'webp'=>'image/webp'];
    private $http;
    private float $selesai;

    private function __construct(string $token)
    {
        if (!function_exists('curl_init') || !preg_match('/\A[A-Za-z0-9_]{20,300}\z/', $token)) {
            throw new RuntimeException('Konfigurasi', 701);
        }
        $this->selesai = microtime(true) + 18;
        $this->http = curl_init();
        curl_setopt_array($this->http, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_USERAGENT => 'CampGear-Katalog/2.0',
            CURLOPT_HTTPHEADER => [
                'Accept: application/vnd.github+json',
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token,
                'Expect:',
            ],
        ]);
    }

    public static function kirim(PDO $db, int $utamakan = 0): string
    {
        try {
            $mulai = (int) envCampGear('CG_MULAI_ID', '13');
            if ($mulai < 1) {
                throw new RuntimeException('ID awal', 701);
            }
            $client = new self(trim(envCampGear('CG_GITHUB_TOKEN')));
            for ($coba = 0; ; $coba++) {
                try {
                    return $client->terbitkan($db, $mulai, $utamakan);
                } catch (RuntimeException $e) {
                    // Jika main bergerak, susun ulang dari versi terkini, tanpa force.
                    if ($coba || !in_array($e->getCode(), [409, 422], true)) {
                        throw $e;
                    }
                }
            }
        } catch (Throwable $e) {
            $kode = (int) $e->getCode();
            $info = match ($kode) {
                401, 403, 404 => 'Periksa token, akses repositori CampGear dan izin Contents.',
                409, 422 => 'Periksa perubahan atau aturan cabang main.',
                701 => 'Periksa cURL, CG_MULAI_ID dan token di hosting.',
                702 => 'Periksa foto barang di public/uploads.',
                703 => 'Katalog atau blok SQL berubah di GitHub. Periksa sebelum melanjutkan.',
                704 => 'Periksa koneksi HTTPS hosting ke GitHub.',
                default => 'Periksa koneksi dan konfigurasi.',
            };
            // Jangan tampilkan respons GitHub, kredensial atau detail exception.
            return 'Pengiriman ke GitHub belum terkonfirmasi (' . $kode . '). '
                . $info . ' Gunakan Sinkronkan katalog sekarang untuk mencoba lagi.';
        }
    }

    private function api(string $metode, string $path, ?array $data = null): array
    {
        $ms = (int) (($this->selesai - microtime(true)) * 1000);
        if ($ms < 150) {
            throw new RuntimeException('Batas waktu', 704);
        }
        $h = $this->http;
        curl_setopt($h, CURLOPT_URL, self::API . $path);
        curl_setopt($h, CURLOPT_TIMEOUT_MS, $ms);
        if ($data === null) {
            curl_setopt($h, CURLOPT_HTTPGET, true);
        } else {
            curl_setopt($h, CURLOPT_POSTFIELDS, json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES));
        }
        curl_setopt($h, CURLOPT_CUSTOMREQUEST, $metode);
        $hasil = curl_exec($h);
        $kode = (int) curl_getinfo($h, CURLINFO_HTTP_CODE);
        if (!is_string($hasil) || $kode < 200 || $kode >= 300) {
            throw new RuntimeException('GitHub', $kode ?: 704);
        }
        return json_decode($hasil, true, 32, JSON_THROW_ON_ERROR);
    }

    private function baca(array $file): string
    {
        if (($file['type'] ?? '') !== 'blob' || ($file['mode'] ?? '') !== '100644'
            || ($file['size'] ?? PHP_INT_MAX) > 2097152) {
            throw new RuntimeException('Berkas', 703);
        }
        $jawab = $this->api('GET', '/git/blobs/' . $file['sha']);
        $isi = base64_decode($jawab['content'] ?? '', true);
        if (!is_string($isi) || $isi === '' || ($jawab['encoding'] ?? '') !== 'base64') {
            throw new RuntimeException('Isi', 703);
        }
        return $isi;
    }

    private function foto(string $nama, array $pohon, array &$ubah): string
    {
        if (!preg_match('/\A[a-f0-9]{16}\.(jpg|png|webp)\z/', $nama, $m)) {
            throw new RuntimeException('Nama foto', 702);
        }
        $path = 'public/uploads/' . $nama;
        $file = dirname(__DIR__, 2) . '/' . $path;
        if (!is_file($file) || is_link($file) || filesize($file) > self::BATAS) {
            throw new RuntimeException('Berkas foto', 702);
        }
        $isi = @file_get_contents($file);
        if (!$isi || (@getimagesizefromstring($isi)['mime'] ?? '') !== self::JENIS[$m[1]]) {
            throw new RuntimeException('Format foto', 702);
        }
        $gitId = sha1('blob ' . strlen($isi) . "\0" . $isi);
        if (isset($pohon[$path])) {
            if ($pohon[$path]['sha'] !== $gitId || $pohon[$path]['mode'] !== '100644') {
                throw new RuntimeException('Bentrok foto', 702);
            }
        } else {
            $blob = $this->api('POST', '/git/blobs', [
                'content' => base64_encode($isi),
                'encoding' => 'base64',
            ]);
            if (($blob['sha'] ?? '') !== $gitId) {
                throw new RuntimeException('Foto tidak lengkap', 702);
            }
            $ubah[$path] = ['sha'=>$gitId];
        }
        return hash('sha256', $isi);
    }

    private static function teks(?string $s): string
    {
        if ($s === null) {
            return 'NULL';
        }
        // Tidak bergantung pada NO_BACKSLASH_ESCAPES atau escaping koneksi PHP.
        if (preg_match('~\A[\p{L}\p{N} .,_()/+-]*\z~u', $s)) {
            return "'" . $s . "'";
        }
        return "CONVERT(X'" . bin2hex($s) . "' USING utf8mb4)";
    }

    private static function sisipan(array $a): string
    {
        $kat = self::teks($a['kategori']);
        $nama = self::teks($a['nama_alat']);
        $desc = self::teks($a['deskripsi']);
        $foto = self::teks($a['foto']);
        $harga = $a['harga_per_hari'];
        $stok = $a['stok_total'];
        return "\n-- Tambahan katalog hosting #" . $a['id_hosting'] . "\n"
            . "INSERT INTO kategori (nama_kategori)\n"
            . "SELECT $kat FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM kategori WHERE nama_kategori = $kat);\n"
            . "INSERT INTO alat (id_kategori, nama_alat, deskripsi, foto, harga_per_hari, stok_total, aktif)\n"
            . "SELECT k.id_kategori, $nama, $desc, $foto, $harga, $stok, 1\n"
            . "FROM kategori k LEFT JOIN alat a ON (a.nama_alat = $nama OR a.foto = $foto)\n"
            . "WHERE k.nama_kategori = $kat AND a.id_alat IS NULL;\n";
    }

    // Katalog publik asli dari database demo CampGear. Dipakai hanya untuk
    // mengenali barang lama saat naik dari v1, termasuk foto yang sudah terbit.
    private const AWAL = [
        1 => ['Tenda Dome 4 Orang', 'Tenda', null, 60000, 5, '412477f8a13a120e.jpg', '9a519d2f26603ef151dd681ef2fa0c85e316be715d85e30b09a9a3edf4c50f45', '07ebf90aaa30c385ca6c061a73f042098575b752'],
        2 => ['Tenda Dome 2 Orang', 'Tenda', null, 40000, 6, '2bcefeb5d0a98230.jpg', '41924852b6576583b8525bf37cdd1f750de61534ef22763b559ae04e5266b69d', '4aa98dbc74cc458424663d5a51cc90376bd689a5'],
        3 => ['Carrier 60L', 'Tas & Carrier', null, 35000, 8, '6042076e95692775.jpg', '74aab2320d35b9f5eb8d63bfa920b50d80b03bde5db26513f5d9644f643b1c42', 'bc575549fe0b2fdd4aeff52c7efcab130c62e792'],
        4 => ['Sleeping Bag', 'Perlengkapan Tidur', null, 15000, 12, '96102851a4e59a89.jpg', '42dba05ee8ebe33247303ece11e3dbcc5074efb37879dd2c845bb8d1c1a4962d', '2e349cd1bf5f5f188746e7802c842b8600212971'],
        5 => ['Matras Gulung', 'Perlengkapan Tidur', null, 8000, 15, 'ac4e70a611e9d068.jpg', '55fb8c41f3551f52a65dd68f6e635d9c93454ba3e7126da6ba1ed3ad449dc602', '624402b154246a805ede07d6bd39e6ebf77ab28f'],
        6 => ['Kompor Portable', 'Peralatan Masak', null, 15000, 7, 'eb6af2094ab5ae81.jpg', '1fd2c9b5bbb6fdb52ee2056965ad4154e40de47b6108a608af93e9cbae164893', '48c973932f8049be8fb840a13d4e351e2924c675'],
        7 => ['Nesting Set', 'Peralatan Masak', null, 10000, 9, '097c152dc58101da.jpg', '12f9ab0d35a52a7632688153e4a53cd7238f6fe2b0b1c8cedcd6e91c6f1f71e8', 'd12ccc79eb0aeed410a84ea67455755ada4bfe05'],
        8 => ['Headlamp', 'Penerangan', 'Lampu kepala untuk menerangi jalan atau mencari barang di dalam tenda. Kedua tangan tetap bebas saat digunakan.', 10000, 10, 'ff5ba4d820a39c3f.jpg', '5d9c18b3b1828eac0a479e0db14def9d39e3ba19e3d2139f691d04c60a987f38', '9619ff255dd443b439e084bd9e7ed61c593e800a'],
        9 => ['Lampu Tenda LED', 'Penerangan', null, 8000, 10, 'a359d5ed73e9f2fb.jpg', 'b1ca2db9fbd314ab0d13b14d291e8ca9b241b33bd86414c95fa678bff6f11684', '12b2c9ba14919a5d32da1cdce6b4c7de7712de6d'],
        11 => ['Flysheet', 'Tenda', '', 10000, 10, '4ce98017372fbd1c.jpg', '223e89f03973203eb89c1da86199fe5f46086d535c167d8c3e9d32bec4c2acb6', '531c668ecb88db8aaf0e7448d6dcb890f61aa614'],
        12 => ['Carrier 45L', 'Tas & Carrier', 'Cocok untuk 2-3 hari', 30000, 6, 'c98ebf7a273e2275.jpg', '17ac0fb03f53732c2475ab0e3af82a84c0d49dad0741ab9b5aa023f84aabdaa3', '7e3e4dcf156830582ee9b7cdd115bba24e21f616'],
    ];

    private static function ringkas(array $a): string
    {
        return hash('sha256', json_encode([
            $a['nama_alat'], $a['kategori'], $a['deskripsi'] ?? '',
            $a['harga_per_hari'], $a['stok_total'], $a['foto'], $a['aktif']
        ], JSON_THROW_ON_ERROR));
    }

    private static function asal(array $a): array
    {
        $a['foto_awal'] = $a['foto'];
        $a['hash_awal'] = self::ringkas($a);
        return $a;
    }

    private static function katalogAwal(array $v1): array
    {
        $lama = [];
        foreach (self::AWAL as $id => $baris) {
            [$nama,$kat,$desk,$harga,$stok,$foto,$hash] = $baris;
            $lama[$id] = self::asal([
                'id_hosting'=>$id, 'nama_alat'=>$nama, 'kategori'=>$kat,
                'deskripsi'=>$desk, 'harga_per_hari'=>$harga, 'stok_total'=>$stok,
                'foto'=>$foto, 'sha256'=>$hash, 'aktif'=>1,
            ]);
        }
        foreach ($v1 as $id => $a) {
            if (!isset($lama[$id])) {
                $a['aktif'] = 1;
                $lama[$id] = self::asal($a);
            }
        }
        return $lama;
    }

    // Hanya ubah dua INSERT inventaris. Data contoh lain, akun dan pesanan
    // tetap persis seperti di repositori. Tolak format yang tidak dikenal.
    private const MULAI = "-- CAMPGEAR KATALOG 2 MULAI\n";
    private const AKHIR = "-- CAMPGEAR KATALOG 2 SELESAI\n";

    private static function blok(array $items): string
    {
        $kat = [1=>'Tenda', 2=>'Tas & Carrier', 3=>'Perlengkapan Tidur', 4=>'Peralatan Masak', 5=>'Penerangan'];
        $alat = [];
        foreach ($items as $a) {
            if (!is_int($a['id_hosting']) || $a['id_hosting'] < 1 ||
                !is_int($a['harga_per_hari']) || !is_int($a['stok_total']) ||
                !in_array($a['aktif'], [0,1], true)) {
                throw new RuntimeException('Isi katalog', 703);
            }
            $k = array_search($a['kategori'], $kat, true);
            if ($k === false) {
                $kat[] = $a['kategori'];
                $k = count($kat);
            }
            $alat[] = '    (' . implode(', ', [
                $a['id_hosting'], $k, self::teks($a['nama_alat']), self::teks($a['deskripsi']),
                self::teks($a['foto']), $a['harga_per_hari'], $a['stok_total'], $a['aktif']
            ]) . ')';
        }
        $kategori = [];
        foreach ($kat as $k => $nama) {
            $kategori[] = "    ($k, " . self::teks($nama) . ')';
        }
        return self::MULAI . "INSERT INTO kategori (id_kategori, nama_kategori) VALUES\n"
            . implode(",\n", $kategori) . ";\n\n"
            . "INSERT INTO alat (id_alat, id_kategori, nama_alat, deskripsi, foto, harga_per_hari, stok_total, aktif) VALUES\n"
            . implode(",\n", $alat) . ";\n" . self::AKHIR;
    }

    private static function perbaruiSql(string $sql, array $rekam, array $items, int $versi): string
    {
        $crlf = str_contains($sql, "\r\n");
        $sql = str_replace("\r\n", "\n", $sql);
        if ($versi === 1) {
            // Lepas hanya tambahan v1 yang cocok lengkap dengan JSON, termasuk
            // kiriman beberapa barang sekaligus. Jangan menghapus SQL kustom.
            $prefix = "\n\nSET NAMES utf8mb4;\nSTART TRANSACTION;\n";
            $suffix = "\nCOMMIT;\n";
            $urut = array_values($rekam);
            for ($i = 0; $i < count($urut);) {
                $potong = $prefix;
                $cocok = false;
                for ($j = $i; $j < min($i + 3, count($urut)); $j++) {
                    $potong .= self::sisipan($urut[$j]);
                    $full = $potong . $suffix;
                    $pos = strpos($sql, $full);
                    if ($pos !== false) {
                        // v1 membuang newline setelah COMMIT sebelum kiriman berikutnya.
                        $sql = substr_replace($sql, '', $pos, strlen($full)-1);
                        $i = $j + 1;
                        $cocok = true;
                        break;
                    }
                }
                if (!$cocok) {
                    throw new RuntimeException('Tambahan v1', 703);
                }
            }
            $awal = strpos($sql, 'INSERT INTO kategori (');
            $akhir = strpos($sql, 'INSERT INTO favorit_alat (');
            if ($awal === false || $akhir === false || $akhir <= $awal ||
                hash('sha256', substr($sql, $awal, $akhir-$awal)) !== 'faa445b4a286d1f9f0aa2703073c480c1c276af50260bb116f4077e4936e8dbf' ||
                str_contains($sql, '-- Tambahan katalog hosting #')) {
                throw new RuntimeException('Blok katalog', 703);
            }
            $sql = substr_replace($sql, self::blok($items) . "\n\n", $awal, $akhir-$awal);
        } else {
            $lama = self::blok($rekam);
            if (substr_count($sql, $lama) !== 1 || substr_count($sql, self::MULAI) !== 1) {
                throw new RuntimeException('Blok katalog diubah', 703);
            }
            $sql = str_replace($lama, self::blok($items), $sql);
        }
        return $crlf ? str_replace("\n", "\r\n", $sql) : $sql;
    }

    private function terbitkan(PDO $db, int $mulai, int $utamakan): string
    {
        $ref = $this->api('GET', '/commits/main?per_page=1');
        $induk = $ref['sha'] ?? '';
        $dasar = $ref['commit']['tree']['sha'] ?? '';
        if (!preg_match('/\A[a-f0-9]{40}\z/', $induk) || !preg_match('/\A[a-f0-9]{40}\z/', $dasar)) {
            throw new RuntimeException('Referensi', 703);
        }
        $tree = $this->api('GET', '/git/trees/' . $dasar . '?recursive=1');
        if (($tree['truncated'] ?? true) || ($tree['sha'] ?? '') !== $dasar) {
            throw new RuntimeException('Pohon', 703);
        }
        $pohon = array_column($tree['tree'], null, 'path');
        $data = ['versi'=>1, 'barang'=>[]];
        if (isset($pohon[self::DATA])) {
            $data = json_decode($this->baca($pohon[self::DATA]), true, 8, JSON_THROW_ON_ERROR);
        }
        $versi = $data['versi'] ?? 0;
        if (!in_array($versi, [1,2], true) || !is_array($data['barang'] ?? null) ||
            ($versi === 2 && (!is_int($data['revisi'] ?? null) || $data['revisi'] < 1))) {
            throw new RuntimeException('Format katalog', 703);
        }
        $rekam = [];
        foreach ($data['barang'] as $a) {
            $id = $a['id_hosting'] ?? 0;
            if (!is_int($id) || $id <= 0 || isset($rekam[$id]) ||
                !is_int($a['stok_total'] ?? null) || !is_int($a['harga_per_hari'] ?? null)) {
                throw new RuntimeException('ID katalog', 703);
            }
            $rekam[$id] = $a;
        }
        $lama = $versi === 1 ? self::katalogAwal($rekam) : $rekam;
        if (array_diff_key(self::AWAL, $lama)) {
            throw new RuntimeException('Data awal tidak lengkap', 703);
        }
        // Baris hilang bukan perintah hapus. Hanya status aktif yang eksplisit
        // dapat menonaktifkan barang di Laragon.
        $items = $lama;
        $q = $db->prepare('SELECT a.id_alat, a.nama_alat, k.nama_kategori, a.deskripsi,
                a.foto, a.harga_per_hari, a.stok_total, a.aktif
            FROM alat a JOIN kategori k ON k.id_kategori = a.id_kategori
            ORDER BY (a.id_alat = ?) DESC, a.id_alat ASC');
        $q->execute([$utamakan]);
        $ubah = [];
        $beda = [];
        $tertunda = [];
        while ($row = $q->fetch(PDO::FETCH_ASSOC)) {
            $id = (int) $row['id_alat'];
            $aktif = (int) $row['aktif'];
            $awal = $lama[$id] ?? null;
            if (!$awal && (!$aktif || $id < $mulai)) {
                continue;
            }
            // CampGear tidak menyediakan penggantian nama barang. Jika ID
            // digunakan kembali, jangan menghubungkan dua barang yang berbeda.
            if ($awal && $awal['nama_alat'] !== $row['nama_alat']) {
                $tertunda[] = "#$id nama berbeda";
                continue;
            }
            $foto = $row['foto'] ?: null;
            $hash = null;
            if ($foto !== null) {
                $objek = $pohon['public/uploads/' . $foto] ?? null;
                if ($awal && $foto === $awal['foto'] && ($objek['mode'] ?? '') === '100644' &&
                    ($versi === 2 || !isset(self::AWAL[$id]) || self::AWAL[$id][7] === $objek['sha'])) {
                    // Nama foto unggahan tidak berubah kecuali admin mengganti foto.
                    $hash = $awal['sha256'];
                } elseif (!$objek && count($ubah) >= 3) {
                    $tertunda[] = "#$id antrean foto";
                    continue;
                } else {
                    try {
                        $hash = $this->foto($foto, $pohon, $ubah);
                    } catch (RuntimeException $e) {
                        if ($e->getCode() !== 702) {
                            throw $e;
                        }
                        $tertunda[] = "#$id periksa foto";
                        // Bila foto belum terbaca, perubahan status tetap dikirim.
                        if (!$awal || $aktif === $awal['aktif']) {
                            continue;
                        }
                        $foto = $awal['foto'];
                        $hash = $awal['sha256'];
                    }
                }
            }
            $a = [
                'id_hosting'=>$id, 'nama_alat'=>$row['nama_alat'], 'kategori'=>$row['nama_kategori'],
                'deskripsi'=>$row['deskripsi'], 'harga_per_hari'=>(int) $row['harga_per_hari'],
                'stok_total'=>(int) $row['stok_total'], 'foto'=>$foto, 'sha256'=>$hash, 'aktif'=>$aktif,
            ];
            if ($awal) {
                $a['foto_awal'] = $awal['foto_awal'];
                $a['hash_awal'] = $awal['hash_awal'];
            } else {
                $a = self::asal($a);
            }
            if ($awal !== $a) {
                $beda[] = $id;
            }
            $items[$id] = $a;
        }
        $q->closeCursor();
        ksort($items, SORT_NUMERIC);
        $catatan = $tertunda ? ' Tertunda untuk ' . implode(', ', array_slice($tertunda, 0, 4))
            . '. Periksa lalu klik Sinkronkan katalog sekarang.' : '';
        if ($versi === 2 && !$beda && !$ubah) {
            return 'Tidak ada perubahan yang dikirim.' . $catatan;
        }
        $revisi = ($versi === 2 ? $data['revisi'] : 0) + 1;
        $sql = $this->baca($pohon[self::SQL] ?? []);
        $seed = self::perbaruiSql($sql, $rekam, $items, $versi);
        $json = json_encode(['versi'=>2,'revisi'=>$revisi,'barang'=>array_values($items)],
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
        if (max(strlen($json), strlen($seed)) > 2097152) {
            throw new RuntimeException('Ukuran', 703);
        }
        $ubah[self::DATA] = ['content'=>$json];
        $ubah[self::SQL] = ['content'=>$seed];
        $entries = [];
        foreach ($ubah as $path => $value) {
            $entries[] = ['path'=>$path, 'mode'=>'100644', 'type'=>'blob'] + $value;
        }
        $next = $this->api('POST', '/git/trees', ['base_tree'=>$dasar, 'tree'=>$entries]);
        $commit = $this->api('POST', '/git/commits', [
            'message'=>"Sinkronkan katalog CampGear revisi $revisi",
            'tree'=>$next['sha'], 'parents'=>[$induk],
        ]);
        $this->api('PATCH', '/git/refs/heads/main', ['sha'=>$commit['sha'], 'force'=>false]);
        return "Katalog GitHub diperbarui. Revisi $revisi, commit " . substr($commit['sha'], 0, 7) . '.' . $catatan;
    }
}
