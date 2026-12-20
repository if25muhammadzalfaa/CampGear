<?php

require __DIR__ . '/partials/admin.php';

header('Cache-Control: private, no-store');

$db = Database::koneksi();

$hari = date('Y-m-d');


$label = [
    'menunggu' => 'Menunggu konfirmasi',
    'dikonfirmasi' => 'Dikonfirmasi',
    'berjalan' => 'Sedang disewa',
    'selesai' => 'Selesai',
    'dibatalkan' => 'Dibatalkan'
];


$tahap = [
    'menunggu' => [
        'dikonfirmasi',
        'Konfirmasi pesanan'
    ],

    'dikonfirmasi' => [
        'berjalan',
        'Tandai diambil'
    ],

    'berjalan' => [
        'selesai',
        'Tandai dikembalikan'
    ]
];


$query = static function (
    string $sql,
    array $data = []
) use ($db): PDOStatement {

    $st = $db->prepare($sql);

    $st->execute($data);

    return $st;
};


$lewat = static fn(array $p): bool =>
    in_array(
        $p['status'],
        ['menunggu', 'dikonfirmasi'],
        true
    )
    && $hari > $p['tgl_selesai'];


$dicentang = static fn(string $nama): bool =>
    ($_POST[$nama] ?? '') === '1';


if (isset($_GET['foto'])) {

    $id = filter_input(
        INPUT_GET,
        'id',
        FILTER_VALIDATE_INT
    );

    $kolom = match ($_GET['foto']) {
        'identitas' => 'foto_identitas',
        'selfie' => 'foto_selfie',
        default => null
    };

    if (!$id || $id < 1 || !$kolom) {

        http_response_code(400);

        exit('Permintaan foto tidak valid.');
    }

    $foto = $query(
        "SELECT v.$kolom
         FROM verifikasi_sewa v
         JOIN transaksi t
            ON t.id_transaksi = v.id_transaksi
         WHERE v.id_transaksi = ?
         AND t.status IN (
            'menunggu',
            'dikonfirmasi',
            'berjalan'
         )",
        [$id]
    )->fetchColumn();

    if (!$foto) {

        http_response_code(404);

        exit('Foto tidak tersedia.');
    }

    header('Content-Type: image/jpeg');

    header('X-Content-Type-Options: nosniff');

    header('Cross-Origin-Resource-Policy: same-origin');

    echo $foto;

    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        cekAdmin();

        $id = filter_input(
            INPUT_POST,
            'id_transaksi',
            FILTER_VALIDATE_INT
        );

        $dari = $_POST['dari'] ?? '';

        $aksi = $_POST['aksi'] ?? '';


        if (
            !$id ||
            $id < 1 ||
            !is_string($dari) ||
            !isset($tahap[$dari]) ||
            !in_array(
                $aksi,
                [
                    'lanjut',
                    'batalkan',
                    'tidak_diambil'
                ],
                true
            )
        ) {

            throw new DomainException(
                'Tindakan tidak valid.'
            );
        }

        $db->beginTransaction();


        $p = $query(
            'SELECT
                status,
                tgl_mulai,
                tgl_selesai,
                total_biaya,
                wajib_verifikasi
             FROM transaksi
             WHERE id_transaksi = ?
             FOR UPDATE',
            [$id]
        )->fetch();


        if (
            !$p ||
            $p['status'] !== $dari ||
            ($_POST['total_dilihat'] ?? '')
                !== (string) $p['total_biaya'] ||
            ($_POST['mulai'] ?? '')
                !== $p['tgl_mulai'] ||
            ($_POST['selesai'] ?? '')
                !== $p['tgl_selesai']
        ) {

            throw new DomainException(
                'Pesanan berubah atau tidak ditemukan. Periksa kembali.'
            );
        }

        $tujuan = $tahap[$dari][0];


        if ($aksi === 'tidak_diambil') {

            if (
                !$lewat($p) ||
                !$dicentang('konfirmasi_tidak_diambil')
            ) {

                throw new DomainException(
                    'Pesanan belum dapat ditandai tidak diambil.'
                );
            }


            $tujuan = 'dibatalkan';

        } elseif ($lewat($p)) {

            throw new DomainException(
                'Periode sewa sudah lewat. Periksa pengambilan alat.'
            );


        } elseif ($aksi === 'batalkan') {

            if (
                $dari !== 'menunggu' ||
                $query(
                    "SELECT 1
                     FROM pembayaran
                     WHERE id_transaksi = ?
                     AND status = 'lunas'
                     LIMIT 1 FOR UPDATE",
                    [$id]
                )->fetchColumn()
            ) {

                throw new DomainException(
                    'Pesanan ini tidak bisa dibatalkan.'
                );
            }

            $tujuan = 'dibatalkan';
        }


        if ($tujuan === 'dikonfirmasi') {

            $ada = $query(
                'SELECT 1
                 FROM verifikasi_sewa
                 WHERE id_transaksi = ?
                 AND OCTET_LENGTH(foto_identitas) > 0
                 AND OCTET_LENGTH(foto_selfie) > 0
                 FOR UPDATE',
                [$id]
            )->fetchColumn();


            if (
                $p['wajib_verifikasi'] &&
                !$ada
            ) {

                throw new DomainException(
                    'Foto verifikasi belum lengkap.'
                );
            }


            if (
                $ada &&
                (
                    !$dicentang('ktp_terbaca') ||
                    !$dicentang('foto_cocok')
                )
            ) {

                throw new DomainException(
                    'Periksa kelengkapan KTP dan kecocokan wajah.'
                );
            }

            $total = (string) $p['total_biaya'];


            $bayar = $query(
                "SELECT
                    id_pembayaran,
                    metode,
                    jumlah,
                    status
                 FROM pembayaran
                 WHERE id_transaksi = ?
                 AND status IN ('menunggu', 'lunas')
                 FOR UPDATE",
                [$id]
            )->fetchAll();


            if (
                count($bayar) > 1 ||
                (
                    $bayar &&
                    (string) $bayar[0]['jumlah'] !== $total
                )
            ) {

                throw new DomainException(
                    'Jumlah atau nominal pembayaran tidak sesuai.'
                );
            }

            if (
                !$bayar ||
                $bayar[0]['status'] === 'menunggu'
            ) {

                if (!$dicentang('dana_masuk')) {

                    throw new DomainException(
                        'Pastikan dana QRIS sudah diterima.'
                    );
                }


                if (!$bayar) {

                    $query(
                        "INSERT INTO pembayaran (
                            id_transaksi,
                            metode,
                            jumlah,
                            status
                        )
                        VALUES (?, 'qris', ?, 'lunas')",
                        [
                            $id,
                            $total
                        ]
                    );


                } elseif ($bayar[0]['metode'] === 'qris') {

                    $query(
                        "UPDATE pembayaran
                         SET status = 'lunas',
                             tgl_bayar = CURRENT_TIMESTAMP
                         WHERE id_pembayaran = ?",
                        [
                            $bayar[0]['id_pembayaran']
                        ]
                    );

                } else {

                    throw new DomainException(
                        'Periksa metode pembayaran.'
                    );
                }
            }
        }


        if ($tujuan === 'berjalan') {

            if (
                $hari < $p['tgl_mulai'] ||
                $hari > $p['tgl_selesai']
            ) {

                throw new DomainException(
                    'Pengambilan hanya bisa dicatat selama periode sewa.'
                );
            }

            $query(
                'UPDATE transaksi
                 SET status = ?
                 WHERE id_transaksi = ?',
                [
                    $tujuan,
                    $id
                ]
            );


        } elseif ($tujuan === 'selesai') {

            $tarif = $query(
                'SELECT COALESCE(
                    SUM(harga_satuan * jumlah), 0
                 )
                 FROM detail_transaksi
                 WHERE id_transaksi = ?',
                [$id]
            )->fetchColumn();


            $denda = KalkulatorSewa::denda(
                $p['tgl_selesai'],
                $hari,
                (float) $tarif
            );

            $query(
                'UPDATE transaksi
                 SET status = ?,
                     tgl_kembali = ?,
                     denda = ?
                 WHERE id_transaksi = ?',
                [
                    $tujuan,
                    $hari,
                    $denda,
                    $id
                ]
            );


        } else {

            $query(
                'UPDATE transaksi
                 SET status = ?,
                     id_admin = ?
                 WHERE id_transaksi = ?',
                [
                    $tujuan,
                    $_SESSION['admin_id'],
                    $id
                ]
            );
        }


        if (
            in_array(
                $tujuan,
                ['selesai', 'dibatalkan'],
                true
            )
        ) {

            $query(
                'DELETE FROM verifikasi_sewa
                 WHERE id_transaksi = ?',
                [$id]
            );
        }

        $db->commit();

        $hasil = $aksi === 'tidak_diambil'
            ? 'Dibatalkan karena tidak diambil'
            : $label[$tujuan];

        $_SESSION['hasil_admin'] = [
            'sukses',
            "Pesanan #$id · $hasil"
        ];

    } catch (Throwable $e) {

        if ($db->inTransaction()) {

            $db->rollBack();
        }

        if (!$e instanceof DomainException) {

            error_log($e->getMessage());
        }

        $_SESSION['hasil_admin'] = [
            'alert',
            $e instanceof DomainException
                ? $e->getMessage()
                : 'Perubahan gagal disimpan. Silakan coba lagi.'
        ];
    }

    header(
        'Location: admin-pesanan.php',
        true,
        303
    );

    exit;
}


$rows = $query(
    "SELECT
        t.id_transaksi,
        t.status,
        t.tgl_mulai,
        t.tgl_selesai,
        t.tgl_kembali,
        t.total_biaya,
        t.denda,
        t.wajib_verifikasi,
        p.nama,
        p.no_hp,
        a.nama_alat,
        d.jumlah,
        d.subtotal,

        EXISTS(
            SELECT 1
            FROM verifikasi_sewa v
            WHERE v.id_transaksi = t.id_transaksi
            AND OCTET_LENGTH(v.foto_identitas) > 0
            AND OCTET_LENGTH(v.foto_selfie) > 0
        ) AS ada_foto,

        EXISTS(
            SELECT 1
            FROM pembayaran b
            WHERE b.id_transaksi = t.id_transaksi
            AND b.status = 'lunas'
        ) AS lunas

     FROM transaksi t

     JOIN pelanggan p
        ON p.id_pelanggan = t.id_pelanggan

     LEFT JOIN detail_transaksi d
        ON d.id_transaksi = t.id_transaksi

     LEFT JOIN alat a
        ON a.id_alat = d.id_alat

     ORDER BY
        t.tgl_pesan DESC,
        t.id_transaksi DESC,
        d.id_detail"
);


$daftar = [];

foreach ($rows as $r) {

    $id = (int) $r['id_transaksi'];

    $daftar[$id] ??= $r + [
        'alat' => []
    ];

    if ($r['nama_alat'] !== null) {

        $daftar[$id]['alat'][] = $r;
    }
}


$jumlah = array_count_values(
    array_column($daftar, 'status')
);


$tanggal = static fn(string $tgl): string =>
    date('d/m/Y', strtotime($tgl));


[$kelas, $pesan] =
    $_SESSION['hasil_admin'] ?? ['', ''];

unset($_SESSION['hasil_admin']);


bukaAdmin('Pesanan Masuk');


ringkasan([
    'Menunggu' =>
        $jumlah['menunggu'] ?? 0,

    'Dikonfirmasi' =>
        $jumlah['dikonfirmasi'] ?? 0,

    'Sedang disewa' =>
        $jumlah['berjalan'] ?? 0
]);

?>


<?php if ($pesan): ?>

    <p
        class="<?= e($kelas) ?>"
        role="status"
    >
        <?= e($pesan) ?>
    </p>

<?php endif; ?>


<?php

filterAdmin(
    'Cari nomor, nama, HP atau alat',
    ['' => 'Semua status'] + $label
);

?>

<?php if (!$daftar): ?>

    <p class="panel">
        Belum ada pesanan masuk.
    </p>

<?php endif; ?>


<?php foreach ($daftar as $id => $p): ?>

    <?php

    $s = $p['status'];

    $ada =
        $p['ada_foto'] &&
        isset($tahap[$s]);

    $tunggu = $s === 'menunggu';

    $terkunci =
        $tunggu &&
        $p['wajib_verifikasi'] &&
        !$ada;

    $terlewat = $lewat($p);

    $total = rupiah(
        (float) $p['total_biaya']
    );

    $alat = implode(
        ', ',
        array_column(
            $p['alat'],
            'nama_alat'
        )
    );

    $cari = "#$id {$p['nama']} {$p['no_hp']} $alat";

    if ($terlewat) {

        $cari .= ' lewat masa sewa';
    }

    ?>

    <details
        class="entri pesanan"
        data-grup="<?= e($s) ?>"
        data-cari="<?= e($cari) ?>"
    >


        <summary>

            <span>

                <small>

                    Pesanan #<?= $id ?>

                    <?= $terlewat
                        ? ' · Lewat masa sewa'
                        : ''
                    ?>

                </small>

                <b>
                    <?= e($p['nama']) ?>
                </b>

            </span>

            <span>

                <small>
                    Periode sewa
                </small>

                <?= $tanggal($p['tgl_mulai']) ?>

                –

                <?= $tanggal($p['tgl_selesai']) ?>

            </span>

            <strong>
                <?= e($total) ?>
            </strong>

            <span class="status">

                <?= e($label[$s] ?? $s) ?>

            </span>

            <span class="buka">
                Detail
            </span>

        </summary>

        <div class="isi">


            <section>

                <h2>
                    Rincian sewa
                </h2>

                <p>

                    <?= e($p['nama']) ?>

                    ·

                    <?= e($p['no_hp']) ?>

                </p>

                <?php foreach ($p['alat'] as $b): ?>

                    <p class="item">

                        <span>

                            <?= (int) $b['jumlah'] ?>

                            ×

                            <?= e($b['nama_alat']) ?>

                        </span>

                        <strong>

                            <?= rupiah(
                                (float) $b['subtotal']
                            ) ?>

                        </strong>

                    </p>

                <?php endforeach; ?>

                <p class="item">

                    <b>Total sewa</b>

                    <b><?= e($total) ?></b>

                </p>

                <p>

                    <?= $p['lunas']
                        ? 'Pembayaran tercatat lunas'
                        : 'Belum tercatat lunas'
                    ?>

                </p>

            </section>


            <section>

                <?php if ($ada): ?>

                    <h2>
                        Verifikasi identitas
                    </h2>

                    <div class="aksi">

                        <a
                            class="tombol sekunder"
                            href="?id=<?= $id ?>&amp;foto=identitas"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Lihat KTP
                        </a>

                        <a
                            class="tombol sekunder"
                            href="?id=<?= $id ?>&amp;foto=selfie"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Lihat selfie
                        </a>

                    </div>

                    <p>
                        Foto dihapus setelah alat
                        dikembalikan atau pesanan
                        dibatalkan.
                    </p>

                <?php endif; ?>


                <?php if ($s === 'selesai'): ?>

                    <h2>
                        Pengembalian
                    </h2>

                    <p>

                        Tanggal kembali ·

                        <?= $p['tgl_kembali']
                            ? $tanggal($p['tgl_kembali'])
                            : 'Belum tercatat'
                        ?>

                    </p>

                    <p>

                        Denda ·

                        <?= rupiah(
                            (float) $p['denda']
                        ) ?>

                    </p>

                    <strong>

                        Total dan denda ·

                        <?= rupiah(
                            (float) $p['total_biaya']
                            + (float) $p['denda']
                        ) ?>

                    </strong>


                <?php elseif ($s === 'dibatalkan'): ?>

                    <h2>
                        Pesanan dibatalkan
                    </h2>

                    <?php if ($p['lunas']): ?>

                        <p>
                            Riwayat pembayaran tetap
                            tersimpan. Pengembalian dana
                            diproses manual jika diperlukan.
                        </p>

                    <?php endif; ?>


                <?php elseif (
                    $s === 'dikonfirmasi' &&
                    $hari < $p['tgl_mulai']
                ): ?>

                    <p>

                        Pengambilan dapat dicatat mulai

                        <?= $tanggal($p['tgl_mulai']) ?>.

                    </p>


                <?php elseif (isset($tahap[$s])): ?>

                    <form method="post">

                        <?= tokenAdmin() ?>

                        <input
                            type="hidden"
                            name="id_transaksi"
                            value="<?= $id ?>"
                        >

                        <input
                            type="hidden"
                            name="dari"
                            value="<?= e($s) ?>"
                        >

                        <input
                            type="hidden"
                            name="total_dilihat"
                            value="<?= e((string) $p['total_biaya']) ?>"
                        >

                        <input
                            type="hidden"
                            name="mulai"
                            value="<?= e($p['tgl_mulai']) ?>"
                        >

                        <input
                            type="hidden"
                            name="selesai"
                            value="<?= e($p['tgl_selesai']) ?>"
                        >


                        <?php if ($terlewat): ?>

                            <h2>
                                Periode sewa sudah berakhir
                            </h2>

                            <p>
                                Pengambilan belum tercatat.
                                Pembatalan akan menghapus
                                foto verifikasi. Sistem tidak
                                mengembalikan dana secara
                                otomatis.
                            </p>

                            <label>

                                <input
                                    type="checkbox"
                                    name="konfirmasi_tidak_diambil"
                                    value="1"
                                    required
                                >

                                Saya sudah memastikan alat
                                tidak diambil dan urusan
                                pembayaran sudah diselesaikan.

                            </label>

                            <div class="aksi">

                                <button
                                    type="submit"
                                    name="aksi"
                                    value="tidak_diambil"
                                    class="bahaya"
                                    data-konfirmasi="Batalkan pesanan #<?= $id ?> dan hapus foto verifikasi secara permanen?"
                                >
                                    Tandai tidak diambil
                                </button>

                            </div>

                        <?php else: ?>


                            <?php if ($tunggu): ?>

                                <?php if (!$p['lunas']): ?>

                                    <label>

                                        <input
                                            type="checkbox"
                                            name="dana_masuk"
                                            value="1"
                                            required
                                        >

                                        Saya sudah memeriksa
                                        dan menerima dana QRIS
                                        sebesar <?= e($total) ?>.

                                    </label>

                                <?php endif; ?>


                                <?php if ($ada): ?>

                                    <label>

                                        <input
                                            type="checkbox"
                                            name="ktp_terbaca"
                                            value="1"
                                            required
                                        >

                                        Nama, NIK, alamat lengkap,
                                        dan foto KTP terlihat jelas
                                        tanpa ditutup.

                                    </label>

                                    <label>

                                        <input
                                            type="checkbox"
                                            name="foto_cocok"
                                            value="1"
                                            required
                                        >

                                        Saya sudah mencocokkan
                                        wajah di KTP dengan selfie
                                        dan keduanya cocok.

                                    </label>

                                <?php elseif ($terkunci): ?>

                                    <p class="alert">

                                        Foto verifikasi belum
                                        lengkap. Konfirmasi terkunci.

                                    </p>

                                <?php else: ?>

                                    <p>
                                        Pesanan lama tanpa foto.
                                        Periksa identitas saat
                                        pengambilan.
                                    </p>

                                <?php endif; ?>


                            <?php elseif ($s === 'berjalan'): ?>

                                <p>
                                    Pastikan semua alat sudah
                                    kembali. Denda dihitung saat
                                    pengembalian dicatat.
                                </p>


                            <?php else: ?>

                                <p>
                                    Cocokkan KTP asli dan nomor
                                    pesanan sebelum menyerahkan
                                    alat.
                                </p>

                            <?php endif; ?>


                            <div class="aksi">

                                <button
                                    type="submit"
                                    name="aksi"
                                    value="lanjut"
                                    <?= $terkunci ? 'disabled' : '' ?>
                                    data-konfirmasi="<?= e($tahap[$s][1]) ?> untuk pesanan #<?= $id ?>?"
                                >

                                    <?= e($tahap[$s][1]) ?>

                                </button>

                                <?php if (
                                    $tunggu &&
                                    !$p['lunas']
                                ): ?>

                                    <button
                                        type="submit"
                                        name="aksi"
                                        value="batalkan"
                                        class="bahaya"
                                        formnovalidate
                                        data-konfirmasi="Batalkan pesanan #<?= $id ?> dan hapus foto verifikasi?"
                                    >
                                        Batalkan pesanan
                                    </button>

                                <?php endif; ?>

                            </div>

                        <?php endif; ?>

                    </form>

                <?php endif; ?>

            </section>

        </div>

    </details>

<?php endforeach; ?>

<?php tutupAdmin(); ?>