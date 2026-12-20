<?php
require __DIR__ . '/../bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !tokenPelangganValid()) {
    http_response_code(400);
    exit('Permintaan tidak valid.');
}

unset(
    $_SESSION['pelanggan_id'],
    $_SESSION['csrf_pelanggan'],
    $_SESSION['sukses'],
    $_SESSION['error']
);

session_regenerate_id(true);
header('Location: index.php', true, 303);
exit;