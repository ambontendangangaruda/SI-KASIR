<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\ProductUnit;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index()
    {
        $carts = Cart::with(['product'])
            ->where('user_id', Auth::id())
            ->get();

        $total = $carts->sum('subtotal');

        return view('kasir', compact('carts', 'total'));
    }
    public function struk($id)
{
    $transaction = Transaction::with('details.product')->findOrFail($id);

    return view('kasir.struk', compact('transaction'));
}

    // 🔥 INI YANG BARU
    public function bayar(Request $request)
{
    dd(session('cart'));
    
    $cart = session('cart');

    if (!$cart || count($cart) === 0) {
        return back()->with('error', 'Keranjang kosong');
    }

    DB::beginTransaction();

    try {

        foreach ($cart as $item) {

            $unit = ProductUnit::lockForUpdate()
                ->find($item['product_unit_id']);

            if (!$unit) {
                throw new \Exception('Satuan produk tidak ditemukan');
            }

            if ($unit->stok < $item['qty']) {
                throw new \Exception(
                    'Stok ' . $item['satuan'] . ' tidak mencukupi'
                );
            }

            // 🔥 KURANGI STOK
            $unit->stok -= $item['qty'];
            $unit->save();
        }

        // simpan transaksi
        // transactions & transaction_details (kalau sudah ada)

        session()->forget('cart');

        DB::commit();

        return redirect()
            ->route('kasir.index')
            ->with('success', 'Transaksi berhasil');

    } catch (\Exception $e) {
        DB::rollBack();

        return back()->with('error', $e->getMessage());
    }
}
}
