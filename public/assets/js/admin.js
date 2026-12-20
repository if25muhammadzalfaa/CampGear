(() => {

    'use strict';


    const cari = document.getElementById('cari');

    const saring = document.getElementById('saring');

    const daftar = [
        ...document.querySelectorAll('.entri')
    ];


    if (cari && saring && daftar.length) {

        const filter = cari.closest('.filter-admin');

        filter.hidden = false;

        function tampil() {

            const kata = cari.value
                .trim()
                .toLowerCase();

            let total = 0;

            for (const item of daftar) {

                const sesuai =
                    !saring.value ||
                    item.dataset.grup === saring.value;

                item.hidden =
                    !sesuai ||
                    !item.dataset.cari
                        .toLowerCase()
                        .includes(kata);

                if (!item.hidden) {
                    total++;
                }
            }


            document.getElementById('jumlah')
                .textContent =
                    total + ' dari ' + daftar.length;


            document.getElementById('kosong')
                .hidden = total > 0;
        }


        cari.addEventListener(
            'input',
            tampil
        );


        saring.addEventListener(
            'change',
            tampil
        );


        window.addEventListener(
            'pageshow',
            tampil
        );

        tampil();
    }


    document.addEventListener('submit', event => {

        const pesan =
            event.submitter?.dataset.konfirmasi;

        if (pesan && !window.confirm(pesan)) {

            event.preventDefault();
        }

    });

})();