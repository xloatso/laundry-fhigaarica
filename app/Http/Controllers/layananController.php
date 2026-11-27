<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanan = Layanan::all();
        return view('layanan.index', compact('layanan'));
    }

    public function create()
    {
        return view('layanan.create');
    }

    public function show(Layanan $layanan)
    {
        $layanan->load('transaksi.pelanggan');
        return view('layanan.show', compact('layanan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'estimasi' => 'required|string|max:255',
        ]);

        Layanan::create($validated);
        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil ditambahkan');
    }

    public function edit(Layanan $layanan)
    {
        return view('layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'estimasi' => 'required|string|max:255',
        ]);

        $layanan->update($validated);
        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil diubah');
    }

    public function destroy(Layanan $layanan)
    {
        if ($layanan->transaksi()->exists()) {
            return redirect()->route('layanan.index')
                ->with('error', 'Layanan tidak dapat dihapus karena masih digunakan');
        }

        $layanan->delete();
        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil dihapus');
    }
}
