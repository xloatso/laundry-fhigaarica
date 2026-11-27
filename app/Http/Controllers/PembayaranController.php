<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with('transaksi')->get();

        return view('pembayaran.index', compact('pembayaran'));
    }

    public function create()
    {
        $transaksi = Transaksi::with('pelanggan')->latest()->get();

        return view('pembayaran.create', compact('transaksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'transaksi_id' => 'required|exists:transaksis,id',
            'jumlah_bayar' => 'required|numeric|min:0',
            'metode' => 'required',
            'tanggal_bayar' => 'required|date'
        ]);

        $transaksi = Transaksi::findOrFail($request->transaksi_id);
        $totalDibayar = $transaksi->pembayaran()->sum('jumlah_bayar');
        if ((float) $totalDibayar + (float) $request->jumlah_bayar > (float) $transaksi->total_harga) {
            return back()->withInput()->withErrors(['jumlah_bayar' => 'Jumlah pembayaran melebihi total transaksi']);
        }

        Pembayaran::create([
            'transaksi_id' => $transaksi->id,
            'jumlah_bayar' => $request->jumlah_bayar,
            'metode' => $request->metode,
            'tanggal_bayar' => $request->tanggal_bayar,
        ]);

        return redirect('/pembayaran')
            ->with('success', 'Pembayaran berhasil disimpan');
    }

    public function show($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);

        return view('pembayaran.show', compact('pembayaran'));
    }

    public function edit($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $transaksi = Transaksi::all();

        return view('pembayaran.edit', compact(
            'pembayaran',
            'transaksi'
        ));
    }

    public function update(Request $request, $id)
    {
        $pembayaran = Pembayaran::findOrFail($id);

        $request->validate([
            'jumlah_bayar' => 'required|numeric|min:0',
            'metode' => 'required|string|max:255',
            'tanggal_bayar' => 'required|date'
        ]);

        $transaksi = $pembayaran->transaksi;
        $totalLain = $transaksi->pembayaran()->where('id', '!=', $pembayaran->id)->sum('jumlah_bayar');
        if ((float) $totalLain + (float) $request->jumlah_bayar > (float) $transaksi->total_harga) {
            return back()->withInput()->withErrors(['jumlah_bayar' => 'Jumlah pembayaran melebihi total transaksi']);
        }

        $pembayaran->update([
            'jumlah_bayar' => $request->jumlah_bayar,
            'metode' => $request->metode,
            'tanggal_bayar' => $request->tanggal_bayar,
        ]);

        return redirect('/pembayaran')
            ->with('success', 'Pembayaran berhasil diubah');
    }

    public function destroy($id)
    {
        Pembayaran::findOrFail($id)->delete();

        return redirect('/pembayaran')
            ->with('success', 'Pembayaran berhasil dihapus');
    }
}
