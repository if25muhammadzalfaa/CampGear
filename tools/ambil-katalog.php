<?php
declare(strict_types=1);

// Hanya untuk PHP CLI di laptop. Tidak mengunduh atau menjalankan SQL/PHP.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
ini_set('display_errors', '0');
ini_set('log_errors', '0');
date_default_timezone_set('Asia/Jakarta');
const SUMBER = 'https://raw.githubusercontent.com/if25muhammadzalfaa/CampGear/main/';
const AKAR = __DIR__ . '/..';

function statusKatalog(string $teks, int $kode = 0): never
{
    global $direktori;
    $baris = date('Y-m-d H:i:s') . ' WIB  ' . $teks . PHP_EOL;
    echo $baris;
    if (is_dir($direktori)) {
        @file_put_contents($direktori . '/status.txt', $baris, LOCK_EX);
    }
    exit($kode);
}

function unduhKatalog(string $path, int $batas, bool $awal = false): ?string
{
    $h = curl_init(SUMBER . $path);
    $isi = '';
    curl_setopt_array($h, [
        CURLOPT_USERAGENT => 'CampGear-Laragon/2.0',
        CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_CONNECTTIMEOUT => 6, CURLOPT_TIMEOUT => 24,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_WRITEFUNCTION => static function ($curl, string $chunk) use (&$isi, $batas): int {
            if (strlen($isi) + strlen($chunk) > $batas) {
                return 0;
            }
            $isi .= $chunk;
            return strlen($chunk);
        },
    ]);
    if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA')) {
        curl_setopt($h, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NATIVE_CA);
    }
    $ok = curl_exec($h);
    $kode = curl_getinfo($h, CURLINFO_HTTP_CODE);
    if ($awal && $kode === 404) {
        return null;
    }
    if (!$ok || $kode !== 200 || $isi === '') {
        throw new DomainException("Unduhan belum berhasil (HTTP $kode, cURL " . curl_errno($h) . '). Cek internet, sertifikat dan akses GitHub.');
    }
    return $isi;
}

function periksaBarang(array $a): void
{
    foreach (['id_hosting','nama_alat','kategori','deskripsi','harga_per_hari','stok_total','foto','sha256'] as $key) {
        if (!array_key_exists($key, $a)) {
            throw new DomainException('Data barang tidak lengkap.');
        }
    }
    if (!is_int($a['id_hosting']) || $a['id_hosting'] < 1 || $a['id_hosting'] > 2147483647 ||
        !is_string($a['nama_alat']) || !preg_match('/\A.{1,100}\z/u', $a['nama_alat']) ||
        !is_string($a['kategori']) || !preg_match('/\A.{1,50}\z/u', $a['kategori']) ||
        ($a['deskripsi'] !== null && (!is_string($a['deskripsi']) || strlen($a['deskripsi']) > 65535)) ||
        !is_int($a['harga_per_hari']) || $a['harga_per_hari'] < 1000 || $a['harga_per_hari'] > 99999500 ||
        $a['harga_per_hari'] % 500 !== 0 || !is_int($a['stok_total']) ||
        $a['stok_total'] < 0 || $a['stok_total'] > 2147483647 ||
        ($a['foto'] === null ? $a['sha256'] !== null :
            (!is_string($a['foto']) || !preg_match('/\A[a-f0-9]{16}\.(jpg|png|webp)\z/', $a['foto']) ||
            !is_string($a['sha256']) || !preg_match('/\A[a-f0-9]{64}\z/', $a['sha256'])))) {
        throw new DomainException('Format barang atau foto ditolak. Periksa katalog di GitHub.');
    }
}

function simpanFoto(array $a): void
{
    if ($a['foto'] === null) {
        return;
    }
    $folder = AKAR . '/public/uploads';
    if (is_link($folder) || (!is_dir($folder) && !@mkdir($folder, 0755))) {
        throw new DomainException('Periksa izin public/uploads.');
    }
    $tujuan = $folder . '/' . $a['foto'];
    if (is_link($tujuan)) {
        throw new DomainException('Tautan file tidak diizinkan.');
    }
    if (file_exists($tujuan)) {
        if (!is_file($tujuan) || hash_file('sha256', $tujuan) !== $a['sha256']) {
            throw new DomainException('Foto lokal berbeda. File lama dipertahankan.');
        }
        return;
    }
    $isi = unduhKatalog('public/uploads/' . $a['foto'], 5242880);
    $mime = ['jpg'=>'image/jpeg', 'png'=>'image/png', 'webp'=>'image/webp'];
    if (hash('sha256', $isi) !== $a['sha256'] ||
        (@getimagesizefromstring($isi)['mime'] ?? '') !== $mime[pathinfo($tujuan, PATHINFO_EXTENSION)]) {
        throw new DomainException('Foto tidak cocok. Akan dicoba kembali.');
    }
    $f = @fopen($tujuan, 'xb');
    if (!$f) {
        throw new DomainException('Foto belum bisa ditulis.');
    }
    $n = fwrite($f, $isi);
    fclose($f);
    if ($n !== strlen($isi)) {
        @unlink($tujuan);
        throw new DomainException('Penyimpanan foto tidak lengkap.');
    }
}

function sidikBarang(array $a): string
{
    return hash('sha256', json_encode([
        $a['nama_alat'], $a['kategori'], $a['deskripsi'] ?? '',
        (int) $a['harga_per_hari'], (int) $a['stok_total'], $a['foto'] ?: null, (int) $a['aktif']
    ], JSON_THROW_ON_ERROR));
}

// Hitung puncak kebutuhan pesanan lokal per tanggal, termasuk yang terlambat.
// Aturan mengikuti AlatRepository::stokTersedia tanpa menyentuh transaksi.
function kebutuhanLokal(PDO $db, int $id): int
{
    $q = $db->prepare("SELECT t.tgl_mulai, t.tgl_selesai, t.status, d.jumlah
        FROM detail_transaksi d JOIN transaksi t ON t.id_transaksi = d.id_transaksi
        WHERE d.id_alat = ? AND t.status IN ('menunggu','dikonfirmasi','berjalan')
        AND t.tgl_kembali IS NULL");
    $q->execute([$id]);
    $hari = date('Y-m-d');
    $beda = [];
    foreach ($q as $r) {
        $awal = max($hari, $r['tgl_mulai']);
        $akhir = $r['tgl_selesai'];
        if ($akhir < $hari && $r['status'] === 'berjalan') {
            $akhir = '9999-12-31';
        }
        if ($akhir < $awal) {
            continue;
        }
        // Penambahan pada awal hari, pengurangan setelah hari terakhir.
        $beda[$awal.'A'] = ($beda[$awal.'A'] ?? 0) + (int) $r['jumlah'];
        $beda[$akhir.'Z'] = ($beda[$akhir.'Z'] ?? 0) - (int) $r['jumlah'];
    }
    ksort($beda, SORT_STRING);
    $jumlah = $puncak = 0;
    foreach ($beda as $delta) {
        $jumlah += $delta;
        $puncak = max($puncak, $jumlah);
    }
    return $puncak;
}

function cariLokal(PDO $db, array $a, array|false $peta, bool $kunci): ?array
{
    $sql = 'SELECT a.id_alat, a.nama_alat, a.foto, a.deskripsi, a.harga_per_hari,
                   a.stok_total, a.aktif, k.nama_kategori AS kategori
            FROM alat a JOIN kategori k ON k.id_kategori = a.id_kategori WHERE ';
    if ($peta) {
        $sql .= 'a.id_alat = ?';
        $params = [$peta['id_alat']];
    } else {
        $sql .= 'a.nama_alat = ? OR a.foto = ? OR a.foto = ?';
        $params = [$a['nama_alat'], $a['foto'], $a['foto_awal']];
    }
    $q = $db->prepare($sql . ($kunci ? ' FOR UPDATE' : ''));
    $q->execute($params);
    $calon = $q->fetchAll();
    if (!$calon && !$peta) {
        return null;
    }
    if (count($calon) !== 1 || $calon[0]['nama_alat'] !== $a['nama_alat']) {
        throw new DomainException('identitas barang berbeda atau ganda');
    }
    return $calon[0];
}

function cocokLokal(?array $lama, array $a, array|false $peta, string $target): void
{
    if ($lama === null) {
        return;
    }
    $saatIni = sidikBarang($lama);
    $terakhir = $peta ? $peta['sidik'] : $a['hash_awal'];
    if ($saatIni !== $terakhir && $saatIni !== $target) {
        throw new DomainException('isi lokal berbeda, perubahan lokal dipertahankan');
    }
}

function perbaruiLokal(PDO $db, array $a, int $rev): string
{
    $asal = $a['id_hosting'];
    $target = sidikBarang($a);
    $q = $db->prepare('SELECT id_alat, revisi, sidik FROM cg_peta_katalog WHERE id_hosting = ?');
    $q->execute([$asal]);
    $peta = $q->fetch();
    if ($peta && (int) $peta['revisi'] > $rev) {
        return 'cache';
    }
    if ($peta && (int) $peta['revisi'] === $rev && $peta['sidik'] !== $target) {
        throw new DomainException('isi berbeda pada revisi yang sama');
    }
    $lama = cariLokal($db, $a, $peta, false);
    cocokLokal($lama, $a, $peta, $target);
    if (!$lama && !$a['aktif']) {
        // Tidak perlu membuat barang nonaktif yang belum ada di laptop.
        return 'tetap';
    }
    if ($peta && (int) $peta['revisi'] === $rev && $peta['sidik'] === $target && sidikBarang($lama) === $target) {
        return 'tetap';
    }
    // Foto lama berkas lokal bisa memiliki kompresi berbeda. Jangan menimpa
    // foto dengan nama lama. Aksi Ganti foto selalu menghasilkan nama baru.
    $lamaAda = $lama && $a['foto'] && $lama['foto'] === $a['foto']
        && $a['foto_awal'] === $a['foto'] && is_file(AKAR . '/public/uploads/' . $a['foto']);
    if (!$lamaAda) {
        simpanFoto($a);
    }
    $db->beginTransaction();
    try {
        $cek = $db->prepare('SELECT id_alat, revisi, sidik FROM cg_peta_katalog WHERE id_hosting = ? FOR UPDATE');
        $cek->execute([$asal]);
        if ($cek->fetch() !== $peta) {
            throw new DomainException('pemetaan berubah, coba lagi');
        }
        $sekarang = cariLokal($db, $a, $peta, true);
        if (($sekarang['id_alat'] ?? null) !== ($lama['id_alat'] ?? null)) {
            throw new DomainException('barang berubah saat diproses');
        }
        cocokLokal($sekarang, $a, $peta, $target);
        $id = (int) ($sekarang['id_alat'] ?? 0);
        $hasil = 'tetap';
        if (!$sekarang || sidikBarang($sekarang) !== $target) {
            if ($sekarang && ($a['stok_total'] < $sekarang['stok_total'] ||
                (!$sekarang['aktif'] && $a['aktif']))) {
                $butuh = kebutuhanLokal($db, $id);
                if ($a['stok_total'] < $butuh) {
                    throw new DomainException("pesanan lokal masih membutuhkan $butuh unit");
                }
            }
            $q = $db->prepare('SELECT id_kategori FROM kategori WHERE nama_kategori = ? FOR UPDATE');
            $q->execute([$a['kategori']]);
            $kat = $q->fetchColumn();
            if ($kat === false) {
                $db->prepare('INSERT INTO kategori (nama_kategori) VALUES (?)')->execute([$a['kategori']]);
                $kat = (int) $db->lastInsertId();
            }
            $params = [$kat, $a['deskripsi'], $a['foto'], $a['harga_per_hari'], $a['stok_total'], $a['aktif']];
            if ($sekarang) {
                $params[] = $id;
                $db->prepare('UPDATE alat SET id_kategori = ?, deskripsi = ?, foto = ?,
                              harga_per_hari = ?, stok_total = ?, aktif = ? WHERE id_alat = ?')->execute($params);
                $hasil = (int) $sekarang['aktif'] !== $a['aktif']
                    ? ($a['aktif'] ? 'aktif' : 'nonaktif') : 'diubah';
            } else {
                $params[] = $a['nama_alat'];
                $db->prepare('INSERT INTO alat (id_kategori, deskripsi, foto, harga_per_hari,
                              stok_total, aktif, nama_alat) VALUES (?,?,?,?,?,?,?)')->execute($params);
                $id = (int) $db->lastInsertId();
                $hasil = 'baru';
            }
        }
        if ($peta) {
            $db->prepare('UPDATE cg_peta_katalog SET revisi = ?, sidik = ? WHERE id_hosting = ?')
                ->execute([$rev, $target, $asal]);
        } else {
            $db->prepare('INSERT INTO cg_peta_katalog (id_hosting, id_alat, revisi, sidik) VALUES (?,?,?,?)')
                ->execute([$asal, $id, $rev, $target]);
        }
        $db->commit();
        return $hasil;
    } catch (Throwable $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        throw $e;
    }
}

$direktori = (getenv('LOCALAPPDATA') ?: sys_get_temp_dir()) . '/CampGear';
@mkdir($direktori, 0700, true);
$lock = @fopen($direktori . '/sinkron.lock', 'c');
if (!$lock) {
    statusKatalog('Tidak bisa membuat kunci proses lokal.', 1);
}
if (!flock($lock, LOCK_EX | LOCK_NB)) {
    echo 'Sinkronisasi lain sedang berjalan.' . PHP_EOL;
    exit;
}
try {
    if (!extension_loaded('pdo_mysql') || !extension_loaded('curl')) {
        statusKatalog('Aktifkan ekstensi PHP curl dan pdo_mysql di Laragon.', 1);
    }
    $env = @parse_ini_file(AKAR . '/.env', false, INI_SCANNER_RAW);
    $host = $env['DB_HOST'] ?? '';
    $nama = $env['DB_NAME'] ?? '';
    if (!in_array($host, ['localhost', '127.0.0.1'], true) ||
        !preg_match('/\A[A-Za-z0-9_-]+\z/', $nama) ||
        !preg_match('/\A[A-Za-z0-9_]+\z/', $env['DB_CHARSET'] ?? 'utf8mb4')) {
        statusKatalog('Dihentikan. Cek DB_HOST lokal dan DB_NAME di .env Laragon.', 1);
    }
    require_once AKAR . '/config/database.php';
    $db = Database::koneksi();
    $db->query('SELECT a.id_alat,a.nama_alat,a.deskripsi,a.foto,a.stok_total,a.harga_per_hari,
                a.aktif,k.nama_kategori FROM alat a JOIN kategori k ON k.id_kategori=a.id_kategori LIMIT 0');
    $teks = unduhKatalog('katalog/hosting.json', 2097152, true);
    if ($teks === null) {
        statusKatalog("MySQL $nama siap. Katalog GitHub belum terlihat (404). Periksa pengiriman awal dan akses publik.");
    }
    $data = json_decode($teks, true, 8, JSON_THROW_ON_ERROR);
    if (($data['versi'] ?? 0) === 1) {
        statusKatalog('Menunggu katalog v2. Buka Kelola Barang di hosting dan klik Sinkronkan katalog sekarang.');
    }
    $rev = $data['revisi'] ?? 0;
    if (($data['versi'] ?? 0) !== 2 || !is_int($rev) || $rev < 1 ||
        empty($data['barang']) || !is_array($data['barang']) || !array_is_list($data['barang'])) {
        throw new DomainException('Format katalog GitHub tidak dikenal.');
    }
    $ids = [];
    foreach ($data['barang'] as $a) {
        periksaBarang($a);
        if (isset($ids[$a['id_hosting']]) || !in_array($a['aktif'] ?? null, [0,1], true) ||
            !is_string($a['hash_awal'] ?? null) || !preg_match('/\A[a-f0-9]{64}\z/', $a['hash_awal']) ||
            !array_key_exists('foto_awal', $a) ||
            ($a['foto_awal'] !== null && (!is_string($a['foto_awal']) ||
            !preg_match('/\A[a-f0-9]{16}\.(jpg|png|webp)\z/', $a['foto_awal'])))) {
            throw new DomainException('ID ganda atau metadata barang tidak valid.');
        }
        $ids[$a['id_hosting']] = true;
    }
    // Pemetaan disimpan hanya di database lokal. Tidak pernah dikirim ke GitHub.
    $db->exec("CREATE TABLE IF NOT EXISTS cg_peta_katalog (
        id_hosting INT PRIMARY KEY, id_alat INT NOT NULL UNIQUE,
        revisi BIGINT UNSIGNED NOT NULL, sidik CHAR(64) CHARACTER SET ascii NOT NULL,
        FOREIGN KEY (id_alat) REFERENCES alat(id_alat) ON DELETE CASCADE ON UPDATE CASCADE
    ) ENGINE=InnoDB");
    $tertinggi = (int) $db->query('SELECT MAX(revisi) FROM cg_peta_katalog')->fetchColumn();
    if ($tertinggi > $rev) {
        statusKatalog("Salinan GitHub revisi $rev lebih lama dari revisi lokal $tertinggi. Perubahan dilewati.");
    }
    $jumlah = ['baru'=>0,'diubah'=>0,'nonaktif'=>0,'aktif'=>0,'tetap'=>0,'cache'=>0];
    $kendala = [];
    $mulai = microtime(true);
    foreach ($data['barang'] as $a) {
        $id = $a['id_hosting'];
        if (microtime(true) - $mulai > 45) {
            $kendala[] = 'waktu habis, sisanya pada putaran berikutnya';
            break;
        }
        try {
            $jenis = perbaruiLokal($db, $a, $rev);
            $jumlah[$jenis]++;
        } catch (DomainException $e) {
            $kendala[] = "#$id " . $e->getMessage();
        } catch (Throwable $e) {
            $kendala[] = "#$id periksa izin dan struktur MySQL serta foto";
        }
    }
    $ringkas = "MySQL $nama, revisi $rev. ";
    foreach ($jumlah as $jenis => $n) {
        if ($n) {
            $ringkas .= "$n $jenis. ";
        }
    }
    statusKatalog($ringkas . ($kendala ? 'Tertunda ' . implode(' | ', array_slice($kendala, 0, 5)) : ''), $kendala ? 2 : 0);
} catch (DomainException $e) {
    statusKatalog($e->getMessage(), 1);
} catch (JsonException $e) {
    statusKatalog('JSON katalog tidak valid.', 1);
} catch (Throwable $e) {
    statusKatalog('Cek MySQL Laragon, .env lokal, izin membuat tabel cg_peta_katalog dan versi PHP.', 1);
}
