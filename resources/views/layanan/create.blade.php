@extends('layout')
@section('content')
<h2>Tambah Layanan</h2>
<form method="POST" action="{{ route('layanan.store') }}">@csrf
<div class="mb-3"><label class="form-label">Nama Layanan</label><input name="nama_layanan" class="form-control" value="{{ old('nama_layanan') }}" required></div>
<div class="mb-3"><label class="form-label">Harga</label><input type="number" step="0.01" name="harga" class="form-control" value="{{ old('harga') }}" required></div>
<div class="mb-3"><label class="form-label">Estimasi</label><input name="estimasi" class="form-control" value="{{ old('estimasi') }}" required></div>
<button class="btn btn-primary">Simpan</button><a href="{{ route('layanan.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
