<?php

require __DIR__ . '/../bootstrap.php';

if (empty($_SESSION['pelanggan_id'])) {
    header('Location: pelanggan-login.php', true, 303);
    exit;
}

$pelanggan = wajibMasukPelanggan();

$label = [
    'menunggu'     => 'Menunggu konfirmasi',
    'dikonfirmasi' => 'Dikonfirmasi',
    'berjalan'     => 'Sedang disewa',
    'selesai'      => 'Selesai',
    'dibatalkan'   => 'Dibatalkan',
];

$filter = [
    'semua'    => 'Semua',
    'menunggu' => 'Menunggu',
] + $label;

$aktif = $_GET['status'] ?? 'semua';

if (!is_string($aktif) || !isset($filter[$aktif])) {
    $aktif = 'semua';
}


$sql = "
    SELECT
        t.id_transaksi,
        t.status,
        t.tgl_mulai,
        t.tgl_selesai,
        t.tgl_kembali,
        t.total_biaya,
        t.denda,

        a.nama_alat,
        a.foto,

        d.jumlah,
        d.subtotal,

        b.status AS status_bayar,
        b.metode,
        b.jumlah AS nominal,
        b.tgl_bayar

    FROM transaksi t

    LEFT JOIN detail_transaksi d
        ON d.id_transaksi = t.id_transaksi

    LEFT JOIN alat a
        ON a.id_alat = d.id_alat

    LEFT JOIN pembayaran b
        ON b.id_pembayaran = (
            SELECT p.id_pembayaran
            FROM pembayaran p

            WHERE p.id_transaksi = t.id_transaksi

            ORDER BY
                CASE p.status
                    WHEN 'lunas' THEN 1
                    WHEN 'menunggu' THEN 2
                    ELSE 3
                END,
                p.id_pembayaran DESC

            LIMIT 1
        )

    WHERE t.id_pelanggan = ?
";

$param = [$pelanggan->getId()];

if ($aktif !== 'semua') {
    $sql .= ' AND t.status = ?';
    $param[] = $aktif;
}

$sql .= "
    ORDER BY
        t.tgl_pesan DESC,
        t.id_transaksi DESC,
        d.id_detail ASC
";

$stmt = Database::koneksi()->prepare($sql);
$stmt->execute($param);

$pesanan = [];

foreach ($stmt as $row) {
    $id = (int) $row['id_transaksi'];

    $pesanan[$id] ??= $row + [
        'barang' => [],
    ];

    if ($row['nama_alat'] !== null) {
        $pesanan[$id]['barang'][] = [
            'nama'     => $row['nama_alat'],
            'jumlah'   => (int) $row['jumlah'],
            'subtotal' => (float) $row['subtotal'],
        ];
    }
}


$tanggal = static function (string $nilai): string {
    $bulan = [
        'Jan', 'Feb', 'Mar', 'Apr',
        'Mei', 'Jun', 'Jul', 'Agu',
        'Sep', 'Okt', 'Nov', 'Des',
    ];

    $d = new DateTimeImmutable($nilai);

    return $d->format('j')
        . ' '
        . $bulan[$d->format('n') - 1]
        . ' '
        . $d->format('Y');
};

$judul = 'Pesanan Saya';

include __DIR__ . '/partials/header.php';

?>

<section class="riwayat">


    <div class="r-judul">

        <h1>Pesanan Saya</h1>

        <a class="tombol" href="sewa.php">

            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M5 12h14M12 5v14"/>
            </svg>

            Sewa alat

        </a>

    </div>


    <nav class="r-filter" aria-label="Filter pesanan">

        <?php foreach ($filter as $key => $nama): ?>

            <a
                href="?status=<?= e($key) ?>"
                <?= $aktif === $key
                    ? 'aria-current="page"'
                    : '' ?>
            >

                <?= e($nama) ?>

                <?php if ($aktif === $key): ?>

                    <span><?= count($pesanan) ?></span>

                <?php endif; ?>

            </a>

        <?php endforeach; ?>

    </nav>


    <form class="r-select" method="get">

        <label for="r-filter">
            Status pesanan
        </label>

        <select
            name="status"
            id="r-filter"
            onchange="this.form.submit()"
        >

            <?php foreach ($filter as $key => $nama): ?>

                <option
                    value="<?= e($key) ?>"
                    <?= $aktif === $key ? 'selected' : '' ?>
                >

                    <?= e($nama) ?>

                    <?= $aktif === $key
                        ? ' (' . count($pesanan) . ')'
                        : '' ?>

                </option>

            <?php endforeach; ?>

        </select>

        <noscript>
            <button type="submit">Pilih</button>
        </noscript>

    </form>


    <?php if (!$pesanan): ?>

        <div class="panel">

            <?php if ($aktif === 'semua'): ?>

                <p>Belum ada pesanan.</p>

                <a href="index.php">
                    Lihat katalog
                </a>

            <?php else: ?>

                <p>Belum ada pesanan dengan status ini.</p>

                <a href="pesanan-saya.php">
                    Lihat semua pesanan
                </a>

            <?php endif; ?>

        </div>

    <?php endif; ?>


    <?php foreach ($pesanan as $id => $p): ?>

        <?php

        $status = $p['status'];
        $bayar = $p['status_bayar'];

        $bisaKelola = $status === 'menunggu'
            && !in_array(
                $bayar,
                ['menunggu', 'lunas'],
                true
            );

        $mulai = $p['tgl_mulai'];
        $akhir = $p['tgl_selesai'];

        $hari = KalkulatorSewa::durasi(
            $mulai,
            $akhir
        );

        $periode = $tanggal($akhir);

        if ($hari > 1) {
            $awal = substr($mulai, 0, 7) === substr($akhir, 0, 7)
                ? (int) substr($mulai, 8)
                : $tanggal($mulai);

            $periode = $awal . '–' . $periode;
        }

        $total = (float) $p['total_biaya'];
        $denda = (float) $p['denda'];

        $foto = basename((string) $p['foto']);

        $jenis = count($p['barang']);

        $jumlah = $jenis > 1
            ? '+ ' . ($jenis - 1) . ' jenis alat lain'
            : (int) $p['jumlah'] . ' unit';

        ?>

        <article class="r-kartu">

            <div class="r-isi">


                <span class="r-foto">

                    <?php if (
                        $foto !== ''
                        && is_file(__DIR__ . '/uploads/' . $foto)
                    ): ?>

                        <img
                            src="uploads/<?= rawurlencode($foto) ?>"
                            alt=""
                            loading="lazy"
                        >

                    <?php else: ?>

                        <svg
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <path d="M2 20 12 4l10 16ZM8 20l4-7 4 7"/>
                        </svg>

                    <?php endif; ?>

                </span>


                <span class="r-id">
                    Pesanan #<?= $id ?>
                </span>


                <div class="r-nama">

                    <h2>
                        <?= e($p['nama_alat'] ?? 'Peralatan camping') ?>
                    </h2>

                    <span>
                        <?= e($jumlah) ?> · <?= $hari ?> hari
                    </span>

                </div>


                <div class="r-periode">

                    <span>Periode sewa</span>

                    <strong>
                        <?= e($periode) ?>
                    </strong>

                </div>


                <div class="r-harga">

                    <span>Total sewa</span>

                    <strong>
                        <?= rupiah($total) ?>
                    </strong>

                </div>


                <span
                    class="r-status"
                    data-status="<?= e($status) ?>"
                ><?= e($label[$status] ?? $status) ?></span>

            </div>


            <?php if ($bayar === 'ditolak'): ?>

                <p class="alert">
                    Pembayaran ditolak. Hubungi admin dan
                    sebutkan pesanan #<?= $id ?>.
                </p>

            <?php endif; ?>


            <div class="r-bawah">

                <?php if ($bisaKelola): ?>

                    <div class="r-aksi">

                        <a
                            href="kelola-pesanan.php?id=<?= $id ?>"
                            class="tombol sekunder"
                        >
                            Ubah atau batalkan
                        </a>

                        <a
                            href="pembayaran.php?id=<?= $id ?>"
                            class="tombol"
                        >
                            Lihat QRIS
                        </a>

                    </div>

                <?php elseif ($status === 'berjalan'): ?>

                    <span class="r-info">

                        <svg
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <rect
                                x="3"
                                y="5"
                                width="18"
                                height="16"
                                rx="3"
                            />

                            <path d="M7 3v4m10-4v4M3 10h18m-13 5h2"/>
                        </svg>

                        Batas pengembalian
                        <?= e($tanggal($akhir)) ?>

                    </span>

                <?php elseif (
                    $status === 'selesai'
                    && $p['tgl_kembali']
                ): ?>

                    <span class="r-info">

                        <svg
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <circle cx="12" cy="12" r="9"/>
                            <path d="m8 12 3 3 5-6"/>
                        </svg>

                        Dikembalikan
                        <?= e($tanggal($p['tgl_kembali'])) ?>

                    </span>

                <?php elseif ($bayar === 'menunggu'): ?>

                    <span class="r-info">
                        Pembayaran sedang diperiksa
                    </span>

                <?php elseif ($bayar === 'lunas'): ?>

                    <span class="r-info">
                        Pembayaran lunas
                    </span>

                <?php endif; ?>


                <details>

                    <summary>

                        Lihat rincian

                        <svg
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <path d="m6 9 6 6 6-6"/>
                        </svg>

                    </summary>

                    <div class="r-detail">

                        <h3>Barang yang disewa</h3>

                        <ul>

                            <?php foreach ($p['barang'] as $item): ?>

                                <li>

                                    <?= e($item['nama']) ?>

                                    × <?= $item['jumlah'] ?>

                                    — <?= rupiah($item['subtotal']) ?>

                                </li>

                            <?php endforeach; ?>

                        </ul>

                        <p>
                            <strong>
                                Total sewa <?= rupiah($total) ?>
                            </strong>
                        </p>


                        <?php if ($bayar === 'lunas'): ?>

                            <p>

                                Pembayaran lunas via

                                <?= e(strtoupper($p['metode'])) ?>

                                · <?= rupiah((float) $p['nominal']) ?>

                                <br>

                                Dicatat pada
                                <?= e($tanggal($p['tgl_bayar'])) ?>

                                pukul

                                <?= (new DateTimeImmutable(
                                    $p['tgl_bayar']
                                ))->format('H:i') ?>

                            </p>

                        <?php elseif ($bayar === 'menunggu'): ?>

                            <p>
                                Admin sedang memeriksa pembayaran.
                            </p>

                        <?php elseif (
                            !$bayar
                            && $status !== 'dibatalkan'
                        ): ?>

                            <p>
                                Pembayaran belum tercatat.
                                Jika sudah mengirim bukti,
                                tunggu konfirmasi admin.
                            </p>

                        <?php endif; ?>


                        <?php if ($status === 'selesai'): ?>

                            <h3>Pengembalian</h3>

                            <p>
                                Tanggal kembali

                                <?= $p['tgl_kembali']
                                    ? e($tanggal($p['tgl_kembali']))
                                    : 'belum tercatat' ?>
                            </p>

                            <p>
                                Denda keterlambatan
                                <?= rupiah($denda) ?>
                            </p>

                            <p>
                                <strong>
                                    Total sewa dan denda
                                    <?= rupiah($total + $denda) ?>
                                </strong>
                            </p>

                        <?php endif; ?>

                    </div>

                </details>

            </div>

        </article>

    <?php endforeach; ?>

</section>

<?php include __DIR__ . '/partials/footer.php'; ?>