<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi</title>
    <style>
        /* ==========================
   THERMAL RECEIPT STYLE
========================== */

.receipt {
    width: 300px;
    margin: 20px auto;
    padding: 12px;
    font-family: 'Courier New', monospace;
    font-size: 12px;
    color: #000;
    background: #fff;
    border: 1px dashed #000;
}

.receipt h2,
.receipt h3 {
    text-align: center;
    margin: 0;
}

.receipt .center {
    text-align: center;
}

.receipt .line {
    border-top: 1px dashed #000;
    margin: 8px 0;
}

.receipt table {
    width: 100%;
    border-collapse: collapse;
}

.receipt table td {
    padding: 2px 0;
    vertical-align: top;
}

.receipt .right {
    text-align: right;
}

.receipt .total td {
    font-weight: bold;
}

@media print {
    body {
        margin: 0;
    }

    .no-print {
        display: none;
    }

    .receipt {
        border: none;
        width: 100%;
    }
}
@page {
    size: 80mm auto; /* thermal 80mm */
    margin: 0;
}
@media print {
    html, body {
        width: 80mm;
        margin: 0;
        padding: 0;
    }

    .struk {
        width: 100%;
        margin: 0;
        padding: 5mm;
        border: none;
    }

    .btn-group {
        display: none;
    }
}
* {
    box-sizing: border-box;
}

hr {
    margin: 6px 0;
}

    </style>
</head>
<body>

<div class="receipt">

    <h3>SIKAS</h3>
    <p class="center">
        Sistem Informasi Kasir<br>
        Jl. Raya Modongan No.62
    </p>

    <div class="line"></div>

    <p>
        <strong>TRX:</strong> TRX-{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}<br>
        {{ $transaction->created_at->format('d/m/Y H:i') }}
    </p>

    <div class="line"></div>

    <table>
        @foreach($transaction->details as $detail)
        <tr>
            <td colspan="2">
                {{ $detail->qty }} x {{ number_format($detail->harga, 0, ',', '.') }}
                {{ strtoupper($detail->satuan) }}
            </td>
            <td class="right">
                {{ number_format($detail->subtotal, 0, ',', '.') }}
            </td>
        </tr>
        @endforeach
    </table>

    <div class="line"></div>

    <table>
        <tr class="total">
            <td>TOTAL</td>
            <td></td>
            <td class="right">
                {{ number_format($transaction->total, 0, ',', '.') }}
            </td>
        </tr>
        <tr>
            <td>BAYAR</td>
            <td></td>
            <td class="right">
                {{ number_format($transaction->bayar, 0, ',', '.') }}
            </td>
        </tr>
        <tr>
            <td>KEMBALI</td>
            <td></td>
            <td class="right">
                {{ number_format($transaction->kembalian, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <div class="line"></div>

    <p class="center">
        Terima kasih<br>
        Barang yang sudah dibeli<br>
        tidak dapat dikembalikan
    </p>

    <div class="center no-print">
        <button onclick="window.print()">Cetak</button>
        <a href="{{ url()->previous() }}">← Kembali</a>
    </div>
</div>
</div>
</body>
</html>