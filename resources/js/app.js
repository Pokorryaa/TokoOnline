document.addEventListener('DOMContentLoaded', function () {
    // Menu publik (mobile)
    const nav = document.querySelector('[data-nav]');
    document.querySelectorAll('[data-nav-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            if (nav) {
                nav.classList.toggle('hidden');
            }
        });
    });

    // Menu admin (mobile)
    const adminSidebar = document.querySelector('[data-admin-sidebar]');
    document.querySelectorAll('[data-admin-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            if (adminSidebar) {
                adminSidebar.classList.toggle('hidden');
            }
        });
    });

    // Tombol tambah / kurangi jumlah
    document.addEventListener('click', function (event) {
        const plus = event.target.closest('[data-qty-plus]');
        const minus = event.target.closest('[data-qty-minus]');

        if (!plus && !minus) {
            return;
        }

        const control = (plus || minus).parentElement;
        const input = control ? control.querySelector('[data-qty-input]') : null;

        if (!input) {
            return;
        }

        const min = parseInt(input.getAttribute('min') || '1', 10);
        const max = parseInt(input.getAttribute('max') || '999999', 10);
        const current = parseInt(input.value || String(min), 10);
        let next = plus ? current + 1 : current - 1;

        next = Math.max(min, Math.min(max, next));
        input.value = String(next);
    });

    // Form filter otomatis saat select berubah
    document.querySelectorAll('[data-auto-submit]').forEach(function (select) {
        select.addEventListener('change', function () {
            if (select.form) {
                if (typeof select.form.requestSubmit === 'function') {
                    select.form.requestSubmit();
                } else {
                    select.form.submit();
                }
            }
        });
    });

    // Konfirmasi sebelum submit
    document.addEventListener('submit', function (event) {
        const form = event.target;
        const submitter = event.submitter;
        const message = (submitter && submitter.dataset.confirm) || form.dataset.confirm;

        if (message && !window.confirm(message)) {
            event.preventDefault();
        }
    });

    // Tutup menu publik setelah memilih tautan
    if (nav) {
        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                nav.classList.add('hidden');
            });
        });
    }
});
