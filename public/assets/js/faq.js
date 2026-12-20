(() => {

    'use strict';

    const input = document.getElementById(
        'cari-faq'
    );

    const status = document.getElementById(
        'hasil-faq'
    );

    const grup = document.querySelectorAll(
        '.tanya > section'
    );

    if (!input || !status) return;

    input.closest('.pencari-faq').hidden = false;

    function saring() {

        const kata = input.value
            .trim()
            .toLowerCase()
            .split(/\s+/);

        let jumlah = 0;

        for (const bagian of grup) {

            const pertanyaan =
                bagian.querySelectorAll('details');

            for (const item of pertanyaan) {

                const teks = item.textContent
                    .toLowerCase();

                const cocok = kata.every(
                    k => teks.includes(k)
                );

                item.hidden = !cocok;

                if (cocok) {
                    jumlah++;
                }
            }

            bagian.hidden = !bagian.querySelector(
                'details:not([hidden])'
            );
        }

        if (!input.value.trim()) {

            status.textContent = '';

        } else if (jumlah > 0) {

            status.textContent =
                jumlah + ' pertanyaan ditemukan.';

        } else {

            status.textContent =
                'Belum ada hasil. Coba kata lain atau hubungi admin.';
        }
    }

    input.addEventListener('input', saring);

    window.addEventListener('pageshow', saring);

    saring();

})();