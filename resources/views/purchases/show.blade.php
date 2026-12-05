@extends('layouts.app')
@section('title', $purchase->purchase_no)

@section('content')
<div class="d-flex justify-content-between">
    <h3>{{ $purchase->purchase_no }} @include('partials.status', ['s' => $purchase->status])</h3>
    @if ($purchase->status === 'draft')
        <div class="d-flex gap-2">
            <form method="POST" action="{{ route('purchases.receive', $purchase) }}" data-confirm="Tandai barang diterima? Stok akan bertambah.">
                @csrf <button class="btn btn-success">Barang Diterima</button></form>
            <form method="POST" action="{{ route('purchases.cancel', $purchase) }}" data-confirm="Batalkan pembelian ini?">
                @csrf <button class="btn btn-outline-danger">Batalkan</button></form>
        </div>
    @endif
</div>
<p class="text-muted">Supplier: {{ $purchase->supplier_name }} &middot; Tanggal: {{ $purchase->purchase_date->format('d/m/Y') }} &middot; Dicatat: {{ $purchase->creator->name }}</p>

<table class="table bg-white">
    <thead><tr><th>Barang</th><th>Harga Beli</th><th>Qty</th><th class="text-end">Subtotal</th></tr></thead>
    <tbody>
    @foreach ($purchase->items as $i)
        <tr><td>{{ $i->product->name }}</td><td>Rp {{ number_format($i->price, 0, ',', '.') }}</td><td>{{ $i->qty }}</td>
            <td class="text-end">Rp {{ number_format($i->subtotal, 0, ',', '.') }}</td></tr>
    @endforeach
    </tbody>
    <tfoot><tr><th colspan="3" class="text-end">Total</th><th class="text-end">Rp {{ number_format($purchase->total, 0, ',', '.') }}</th></tr></tfoot>
</table>

@include('payments._section', ['payable' => $purchase, 'type' => 'purchases'])
@endsection