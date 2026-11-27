<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Londry Viga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/">Londry Viga</a>
            <div class="navbar-nav">
                <a class="nav-link" href="/">Dashboard</a>
                <a class="nav-link" href="{{ route('pelanggan.index') }}">Pelanggan</a>
                @if(auth()->user()->role === 'admin')
                    <a class="nav-link" href="{{ route('layanan.index') }}">Layanan</a>
                @endif
                <a class="nav-link" href="{{ route('transaksi.index') }}">Transaksi</a>
                <a class="nav-link" href="{{ route('pembayaran.index') }}">Pembayaran</a>
                @if(auth()->user()->role === 'admin')
                    <a class="nav-link" href="{{ route('laporan.index') }}">Laporan</a>
                @endif
            </div>
            <div class="d-flex align-items-center gap-3 text-white">
                <span>{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-light btn-sm" type="submit">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container mt-4 mb-5">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
