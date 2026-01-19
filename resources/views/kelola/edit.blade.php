<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tambah-produk.css') }}">
</head>
<style>
    .unit-row {
    display: grid;
    grid-template-columns: 1.5fr 2fr 1fr auto;
    gap: 12px;
    align-items: end;
    margin-bottom: 12px;
}

.unit-field {
    display: flex;
    flex-direction: column;
}

.unit-field label {
    font-size: 13px;
    color: #555;
    margin-bottom: 4px;
}

</style>
<body>

@include('layouts.sidebar')

<div class="content">

    <div class="header-produk">
        <h2>Edit Produk</h2>
    </div>

    <div class="form-box">
        <form action="{{ route('kelola.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- NAMA PRODUK -->
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text"
                       name="nama"
                       value="{{ $product->nama }}"
                       required>
            </div>

            <!-- SATUAN -->
            <div class="units-wrapper">

                <div id="units">
                    @foreach($product->units as $i => $unit)
                        <div class="unit-row">

    <!-- SATUAN -->
    <div class="unit-field">
        <label>Satuan</label>
        <input type="text"
               name="units[{{ $i }}][satuan]"
               value="{{ $unit->satuan }}"
               readonly>
    </div>

    <!-- HARGA -->
    <div class="unit-field">
        <label>Harga</label>
        <input type="text"
               class="harga-display"
               value="{{ number_format($unit->harga, 0, ',', '.') }}"
               oninput="formatHarga(this)"
               autocomplete="off"
               required>

        <input type="hidden"
               name="units[{{ $i }}][harga]"
               class="harga-real"
               value="{{ $unit->harga }}">
    </div>

    <!-- STOK -->
    <div class="unit-field">
        <label>Stok</label>
        <input type="number"
               name="units[{{ $i }}][stok]"
               value="{{ $unit->stok }}"
               min="0"
               required>
    </div>

    <!-- ID -->
    <input type="hidden"
           name="units[{{ $i }}][id]"
           value="{{ $unit->id }}">

    <!-- HAPUS -->
    <button type="button"
            class="btn-remove-unit"
            onclick="removeUnit(this)">
        ✖
    </button>

</div>
                    @endforeach
                </div>
                <button type="button"
                        class="btn-add-unit"
                        onclick="addUnit()">
                    + Tambah Satuan
                </button>
            </div>

            <div style="display:flex; gap:12px; margin-top:25px">
    <button type="submit" class="btn-submit">
        Update Produk
    </button>

    <a href="{{ route('kelola.index') }}" class="btn-secondary">
        Kembali
    </a>
    </div>

        </form>
    </div>
</div>
<script src="{{ asset('js/produk.js') }}"></script>
<script>
    setUnitIndex(@json($product->units->count()));
</script>
</body>
</html>