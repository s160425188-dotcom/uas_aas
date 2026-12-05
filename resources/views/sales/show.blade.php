@extends('layouts.app')
@section('title', $sale->invoice_no)

@section('content')
<div class="d-flex justify-content-between">
    <h3>{{ $sale->invoice_no }} @include('partials.status', ['s' => $sale->status])</h3>
    @can('cancel', $sale)
        <form method="POST" action="{{ route('sales.cancel', $sale) }}" data-confirm="Batalkan penjualan ini? Stok akan dikembalikan.">
            @csrf <button class="btn btn-outline-danger">Batalkan</button>
        </form>
    @endcan
</div>
<p class="text-muted mb-1">Tanggal: {{ $sale->sale_date->format('d/m/Y') }} &middot; Customer: {{ $sale->customer->name ?? 'Umum' }} &middot; Kasir: {{ $sale->creator->name }}</p>
@if ($sale->note)<p>Catatan: {{ $sale->note }}</p>@endif

<table class="table bg-white">
    <thead><tr><th>Barang</th><th>Harga</th><th>Qty</th><th class="text-end">Subtotal</th></tr></thead>
    <tbody>
    @foreach ($sale->items as $i)
        <tr><td>{{ $i->product->name }}</td><td>Rp {{ number_format($i->price, 0, ',', '.') }}</td><td>{{ $i->qty }}</td>
            <td class="text-end">Rp {{ number_format($i->subtotal, 0, ',', '.') }}</td></tr>
    @endforeach
    </tbody>
    <tfoot><tr><th colspan="3" class="text-end">Total</th><th class="text-end">Rp {{ number_format($sale->total, 0, ',', '.') }}</th></tr></tfoot>
</table>

@include('payments._section', ['payable' => $sale, 'type' => 'sales'])
@endsection