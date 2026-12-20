<?php

require __DIR__ . '/../bootstrap.php';

$pelanggan = wajibMasukPelanggan();
$pemilik = $pelanggan->getId();

$pdo = Database::koneksi();

$repo = new AlatRepository($pdo);

function kueriPesanan(
    PDO $pdo,
    string $sql,
    array $nilai
): PDOStatement {

    $stmt = $pdo->prepare($sql);

    $stmt->execute($nilai);

    return $stmt;
}

function versiPesanan(
    array $pesanan,
    array $detail
): string {

    return hash(
        'sha256',
        serialize([$pesanan, $detail])
    );
}

function kembaliKelola(
    string $pesan,
    string $tujuan
): void {

    $_SESSION['info_kelola'] = $pesan;

    header('Location: ' . $tujuan, true, 303);

    exit;
}

$post = $_SERVER['REQUEST_METHOD'] === 'POST';

$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if (($post || isset($_GET['id'])) && !$id) {

    http_response_code(400);

    exit('Nomor pesanan tidak valid.');
}

if ($post && !tokenPelangganValid()) {

    http_response_code(403);

    exit(
        'Formulir sudah kedaluwarsa. '
        . 'Buka kembali Pesanan Saya.'
    );
}

$sqlPesanan = '
    SELECT
        id_transaksi,
        tgl_mulai,
        tgl_selesai,
        total_biaya,
        status
    FROM transaksi
    WHERE id_transaksi = ?
    AND id_pelanggan = ?
';

$sqlDetail = '
    SELECT
        id_alat,
        jumlah,
        harga_satuan,
        subtotal
    FROM detail_transaksi
    WHERE id_transaksi = ?
    ORDER BY id_alat
';

$sqlBayar = "
    SELECT id_pembayaran
    FROM pembayaran
    WHERE id_transaksi = ?
    AND status IN ('menunggu', 'lunas')
    LIMIT 1
";

$pesanan = null;
$detail = [];
$boleh = false;
$versi = '';

if ($id) {

    try {

        if ($post) {
            $pdo->beginTransaction();
        }

        $kunci = $post ? ' FOR UPDATE' : '';

        $pesanan = kueriPesanan(
            $pdo,
            $sqlPesanan . $kunci,
            [$id, $pemilik]
        )->fetch(PDO::FETCH_ASSOC);

        if (!$pesanan) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            http_response_code(404);

            exit('Pesanan tidak ditemukan.');
        }

        $bayar = kueriPesanan(
            $pdo,
            $sqlBayar . $kunci,
            [$id]
        )->fetchColumn();

        $boleh =
            $pesanan['status'] === 'menunggu'
            && $bayar === false;

        $detail = kueriPesanan(
            $pdo,
            $sqlDetail . $kunci,
            [$id]
        )->fetchAll(
            PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC
        );

        $versi = versiPesanan(
            $pesanan,
            $detail
        );

        if ($post) {

            if (!$boleh) {

                throw new DomainException(
                    'Pesanan sudah diproses. '
                    . 'Hubungi admin untuk perubahan.'
                );
            }

            if (($_POST['versi'] ?? '') !== $versi) {

                throw new DomainException(
                    'Pesanan sudah berubah. '
                    . 'Periksa rincian terbaru sebelum melanjutkan.'
                );
            }

            if (($_POST['belum_bayar'] ?? '') !== '1') {

                throw new DomainException(
                    'Jika sudah membayar QRIS, hubungi admin. '
                    . 'Jika belum, centang konfirmasi.'
                );
            }

            $aksi = $_POST['aksi'] ?? '';


            if ($aksi === 'batal') {

                kueriPesanan(
                    $pdo,
                    "UPDATE transaksi
                     SET status = 'dibatalkan'
                     WHERE id_transaksi = ?
                     AND id_pelanggan = ?",
                    [$id, $pemilik]
                );

                kueriPesanan(
                    $pdo,
                    'DELETE FROM verifikasi_sewa
                     WHERE id_transaksi = ?',
                    [$id]
                );

                $pdo->commit();

                kembaliKelola(
                    "Pesanan #$id berhasil dibatalkan.",
                    'kelola-pesanan.php'
                );
            }


            if ($aksi !== 'ubah') {

                throw new DomainException(
                    'Pilihan tidak valid.'
                );
            }

            $mulai = $_POST['tgl_mulai'] ?? null;

            $selesai = $_POST['tgl_selesai'] ?? null;

            if (
                !is_string($mulai) ||
                !is_string($selesai)
            ) {

                throw new DomainException(
                    'Isi kedua tanggal sewa.'
                );
            }

            $hari = KalkulatorSewa::durasi(
                $mulai,
                $selesai
            );

            if ($mulai < date('Y-m-d')) {

                throw new DomainException(
                    'Tanggal mulai tidak boleh di masa lalu.'
                );
            }

            $jumlahBaru = [];

            foreach (
                (array) ($_POST['qty'] ?? [])
                as $idAlat => $isi
            ) {

                $nomor = filter_var(
                    $idAlat,
                    FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 1]]
                );

                $jumlah = filter_var(
                    $isi,
                    FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 0]]
                );

                if (
                    $nomor === false ||
                    $jumlah === false
                ) {

                    throw new DomainException(
                        'Jumlah tiap alat harus berupa '
                        . 'bilangan bulat mulai dari 0.'
                    );
                }

                if ($jumlah > 0) {

                    $jumlahBaru[$nomor] = $jumlah;
                }
            }

            if (!$jumlahBaru) {

                throw new DomainException(
                    'Pilih minimal satu alat '
                    . 'atau gunakan Batalkan pesanan.'
                );
            }

            $ids = array_unique(
                array_merge(
                    array_keys($detail),
                    array_keys($jumlahBaru)
                )
            );

            $repo->kunciBaris($ids);

            kueriPesanan(
                $pdo,
                'DELETE FROM detail_transaksi
                 WHERE id_transaksi = ?',
                [$id]
            );

            $stok = $repo->stokTersedia(
                $mulai,
                $selesai,
                array_keys($jumlahBaru)
            );

            $simpan = $pdo->prepare(
                'INSERT INTO detail_transaksi (
                    id_transaksi,
                    id_alat,
                    jumlah,
                    harga_satuan,
                    subtotal
                ) VALUES (?, ?, ?, ?, ?)'
            );

            $total = 0;

            foreach (
                $jumlahBaru as $nomor => $jumlah
            ) {

                $alat = $repo->cariById($nomor);

                if (!$alat) {

                    throw new DomainException(
                        "Alat #$nomor sudah tidak aktif. "
                        . 'Ubah jumlahnya menjadi 0.'
                    );
                }

                $tersedia = $stok[$nomor] ?? 0;

                if ($jumlah > $tersedia) {

                    throw new DomainException(
                        "Stok {$alat->getNama()} tersedia "
                        . "$tersedia unit untuk tanggal tersebut. "
                        . 'Pesanan lama tetap tersimpan.'
                    );
                }

                if (isset($detail[$nomor])) {

                    $alat->setHargaPerHari(
                        (float) $detail[$nomor]['harga_satuan']
                    );
                }

                $subtotal = round(
                    $alat->hitungBiaya(
                        $hari,
                        $jumlah
                    ),
                    2
                );

                $simpan->execute([
                    $id,
                    $nomor,
                    $jumlah,
                    $alat->getHargaPerHari(),
                    $subtotal,
                ]);

                $total += $subtotal;
            }

            kueriPesanan(
                $pdo,
                'UPDATE transaksi
                 SET tgl_mulai = ?,
                     tgl_selesai = ?,
                     total_biaya = ?
                 WHERE id_transaksi = ?
                 AND id_pelanggan = ?',
                [
                    $mulai,
                    $selesai,
                    $total,
                    $id,
                    $pemilik
                ]
            );

            $pdo->commit();

            header(
                'Location: pembayaran.php?id=' . $id,
                true,
                303
            );

            exit;
        }

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {

            $pdo->rollBack();
        }

        if (!$post) {

            throw $e;
        }

        $pesan =
            'Perubahan gagal disimpan. Silakan coba lagi.';

        if (
            $e instanceof DomainException ||
            $e instanceof InvalidArgumentException
        ) {

            $pesan = $e->getMessage();

        } else {

            error_log($e->getMessage());
        }

        kembaliKelola(
            $pesan,
            'kelola-pesanan.php?id=' . $id
        );
    }
}

$info = $_SESSION['info_kelola'] ?? '';

unset($_SESSION['info_kelola']);

$judul = 'Kelola Pesanan';

include __DIR__ . '/partials/header.php';
?>

<h1>Kelola Pesanan</h1>

<?php if ($info): ?>

    <p class="panel" role="status">
        <?= e($info) ?>
    </p>

<?php endif; ?>

<?php if (!$id): ?>

    <?php

    $daftar = kueriPesanan(
        $pdo,
        "SELECT
            t.id_transaksi,
            t.tgl_mulai,
            t.tgl_selesai,
            t.total_biaya

         FROM transaksi t

         WHERE t.id_pelanggan = ?

         AND t.status = 'menunggu'

         AND NOT EXISTS (
             SELECT 1
             FROM pembayaran b
             WHERE b.id_transaksi = t.id_transaksi
             AND b.status IN ('menunggu', 'lunas')
         )

         ORDER BY t.id_transaksi DESC",
        [$pemilik]
    )->fetchAll(PDO::FETCH_ASSOC);

    ?>

    <?php if (!$daftar): ?>

        <p class="panel">
            Belum ada pesanan yang bisa diubah
            atau dibatalkan.
        </p>

    <?php endif; ?>

    <?php foreach ($daftar as $p): ?>

        <article class="panel"
                 style="margin-bottom:1rem">

            <h2>
                Pesanan #<?= (int) $p['id_transaksi'] ?>
            </h2>

            <p>

                <?= e($p['tgl_mulai']) ?>

                sampai

                <?= e($p['tgl_selesai']) ?>

                ·

                <?= rupiah((float) $p['total_biaya']) ?>

            </p>

            <a class="tombol sekunder"
               href="?id=<?= (int) $p['id_transaksi'] ?>">

                Ubah atau batalkan

            </a>

        </article>

    <?php endforeach; ?>

<?php elseif (!$boleh): ?>

    <p class="panel">
        Pesanan ini sudah diproses.
        Hubungi admin jika perlu bantuan.
    </p>

<?php else: ?>

    <?php

    $alatTampil = kueriPesanan(
        $pdo,
        'SELECT
            id_alat,
            nama_alat,
            harga_per_hari,
            aktif
         FROM alat
         WHERE aktif = 1

         OR id_alat IN (
             SELECT id_alat
             FROM detail_transaksi
             WHERE id_transaksi = ?
         )

         ORDER BY nama_alat',
        [$id]
    );

    ?>

    <form method="post"
          class="panel"
          action="?id=<?= (int) $id ?>">

        <h2>
            Pesanan #<?= (int) $id ?>
        </h2>

        <p>

            Total saat ini

            <strong>
                <?= rupiah(
                    (float) $pesanan['total_biaya']
                ) ?>
            </strong>

        </p>

        <input type="hidden"
               name="csrf"
               value="<?= e(tokenPelanggan()) ?>">

        <input type="hidden"
               name="versi"
               value="<?= e($versi) ?>">


        <fieldset>

            <legend>Periode sewa</legend>

            <label>

                Tanggal mulai

                <input type="date"
                       name="tgl_mulai"
                       min="<?= date('Y-m-d') ?>"
                       value="<?= e($pesanan['tgl_mulai']) ?>"
                       required>

            </label>

            <label>

                Tanggal selesai

                <input type="date"
                       name="tgl_selesai"
                       min="<?= date('Y-m-d') ?>"
                       value="<?= e($pesanan['tgl_selesai']) ?>"
                       required>

            </label>

        </fieldset>


        <fieldset>

            <legend>Jumlah alat</legend>

            <p>
                Isi 0 untuk melepas alat.
                Stok diperiksa saat menyimpan perubahan.
            </p>

            <?php foreach ($alatTampil as $a): ?>

                <?php

                $nomor = (int) $a['id_alat'];

                $lama = $detail[$nomor] ?? [];

                $harga = (float) (
                    $lama['harga_satuan']
                    ?? $a['harga_per_hari']
                );

                ?>

                <label>

                    <?= e($a['nama_alat']) ?>

                    · <?= rupiah($harga) ?>/hari

                    <?= $a['aktif']
                        ? ''
                        : '(nonaktif, isi 0)' ?>

                    <input type="number"
                           name="qty[<?= $nomor ?>]"
                           min="0"
                           step="1"
                           value="<?= (int) ($lama['jumlah'] ?? 0) ?>"
                           required>

                </label>

            <?php endforeach; ?>

        </fieldset>


        <p>
            Sudah membayar QRIS atau mengirim bukti?
            Hubungi admin sebelum mengubah pesanan.
        </p>

        <label>

            <input type="checkbox"
                   name="belum_bayar"
                   value="1"
                   required>

            Saya belum membayar pesanan ini.

        </label>


        <button type="submit"
                name="aksi"
                value="ubah">

            Simpan dan lihat total QRIS

        </button>


        <details>

            <summary>Batalkan pesanan</summary>

            <p>
                Semua alat dalam pesanan
                #<?= (int) $id ?>
                akan dilepas dari jadwal sewa.
            </p>

            <p>
                Foto identitas dan selfie yang digunakan
                untuk verifikasi akan dihapus otomatis
                setelah pembatalan berhasil.
            </p>

            <button type="submit"
                    name="aksi"
                    value="batal"
                    class="bahaya"
                    formnovalidate
                    onclick="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">

                Ya, batalkan pesanan ini

            </button>

        </details>

    </form>

<?php endif; ?>

<p>
    <a href="pesanan-saya.php">
        Kembali ke Pesanan Saya
    </a>
</p>

<?php include __DIR__ . '/partials/footer.php'; ?>