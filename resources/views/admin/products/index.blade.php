@extends('layouts.app')
@section('title', 'Barang')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Data Barang</h3>
    <a href="{{ route('products.create') }}" class="btn btn-primary">+ Tambah Barang</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / SKU"></div>
    <div class="col-md-3">
        <select name="category" class="form-select">
            <option value="">Semua kategori</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-secondary">Filter</button></div>
</form>

<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th>Gambar</th><th>SKU</th><th>Nama</th><th>Kategori</th><th>Harga Beli</th><th>Harga Jual</th><th>Stok</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($products as $p)
        <tr>
            <td>@if ($p->image)<img src="{{ asset('storage/'.$p->image) }}" alt="" width="50" class="rounded">@endif</td>
            <td>{{ $p->sku }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->category->name }}</td>
            <td>Rp {{ number_format($p->purchase_price, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($p->selling_price, 0, ',', '.') }}</td>
            <td>
                {{ $p->stock }}
                @if ($p->stock <= $p->min_stock)<span class="badge bg-danger">Menipis</span>@endif
            </td>
            <td>{!! $p->is_active ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' !!}</td>
            <td class="text-nowrap">
                <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('products.destroy', $p) }}" class="d-inline" data-confirm="Hapus barang ini?">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="9" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $products->links() }}
@endsection