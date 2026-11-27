@extends('layout')
@section('content')
<h2>Tambah Pelanggan</h2>
<form method="POST" action="{{ route('pelanggan.store') }}">
@csrf
<div class="mb-3"><label class="form-label">Nama</label><input name="nama" class="form-control" value="{{ old('nama') }}" required></div>
<div class="mb-3"><label class="form-label">No HP</label><input name="no_hp" class="form-control" value="{{ old('no_hp') }}"></div>
<div class="mb-3"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control">{{ old('alamat') }}</textarea></div>
<button class="btn btn-primary">Simpan</button><a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
