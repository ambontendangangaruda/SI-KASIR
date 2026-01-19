<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use Carbon\Carbon;

class RekapController extends Controller
{
    public function harian()
    {
        $today = Carbon::today();

        $transactions = Transaction::where('user_id', Auth::id())
            ->whereDate('created_at', $today)
            ->get();

        $totalTransaksi = $transactions->count();
        $totalPenjualan = $transactions->sum('total');
        $totalBayar     = $transactions->sum('bayar');

        return view('rekap.harian', compact(
            'totalTransaksi',
            'totalPenjualan',
            'totalBayar',
            'today'
        ));
    }
}
