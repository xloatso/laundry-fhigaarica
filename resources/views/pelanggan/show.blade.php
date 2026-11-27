@extends('layout')
@section('content')
<h2>Detail Pelanggan</h2>
<div class="card"><div class="card-body"><p><strong>Nama:</strong> {{ $pelanggan->nama }}</p><p><strong>No HP:</strong> {{ $pelanggan->no_hp }}</p><p><strong>Alamat:</strong> {{ $pelanggan->alamat }}</p></div></div>
<a href="{{ route('pelanggan.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection
