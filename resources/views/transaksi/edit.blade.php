@extends('layout')
@section('content')
<h2>Update Status Transaksi</h2>
<form method="POST" action="{{ route('transaksi.update', $transaksi) }}">@csrf @method('PUT')
<div class="mb-3"><label class="form-label">Status</label><select name="status" class="form-control">@foreach(['Proses','Dicuci','Disetrika','Selesai','Diambil'] as $status)<option @selected($transaksi->status==$status)>{{ $status }}</option>@endforeach</select></div>
<button class="btn btn-primary">Simpan</button><a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
