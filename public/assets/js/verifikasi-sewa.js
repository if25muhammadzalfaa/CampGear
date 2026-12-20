(() => {

    const panel = document.getElementById('verifikasi');

    if (!panel) return;

    const form = panel.closest('form');
    const video = document.getElementById('kamera');
    const canvas = document.getElementById('hasil-foto');
    const pesan = document.getElementById('petunjuk-foto');
    const aksi = document.getElementById('aksi-foto');
    const ulang = document.getElementById('ulang-foto');
    const batal = document.getElementById('batal-foto');
    const kirim = document.getElementById('kirim-sewa');

    const foto = [
        form.elements.foto_identitas,
        form.elements.foto_selfie
    ];

    let tahap = 0;
    let mode = 'awal';
    let stream = null;
    let permintaan = 0;

    function tutupKamera() {

        if (stream) {
            stream.getTracks().forEach(track => track.stop());
        }

        stream = null;
        video.srcObject = null;
        video.hidden = true;
    }

    function reset() {

        permintaan++;

        tutupKamera();

        tahap = 0;
        mode = 'awal';

        foto.forEach(input => input.value = '');

        canvas.width = 0;
        canvas.hidden = true;
        ulang.hidden = true;
        batal.hidden = true;

        kirim.disabled = true;
        aksi.disabled = false;

        aksi.textContent = 'Mulai verifikasi';
        pesan.textContent = '';
    }

    async function bukaKamera() {

        const nomor = ++permintaan;

        tutupKamera();

        mode = 'membuka';

        aksi.disabled = true;
        canvas.hidden = true;
        ulang.hidden = true;
        batal.hidden = false;

        pesan.textContent = tahap === 0
            ? 'Langkah 1 dari 2. Posisikan seluruh KTP dalam bingkai. Pastikan nama, NIK, alamat, dan foto wajah tidak tertutup.'
            : 'Langkah 2 dari 2. Hadapkan wajah ke kamera depan di tempat yang terang.';

        try {

            if (!navigator.mediaDevices?.getUserMedia) {

                throw new Error(
                    'Gunakan HTTPS atau localhost untuk mengakses kamera.'
                );
            }

            const baru = await navigator.mediaDevices.getUserMedia({

                audio: false,

                video: {

                    facingMode: {
                        ideal: tahap === 0
                            ? 'environment'
                            : 'user'
                    },

                    width: {
                        ideal: 1280
                    },

                    height: {
                        ideal: 960
                    }
                }
            });

            if (nomor !== permintaan) {

                baru.getTracks().forEach(track => track.stop());

                return;
            }

            stream = baru;

            video.hidden = false;

            video.style.transform = tahap === 1
                ? 'scaleX(-1)'
                : '';

            video.srcObject = stream;

            await video.play();

            if (nomor !== permintaan) return;

            mode = 'kamera';

            aksi.textContent = tahap === 0
                ? 'Foto KTP'
                : 'Ambil selfie';

        } catch (err) {

            if (nomor !== permintaan) return;

            tutupKamera();

            mode = 'coba';

            if (err.name === 'NotAllowedError') {

                pesan.textContent =
                    'Akses kamera ditolak. Izinkan kamera terlebih dahulu.';

            } else if (err.name === 'NotFoundError') {

                pesan.textContent =
                    'Kamera tidak ditemukan.';

            } else {

                pesan.textContent =
                    err.message || 'Kamera gagal dibuka.';
            }

            aksi.textContent = 'Coba buka kamera lagi';

        } finally {

            if (nomor === permintaan) {
                aksi.disabled = false;
            }
        }
    }

    aksi.onclick = () => {

        if (mode === 'selesai') {
            reset();
        }

        if (mode === 'awal' || mode === 'coba') {
            return bukaKamera();
        }

        if (mode === 'kamera') {

            if (video.readyState < 2 || !video.videoWidth) {

                pesan.textContent =
                    'Tunggu kamera siap terlebih dahulu.';

                return;
            }

            const skala = Math.min(
                1,
                1280 / Math.max(
                    video.videoWidth,
                    video.videoHeight
                )
            );

            canvas.width = Math.round(
                video.videoWidth * skala
            );

            canvas.height = Math.round(
                video.videoHeight * skala
            );

            const context = canvas.getContext('2d');

            context.drawImage(
                video,
                0,
                0,
                canvas.width,
                canvas.height
            );

            const hasil = canvas.toDataURL(
                'image/jpeg',
                0.8
            );

            if (
                !hasil.startsWith('data:image/jpeg;base64,') ||
                hasil.length > 2000000
            ) {

                pesan.textContent =
                    'Foto gagal diproses. Silakan ambil ulang.';

                return;
            }

            foto[tahap].value = hasil.split(',')[1];

            tutupKamera();

            canvas.hidden = false;
            ulang.hidden = false;

            mode = 'tinjau';

            pesan.textContent = tahap === 0
                ? 'Pastikan seluruh NIK, nama, dan alamat terbaca serta wajah pada KTP terlihat jelas. Jika ada bagian tertutup atau buram, pilih Foto ulang.'
                : 'Pastikan wajah terlihat jelas.';

            aksi.textContent = tahap === 0
                ? 'Gunakan foto dan lanjut ke selfie'
                : 'Gunakan selfie';

            return;
        }

        if (mode === 'tinjau' && tahap === 0) {

            tahap = 1;

            return bukaKamera();
        }

        if (mode === 'tinjau') {

            mode = 'selesai';

            canvas.width = 0;
            canvas.hidden = true;
            ulang.hidden = true;

            pesan.textContent =
                'Kedua foto siap dikirim. Periksa pilihan alat dan centang persetujuan sebelum mengirim pesanan.';

            aksi.textContent = 'Ulangi verifikasi';

            kirim.disabled = false;
        }
    };

    ulang.onclick = () => {

        foto[tahap].value = '';

        bukaKamera();
    };

    batal.onclick = reset;

    form.addEventListener('submit', event => {

        if (
            mode !== 'selesai' ||
            foto.some(input => !input.value)
        ) {

            event.preventDefault();

            pesan.textContent =
                'Lengkapi foto KTP dan selfie terlebih dahulu.';

            aksi.focus();

            return;
        }

        kirim.disabled = true;
    });

    window.addEventListener('pagehide', reset);

    window.addEventListener('pageshow', event => {

        if (event.persisted) {
            reset();
        }
    });

    reset();

})();