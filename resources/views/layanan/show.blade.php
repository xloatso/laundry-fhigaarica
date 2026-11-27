@extends('layout')
@section('content')
<h2>Detail Layanan</h2>
<div class="card"><div class="card-body"><p><strong>Nama:</strong> {{ $layanan->nama_layanan }}</p><p><strong>Harga:</strong> Rp {{ number_format($layanan->harga, 0, ',', '.') }}</p><p><strong>Estimasi:</strong> {{ $layanan->estimasi }}</p></div></div>
<a href="{{ route('layanan.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection
