<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kasir.css') }}">
</head>
<body>

@include('layouts.sidebar')

<div class="content">
    <h2>Kasir</h2>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- GRID KASIR --}}
    <div class="kasir-layout">

        {{-- KIRI : TABEL --}}
        <div class="kasir-left">
            <table class="kasir-table">
                <thead>
                <tr>
                    <th>Produk</th>
                    <th>Satuan</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
                </thead>

                <tbody>
                @forelse($carts as $cart)
                    <tr>
                        <td>{{ $cart->product->nama }}</td>
                        <td>{{ strtoupper($cart->unit->satuan ?? '-') }}</td>
                        <td>Rp {{ number_format($cart->harga, 0, ',', '.') }}</td>

                        <td>
                            <form action="{{ route('cart.update', $cart->id) }}" method="POST">
                                @csrf
                                <input type="number"
                                       name="qty"
                                       value="{{ $cart->qty }}"
                                       min="1"
                                       class="qty-input"
                                       onchange="this.form.submit()">
                            </form>
                        </td>

                        <td>
                            Rp {{ number_format($cart->harga * $cart->qty, 0, ',', '.') }}
                        </td>

                        <td>
                            <form action="{{ route('cart.delete', $cart->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus item ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">❌</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <td colspan="6" class="empty-cart">
    🛒 Keranjang kosong
</td>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- KANAN : BAYAR --}}
        <form action="{{ route('kasir.bayar') }}" method="POST" class="kasir-right">
            @csrf

            <div style="margin-bottom:15px">
                <strong>Total Belanja</strong>
                <h3>Rp {{ number_format($total, 0, ',', '.') }}</h3>
            </div>

            <div style="margin-bottom:10px">
                <label>Uang Dibayar</label>
                <input type="text"
                       id="bayar_display"
                       class="input-bayar highlight-bayar"
                       placeholder="Masukkan uang pembayaran"
                       data-total="{{ $total }}"
                       autocomplete="off">

                <input type="hidden"
                       name="bayar"
                       id="bayar_real"
                       required>
            </div>

            <div id="kembalianBox" style="font-size:18px;margin-bottom:15px;">
                Kembalian: Rp 0
            </div>

            <button type="submit"
                    class="btn-bayar"
                    {{ $carts->isEmpty() ? 'disabled' : '' }}>
                Bayar
            </button>

            <a href="{{ route('produk.index') }}" class="btn-secondary" style="margin-top:10px;display:block;text-align:center;">
                Kembali
            </a>
        </form>

    </div>
</div>

<script src="{{ asset('js/kasir.js') }}"></script>
</body>
</html>
