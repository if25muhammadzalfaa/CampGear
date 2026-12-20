<?php

$fileFooter = basename(
    $_SERVER['SCRIPT_NAME'] ?? ''
);

$nomorChat = trim(
    (string) ($nomorWa ?? '')
);

$bisaChat =
    $fileFooter !== 'pembayaran.php'
    && $nomorChat !== '6281234567890'
    && preg_match(
        '/^62[0-9]{8,13}$/D',
        $nomorChat
    );


$jsPelanggan = __DIR__
    . '/../assets/js/pelanggan.js';

$pakaiJs = in_array(
    $fileFooter,
    [
        'index.php',
        'sewa.php',
        'kelola-pesanan.php'
    ],
    true
) && is_file($jsPelanggan);

?>

</main>

<?php if (empty($areaAdmin)): ?>

    <footer class="footer">

        <div class="footer-isi">


            <div>

                <a class="brand" href="index.php">
                    CampGear
                </a>

                <p>
                    Sewa perlengkapan camping
                    untuk perjalanan berikutnya.
                </p>

            </div>


            <nav aria-label="Jelajahi CampGear">

                <h2>Jelajahi</h2>

                <a href="index.php#hasil">
                    Katalog alat
                </a>

                <a href="sewa.php">
                    Sewa alat
                </a>

                <?php if (!empty($_SESSION['pelanggan_id'])): ?>

                    <a href="pesanan-saya.php">
                        Pesanan saya
                    </a>

                    <a href="index.php?favorit=1#hasil">
                        Favorit saya
                    </a>

                <?php else: ?>

                    <a href="pelanggan-login.php">
                        Masuk akun
                    </a>

                    <a href="pelanggan-login.php?mode=daftar">
                        Daftar akun
                    </a>

                <?php endif; ?>

            </nav>


            <nav aria-label="Bantuan pelanggan">

                <h2>Bantuan</h2>

                <a href="cara-sewa.php">
                    Cara sewa
                </a>

                <a href="syarat.php">
                    Syarat sewa
                </a>

                <a href="faq.php">
                    FAQ
                </a>

            </nav>


            <div>

                <h2>Basecamp</h2>

                <p>
                    Konfirmasi lokasi dan jam
                    pengambilan dengan admin
                    sebelum berangkat.
                </p>

                <?php if ($bisaChat): ?>

                    <a
                        class="kontak-wa"
                        href="https://wa.me/<?= e($nomorChat) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    >

                        Chat via WhatsApp →

                    </a>

                <?php endif; ?>

            </div>

        </div>


        <div class="hak-cipta">

            <span>
                © <?= date('Y') ?> CampGear ·
                Final Project Integrasi 5 Mata Kuliah
            </span>

            <a href="#">
                Kembali ke atas ↑
            </a>

        </div>

    </footer>


    <?php if ($pakaiJs): ?>

        <script
            defer
            src="assets/js/pelanggan.js?v=<?= filemtime($jsPelanggan) ?>"
        ></script>

    <?php endif; ?>

<?php endif; ?>

</body>

</html>