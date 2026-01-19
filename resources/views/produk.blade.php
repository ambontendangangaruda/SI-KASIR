<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Produk</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

@include('layouts.sidebar')

<div class="content">

    <div class="header-produk">
        <h2>Daftar Produk</h2>

        <div class="header-action">
            <input type="text" id="searchInput" placeholder="Cari produk...">
            <a href="{{ route('kasir.index') }}" class="btn-cart">🛒 Kasir</a>
        </div>
    </div>

    <table class="produk-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Satuan</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Jumlah</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        @foreach($products as $i => $product)
            <tr>
                <form class="add-to-cart-form" method="POST" action="{{ route('cart.add') }}">
                    @csrf

                    {{-- NO --}}
                    <td>{{ $i + 1 }}</td>

                    {{-- NAMA --}}
                    <td>{{ $product->nama }}</td>

                    <td>
    <select name="unit_id" class="satuan-select">
        @foreach ($product->units as $unit)
            <option value="{{ $unit->id }}"
                data-harga="{{ $unit->harga }}"
                data-stok="{{ $unit->stok }}">
                {{ strtoupper($unit->satuan) }}
            </option>
        @endforeach
    </select>
</td>
                    {{-- HARGA --}}
                    <td class="harga-display">
                        Rp {{ number_format($product->units->first()->harga ?? 0, 0, ',', '.') }}
                    </td>

                    {{-- STOK --}}
                    <td class="stok-display">
                        {{ $product->units->first()->stok ?? 0 }}
                    </td>

                    {{-- JUMLAH --}}
                    <td>
                        <input type="number"
                               name="qty"
                               class="qty-input"
                               value="1"
                               min="1">
                    </td>

                    {{-- AKSI --}}
                    <td>
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden"
                               name="harga"
                               class="harga-input"
                               value="{{ $product->units->first()->harga ?? 0 }}">

                        <button type="submit" class="btn-add">
                            + Tambah
                        </button>
                    </td>

                </form>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>
<div id="toast" class="toast"></div>

<script>
document.querySelectorAll('.add-to-cart-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault(); // ❌ stop reload

        const formData = new FormData(this);

        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content')
            },
            body: formData
        })
        .then(() => {
            showToast('✓ Produk ditambahkan ke kasir');
        })
        .catch(() => {
            showToast('❌ Gagal menambahkan produk');
        });
    });
});

function showToast(message) {
    const toast = document.getElementById('toast');
    toast.innerText = message;
    toast.classList.add('show');

    setTimeout(() => {
        toast.classList.remove('show');
    }, 2500);
}
document.querySelectorAll('.satuan-select').forEach(select => {
    select.addEventListener('change', function () {

        const option = this.options[this.selectedIndex];
        const harga = option.dataset.harga;
        const stok  = option.dataset.stok;

        const row = this.closest('tr');

        // Update tampilan harga
        row.querySelector('.harga-display').innerText =
            'Rp ' + Number(harga).toLocaleString('id-ID');

        // Update stok
        row.querySelector('.stok-display').innerText = stok;

        // 🔥 UPDATE INPUT HARGA (INI PENTING)
        row.querySelector('.harga-input').value = harga;

        // Disable tombol jika stok habis
        const btn = row.querySelector('.btn-add');
        btn.disabled = stok <= 0;
    });
});
const searchInput = document.getElementById('searchInput');
const tableRows = document.querySelectorAll('.produk-table tbody tr');

searchInput.addEventListener('keyup', function () {
    const keyword = this.value.toLowerCase();

    tableRows.forEach(row => {
        const rowText = row.innerText.toLowerCase();

        if (rowText.includes(keyword)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>
</body>
</html>
