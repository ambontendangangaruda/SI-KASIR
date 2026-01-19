<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Harian</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/rekap-harian.css') }}">
</head>
<body>

@include('layouts.sidebar')

<div class="content">
    <h2>Rekap Transaksi</h2>

    {{-- FILTER TANGGAL --}}
    <form method="GET" action="{{ route('transaksi.rekap-harian') }}" class="filter-form">
        <div class="filter-group">
            <label>Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ $startDate }}">
        </div>

        <div class="filter-group">
            <label>Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $endDate }}">
        </div>

        <button type="submit" class="btn btn-primary">
            Terapkan
        </button>
    </form>

    <div class="rekap-container">

        {{-- INFO TANGGAL --}}
        <div class="card-info">
            <p>
                <strong>Tanggal:</strong>
                @if ($startDate === $endDate)
                    {{ \Carbon\Carbon::parse($startDate)->format('d-m-Y') }}
                @else
                    {{ \Carbon\Carbon::parse($startDate)->format('d-m-Y') }}
                    s/d
                    {{ \Carbon\Carbon::parse($endDate)->format('d-m-Y') }}
                @endif
            </p>
        </div>

        {{-- BOX STATISTIK --}}
        <div class="rekap-grid">
            <div class="rekap-box">
                <h4>Total Transaksi</h4>
                <p>{{ $rekap->total_transaksi ?? 0 }}</p>
            </div>

            <div class="rekap-box">
                <h4>Total Omzet</h4>
                <p>Rp {{ number_format($rekap->total_omzet ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <hr style="margin:30px 0">

    <h3>Daftar Transaksi</h3>

    {{-- TABEL TRANSAKSI --}}
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>No Transaksi</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($transactions as $i => $trx)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>
                    <strong>TRX-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</strong>
                </td>
                <td>{{ $trx->created_at->format('d-m-Y') }}</td>
                <td>{{ $trx->created_at->format('H:i') }}</td>
                <td>Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('transaksi.struk', [
                        $trx->id,
                        'from' => 'rekap',
                        'start_date' => request('start_date'),
                        'end_date' => request('end_date')
                    ]) }}" class="btn btn-primary">
                        Detail
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" align="center">
                    Tidak ada transaksi
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
