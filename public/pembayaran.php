<?php
require __DIR__ . '/../bootstrap.php';

if (empty($_SESSION['pelanggan_id'])) {
    header('Location: pelanggan-login.php');
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if (!$id) {
    header('Location: pesanan-saya.php');
    exit;
}

$pdo = Database::koneksi();

$stmt = $pdo->prepare(
    'SELECT tgl_mulai, tgl_selesai, total_biaya, status
     FROM transaksi
     WHERE id_transaksi = ? AND id_pelanggan = ?'
);
$stmt->execute([$id, (int) $_SESSION['pelanggan_id']]);
$pesanan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pesanan) {
    http_response_code(404);
    exit('Pesanan tidak ditemukan.');
}

if ($pesanan['status'] !== 'menunggu') {
    header('Location: pesanan-saya.php');
    exit;
}

$barang = $pdo->prepare(
    'SELECT a.nama_alat, d.jumlah, d.subtotal
     FROM detail_transaksi d
     JOIN alat a ON a.id_alat = d.id_alat
     WHERE d.id_transaksi = ?
     ORDER BY d.id_detail'
);
$barang->execute([$id]);

$total = rupiah((float) $pesanan['total_biaya']);
$gambar = 'assets/img/qris-campgear.png';
$judul = 'Pembayaran QRIS';

include __DIR__ . '/partials/header.php';

$nomorAdmin = trim((string) ($nomorWa ?? ''));
$nomorSiap = $nomorAdmin !== '6281234567890'
    && preg_match('/^62[0-9]{8,13}$/D', $nomorAdmin);

$pembayaranSiap = is_file(__DIR__ . '/' . $gambar) && $nomorSiap;

$pesanWa = "Halo CampGear, saya ingin mengirim bukti pembayaran QRIS "
    . "untuk pesanan #$id sebesar $total.";
$linkWa = 'https://wa.me/' . $nomorAdmin . '?text=' . rawurlencode($pesanWa);
?>

<section class="panel" style="width: 100%; max-width: 600px; box-sizing: border-box; margin: 1rem auto; overflow-wrap: anywhere;">
    <h1>Pembayaran QRIS</h1>

    <p>Pesanan <strong>#<?= $id ?></strong> · Menunggu konfirmasi</p>
    <p>
        Periode sewa:
        <?= e($pesanan['tgl_mulai']) ?> sampai <?= e($pesanan['tgl_selesai']) ?>
    </p>

    <h2>Rincian pesanan</h2>
    <ul>
        <?php foreach ($barang as $item): ?>
            <li>
                <?= e($item['nama_alat']) ?> × <?= (int) $item['jumlah'] ?>
                — <?= e(rupiah((float) $item['subtotal'])) ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <p>
        Total pembayaran<br>
        <strong style="font-size: 1.6rem;"><?= e($total) ?></strong>
    </p>

    <?php if ($pembayaranSiap): ?>
        <img
            src="<?= e($gambar) ?>"
            alt="Kode QRIS untuk pembayaran pesanan CampGear"
            style="display: block; width: 100%; max-width: 300px; height: auto; margin: 1rem auto;"
        >

        <p>
            <a href="<?= e($gambar) ?>" download="QRIS-CampGear.png">
                Unduh QRIS untuk bayar dari HP
            </a>
        </p>

        <ol>
            <li>
                Pindai QRIS lewat aplikasi bank atau dompet digital.
                Kalau memakai HP yang sama, unduh QRIS lalu pilih gambarnya
                dari galeri jika aplikasimu mendukung.
            </li>
            <li>
                Periksa nama merchant dan masukkan nominal
                <strong><?= e($total) ?></strong>. Setelah pembayaran berhasil,
                simpan bukti transaksi.
            </li>
            <li>
                Klik tombol di bawah. Nomor pesanan dan nominal sudah terisi
                di pesan WhatsApp. Lampirkan bukti transaksi, lalu kirim.
            </li>
        </ol>

        <a class="tombol"
           href="<?= e($linkWa) ?>"
           target="_blank"
           rel="noopener noreferrer">
            Kirim bukti via WhatsApp
        </a>

        <p>
            <strong>Sudah membayar dan mengirim bukti?</strong>
            Cukup tunggu admin memeriksa pembayaranmu.
            Kamu bisa memantau statusnya di <strong>Pesanan Saya</strong>.
        </p>
    <?php else: ?>
        <p class="alert">
            Pembayaran QRIS belum tersedia. Pesananmu sudah tersimpan
            dan bisa dibuka kembali dari Pesanan Saya.
        </p>
    <?php endif; ?>

    <p><a href="pesanan-saya.php">Lihat Pesanan Saya</a></p>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>