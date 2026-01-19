<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\ProductUnit;
use Illuminate\Support\Facades\DB;


class TransactionController extends Controller
{
    public function rekapHarian(Request $request)
{
    $userId = Auth::id();

    $startDate = $request->start_date ?? now()->toDateString();
    $endDate   = $request->end_date ?? now()->toDateString();

    $rekap = Transaction::where('user_id', $userId)
        ->whereDate('created_at', '>=', $startDate)
        ->whereDate('created_at', '<=', $endDate)
        ->selectRaw('
            COUNT(id) as total_transaksi,
            SUM(total) as total_omzet,
            SUM(bayar) as total_bayar,
            SUM(kembalian) as total_kembalian
        ')
        ->first();

    $transactions = Transaction::where('user_id', $userId)
        ->whereDate('created_at', '>=', $startDate)
        ->whereDate('created_at', '<=', $endDate)
        ->orderBy('created_at', 'desc')
        ->get();

    return view('transaksi.rekap-harian', compact(
        'rekap',
        'transactions',
        'startDate',
        'endDate'
    ));
}
public function index()
{
    $transactions = Transaction::where('user_id', Auth::id())
        ->orderBy('created_at', 'desc')
        ->get();

    return view('transaksi.index', compact('transactions'));
}

    public function show($id)
{
    $transaction = Transaction::with('details')
        ->where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    return view('transaksi.show', compact('transaction'));
}

public function store(Request $request)
{
    $request->validate([
        'bayar' => 'required|numeric|min:1'
    ]);

    $carts = Cart::where('user_id', Auth::id())->get();

    if ($carts->isEmpty()) {
        return back()->with('error', 'Keranjang kosong');
    }

    DB::beginTransaction();

    try {
        $total = 0;

        foreach ($carts as $item) {
            $unit = ProductUnit::lockForUpdate()->find($item->unit_id);

            if (!$unit) {
                throw new \Exception('Satuan produk tidak ditemukan');
            }

            if ($unit->stok < $item->qty) {
                throw new \Exception(
                    'Stok ' . $unit->satuan . ' tidak mencukupi'
                );
            }

            // 🔥 KURANGI STOK
            $unit->stok -= $item->qty;
            $unit->save();

            $total += $item->harga * $item->qty;
        }

        if ($request->bayar < $total) {
            throw new \Exception('Uang pembayaran kurang');
        }

        $transaction = Transaction::create([
            'user_id'   => Auth::id(),
            'total'     => $total,
            'bayar'     => $request->bayar,
            'kembalian' => $request->bayar - $total
        ]);

        foreach ($carts as $item) {
    $unit = ProductUnit::find($item->unit_id);

    TransactionDetail::create([
        'transaction_id' => $transaction->id,
        'product_id'     => $item->product_id,
        'satuan'         => $unit->satuan,
        'harga'          => $item->harga,
        'qty'            => $item->qty,
        'subtotal'       => $item->harga * $item->qty,
    ]);
}

        Cart::where('user_id', Auth::id())->delete();

        DB::commit();

        return redirect()
            ->route('transaksi.struk', $transaction->id);

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', $e->getMessage());
    }
}
public function struk($id)
{
    $transaction = Transaction::with('details')->findOrFail($id);

    return view('struk', compact('transaction'));
}
}