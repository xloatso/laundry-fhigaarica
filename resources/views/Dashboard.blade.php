@extends('layout')
@section('content')
<h2 class="mb-4">Dashboard</h2>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card"><div class="card-body"><h6>Layanan</h6><h3>{{ $jumlahLayanan }}</h3></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><h6>Pelanggan</h6><h3>{{ $jumlahPelanggan }}</h3></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><h6>Transaksi</h6><h3>{{ $jumlahTransaksi }}</h3></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><h6>Pendapatan</h6><h3>Rp {{ number_format($pendapatan, 0, ',', '.') }}</h3></div></div></div>
</div>
<h4>Transaksi Terbaru</h4>
<table class="table table-bordered table-striped">
    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th>Total</th><th>Status</th></tr></thead>
    <tbody>
    @foreach($transaksiTerbaru as $transaksi)
        <tr>
            <td>{{ $transaksi->kode_transaksi }}</td>
            <td>{{ $transaksi->pelanggan->nama ?? '-' }}</td>
            <td>{{ $transaksi->layanan->nama_layanan ?? '-' }}</td>
            <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
            <td>{{ $transaksi->status }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection
