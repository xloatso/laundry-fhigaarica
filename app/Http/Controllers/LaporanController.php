<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pembayaran;

class LaporanController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with([
            'pelanggan',
            'layanan',
            'pembayaran'
        ])->latest()->get();

        $pendapatan = Pembayaran::sum('jumlah_bayar');

        return view('laporan.index', compact(
            'transaksi',
            'pendapatan'
        ));
    }
}
