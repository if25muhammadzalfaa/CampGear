<?php

if (
    !isset($alat, $sisa) ||
    !($alat instanceof Alat)
) {
    return;
}

$idDetail = 'detail-alat-' . $alat->getId();

$fotoDetail = 'uploads/'
    . basename((string) $alat->getFoto());

$diSewa = ($halaman ?? '') === 'sewa.php';

$waktu = 'hari ini';

$detailSewa = null;

$linkDetail = $urlSewa
    ?? ('sewa.php?alat=' . $alat->getId());


if (isset($hari, $mulai, $selesai)) {
    $waktu = '· '
        . date('d/m/Y', strtotime($mulai))
        . ' – '
        . date('d/m/Y', strtotime($selesai));

    $detailSewa = [
        'hari' => (int) $hari,

        'harga' => rupiah(
            $alat->hitungBiaya($hari, 1)
        )
    ];
}

?>


<button
    type="button"
    class="lihat-detail-alat"
    popovertarget="<?= $idDetail ?>"
    aria-haspopup="dialog"
    aria-label="Lihat detail <?= e($alat->getNama()) ?>"
>

    <?= $diSewa ? 'Lihat detail' : 'Detail' ?>

</button>


<div
    id="<?= $idDetail ?>"
    class="popup-detail-alat"
    popover="auto"
    role="dialog"
    aria-labelledby="<?= $idDetail ?>-judul"
>

    <div class="detail-atas">

        <span class="label">

            <?= e($alat->getKategori()) ?>

        </span>

        <button
            type="button"
            popovertarget="<?= $idDetail ?>"
            popovertargetaction="hide"
            aria-label="Tutup detail alat"
            autofocus
        >
            &times;
        </button>

    </div>

    <div class="detail-isi">


        <div class="detail-foto">

            <?php if (is_file(__DIR__ . '/../' . $fotoDetail)): ?>

                <img
                    src="<?= e($fotoDetail) ?>"
                    alt="<?= e($alat->getNama()) ?>"
                    loading="lazy"
                >

            <?php else: ?>

                Belum ada foto

            <?php endif; ?>

        </div>


        <div class="detail-data">

            <h2 id="<?= $idDetail ?>-judul">

                <?= e($alat->getNama()) ?>

            </h2>

            <div class="tarif-alat">

                <?= rupiah($alat->getHargaPerHari()) ?>

                <span>/ hari</span>

            </div>


            <span
                class="stok-alat"
                data-stok="<?= (int) $sisa ?>"
            >

                <?= $sisa
                    ? ((int) $sisa) . ' unit tersedia'
                    : 'Habis'
                ?>

                <?= e($waktu) ?>

            </span>


            <p class="deskripsi-alat"><?= e($alat->getDeskripsi()) ?></p>


            <?php if ($detailSewa !== null): ?>

                <div class="biaya-alat">

                    <?= $detailSewa['hari'] ?> hari × 1 unit

                    <strong>

                        <?= e($detailSewa['harga']) ?>

                    </strong>

                </div>

            <?php endif; ?>


            <?php if ($diSewa): ?>

                <button
                    type="button"
                    class="tombol"
                    popovertarget="<?= $idDetail ?>"
                    popovertargetaction="hide"
                >

                    Kembali ke pilihan alat

                </button>

            <?php else: ?>

                <a
                    class="tombol"
                    href="<?= e($linkDetail) ?>"
                >

                    <?= !$sisa
                        ? 'Cek tanggal lain'
                        : ($detailSewa
                            ? 'Lanjut sewa'
                            : 'Pilih tanggal sewa')
                    ?>

                    →

                </a>

            <?php endif; ?>

        </div>

    </div>

</div>