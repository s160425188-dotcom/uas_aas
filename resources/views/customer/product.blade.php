@extends('layouts.app')
@section('title', $product->name)

@section('content')
<a href="{{ route('catalog.index') }}" class="btn btn-link ps-0">&larr; Kembali</a>
<div class="row">
    <div class="col-md-4">
        @if ($product->image)<img src="{{ asset('storage/'.$product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}">@endif
    </div>
    <div class="col-md-8">
        <h3>{{ $product->name }}</h3>
        <p class="text-muted">SKU: {{ $product->sku }}</p>
        <h4>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</h4>
        <p>Stok tersedia: {{ $product->stock }}</p>
        <p>{{ $product->description }}</p>
        <a href="{{ route('po.create') }}" class="btn btn-primary">Buat Pemesanan (PO)</a>
    </div>
</div>
@endsection