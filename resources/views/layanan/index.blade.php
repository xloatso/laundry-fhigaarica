@extends('layout')
@section('content')
<h2>Data Layanan</h2>
<a href="{{ route('layanan.create') }}" class="btn btn-primary mb-3">+ Tambah Layanan</a>
<table class="table table-bordered"><thead><tr><th>No</th><th>Nama</th><th>Harga</th><th>Estimasi</th><th>Aksi</th></tr></thead><tbody>
@foreach($layanan as $item)
<tr><td>{{ $loop->iteration }}</td><td>{{ $item->nama_layanan }}</td><td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td><td>{{ $item->estimasi }}</td><td>
<a href="{{ route('layanan.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
<form action="{{ route('layanan.destroy', $item) }}" method="POST" style="display:inline">@csrf @method('DELETE')<button class="btn btn-danger btn-sm" onclick="return confirm('Hapus layanan?')">Hapus</button></form>
</td></tr>
@endforeach</tbody></table>
@endsection
