<?php

require __DIR__ . '/partials/admin.php';

header('Cache-Control: private, no-store');

$db = Database::koneksi();

$repo = new AlatRepository($db);

$foto = new PenyimpananFoto(
    __DIR__ . '/uploads'
);


$aktif = ($_GET['status'] ?? '') !== 'nonaktif';

$tab = $aktif ? 'aktif' : 'nonaktif';


$pesan = $_SESSION['pesan'] ?? '';

unset($_SESSION['pesan']);


$teks = static fn(string $k): string =>
    is_string($_POST[$k] ?? null)
        ? trim($_POST[$k])
        : '';


$angka = static function (string $k) use ($teks): int {

    $nilai = filter_var(
        $teks($k),
        FILTER_VALIDATE_INT
    );

    return $nilai === false
        ? -1
        : (int) $nilai;
};


$aksi = $teks('aksi');

// Fitur ini mati sampai diaktifkan secara eksplisit di .env hosting.
$kirimKatalog = envCampGear('CG_KIRIM_KATALOG') === '1';
$statusGit = $_SESSION['cg_katalog'] ?? '';
unset($_SESSION['cg_katalog']);

$terbitkan = static function (int $idPrioritas = 0) use ($db): string {
    try {
        return SinkronKatalog::kirim($db, $idPrioritas);
    } catch (Throwable $e) {
        return 'GitHub belum diperbarui. Periksa file SinkronKatalog.php di hosting.';
    }
};

$id = $angka('id_alat');

$nama = $teks('nama');

$kat = $teks('kategori_baru')
    ?: $teks('kategori');

$harga = $angka('harga');

$stok = $angka('stok');

$deskripsi = $teks('deskripsi');

$error = '';

$baru = null;

$fotoLama = null;


$stokBebas = static fn(array $ids = []): array =>
    $repo->stokTersedia(
        date('Y-m-d'),
        '9999-12-31',
        $ids
    );


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {


        if (
            !$_POST &&
            !empty($_SERVER['CONTENT_LENGTH'])
        ) {

            throw new DomainException(
                'Ukuran unggahan melebihi batas server.'
            );
        }


        cekAdmin();

        if ($kirimKatalog && $aksi === 'kirim_katalog') {
            $_SESSION['cg_katalog'] = $terbitkan();
            header('Location: admin-alat.php#sinkron-katalog', true, 303);
            exit;
        }


        if (
            !in_array(
                $aksi,
                [
                    'tambah',
                    'ubah',
                    'ubah_deskripsi',
                    'ganti_foto',
                    'nonaktifkan',
                    'aktifkan'
                ],
                true
            )
        ) {

            throw new DomainException(
                'Tindakan tidak valid.'
            );
        }


        if (
            $aksi !== 'tambah' &&
            $id < 1
        ) {

            throw new DomainException(
                'ID barang tidak valid.'
            );
        }


        if (strlen($deskripsi) > 65535) {

            throw new DomainException(
                'Deskripsi terlalu panjang.'
            );
        }


        if (
            $aksi === 'tambah' ||
            $aksi === 'ubah'
        ) {

            $batas = $aksi === 'tambah'
                ? 1
                : 0;


            if (
                $harga < 1000 ||
                $harga > 99999500 ||
                $harga % 500 !== 0
            ) {

                throw new DomainException(
                    'Harga harus Rp1.000 sampai Rp99.999.500 dengan kelipatan Rp500.'
                );
            }


            if (
                $stok < $batas ||
                $stok > 2147483647
            ) {

                throw new DomainException(
                    "Stok harus berupa bilangan bulat minimal $batas."
                );
            }
        }


        if ($aksi === 'tambah') {

            if (
                !preg_match(
                    '/\A.{1,100}\z/u',
                    $nama
                ) ||
                !preg_match(
                    '/\A.{1,50}\z/u',
                    $kat
                )
            ) {

                throw new DomainException(
                    'Periksa nama dan kategori barang.'
                );
            }
        }


        if (
            $aksi === 'tambah' ||
            $aksi === 'ganti_foto'
        ) {

            $baru = $foto->simpan(
                $_FILES['foto'] ?? null
            );

            if (
                $aksi === 'ganti_foto' &&
                !$baru
            ) {

                throw new DomainException(
                    'Pilih foto baru.'
                );
            }
        }


        $db->beginTransaction();


        if ($aksi !== 'tambah') {

            $repo->kunciBaris([$id]);
        }


        if ($aksi === 'tambah') {

            $id = $repo->tambah(
                $repo->idKategori($kat),
                $nama,
                $harga,
                $stok,
                $baru,
                $deskripsi
            );

            $tab = 'aktif';

            $pesan = "$nama berhasil ditambahkan.";


        } elseif ($aksi === 'ubah') {

            $alat = $repo->cariById($id)
                ?? throw new DomainException(
                    'Barang tidak ditemukan atau sudah nonaktif.'
                );

            $stokLama = $alat->getStokTotal();


            if (
                $teks('harga_lama')
                    !== (string) $alat->getHargaPerHari() ||
                $teks('stok_lama')
                    !== (string) $stokLama
            ) {

                throw new DomainException(
                    'Harga atau stok sudah berubah. Periksa data terbaru sebelum menyimpan.'
                );
            }


            $bebas = $stokBebas([$id]);

            $minimum = $stokLama
                - ($bebas[$id] ?? 0);


            if ($stok < $minimum) {

                throw new DomainException(
                    "Stok minimal $minimum unit untuk memenuhi pesanan yang masih aktif."
                );
            }


            $repo->ubah(
                $id,
                $harga,
                $stok
            );

            $tab = 'aktif';

            $pesan =
                'Harga dan stok berhasil disimpan.';


        } elseif ($aksi === 'ubah_deskripsi') {

            $repo->ubahDeskripsi(
                $id,
                $deskripsi
            );

            $pesan =
                'Deskripsi berhasil disimpan.';


        } elseif ($aksi === 'ganti_foto') {

            $alat = $repo->cariById($id)
                ?? throw new DomainException(
                    'Barang tidak ditemukan atau sudah nonaktif.'
                );

            if ($baru === null) {

                throw new DomainException(
                    'Foto baru tidak tersedia.'
                );
            }

            $fotoLama = $alat->getFoto();

            $repo->ubahFoto(
                $id,
                $baru
            );

            $pesan =
                'Foto berhasil diganti.';


        } elseif ($aksi === 'nonaktifkan') {

            if (!$repo->cariById($id)) {

                throw new DomainException(
                    'Barang tidak ditemukan atau sudah nonaktif.'
                );
            }

            $repo->nonaktifkan($id);

            $tab = 'nonaktif';

            $pesan =
                'Barang dipindahkan ke daftar nonaktif.';


        } else {

            if (!$repo->aktifkan($id)) {

                throw new DomainException(
                    'Barang tidak ditemukan atau sudah aktif.'
                );
            }

            $tab = 'aktif';

            $pesan =
                'Barang kembali tampil di katalog.';
        }


        $db->commit();

    } catch (Throwable $e) {


        if ($db->inTransaction()) {

            $db->rollBack();
        }


        if ($baru !== null) {

            $foto->hapus($baru);
        }


        if (
            $e instanceof DomainException ||
            $e instanceof InvalidArgumentException
        ) {

            $error = $e->getMessage();

        } else {

            error_log($e->getMessage());

            $error =
                'Gagal menyimpan barang. Silakan coba lagi.';
        }
    }


    if ($error === '') {


        if ($fotoLama !== null) {

            $foto->hapus($fotoLama);
        }

        // Sesudah commit. Gangguan GitHub tidak membatalkan penyimpanan barang.
        if ($kirimKatalog) {
            $pesan .= ' ' . $terbitkan($id);
        }
        $_SESSION['pesan'] = $pesan;

        header(
            "Location: admin-alat.php?status=$tab&disimpan=$id#alat-$id",
            true,
            303
        );

        exit;
    }
}


$kategori = $repo->semuaKategori();

$daftar = $repo->semua($aktif);

$bebas = $aktif
    ? $stokBebas()
    : [];

$grup = [
    '' => 'Semua kategori'
];

$unit = 0;


foreach ($daftar as $a) {

    $unit += $a->getStokTotal();

    $grup[$a->getKategori()] =
        $a->getKategori();
}

$ulang =
    $error !== '' &&
    $aksi === 'tambah';

$disimpan = filter_input(
    INPUT_GET,
    'disimpan',
    FILTER_VALIDATE_INT
);


bukaAdmin('Kelola Barang');


ringkasan([

    (
        $aktif
            ? 'Jenis alat aktif'
            : 'Jenis nonaktif'
    ) => count($daftar),

    'Total unit' => $unit,

    'Kategori' => count($grup) - 1

]);

?>


<?php if ($error !== ''): ?>

    <p
        class="alert"
        role="alert"
    >

        <?= e($error) ?>

    </p>

<?php endif; ?>


<?php if ($kirimKatalog): ?>
    <details id="sinkron-katalog" style="margin:0 0 16px" <?= $statusGit !== '' ? 'open' : '' ?>>
        <summary style="cursor:pointer;font-weight:700">Sinkronisasi katalog otomatis</summary>
        <p>Barang baru, perubahan harga, stok, deskripsi, foto, serta status aktif
            dikirim ke GitHub setelah disimpan. Menonaktifkan barang menyembunyikannya
            dari katalog. Data dan foto yang sudah dikirim tetap ada di repositori publik.
            Gunakan tombol ini saat pertama kali atau untuk mengulang kiriman tertunda.</p>
        <?php if ($statusGit !== ''): ?>
            <p role="status"><?= e($statusGit) ?></p>
        <?php endif; ?>
        <form method="post">
            <?= tokenAdmin() ?>
            <input type="hidden" name="aksi" value="kirim_katalog">
            <button type="submit">Sinkronkan katalog sekarang</button>
        </form>
    </details>
<?php endif; ?>

<section class="inventaris">

    <details
        class="baru"
        <?= $ulang ? 'open' : '' ?>
    >

        <summary>

            Tambah barang

        </summary>

        <form
            method="post"
            class="panel"
            enctype="multipart/form-data"
        >

            <?= tokenAdmin() ?>

            <input
                type="hidden"
                name="aksi"
                value="tambah"
            >


            <label class="penuh">

                Nama barang

                <input
                    type="text"
                    name="nama"
                    maxlength="100"
                    value="<?= $ulang
                        ? e($teks('nama'))
                        : ''
                    ?>"
                    required
                >

            </label>


            <label>

                Kategori

                <select name="kategori">

                    <?php foreach ($kategori as $k): ?>

                        <option
                            value="<?= e($k) ?>"
                            <?= $ulang &&
                                $teks('kategori') === $k
                                ? 'selected'
                                : ''
                            ?>
                        >

                            <?= e($k) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </label>


            <label>

                Kategori baru (opsional)

                <input
                    type="text"
                    name="kategori_baru"
                    maxlength="50"
                    placeholder="Contoh Aksesori"
                    value="<?= $ulang
                        ? e($teks('kategori_baru'))
                        : ''
                    ?>"
                >

            </label>


            <label>

                Stok awal

                <input
                    type="number"
                    name="stok"
                    min="1"
                    max="2147483647"
                    value="<?= $ulang
                        ? e($teks('stok'))
                        : '1'
                    ?>"
                    required
                >

            </label>


            <label>

                Harga per hari (Rp)

                <input
                    type="number"
                    name="harga"
                    min="1000"
                    max="99999500"
                    step="500"
                    value="<?= $ulang
                        ? e($teks('harga'))
                        : ''
                    ?>"
                    required
                >

            </label>


            <label class="penuh">

                Deskripsi

                <textarea
                    name="deskripsi"
                    rows="3"
                    placeholder="Kosongkan untuk deskripsi bawaan"
                ><?= $ulang
                    ? e($teks('deskripsi'))
                    : ''
                ?></textarea>

            </label>


            <label class="penuh">

                Foto · JPG, PNG, WEBP hingga 5 MB

                <input
                    type="file"
                    name="foto"
                    accept="image/jpeg,image/png,image/webp"
                >

            </label>

            <button type="submit">

                Simpan barang

            </button>

        </form>

    </details>


    <nav
        class="tab"
        aria-label="Status barang"
    >

        <?php foreach ([
            'aktif' => 'Aktif',
            'nonaktif' => 'Nonaktif'
        ] as $k => $v): ?>

            <a
                href="?status=<?= $k ?>"
                <?= $k === $tab
                    ? 'aria-current="page"'
                    : ''
                ?>
            >

                <?= $v ?>

            </a>

        <?php endforeach; ?>

    </nav>

</section>


<?php

filterAdmin(
    'Cari nama alat atau kategori',
    $grup
);

?>

<?php if (!$daftar): ?>

    <p class="panel">

        Belum ada barang <?= e($tab) ?>.

    </p>

<?php endif; ?>


<?php foreach ($daftar as $a): ?>

    <?php

    $nomor = $a->getId();

    $nama = $a->getNama();

    $kat = $a->getKategori();

    $harga = $a->getHargaPerHari();

    $stok = $a->getStokTotal();

    $minimum = max(
        0,
        $stok - ($bebas[$nomor] ?? 0)
    );

    $gambar = 'uploads/'
        . basename((string) $a->getFoto());

    $gagal =
        $error !== '' &&
        $id === $nomor;

    $hidden = tokenAdmin()
        . '<input type="hidden" name="id_alat" value="'
        . (int) $nomor
        . '">';

    ?>

    <article
        id="alat-<?= $nomor ?>"
        class="entri barang"
        data-grup="<?= e($kat) ?>"
        data-cari="<?= e($nama . ' ' . $kat) ?>"
    >

        <details <?= $gagal ? 'open' : '' ?>>


            <summary>


                <?php if (
                    is_file(__DIR__ . '/' . $gambar)
                ): ?>

                    <img
                        src="<?= e($gambar) ?>"
                        alt="<?= e($nama) ?>"
                        loading="lazy"
                    >

                <?php else: ?>

                    <span class="tanpa">

                        Tanpa foto

                    </span>

                <?php endif; ?>


                <span>

                    <b>

                        <?= e($nama) ?>

                    </b>

                    <small>

                        <?= e($kat) ?>

                    </small>

                </span>


                <span>

                    <small>

                        Tarif per hari

                    </small>

                    <strong>

                        <?= rupiah($harga) ?>

                    </strong>

                </span>


                <span>

                    <small>

                        Stok total

                    </small>

                    <strong>

                        <?= $stok ?> unit

                    </strong>

                </span>

                <span class="buka">

                    Kelola

                </span>

            </summary>


            <div class="isi">


                <?php if ($aktif): ?>

                    <form method="post">

                        <?= $hidden ?>

                        <input
                            type="hidden"
                            name="harga_lama"
                            value="<?= e((string) $harga) ?>"
                        >

                        <input
                            type="hidden"
                            name="stok_lama"
                            value="<?= $stok ?>"
                        >


                        <label>

                            Harga per hari (Rp)

                            <input
                                type="number"
                                name="harga"
                                min="1000"
                                max="99999500"
                                step="500"
                                value="<?= e((string) $harga) ?>"
                                required
                            >

                        </label>


                        <label>

                            Stok total

                            <input
                                type="number"
                                name="stok"
                                min="<?= $minimum ?>"
                                max="2147483647"
                                value="<?= $stok ?>"
                                required
                            >

                            <small>

                                Stok minimum untuk
                                pesanan aktif ·
                                <?= $minimum ?> unit

                            </small>

                        </label>

                        <button
                            type="submit"
                            name="aksi"
                            value="ubah"
                        >

                            Simpan harga dan stok

                        </button>

                    </form>

                <?php else: ?>

                    <p>
                        Aktifkan kembali barang
                        untuk mengubah harga,
                        stok, dan foto.
                    </p>

                <?php endif; ?>


                <form method="post">

                    <?= $hidden ?>

                    <label>

                        Deskripsi <?= e($nama) ?>

                        <textarea
                            name="deskripsi"
                            rows="4"
                        ><?= e(
                            $gagal &&
                            $aksi === 'ubah_deskripsi'
                                ? $teks('deskripsi')
                                : $a->getDeskripsi()
                        ) ?></textarea>

                    </label>

                    <button
                        type="submit"
                        name="aksi"
                        value="ubah_deskripsi"
                    >

                        Simpan deskripsi

                    </button>

                </form>


                <?php if ($aktif): ?>

                    <form
                        method="post"
                        enctype="multipart/form-data"
                        class="penuh"
                    >

                        <?= $hidden ?>

                        <label>

                            Foto baru · Maks. 5 MB

                            <input
                                type="file"
                                name="foto"
                                accept="image/jpeg,image/png,image/webp"
                                required
                            >

                        </label>

                        <button
                            type="submit"
                            class="tombol sekunder"
                            name="aksi"
                            value="ganti_foto"
                        >

                            Ganti foto

                        </button>

                    </form>

                <?php endif; ?>


                <form
                    method="post"
                    class="penuh"
                >

                    <?= $hidden ?>

                    <button
                        type="submit"
                        name="aksi"
                        value="<?= $aktif
                            ? 'nonaktifkan'
                            : 'aktifkan'
                        ?>"
                        class="<?= $aktif
                            ? 'bahaya'
                            : 'tombol'
                        ?>"
                        data-konfirmasi="<?= $aktif
                            ? 'Nonaktifkan'
                            : 'Aktifkan'
                        ?> <?= e($nama) ?>?"
                    >

                        <?= $aktif
                            ? 'Nonaktifkan barang'
                            : 'Aktifkan kembali'
                        ?>

                    </button>

                </form>

            </div>

        </details>


        <?php if (
            $pesan &&
            $nomor === $disimpan
        ): ?>

            <p
                role="status"
                class="sukses"
            >

                <?= e($pesan) ?>

            </p>

        <?php endif; ?>

    </article>

<?php endforeach; ?>

<?php tutupAdmin(); ?>