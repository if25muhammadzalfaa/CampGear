<?php

$filePanduan = basename(
    $_SERVER['SCRIPT_NAME'] ?? ''
);


$halamanPanduan = [

    'cara-sewa.php' => [
        'Cara Sewa',
        'Dari memilih alat sampai mengembalikannya ke basecamp.'
    ],

    'syarat.php' => [
        'Syarat Sewa',
        'Cek identitas, biaya, dan tanggung jawab penyewa sebelum memesan.'
    ],

    'faq.php' => [
        'Pertanyaan Umum',
        'Temukan jawaban seputar stok, verifikasi, pembayaran, dan pengembalian.'
    ],

];


if (!isset($halamanPanduan[$filePanduan])) {
    return;
}


[
    $judulPanduan,
    $deskripsiPanduan
] = $halamanPanduan[$filePanduan];

?>


<header class="panduan-judul">

    <div>

        <span class="cg-eyebrow">
            Pusat bantuan
        </span>

        <h1>
            <?= e($judulPanduan) ?>
        </h1>

        <p>
            <?= e($deskripsiPanduan) ?>
        </p>

    </div>


    <svg
        viewBox="0 0 480 192"
        class="panduan-gunung"
        aria-hidden="true"
    >

        <defs>

            <path
                id="pinus"
                d="M0 0l-10 20h5l-11 19h7l-12 19h18v9h6v-9h18L9 39h7L5 20h5Z"
            />

        </defs>


        <circle
            cx="322"
            cy="60"
            r="39"
            fill="#ffc663"
        />


        <path
            fill="#c0d29e"
            d="M5 168L130 54l37 27 78-69 81 81 64-37 90 63v73H0Z"
        />


        <path
            fill="#719e80"
            d="M44 170l102-64 52 19L301 74l60 28 65-55 54 48v97H36Z"
        />


        <path
            fill="#f9f5da"
            d="M195 56l50-44 49 49-39-18-7 11-11-15-16 20-2-11Z"
        />


        <path
            d="M100 64q8-5 16 2 4-10 15-9m-58 26q9-6 16 0 3-9 13-10"
            fill="none"
            stroke="#355c4c"
            stroke-width="3"
            stroke-linecap="round"
        />


        <path
            d="M0 192q102-94 252-62t228-17v79Z"
            fill="#44775a"
        />

        <path
            d="M0 192q116-59 223-26t257-41v67Z"
            fill="#22533e"
        />


        <g fill="#194630">

            <use
                href="#pinus"
                transform="translate(398 57) scale(1.45)"
            />

            <use
                href="#pinus"
                transform="translate(363 94) scale(.93)"
            />

            <use
                href="#pinus"
                transform="translate(449 33) scale(2)"
            />

            <use
                href="#pinus"
                transform="translate(142 90) scale(.9)"
            />

            <use
                href="#pinus"
                transform="translate(106 110) scale(.72)"
            />

        </g>


        <path
            fill="#f3d28d"
            d="M270 125q-120 12-19 30t44 37h-72q84-14 10-31t37-36Z"
        />

    </svg>

</header>


<nav
    class="panduan-nav"
    aria-label="Isi pusat bantuan"
>

    <?php foreach (
        $halamanPanduan as $tujuan => [$teks]
    ): ?>

        <a
            href="<?= e($tujuan) ?>"
            <?= $filePanduan === $tujuan
                ? 'aria-current="page"'
                : ''
            ?>
        >

            <?= $tujuan === 'faq.php'
                ? 'FAQ'
                : e($teks)
            ?>

        </a>

    <?php endforeach; ?>

</nav>