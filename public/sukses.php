<?php
require __DIR__ . '/../bootstrap.php';

if (empty($_SESSION['pelanggan_id'])) {
    header('Location: pelanggan-login.php');
    exit;
}

$pesanan = $_SESSION['sukses'] ?? [];
unset($_SESSION['sukses']);

$idPesanan = filter_var(
    $pesanan['id'] ?? null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

$idPemilik = (string) ($pesanan['id_pelanggan'] ?? '');
$idPelanggan = (string) $_SESSION['pelanggan_id'];

if ($idPesanan === false || $idPemilik !== $idPelanggan) {
    header('Location: pesanan-saya.php');
    exit;
}

header('Location: pembayaran.php?id=' . $idPesanan, true, 303);
exit;