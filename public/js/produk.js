document.addEventListener('DOMContentLoaded', function () {

    /* =========================
   UPDATE HARGA OTOMATIS
========================= */

document.addEventListener('change', function (e) {
    if (!e.target.classList.contains('satuan-select')) return;

    const selectedOption = e.target.options[e.target.selectedIndex];
    const harga = selectedOption.dataset.harga ?? 0;
    const row = e.target.closest('tr');
    if (!row) return;

    // Update tampilan harga
    const hargaCell = row.querySelector('.harga');
    if (hargaCell) {
        hargaCell.innerText =
            'Rp ' + Number(harga).toLocaleString('id-ID');
    }

    // Update input hidden harga
    const hargaInput = row.querySelector('.harga-input');
    if (hargaInput) {
        hargaInput.value = harga;
    }
});

    document.querySelectorAll('.satuan-select').forEach(select => {
    select.addEventListener('change', function () {
        const option = this.options[this.selectedIndex];
        const row = this.closest('tr');

        const stok = option.dataset.stok ?? 0;

        // update tampilan stok
        const stokCell = row.querySelector('.stok');
        if (stokCell) {
            stokCell.innerText = stok;
        }

        // disable tombol jika stok habis
        const btn = row.querySelector('.btn-add');
        if (btn) {
            btn.disabled = stok <= 0;
        }
    });
});

    document.querySelectorAll('.satuan-select').forEach(select => {
    select.addEventListener('change', function () {

        const selectedOption = this.options[this.selectedIndex];

        const harga = selectedOption.dataset.harga;
        const stok  = selectedOption.dataset.stok;

        const row = this.closest('tr');

        // UPDATE HARGA
        row.querySelector('.harga').innerText =
            'Rp ' + Number(harga).toLocaleString('id-ID');

        row.querySelector('.harga-input').value = harga;

        // 🔥 UPDATE STOK (INI YANG KURANG)
        row.querySelector('.stok').innerText = stok;
    });
});

    /* =========================
       SEARCH PRODUK
    ========================= */

    const searchInput = document.getElementById('searchInput');

    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();

            document.querySelectorAll('#produkTable tr').forEach(row => {
                const namaCell = row.children[1];
                if (!namaCell) return;

                const nama = namaCell.innerText.toLowerCase();
                row.style.display = nama.includes(keyword) ? '' : 'none';
            });
        });
    }

});
//  notif
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast-${type}`;
    toast.innerText = message;

    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 500);
    }, 1500);
}

document.querySelectorAll('.add-to-cart-form').forEach(form => {
    form.addEventListener('submit', function (e) {
        e.preventDefault(); // ⛔ stop reload

        const formData = new FormData(this);

        fetch('/cart/add', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showToast(data.message);
            }
        })
        .catch(err => {
            console.error(err);
            showToast('Gagal menambahkan produk', 'error');
        });
    });
});
// ================================
// GLOBAL UNIT INDEX
// ================================
let unitIndex = 0;

// dipanggil dari blade (create & edit)
function setUnitIndex(val) {
    unitIndex = val;
}

// ================================
// TAMBAH SATUAN
// ================================
function addUnit() {
    const units = document.getElementById('units');

    units.insertAdjacentHTML('beforeend', createUnitRow(unitIndex));
    unitIndex++;
}

// template baris satuan
function createUnitRow(index) {
    return `
        <div class="unit-row">
            <input type="text"
                   name="units[${index}][satuan]"
                   placeholder="Satuan"
                   required>

            <input type="text"
                   class="harga-display"
                   placeholder="Harga"
                   oninput="formatHarga(this)"
                   autocomplete="off"
                   required>

            <input type="hidden"
                   name="units[${index}][harga]"
                   class="harga-real">

            <input type="number"
                   name="units[${index}][stok]"
                   placeholder="Stok awal"
                   min="0"
                   required>

            <button type="button"
                    class="btn-remove-unit"
                    onclick="removeUnit(this)">
                ✖
            </button>
        </div>
    `;
}

// ================================
// HAPUS SATUAN
// ================================
function removeUnit(btn) {
    const units = document.querySelectorAll('.unit-row');

    // minimal 1 satuan
    if (units.length <= 1) {
        alert('Minimal harus ada 1 satuan.');
        return;
    }

    // konfirmasi lengkap
    if (!confirm('Yakin ingin menghapus satuan, harga, dan stok ini?')) {
        return;
    }

    btn.closest('.unit-row').remove();
}


// ================================
// FORMAT RUPIAH
// ================================
function formatHarga(el) {
    let angka = el.value.replace(/\D/g, '');
    el.value = new Intl.NumberFormat('id-ID').format(angka);

    const hidden = el.closest('.unit-row').querySelector('.harga-real');
    if (hidden) hidden.value = angka;
}

// ================================
// DISABLE SUBMIT SAAT SUBMIT
// ================================
document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form');
    const submitBtn = document.querySelector('.btn-submit');

    if (!form || !submitBtn) return;

    form.addEventListener('submit', () => {
        submitBtn.disabled = true;
        submitBtn.innerText = 'Menyimpan...';
    });
});
