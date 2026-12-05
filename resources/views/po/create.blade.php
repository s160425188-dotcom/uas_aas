@extends('layouts.app')
@section('title', 'Buat Pesanan')

@section('content')
<h3>Buat Pesanan (PO)</h3>
<form method="POST" action="{{ route('po.store') }}">
    @csrf
    <h6>Barang</h6>
    @include('partials.items-input', ['products' => $products, 'showPrice' => false])
    <div class="mb-3"><label class="form-label">Catatan</label>
        <input type="text" name="note" class="form-control" maxlength="500" value="{{ old('note') }}"></div>
    <button class="btn btn-primary">Ajukan Pesanan</button>
    <a href="{{ route('catalog.index') }}" class="btn btn-link">Batal</a>
</form>
@endsection