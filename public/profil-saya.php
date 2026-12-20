<?php

require __DIR__ . '/../bootstrap.php';

header('Cache-Control: private, no-store');


if (empty($_SESSION['pelanggan_id'])) {

    header(
        'Location: pelanggan-login.php',
        true,
        303
    );

    exit;
}


$profil = wajibMasukPelanggan();

$pdo = Database::koneksi();

$id = (int) $profil->getId();

$nama = $profil->getNama();

$email = $profil->getEmail();

$noHp = $profil->getNoHp();


$edit = ($_GET['edit'] ?? '') === '1';

$namaForm = $nama;

$hpForm = $noHp;

$error = '';

$tersimpan =
    ($_SESSION['profil_disimpan'] ?? null) === $id;

unset($_SESSION['profil_disimpan']);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $edit = true;


    if (!tokenPelangganValid()) {

        http_response_code(403);

        $error =
            'Sesi formulir berakhir. Silakan periksa data dan coba lagi.';

    } else {


        $namaForm = is_string($_POST['nama'] ?? null)
            ? trim($_POST['nama'])
            : '';


        $hpForm = is_string($_POST['no_hp'] ?? null)
            ? trim($_POST['no_hp'])
            : '';

        try {


            if (
                !preg_match(
                    '/\A[^\p{Cc}]{1,100}\z/u',
                    $namaForm
                ) ||
                !preg_match(
                    '/\S/u',
                    $namaForm
                )
            ) {

                throw new InvalidArgumentException(
                    'Isi nama lengkap dengan maksimal 100 karakter.'
                );
            }


            $hpBersih = str_replace(
                [' ', '-', '(', ')'],
                '',
                $hpForm
            );


            $perubahan = clone $profil;

            $perubahan->setNama(
                $namaForm
            );

            $perubahan->setNoHp(
                $hpBersih
            );


            $simpan = $pdo->prepare(
                'UPDATE pelanggan
                 SET nama = ?,
                     no_hp = ?
                 WHERE id_pelanggan = ?
                 AND password_hash IS NOT NULL'
            );

            $simpan->execute([
                $perubahan->getNama(),
                $perubahan->getNoHp(),
                $id
            ]);


            $_SESSION['profil_disimpan'] = $id;

            header(
                'Location: profil-saya.php#akun',
                true,
                303
            );

            exit;

        } catch (InvalidArgumentException $e) {

            $error = $e->getMessage();

        } catch (PDOException $e) {

            error_log(
                'CampGear | Gagal memperbarui profil | '
                . $e->getCode()
            );

            $error =
                'Profil belum tersimpan. Silakan coba lagi.';
        }
    }
}


preg_match_all(
    '/(?:^|\s)(\S)/u',
    $nama,
    $huruf
);

$inisial = implode(
    '',
    array_slice(
        $huruf[1],
        0,
        2
    )
);


$q = $pdo->prepare(
    "SELECT
        p.created_at,

        COUNT(t.id_transaksi) AS total,

        COUNT(
            CASE WHEN t.status = 'berjalan'
            THEN 1 END
        ) AS aktif,

        COUNT(
            CASE WHEN t.status = 'selesai'
            THEN 1 END
        ) AS selesai

     FROM pelanggan p

     LEFT JOIN transaksi t
        ON t.id_pelanggan = p.id_pelanggan

     WHERE p.id_pelanggan = ?

     GROUP BY
        p.id_pelanggan,
        p.created_at"
);

$q->execute([$id]);

$info = $q->fetch(PDO::FETCH_ASSOC);

if (!$info) {

    header(
        'Location: pelanggan-login.php',
        true,
        303
    );

    exit;
}


$q = $pdo->prepare(
    "SELECT
        t.id_transaksi,
        t.status,
        t.tgl_mulai,
        t.tgl_selesai,
        t.total_biaya,

        (
            SELECT GROUP_CONCAT(
                a.nama_alat
                ORDER BY d.id_detail
                SEPARATOR ', '
            )

            FROM detail_transaksi d

            JOIN alat a
                ON a.id_alat = d.id_alat

            WHERE d.id_transaksi = t.id_transaksi

        ) AS alat

     FROM transaksi t

     WHERE t.id_pelanggan = ?

     ORDER BY
        t.tgl_pesan DESC,
        t.id_transaksi DESC

     LIMIT 2"
);

$q->execute([$id]);

$pesanan = $q->fetchAll(PDO::FETCH_ASSOC);


$status = [
    'menunggu' => 'Menunggu konfirmasi',
    'dikonfirmasi' => 'Dikonfirmasi',
    'berjalan' => 'Sedang disewa',
    'selesai' => 'Selesai',
    'dibatalkan' => 'Dibatalkan'
];


$bulan = explode(
    ' ',
    'Jan Feb Mar Apr Mei Jun Jul Agu Sep Okt Nov Des'
);

$tanggal = static function (
    string $nilai
) use ($bulan): string {

    $t = new DateTimeImmutable($nilai);

    return $t->format('j')
        . ' '
        . $bulan[(int) $t->format('n') - 1]
        . ' '
        . $t->format('Y');
};


$ikon = static function (string $jenis): void {

    $d = [

        'orang' =>
            'M16 8a4 4 0 1 1-8 0 4 4 0 1 1 8 0M4 21a8 6 0 0 1 16 0',

        'email' =>
            'M3 5h18v14H3zM3 6l9 7 9-7',

        'hp' =>
            'M8 2h8q2 0 2 2v16q0 2-2 2H8q-2 0-2-2V4q0-2 2-2M11 18h2',

        'paket' =>
            'M3 7l9-5 9 5v10l-9 5-9-5zM3 7l9 5 9-5M12 12v10M7.5 4.5l9 5',

        'tenda' =>
            'M2 20L14 3M22 20L10 3M3 19h18M8 19l4-7 4 7',

        'cek' =>
            'M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0M7 12l3 3 7-7',

        'keluar' =>
            'M10 4H4v16h6M9 12h12m-5-5 5 5-5 5'

    ];

    echo '<svg
        width="22"
        height="22"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="1.8"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true">

        <path d="' . $d[$jenis] . '"/>

    </svg>';
};


$judul = $edit
    ? 'Edit Profil'
    : 'Profil Saya';

require __DIR__ . '/partials/header.php';

?>

<div class="cg-profil">


    <header class="cg-sampul">

        <div
            class="cg-avatar"
            aria-hidden="true"
        >

            <?= e($inisial) ?>

        </div>

        <div class="cg-nama">

            <b>Profil saya</b>

            <h1>

                <?= e($nama) ?>

            </h1>

            <span>

                Bergabung sejak

                <?= e(
                    $tanggal($info['created_at'])
                ) ?>

            </span>

        </div>


        <svg
            class="cg-alam"
            viewBox="0 0 560 200"
            aria-hidden="true"
        >

            <defs>

                <path
                    id="cg-pinus"
                    d="M0 0l-9 20h4l-9 15h6l-10 17h16v8h4v-8h16L8 35h6L5 20h4Z"
                />

            </defs>


            <circle
                cx="407"
                cy="79"
                r="51"
                fill="#f3c870"
            />


            <path
                d="M0 200L130 91l36 18 90-79 80 72 57-33 88 60 79-45v116H0"
                fill="#afc4ab"
            />

            <path
                d="M165 111l91-81 64 65-59-36-11 16-15-6Z"
                fill="#fff7da"
            />

            <path
                d="M0 200l120-70 40 10 125-68 86 57 98-48 91 55v64H0"
                fill="#6c9980"
            />

            <path
                d="M0 200Q138 112 267 145T560 110v90Z"
                fill="#427963"
            />


            <g fill="#295b47">

                <use
                    href="#cg-pinus"
                    transform="translate(152 96) scale(1.25)"
                />

                <use
                    href="#cg-pinus"
                    transform="translate(191 120)"
                />

                <use
                    href="#cg-pinus"
                    transform="translate(474 82) scale(1.45)"
                />

                <use
                    href="#cg-pinus"
                    transform="translate(541 38) scale(2.4)"
                />

            </g>


            <path
                d="M0 200Q130 143 253 158T560 139v61Z"
                fill="#9eb66a"
            />

            <path
                d="M115 200Q200 144 367 170T560 153v47Z"
                fill="#204b3c"
            />

            <g fill="#153e32">

                <use
                    href="#cg-pinus"
                    transform="translate(515 57) scale(2.25)"
                />

                <use
                    href="#cg-pinus"
                    transform="translate(219 102) scale(1.65)"
                />

            </g>


            <path
                d="M275 178l55-69 72 9 45 56-85 11Z"
                fill="#e48642"
            />

            <path
                d="M330 109l32 76 85-11-45-56Z"
                fill="#ffc55f"
            />

            <path
                d="M294 179l35-56 14 60Z"
                fill="#543c32"
            />

            <path
                d="M330 109l-81 72m153-63 60 60"
                fill="none"
                stroke="#ffedb4"
                stroke-width="1.5"
            />


            <path
                d="M126 54q9-1 15 6 4-9 14-10m15-12q7 0 10 5 4-7 11-7"
                fill="none"
                stroke="#315744"
                stroke-width="2.4"
            />

        </svg>

    </header>


    <section
        class="cg-kontak"
        id="akun"
    >


        <?php if ($tersimpan): ?>

            <p
                class="sukses"
                role="status"
            >

                Profil berhasil disimpan.

            </p>

        <?php endif; ?>


        <?php if ($error !== ''): ?>

            <p
                class="alert"
                role="alert"
            >

                <?= e($error) ?>

            </p>

        <?php endif; ?>


        <?php if ($edit): ?>

            <div class="cg-atas">

                <h2>Edit profil</h2>

                <a href="profil-saya.php#akun">

                    Batal

                </a>

            </div>

            <form
                method="post"
                action="profil-saya.php#akun"
            >

                <input
                    type="hidden"
                    name="csrf"
                    value="<?= e(tokenPelanggan()) ?>"
                >


                <label>

                    Nama lengkap

                    <input
                        type="text"
                        name="nama"
                        autocomplete="name"
                        maxlength="100"
                        value="<?= e($namaForm) ?>"
                        required
                    >

                </label>


                <label>

                    Email untuk masuk

                    <input
                        type="email"
                        value="<?= e($email) ?>"
                        readonly
                    >

                </label>


                <label>

                    Nomor HP

                    <input
                        type="tel"
                        name="no_hp"
                        autocomplete="tel"
                        maxlength="24"
                        value="<?= e($hpForm) ?>"
                        aria-describedby="petunjuk-hp"
                        required
                    >

                </label>

                <p>

                    <small id="petunjuk-hp">

                        Gunakan 9–15 digit.
                        Nomor boleh diawali tanda +.

                    </small>

                </p>


                <button class="tombol">

                    Simpan perubahan

                </button>

            </form>

        <?php else: ?>


            <div class="cg-atas">

                <h2>Informasi akun</h2>

                <a href="profil-saya.php?edit=1#akun">

                    Edit profil

                </a>

            </div>

            <dl>

                <?php foreach ([
                    [
                        'orang',
                        'Nama lengkap',
                        $nama
                    ],
                    [
                        'email',
                        'Email',
                        $email
                    ],
                    [
                        'hp',
                        'Nomor HP',
                        $noHp
                    ]
                ] as [$tipe, $label, $isi]): ?>

                    <div>

                        <dt>

                            <?php $ikon($tipe); ?>

                            <?= e($label) ?>

                        </dt>

                        <dd>

                            <?= e($isi) ?>

                        </dd>

                    </div>

                <?php endforeach; ?>

            </dl>


            <form
                method="post"
                action="pelanggan-keluar.php"
            >

                <input
                    type="hidden"
                    name="csrf"
                    value="<?= e(tokenPelanggan()) ?>"
                >

                <button type="submit">

                    <?php $ikon('keluar'); ?>

                    Keluar dari akun

                </button>

            </form>

        <?php endif; ?>

    </section>


    <div class="cg-ringkas">

        <?php foreach ([
            [
                'paket',
                'Total pesanan',
                $info['total']
            ],
            [
                'tenda',
                'Sedang disewa',
                $info['aktif']
            ],
            [
                'cek',
                'Selesai',
                $info['selesai']
            ]
        ] as [$tipe, $label, $angka]): ?>

            <div>

                <i>

                    <?php $ikon($tipe); ?>

                </i>

                <strong>

                    <?= (int) $angka ?>

                </strong>

                <span>

                    <?= e($label) ?>

                </span>

            </div>

        <?php endforeach; ?>

    </div>


    <section class="cg-riwayat">

        <div class="cg-atas">

            <h2>

                Pesanan terbaru

            </h2>

            <a href="pesanan-saya.php">

                Lihat semua →

            </a>

        </div>


        <?php if (!$pesanan): ?>

            <div class="cg-kosong">

                <?php $ikon('tenda'); ?>

                <strong>

                    Belum ada pesanan

                </strong>

                <a
                    class="tombol"
                    href="index.php"
                >

                    Jelajahi katalog →

                </a>

            </div>

        <?php endif; ?>


        <?php foreach ($pesanan as $p): ?>

            <article class="cg-baris">

                <div>

                    <strong>

                        <?= e(
                            $p['alat']
                            ?: 'Pesanan #' . $p['id_transaksi']
                        ) ?>

                    </strong>

                    <small>

                        #<?= (int) $p['id_transaksi'] ?>

                        ·

                        <?= e(
                            $tanggal($p['tgl_mulai'])
                        ) ?>

                        –

                        <?= e(
                            $tanggal($p['tgl_selesai'])
                        ) ?>

                    </small>

                </div>

                <div>

                    <b>

                        <?= rupiah(
                            (float) $p['total_biaya']
                        ) ?>

                    </b>

                    <span
                        data-status="<?= e($p['status']) ?>"
                    >

                        <?= e(
                            $status[$p['status']]
                            ?? $p['status']
                        ) ?>

                    </span>

                </div>

            </article>

        <?php endforeach; ?>

    </section>

</div>

<?php require __DIR__ . '/partials/footer.php'; ?>