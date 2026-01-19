<?php

namespace App\Http\Controllers;

use App\Models\ProductUnit;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class CartController extends Controller
{
    public function add(Request $request)
{
    
    $request->validate([
        'product_id' => 'required',
        'qty'        => 'required|integer|min:1',
        'harga'      => 'required|integer',
        'unit_id'    => 'required|exists:product_units,id',
    ]);

    $userId = Auth::id();

    $cart = Cart::where('user_id', $userId)
        ->where('product_id', $request->product_id)
        ->where('unit_id', $request->unit_id)
        ->first();

    if ($cart) {
        $cart->qty += $request->qty;
        $cart->subtotal = $cart->qty * $cart->harga;
        $cart->save();
    } else {
        Cart::create([
            'user_id'    => $userId,
            'product_id' => $request->product_id,
            'unit_id'    => $request->unit_id,
            'qty'        => $request->qty,
            'harga'      => $request->harga,
            'subtotal'   => $request->harga * $request->qty,
        ]);
    }

    // ⬅️ INI PENTING
    return back()->with('cart_success', '✓ Produk ditambahkan ke kasir');
}

    // 🔄 UPDATE QTY
    public function update(Request $request, $id)
    {
        $cart = Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $cart->qty = $request->qty;
        $cart->subtotal = $cart->qty * $cart->harga;
        $cart->save();

        return back();
    }

    // ❌ HAPUS ITEM
    public function delete($id)
    {
        Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return back();
    }
}
