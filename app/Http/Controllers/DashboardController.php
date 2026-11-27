<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\Pembayaran;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahLayanan = Layanan::count();
        $jumlahPelanggan = Pelanggan::count();
        $jumlahTransaksi = Transaksi::count();

        $pendapatan = Pembayaran::sum('jumlah_bayar');

        $transaksiTerbaru = Transaksi::with([
            'pelanggan',
            'layanan'
        ])->latest()->take(5)->get();

        return view('Dashboard', compact(
            'jumlahLayanan',
            'jumlahPelanggan',
            'jumlahTransaksi',
            'pendapatan',
            'transaksiTerbaru'
        ));
    }
}
