<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>

    <!-- CSS UTAMA -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <!-- CSS KHUSUS TAMBAH PRODUK -->
    <link rel="stylesheet" href="{{ asset('css/tambah-produk.css') }}">
</head>
<body>

@include('layouts.sidebar')

<div class="content">

    <div class="header-produk">
        <h2>Tambah Produk</h2>
    </div>

    <div class="form-box">
        <form action="{{ route('kelola.store') }}" method="POST">
            @csrf

            <!-- NAMA PRODUK -->
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama" required>
            </div>

            <!-- SATUAN -->
            <div class="units-wrapper">
                <h4>Satuan Produk</h4>

                <div id="units">
                    <!-- UNIT PERTAMA -->
                    <div class="unit-row">
                        <input type="text"
                               name="units[0][satuan]"
                               placeholder="Satuan (pcs / kg / dus)"
                               required>

                        <input type="text"
                               class="harga-display"
                               placeholder="Harga"
                               oninput="formatHarga(this)"
                               autocomplete="off"
                               required>
                               <input type="number"
                                name="units[0][stok]"
                                placeholder="Stok awal"
                                min="0"
                                required>

                        <input type="hidden"
                               name="units[0][harga]"
                               class="harga-real">
                    </div>
                </div>

                <button type="button"
                        class="btn-add-unit"
                        onclick="addUnit()">
                    + Tambah Satuan
                </button>
            </div>

            <button type="submit" class="btn-submit">
                Simpan Produk
            </button>
            <a href="{{ route('kelola.index') }}" class="btn-secondary">
                Batal
    </a>
        </form>
    </div>
</div>

<script src="{{ asset('js/produk.js') }}"></script>
<script>
    setUnitIndex(1);
</script>
</body>
</html>
