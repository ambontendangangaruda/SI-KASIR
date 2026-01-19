<?php

namespace App\Http\Controllers;

use App\Models\Product; // ⬅️ WAJIB

class ProdukController extends Controller
{
    public function index()
    {
        $products = Product::with('units')->get();
        return view('produk', compact('products'));
    }
}
