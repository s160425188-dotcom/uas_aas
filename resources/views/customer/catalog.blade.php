@extends('layouts.app')
@section('title', 'Katalog')

@section('content')
<h3 class="mb-3">Katalog Barang</h3>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari barang"></div>
    <div class="col-md-3">
        <select name="category" class="form-select">
            <option value="">Semua kategori</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-secondary">Cari</button></div>
</form>

<div class="row g-3">
@forelse ($products as $p)
    <div class="col-6 col-md-3">
        <div class="card h-100">
            @if ($p->image)
                <img src="{{ asset('storage/'.$p->image) }}" class="card-img-top" alt="{{ $p->name }}" style="height:160px; object-fit:cover">
            @endif
            <div class="card-body">
                <h6 class="card-title">{{ $p->name }}</h6>
                <p class="mb-1 fw-bold">Rp {{ number_format($p->selling_price, 0, ',', '.') }}</p>
                <small class="text-muted">Stok: {{ $p->stock }}</small>
            </div>
            <div class="card-footer bg-white">
                <a href="{{ route('catalog.show', $p->id) }}" class="btn btn-sm btn-outline-primary w-100">Detail</a>
            </div>
        </div>
    </div>
@empty
    <p class="text-muted">Tidak ada barang.</p>
@endforelse
</div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection