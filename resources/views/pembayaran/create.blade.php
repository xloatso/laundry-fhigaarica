@extends('layout')
@section('content')
<h2>Tambah Pembayaran</h2>
<form method="POST" action="{{ route('pembayaran.store') }}">@csrf
<div class="mb-3"><label class="form-label">Transaksi</label><select name="transaksi_id" class="form-control" required><option value="">Pilih Transaksi</option>@foreach($transaksi as $item)<option value="{{ $item->id }}" @selected(old('transaksi_id') == $item->id)>{{ $item->kode_transaksi }} - {{ $item->pelanggan->nama ?? '-' }}</option>@endforeach</select></div>
<div class="mb-3"><label class="form-label">Jumlah Bayar</label><input type="number" step="0.01" name="jumlah_bayar" class="form-control" value="{{ old('jumlah_bayar') }}" required></div>
<div class="mb-3"><label class="form-label">Metode</label><input name="metode" class="form-control" value="{{ old('metode') }}" required></div>
<div class="mb-3"><label class="form-label">Tanggal Bayar</label><input type="date" name="tanggal_bayar" class="form-control" value="{{ old('tanggal_bayar', now()->toDateString()) }}" required></div>
<button class="btn btn-primary">Simpan</button><a href="{{ route('pembayaran.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
