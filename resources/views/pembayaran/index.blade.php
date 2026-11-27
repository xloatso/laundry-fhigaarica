@extends('layout')
@section('content')
<h2>Data Pembayaran</h2>
<a href="{{ route('pembayaran.create') }}" class="btn btn-primary mb-3">+ Tambah Pembayaran</a>
<table class="table table-bordered"><thead><tr><th>Kode Transaksi</th><th>Jumlah Bayar</th><th>Metode</th><th>Tanggal</th><th>Aksi</th></tr></thead><tbody>
@foreach($pembayaran as $item)
<tr><td>{{ $item->transaksi->kode_transaksi ?? '-' }}</td><td>Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td><td>{{ $item->metode }}</td><td>{{ $item->tanggal_bayar }}</td><td>
<a href="{{ route('pembayaran.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
<form action="{{ route('pembayaran.destroy', $item) }}" method="POST" style="display:inline">@csrf @method('DELETE')<button class="btn btn-danger btn-sm" onclick="return confirm('Hapus pembayaran?')">Hapus</button></form>
</td></tr>
@endforeach</tbody></table>
@endsection
