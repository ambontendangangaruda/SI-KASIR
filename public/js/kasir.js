document.addEventListener('DOMContentLoaded', function () {

    const bayarInput = document.getElementById('bayar_display');
    const bayarReal  = document.getElementById('bayar_real');
    const total      = parseInt(bayarInput?.dataset.total || 0);
    const formBayar  = document.querySelector('form.kasir-right');
    const kembalianBox = document.getElementById('kembalianBox');

    if (!bayarInput || !formBayar) return;

    // FORMAT RUPIAH + HITUNG KEMBALIAN
    bayarInput.addEventListener('input', function () {
        let raw = this.value.replace(/\D/g, '');
        let bayar = parseInt(raw || 0);

        bayarReal.value = bayar;
        this.value = raw ? 'Rp ' + raw.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';

        let kembalian = bayar - total;
        kembalianBox.innerText = 'Kembalian: Rp ' + (kembalian > 0
            ? kembalian.toLocaleString('id-ID')
            : 0);
    });

    // ⚡ ENTER = BAYAR
    bayarInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();

            // Cegah submit kalau kosong / kurang
            if (!bayarReal.value || parseInt(bayarReal.value) < total) {
                alert('Uang dibayar belum cukup');
                return;
            }

            formBayar.submit();
        }
    });
});
document.addEventListener('DOMContentLoaded', function () {
    const bayarInput = document.getElementById('bayar_display');

    if (bayarInput) {
        bayarInput.focus();
    }
});
