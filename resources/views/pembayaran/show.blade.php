@extends('layout')
@section('content')
<h2>Detail Pembayaran</h2>
<div class="card"><div class="card-body"><p><strong>Transaksi:</strong> {{ $pembayaran->transaksi->kode_transaksi ?? '-' }}</p><p><strong>Jumlah:</strong> Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</p><p><strong>Metode:</strong> {{ $pembayaran->metode }}</p><p><strong>Tanggal:</strong> {{ $pembayaran->tanggal_bayar }}</p></div></div>
<a href="{{ route('pembayaran.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection
