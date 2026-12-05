@extends('layouts.app')
@section('title', 'Penjualan Baru')

@section('content')
<h3>Penjualan Baru</h3>
<form method="POST" action="{{ route('sales.store') }}">
    @csrf
    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="sale_date" class="form-control" value="{{ old('sale_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required>
        </div>
        <div class="col-md-5">
            <label class="form-label">Customer (opsional)</label>
            <select name="customer_id" class="form-select">
                <option value="">Umum / tanpa akun</option>
                @foreach ($customers as $c)
                    <option value="{{ $c->id }}" @selected(old('customer_id') == $c->id)>{{ $c->name }} ({{ $c->email }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Catatan</label>
            <input type="text" name="note" class="form-control" maxlength="500" value="{{ old('note') }}">
        </div>
    </div>

    <h6>Barang</h6>
    @include('partials.items-input', ['products' => $products, 'showPrice' => false])

    <button class="btn btn-primary">Simpan Penjualan</button>
    <a href="{{ route('sales.index') }}" class="btn btn-link">Batal</a>
</form>
@endsection