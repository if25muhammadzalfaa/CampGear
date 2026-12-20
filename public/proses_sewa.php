<?php

require __DIR__ . '/../bootstrap.php';

$pilihan = pilihanSewa([
    'alat'    => $_POST['alat'] ?? null,
    'mulai'   => $_POST['tgl_mulai'] ?? null,
    'selesai' => $_POST['tgl_selesai'] ?? null,
]);

$pelanggan = wajibMasukPelanggan($pilihan);

if (
    $_SERVER['REQUEST_METHOD'] !== 'POST' ||
    !tokenPelangganValid()
) {
    http_response_code(400);

    exit(
        'Permintaan tidak valid. Silakan buka kembali halaman sewa.'
    );
}

function bacaFotoVerifikasi(string $nama): string
{
    $isi = $_POST[$nama] ?? null;

    if (
        !is_string($isi) ||
        $isi === '' ||
        strlen($isi) > 2_000_000
    ) {
        throw new InvalidArgumentException(
            'Lengkapi foto identitas dan selfie terlebih dahulu.'
        );
    }

    $jpeg = base64_decode($isi, true);

    $info = $jpeg
        ? @getimagesizefromstring($jpeg)
        : false;

    if (
        !$info ||
        $info[2] !== IMAGETYPE_JPEG ||
        max($info[0], $info[1]) > 1280
    ) {
        throw new InvalidArgumentException(
            'Foto tidak valid. Silakan ambil ulang.'
        );
    }

    if (
        !function_exists('imagecreatefromstring') ||
        !function_exists('imagejpeg')
    ) {
        throw new RuntimeException(
            'Ekstensi GD belum aktif pada PHP.'
        );
    }

    $gambar = @imagecreatefromstring($jpeg);

    if (!$gambar) {
        throw new InvalidArgumentException(
            'Foto tidak terbaca. Silakan ambil ulang.'
        );
    }

    ob_start();

    try {

        if (!imagejpeg($gambar, null, 85)) {
            throw new RuntimeException(
                'Gagal memproses foto.'
            );
        }

        return ob_get_contents();

    } finally {
        ob_end_clean();
    }
}

try {

    $versiDisetujui = $_POST['setuju_pengambilan'] ?? '';

    $jumlahAlat = array_map(
        'intval',
        (array) ($_POST['qty'] ?? [])
    );

    $fotoIdentitas = bacaFotoVerifikasi('foto_identitas');

    $fotoSelfie = bacaFotoVerifikasi('foto_selfie');

    $service = new SewaService(Database::koneksi());

    $transaksi = $service->buatPesanan(
        $pelanggan,
        $pilihan['mulai'] ?? '',
        $pilihan['selesai'] ?? '',
        $jumlahAlat,
        is_string($versiDisetujui)
            ? $versiDisetujui
            : '',
        $fotoIdentitas,
        $fotoSelfie
    );

    header(
        'Location: pembayaran.php?id=' . $transaksi->getId(),
        true,
        303
    );

    exit;

} catch (LogicException $e) {

    $_SESSION['error'] = $e->getMessage();

} catch (Throwable $e) {

    error_log($e->getMessage());

    $_SESSION['error'] =
        'Pesanan belum dapat disimpan. Silakan coba lagi.';
}

header(
    'Location: sewa.php?' . http_build_query($pilihan),
    true,
    303
);

exit;