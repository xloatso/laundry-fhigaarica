<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\Layanan;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with([
            'pelanggan',
            'layanan',
            'pembayaran'
        ])->latest()->get();

        return view('transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $pelanggan = Pelanggan::all();
        $layanan = Layanan::all();

        return view('transaksi.create', compact(
            'pelanggan',
            'layanan'
        ));
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['pelanggan', 'layanan', 'pembayaran']);
        return view('transaksi.show', compact('transaksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'layanan_id' => 'required|exists:layanans,id',
            'berat' => 'required|numeric|min:0.1',
            'tanggal_masuk' => 'required|date'
        ]);

        $layanan = Layanan::findOrFail(
            $request->layanan_id
        );

        $total = $layanan->harga * $request->berat;

        Transaksi::create([
            'kode_transaksi' => 'TRX-' . now()->format('YmdHis'),
            'pelanggan_id' => $request->pelanggan_id,
            'layanan_id' => $request->layanan_id,
            'berat' => $request->berat,
            'total_harga' => $total,
            'tanggal_masuk' => $request->tanggal_masuk,
            'status' => 'Proses'
        ]);

        return redirect('/transaksi')
            ->with('success', 'Transaksi berhasil dibuat');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $pelanggan = Pelanggan::all();
        $layanan = Layanan::all();

        return view('transaksi.edit', compact(
            'transaksi',
            'pelanggan',
            'layanan'
        ));
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $request->validate([
            'status' => 'required|in:Proses,Dicuci,Disetrika,Selesai,Diambil'
        ]);

        $data = ['status' => $request->status];
        if ($request->status === 'Selesai' && !$transaksi->tanggal_selesai) {
            $data['tanggal_selesai'] = now()->toDateString();
        }

        $transaksi->update($data);

        return redirect('/transaksi')
            ->with('success', 'Status berhasil diperbarui');
    }

    public function destroy($id)
    {
        Transaksi::findOrFail($id)->delete();

        return redirect('/transaksi')
            ->with('success', 'Transaksi berhasil dihapus');
    }
}
