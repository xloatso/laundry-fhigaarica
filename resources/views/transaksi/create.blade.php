@extends('layout')
@section('content')
<h2>Tambah Transaksi</h2>
<form method="POST" action="{{ route('transaksi.store') }}">@csrf
<div class="mb-3"><label class="form-label">Pelanggan</label><select name="pelanggan_id" class="form-control" required><option value="">Pilih Pelanggan</option>@foreach($pelanggan as $item)<option value="{{ $item->id }}" @selected(old('pelanggan_id') == $item->id)>{{ $item->nama }}</option>@endforeach</select></div>
<div class="mb-3"><label class="form-label">Layanan</label><select name="layanan_id" class="form-control" required><option value="">Pilih Layanan</option>@foreach($layanan as $item)<option value="{{ $item->id }}" @selected(old('layanan_id')==$item->id)>{{ $item->nama_layanan }} - Rp {{ number_format($item->harga, 0, ',', '.') }}</option>@endforeach</select></div>
<div class="mb-3"><label class="form-label">Berat</label><input type="number" step="0.01" name="berat" class="form-control" value="{{ old('berat') }}" required></div>
<div class="mb-3"><label class="form-label">Tanggal Masuk</label><input type="date" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', now()->toDateString()) }}" required></div>
<button class="btn btn-primary">Simpan</button><a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
