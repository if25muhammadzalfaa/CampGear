(() => {

    'use strict';


    const mata = `
        <path
            d="M2 12C6 3 18 3 22 12C18 21 6 21 2 12Z"
        />

        <circle
            cx="12"
            cy="12"
            r="3"
        />
    `;


    const mataDicoret = `
        <path d="M3 3L21 21"/>

        <path
            d="M6.5 6.5A13 13 0 0 0 2 12C5 18.5 12 21 17.5 17.5"
        />

        <path
            d="M10 5.4C15 4.5 19.6 7 22 12Q21 14 19.5 15.5"
        />

        <path
            d="M9.88 9.88A3 3 0 0 0 14.12 14.12"
        />
    `;


    const semuaTombol = document.querySelectorAll(
        '[data-lihat-sandi]'
    );

    for (const tombol of semuaTombol) {

        const kolom = document.getElementById(
            tombol.getAttribute('aria-controls')
        );

        if (!kolom) continue;

        const nama =
            kolom.labels[0]?.textContent
                .trim()
                .toLowerCase()
            || 'kata sandi';

        function tampilkan(terlihat) {

            kolom.type = terlihat
                ? 'text'
                : 'password';

            tombol.innerHTML = `
                <svg
                    width="22"
                    height="22"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    ${terlihat ? mataDicoret : mata}
                </svg>
            `;

            const aksi = terlihat
                ? 'Sembunyikan'
                : 'Tampilkan';

            tombol.title = aksi + ' ' + nama;

            tombol.setAttribute(
                'aria-label',
                tombol.title
            );
        }

        tampilkan(false);

        tombol.hidden = false;

        tombol.addEventListener('click', () => {

            tampilkan(
                kolom.type === 'password'
            );

        });

        window.addEventListener('pagehide', () => {

            tampilkan(false);

        });
    }

})();