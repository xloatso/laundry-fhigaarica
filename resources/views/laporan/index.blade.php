@extends('layout')
@section('content')
<h2>Laporan Transaksi</h2>
<div class="alert alert-info"><strong>Total Pendapatan:</strong> Rp {{ number_format($pendapatan, 0, ',', '.') }}</div>
<table class="table table-bordered"><thead><tr><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th>Total</th><th>Status</th></tr></thead><tbody>
@foreach($transaksi as $item)
<tr><td>{{ $item->kode_transaksi }}</td><td>{{ $item->pelanggan->nama ?? '-' }}</td><td>{{ $item->layanan->nama_layanan ?? '-' }}</td><td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td><td>{{ $item->status }}</td></tr>
@endforeach</tbody></table>
@endsection
