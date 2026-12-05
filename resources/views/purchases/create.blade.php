@extends('layouts.app')
@section('title', 'Pembelian Baru')

@section('content')
<h3>Pembelian Baru</h3>
<form method="POST" action="{{ route('purchases.store') }}">
    @csrf
    <div class="row g-3 mb-3">
        <div class="col-md-4"><label class="form-label">Supplier</label>
            <input type="text" name="supplier_name" class="form-control" value="{{ old('supplier_name') }}" maxlength="150" required></div>
        <div class="col-md-3"><label class="form-label">Tanggal</label>
            <input type="date" name="purchase_date" class="form-control" value="{{ old('purchase_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required></div>
        <div class="col-md-5"><label class="form-label">Catatan</label>
            <input type="text" name="note" class="form-control" maxlength="500" value="{{ old('note') }}"></div>
    </div>
    <h6>Barang</h6>
    @include('partials.items-input', ['products' => $products, 'showPrice' => true])
    <button class="btn btn-primary">Simpan (Draft)</button>
    <a href="{{ route('purchases.index') }}" class="btn btn-link">Batal</a>
</form>
@endsection