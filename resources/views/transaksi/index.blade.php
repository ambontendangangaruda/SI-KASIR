<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

@include('layouts.sidebar')

<div class="content">
    <h2>Riwayat Transaksi</h2>
    
    <table class="table">
        <thead>
        <tr>
            <th>No Transaksi</th>
            <th>Waktu</th>
            <th>Total</th>
            <th>Bayar</th>
            <th>Kembalian</th>
            <th>Aksi</th>
        </tr>
        </thead>

        <tbody>
        @forelse($transactions as $i => $trx)
        <tr>
            <td>
    TRX-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}
</td>
            <td>{{ $trx->created_at->format('d-m-Y H:i') }}</td>
            <td>Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($trx->bayar, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($trx->kembalian, 0, ',', '.') }}</td>
            <td>
                <a href="{{ route('transaksi.struk', $trx->id) }}" 
   class="btn btn-primary">
    Detail
</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" align="center">Belum ada transaksi</td>
        </tr>
        @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
