<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Produk</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

@include('layouts.sidebar')

<div class="content">
    <h2>Kelola Produk</h2>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('kelola.create') }}" class="btn btn-primary">
        + Tambah Produk
    </a>

    <br><br>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr id="product-{{ $product->id }}">
                <td>{{ $loop->iteration }}</td>
                <td>{{ $product->nama }}</td>

<td>
    @foreach($product->units as $unit)
        <div>
            {{ strtoupper($unit->satuan) }} :
            <strong>{{ $unit->stok }}</strong>
        </div>
    @endforeach
</td>

<td>
                    <a href="{{ route('kelola.edit', $product->id) }}"
                       class="btn btn-warning">
                        Edit
                    </a>

                    <form action="{{ route('kelola.destroy', $product->id) }}"
                          method="POST"
                          style="display:inline"
                          onsubmit="return confirm('Hapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@if(session('scroll_to'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const target = document.getElementById('{{ session('scroll_to') }}');
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
            target.style.backgroundColor = '#fff8dc';
            setTimeout(() => {
                target.style.backgroundColor = '';
            }, 2000);
        }
    });
</script>
@endif
</body>
</html>