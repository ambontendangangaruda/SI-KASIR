<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

@include('layouts.sidebar')

<div class="content">
    <h2>Detail Transaksi</h2>

    {{-- INFO TRANSAKSI --}}
    <div class="card" style="margin-bottom:20px">
        <p><strong>Waktu:</strong>
            {{ $transaction->created_at->format('d-m-Y H:i') }}</p>

        <p><strong>Total:</strong>
            Rp {{ number_format($transaction->total, 0, ',', '.') }}</p>

        <p><strong>Bayar:</strong>
            Rp {{ number_format($transaction->bayar, 0, ',', '.') }}</p>

        <p><strong>Kembalian:</strong>
            Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}</p>
    </div>

    {{-- DETAIL PRODUK --}}
    <table class="table">
        <thead>
        <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Satuan</th>
            <th>Harga</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>
        </thead>

        <tbody>
        @foreach($transaction->details as $i => $detail)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $detail->product->nama }}</td>
            <td>{{ strtoupper($detail->satuan) }}</td>
            <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
            <td>{{ $detail->qty }}</td>
            <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
        </tbody>
    </table>

   @if(request('from') === 'rekap')
    <a href="{{ route('transaksi.rekap-harian', [
        'start_date' => request('start_date'),
        'end_date'   => request('end_date')
    ]) }}" class="btn btn-secondary">
        ← Kembali 
    </a>
@else
    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
        ← Kembali
    </a>
@endif
</div>
</body>
</html>