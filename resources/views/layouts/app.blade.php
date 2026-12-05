<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'POS & Inventory')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">POS & Inventory</a>
        <ul class="navbar-nav me-auto">
    @if (in_array(auth()->user()->role, ['admin', 'pegawai']))
        <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Barang</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}">Kategori</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('sales.index') }}">Penjualan</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('purchases.index') }}">Pembelian</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('po.index') }}">Pesanan (PO)</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('reports.sales') }}">Laporan</a></li>
        {{-- Tambahkan @if admin/pegawai sesuai pilihan A/B untuk menu User --}}
        <li class="nav-item"><a class="nav-link" href="{{ route('users.index') }}">User</a></li>
    @else
        <li class="nav-item"><a class="nav-link" href="{{ route('catalog.index') }}">Katalog</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('po.index') }}">Pesanan Saya</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('history') }}">Riwayat</a></li>
    @endif
</ul>
        <div class="d-flex align-items-center gap-2">
            <a class="text-white text-decoration-none" href="{{ route('profile.edit') }}">
                {{ auth()->user()->name }} <span class="badge bg-secondary">{{ auth()->user()->role }}</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-light">Keluar</button>
            </form>
        </div>
    </div>
</nav>

<main class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<script src="/js/app.js"></script>
</body>
</html>