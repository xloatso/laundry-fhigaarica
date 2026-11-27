@extends('layout')
@section('content')
<h2>Data Transaksi</h2>
<a href="{{ route('transaksi.create') }}" class="btn btn-primary mb-3">+ Tambah Transaksi</a>
<table class="table table-bordered"><thead><tr><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th>Berat</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@foreach($transaksi as $item)
<tr><td>{{ $item->kode_transaksi }}</td><td>{{ $item->pelanggan->nama ?? '-' }}</td><td>{{ $item->layanan->nama_layanan ?? '-' }}</td><td>{{ $item->berat }}</td><td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td><td>{{ $item->status }}</td><td>
<a href="{{ route('transaksi.edit', $item) }}" class="btn btn-warning btn-sm">Status</a>
<form action="{{ route('transaksi.destroy', $item) }}" method="POST" style="display:inline">@csrf @method('DELETE')<button class="btn btn-danger btn-sm" onclick="return confirm('Hapus transaksi?')">Hapus</button></form>
</td></tr>
@endforeach</tbody></table>
@endsection
