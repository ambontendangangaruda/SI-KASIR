<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class RiwayatTransaksiController extends Controller
{
    public function index(Request $request)
    {
        dd($request->q);

        $transactions = Transaction::when($request->q, function ($query) use ($request) {
            $keyword = preg_replace('/[^0-9]/', '', $request->q);

            $query->whereRaw(
                "CAST(id AS CHAR) LIKE ?",
                ["%{$keyword}%"]
            );
        })
        ->orderBy('created_at', 'desc')
        ->get();

        return view('transaksi.index', compact('transactions'));
    }
}
