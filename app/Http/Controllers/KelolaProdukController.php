<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class KelolaProdukController extends Controller
{
    public function index()
    {
        $products = Product::with('units')->get();
        return view('kelola.index', compact('products'));
    }

    public function create()
    {
        return view('kelola.create');
    }

    public function store(Request $request)
    
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'units' => 'required|array|min:1',
        'units.*.satuan' => 'required|string|max:50',
        'units.*.harga' => 'required',
        'units.*.stok' => 'required|integer|min:0',
    ]);

    // 1. SIMPAN PRODUK
    $product = Product::create([
        'nama' => $request->nama,
    ]);

    // 2. SIMPAN SATUAN
    foreach ($request->units as $unit) {
    $product->units()->create([
        'satuan' => $unit['satuan'],
        'harga'  => str_replace('.', '', $unit['harga']),
        'stok'   => $unit['stok'] ?? 0,
    ]);
}

    return redirect()
        ->route('kelola.index')
        ->with('success', 'Produk berhasil ditambahkan');
}

    public function edit($id)
{
    $product = Product::with('units')->findOrFail($id);

    return view('kelola.edit', compact('product'));
}

    public function update(Request $request, $id)
{
    $product = Product::with('units')->findOrFail($id);
    

    $product->update([
        'nama' => $request->nama,
    ]);

    $unitIdsFromForm = [];

    if ($request->units) {
        foreach ($request->units as $unit) {

            // UPDATE
            if (isset($unit['id'])) {
                $product->units()
                    ->where('id', $unit['id'])
                    ->update([
    'satuan' => $unit['satuan'],
    'harga'  => $unit['harga'],
    'stok'   => $unit['stok'],
]);

                $unitIdsFromForm[] = $unit['id'];
            }
            // CREATE
            else {
                $newUnit = $product->units()->create([
    'satuan' => $unit['satuan'],
    'harga'  => $unit['harga'],
    'stok'   => $unit['stok'] ?? 0,
]);

                $unitIdsFromForm[] = $newUnit->id;
            }
        }
    }

    // DELETE UNIT YANG DIHAPUS DI FORM
    $product->units()
        ->whereNotIn('id', $unitIdsFromForm)
        ->delete();

    return redirect()
    ->route('kelola.index')
    ->with('success', 'Produk berhasil diperbarui')
    ->with('scroll_to', 'product-' . $product->id);
}


    public function destroy($id)
{
    $product = Product::findOrFail($id);

    
    if ($product->units()->count() > 0) {
        return back()->with('error', 'Produk masih memiliki satuan');
    }

    $product->delete();

    return redirect()
        ->route('kelola.index')
        ->with('success', 'Produk berhasil dihapus');
}
}
