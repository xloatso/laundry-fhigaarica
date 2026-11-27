@extends('layout')
@section('content')
<h2>Data Pelanggan Laundry</h2>
<a href="{{ route('pelanggan.create') }}" class="btn btn-primary mb-3">+ Tambah Pelanggan</a>
<table class="table table-bordered">
    <thead><tr><th>No</th><th>Nama</th><th>No HP</th><th>Alamat</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach($pelanggan as $p)
        <tr>
            <td>{{ $loop->iteration }}</td><td>{{ $p->nama }}</td><td>{{ $p->no_hp }}</td><td>{{ $p->alamat }}</td>
            <td>
                <a href="{{ route('pelanggan.edit', $p) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('pelanggan.destroy', $p) }}" method="POST" style="display:inline">@csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus pelanggan?')">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection
