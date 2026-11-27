@extends('layout')
@section('content')
<h2>Detail Transaksi {{ $transaksi->kode_transaksi }}</h2>
<div class="card"><div class="card-body"><p><strong>Pelanggan:</strong> {{ $transaksi->pelanggan->nama ?? '-' }}</p><p><strong>Layanan:</strong> {{ $transaksi->layanan->nama_layanan ?? '-' }}</p><p><strong>Berat:</strong> {{ $transaksi->berat }}</p><p><strong>Total:</strong> Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</p><p><strong>Status:</strong> {{ $transaksi->status }}</p></div></div>
<a href="{{ route('transaksi.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection
