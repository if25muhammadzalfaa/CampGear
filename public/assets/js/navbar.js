(() => {
    const tombol = document.getElementById('cg-buka');
    const akun = document.querySelector('.cg-akun');
    const kecil = matchMedia('(max-width: 900px)');

    function tutup() {
        tombol.setAttribute('aria-expanded', 'false');

        if (akun) {
            akun.open = false;
        }
    }

    function sesuaikan() {
        tutup();
        tombol.hidden = !kecil.matches;
    }

    tombol.onclick = () => {
        const buka =
            tombol.getAttribute('aria-expanded') === 'false';

        tutup();

        tombol.setAttribute(
            'aria-expanded',
            String(buka)
        );
    };

    function cekLuar(e) {
        if (!e.target.closest('.cg-links')) {
            tombol.setAttribute('aria-expanded', 'false');
        }

        if (akun && !akun.contains(e.target)) {
            akun.open = false;
        }
    }

    document.addEventListener('click', cekLuar);
    document.addEventListener('focusin', cekLuar);

    document.addEventListener('keydown', e => {
        if (e.key !== 'Escape') return;

        if (akun?.open) {
            akun.querySelector('summary').focus();
        }

        if (tombol.getAttribute('aria-expanded') === 'true') {
            tombol.focus();
        }

        tutup();
    });

    kecil.addEventListener('change', sesuaikan);
    window.addEventListener('pageshow', sesuaikan);

    sesuaikan();

    const sewa = document.getElementById('cg-sewa');

    const target = document.querySelector(
        '.kolom-sewa .rekap, .sewa .pilih-tanggal'
    );

    if (!target) return;

    target.id = 'cg-pilihan';
    target.tabIndex = -1;

    sewa.href = '#cg-pilihan';

    const form = document.getElementById('pemesanan');

    if (!form) return;

    const angka = sewa.querySelector('b');

    sewa.querySelector('span').textContent = 'Ringkasan';

    function hitung() {
        let total = 0;

        const inputs = form.querySelectorAll(
            '.kontrol-jumlah input:enabled'
        );

        for (const input of inputs) {
            if (input.validity.valid) {
                total += input.valueAsNumber || 0;
            }
        }

        angka.hidden = !total;
        angka.textContent = total > 99 ? '99+' : total;

        sewa.setAttribute(
            'aria-label',
            'Ringkasan sewa, ' + total + ' unit'
        );
    }

    form.addEventListener('input', hitung);

    form.addEventListener('click', e => {
        if (e.target.closest('.kontrol-jumlah button')) {
            hitung();
        }
    });

    window.addEventListener('pageshow', hitung);

    hitung();
})();