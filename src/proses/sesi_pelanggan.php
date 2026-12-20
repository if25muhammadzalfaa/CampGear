<?php

function tokenPelanggan(): string
{
    return $_SESSION['csrf_pelanggan'] ??= bin2hex(random_bytes(32));
}

function tokenPelangganValid(): bool
{
    $token = $_POST['csrf'] ?? null;

    return isset($_SESSION['csrf_pelanggan'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_pelanggan'], $token);
}

function pilihanSewa(array $data): array
{
    $pilihan = [];

    $alat = filter_var(
        $data['alat'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($alat !== false) {
        $pilihan['alat'] = $alat;
    }

    foreach (['mulai', 'selesai'] as $key) {
        if (isset($data[$key]) && is_string($data[$key])
            && preg_match('/^\d{4}-\d{2}-\d{2}$/D', $data[$key])) {
            $pilihan[$key] = $data[$key];
        }
    }

    return $pilihan;
}

function wajibMasukPelanggan(array $pilihan = []): Pelanggan
{
    if (isset($_SESSION['pelanggan_id'])) {
        $repo = new PelangganRepository(Database::koneksi());
        $akun = $repo->cariAkun($_SESSION['pelanggan_id']);

        if ($akun !== null) {
            return $akun;
        }

        unset(
            $_SESSION['pelanggan_id'],
            $_SESSION['csrf_pelanggan'],
            $_SESSION['sukses'],
            $_SESSION['error']
        );
    }

    $query = http_build_query(['sewa' => 1] + pilihanSewa($pilihan));
    header('Location: pelanggan-login.php?' . $query, true, 303);
    exit;
}