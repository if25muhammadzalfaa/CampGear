(() => {
    const pesan = document.getElementById(
        'pesan-favorit'
    );

    const jumlah = document.getElementById(
        'jumlah-favorit'
    );

    if (!pesan || !jumlah) return;

    let timer;


    function beriPesan(teks) {
        clearTimeout(timer);

        pesan.textContent = teks;

        timer = setTimeout(() => {
            pesan.textContent = '';
        }, 3000);
    }


    document.addEventListener('submit', async (event) => {

        const form = event.target;

        if (!form.matches('.simpan-favorit')) {
            return;
        }


        if (
            document.querySelector(
                '.pilih-favorit[aria-pressed="true"]'
            )
        ) {
            return;
        }

        event.preventDefault();

        const tombol = form.querySelector('button');

        if (tombol.disabled) return;

        tombol.disabled = true;

        try {
            const respons = await fetch(form.action, {

                method: 'POST',

                headers: {
                    Accept: 'application/json'
                },

                body: new FormData(form)

            });


            if (
                [401, 403].includes(respons.status) ||
                respons.redirected
            ) {
                beriPesan(
                    'Sesi berakhir. Muat ulang halaman dan masuk kembali.'
                );

                return;
            }

            if (!respons.ok) {
                throw new Error();
            }

            const data = await respons.json();

            const aktif = data.tersimpan;


            tombol.setAttribute(
                'aria-pressed',
                String(aktif)
            );

            tombol.title = aktif
                ? 'Hapus dari favorit'
                : 'Simpan ke favorit';

            form.elements.aksi.value = aktif
                ? 'hapus'
                : 'simpan';


            jumlah.textContent = data.jumlah;


            beriPesan(
                aktif
                    ? 'Alat disimpan ke favorit.'
                    : 'Alat dihapus dari favorit.'
            );

        } catch {

            beriPesan(
                'Gagal memperbarui favorit. Muat ulang halaman untuk mengecek.'
            );

        } finally {

            tombol.disabled = false;

        }

    });


    window.addEventListener('pageshow', (event) => {

        if (event.persisted) {
            location.reload();
        }

    });

})();