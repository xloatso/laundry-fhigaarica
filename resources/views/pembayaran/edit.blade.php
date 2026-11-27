@extends('layout')
@section('content')
<h2>Edit Pembayaran</h2>
<form method="POST" action="{{ route('pembayaran.update', $pembayaran) }}">@csrf @method('PUT')
<div class="mb-3"><label class="form-label">Jumlah Bayar</label><input type="number" step="0.01" name="jumlah_bayar" class="form-control" value="{{ old('jumlah_bayar', $pembayaran->jumlah_bayar) }}" required></div>
<div class="mb-3"><label class="form-label">Metode</label><input name="metode" class="form-control" value="{{ old('metode', $pembayaran->metode) }}" required></div>
<div class="mb-3"><label class="form-label">Tanggal Bayar</label><input type="date" name="tanggal_bayar" class="form-control" value="{{ old('tanggal_bayar', $pembayaran->tanggal_bayar) }}" required></div>
<button class="btn btn-primary">Simpan</button><a href="{{ route('pembayaran.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
