(() => {
    'use strict';

    const q = document.querySelector('.hero input[name="q"]');

    if (q) {
        const kotak = document.createElement('div');
        kotak.className = 'cg-cari';

        const menu = document.createElement('ul');
        menu.id = 'saran-alat';
        menu.hidden = true;
        menu.setAttribute('role', 'listbox');
        menu.setAttribute('aria-label', 'Saran alat');

        q.before(kotak);
        kotak.append(q, menu);

        q.autocomplete = 'off';
        q.removeAttribute('list');
        q.setAttribute('role', 'combobox');
        q.setAttribute('aria-autocomplete', 'list');
        q.setAttribute('aria-controls', menu.id);
        q.setAttribute('aria-expanded', 'false');

        let aktif = -1;

        function tutup() {
            menu.hidden = true;
            aktif = -1;

            q.setAttribute('aria-expanded', 'false');
            q.removeAttribute('aria-activedescendant');
        }

        const produk = [
            ...document.querySelectorAll('.grid .kartu')
        ].map((kartu, i) => {
            const nama = kartu.querySelector('h3')
                .textContent.trim();

            const foto = kartu.querySelector('img.foto');

            const opsi = document.createElement('li');
            opsi.id = 'alat-' + i;
            opsi.setAttribute('role', 'option');

            const ikon = document.createElement('span');
            ikon.className = 'cg-mini';

            if (foto) {
                const img = new Image();
                img.alt = '';
                img.src = foto.src;
                ikon.append(img);
            }

            const judul = document.createElement('strong');
            judul.textContent = nama;

            const harga = document.createElement('small');
            harga.textContent = kartu.querySelector('.harga')
                .textContent.trim();

            opsi.append(ikon, judul, harga);

            opsi.addEventListener('click', () => {
                q.value = nama;
                tutup();
                q.form.requestSubmit();
            });

            return {
                nama: nama.toLowerCase(),
                opsi
            };
        });

        function tampil() {
            tutup();

            const kata = q.value.trim().toLowerCase();

            if (!kata) return;

            const cocok = produk.filter(item =>
                item.nama.includes(kata)
            );

            cocok.sort((a, b) =>
                a.nama.indexOf(kata) - b.nama.indexOf(kata)
            );

            if (!cocok.length) return;

            menu.replaceChildren(
                ...cocok.map(item => item.opsi)
            );

            for (const el of menu.children) {
                el.setAttribute('aria-selected', 'false');
            }

            menu.hidden = false;
            menu.scrollTop = 0;

            q.setAttribute('aria-expanded', 'true');
        }

        q.addEventListener('input', tampil);
        q.addEventListener('focus', tampil);

        q.addEventListener('click', () => {
            if (menu.hidden) tampil();
        });

        q.addEventListener('blur', tutup);

        menu.addEventListener('mousedown', e => {
            e.preventDefault();
        });

        q.addEventListener('keydown', e => {
            if (e.isComposing) return;

            if (e.key === 'Escape' && !menu.hidden) {
                e.preventDefault();
                tutup();
                return;
            }

            if (e.key === 'Enter' && aktif >= 0) {
                e.preventDefault();
                menu.children[aktif].click();
                return;
            }

            if (!['ArrowDown', 'ArrowUp'].includes(e.key)) {
                return;
            }

            if (menu.hidden) tampil();
            if (menu.hidden) return;

            e.preventDefault();

            const opsi = menu.children;

            if (aktif >= 0) {
                opsi[aktif].setAttribute(
                    'aria-selected',
                    'false'
                );
            }

            aktif = e.key === 'ArrowDown'
                ? (aktif + 1) % opsi.length
                : aktif <= 0 ? opsi.length - 1 : aktif - 1;

            opsi[aktif].setAttribute('aria-selected', 'true');

            q.setAttribute(
                'aria-activedescendant',
                opsi[aktif].id
            );

            opsi[aktif].scrollIntoView({
                block: 'nearest'
            });
        });

        window.addEventListener('pagehide', tutup);
    }

    const mulai = document.querySelector(
        'input[type="date"]:is([name="mulai"], [name="tgl_mulai"])'
    );

    const selesai = mulai?.form?.querySelector(
        'input[type="date"]:is([name="selesai"], [name="tgl_selesai"])'
    );

    if (mulai && selesai) {
        const batas = selesai.min;

        const info = document.createElement('p');
        info.className = 'info';
        info.setAttribute('role', 'status');

        selesai.closest('label').after(info);

        function cekTanggal() {
            selesai.min = mulai.value > batas
                ? mulai.value
                : batas;

            info.textContent = '';

            if (
                mulai.validity.rangeUnderflow ||
                (selesai.value && selesai.value < batas)
            ) {
                info.textContent =
                    'Tanggal sewa tidak boleh di masa lalu.';

            } else if (mulai.value && selesai.value) {
                const selisih =
                    selesai.valueAsNumber - mulai.valueAsNumber;

                info.textContent = selisih < 0
                    ? 'Tanggal selesai tidak boleh sebelum tanggal mulai.'
                    : 'Durasi sewa ' +
                      (selisih / 86400000 + 1) +
                      ' hari.';
            }

            info.hidden = !info.textContent;
        }

        mulai.addEventListener('input', cekTanggal);
        selesai.addEventListener('input', cekTanggal);

        window.addEventListener('pageshow', cekTanggal);

        cekTanggal();
    }

    const baris = document.querySelectorAll(
        '#pemesanan .baris-sewa'
    );

    if (baris.length < 2) return;

    const label = document.createElement('label');
    label.textContent = 'Cari alat';

    const cari = document.createElement('input');
    cari.type = 'search';
    cari.placeholder = 'Misalnya tenda atau kompor';

    label.append(cari);

    const hasil = document.createElement('small');
    hasil.setAttribute('role', 'status');

    baris[0].before(label, hasil);

    function saring() {
        const kata = cari.value.trim().toLowerCase();

        let jumlah = 0;

        for (const item of baris) {
            const nama = item.querySelector('strong')
                .textContent.toLowerCase();

            item.hidden = !nama.includes(kata);

            if (!item.hidden) jumlah++;
        }

        hasil.textContent = !kata
            ? ''
            : jumlah
                ? jumlah +
                  ' jenis alat ditemukan. Jumlah alat yang dipilih tetap sama.'
                : 'Alat tidak ditemukan. Coba kata lain.';
    }

    cari.addEventListener('input', saring);

    cari.addEventListener('keydown', event => {
        if (event.key === 'Enter') {
            event.preventDefault();
        }
    });

    cari.form.addEventListener('invalid', event => {
        if (event.target.closest('.baris-sewa[hidden]')) {
            cari.value = '';
            saring();
        }
    }, true);

    window.addEventListener('pageshow', saring);
})();