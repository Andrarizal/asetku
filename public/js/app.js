(function () {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
        new bootstrap.Tooltip(el);
    });

    const dialog = document.getElementById('dialog-hapus');

    if (!dialog || typeof bootstrap === 'undefined') {
        return;
    }

    const modal = new bootstrap.Modal(dialog);
    let formAktif = null;
    const isiKode = dialog.querySelector('[data-isi-kode]');
    const isiNama = dialog.querySelector('[data-isi-nama]');

    document.querySelectorAll('.form-hapus').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (form.dataset.confirmed === '1') {
                return;
            }

            event.preventDefault();
            const tooltip = bootstrap.Tooltip.getInstance(event.submitter);
            if (tooltip) {
                tooltip.hide();
            }
            formAktif = form;
            isiKode.textContent = form.dataset.kode || '';
            isiNama.textContent = form.dataset.nama || '';
            modal.show();
        });
    });

    dialog.querySelector('[data-batal]').addEventListener('click', function () {
        modal.hide();
        formAktif = null;
    });

    dialog.querySelector('[data-ya]').addEventListener('click', function () {
        if (!formAktif) {
            return;
        }

        const form = formAktif;
        form.dataset.confirmed = '1';
        modal.hide();
        form.submit();
    });
})();
