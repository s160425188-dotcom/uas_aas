@extends('layouts.app')
@section('title', $po->po_no)

@section('content')
<div class="d-flex justify-content-between">
    <h3>{{ $po->po_no }} @include('partials.status', ['s' => $po->status])</h3>
    <div class="d-flex gap-2">
        @can('approve', $po)
            @if ($po->status === 'diajukan')
                <form method="POST" action="{{ route('po.approve', $po) }}" data-confirm="Setujui PO ini? Stok akan berkurang.">@csrf <button class="btn btn-success">Setujui</button></form>
                <form method="POST" action="{{ route('po.reject', $po) }}" data-confirm="Tolak PO ini?">@csrf <button class="btn btn-danger">Tolak</button></form>
            @elseif ($po->status === 'disetujui')
                <form method="POST" action="{{ route('po.complete', $po) }}">@csrf <button class="btn btn-primary">Tandai Selesai</button></form>
            @endif
        @endcan
        @can('cancel', $po)
            <form method="POST" action="{{ route('po.cancel', $po) }}" data-confirm="Batalkan pesanan ini?">@csrf <button class="btn btn-outline-danger">Batalkan</button></form>
        @endcan
    </div>
</div>
<p class="text-muted">Customer: {{ $po->customer->name }} &middot; Tanggal: {{ $po->order_date->format('d/m/Y') }}
    @if ($po->approver) &middot; Diproses oleh: {{ $po->approver->name }} @endif</p>
@if ($po->note)<p>Catatan: {{ $po->note }}</p>@endif

<table class="table bg-white">
    <thead><tr><th>Barang</th><th>Harga</th><th>Qty</th><th class="text-end">Subtotal</th></tr></thead>
    <tbody>
    @foreach ($po->items as $i)
        <tr><td>{{ $i->product->name }}</td><td>Rp {{ number_format($i->price, 0, ',', '.') }}</td><td>{{ $i->qty }}</td>
            <td class="text-end">Rp {{ number_format($i->subtotal, 0, ',', '.') }}</td></tr>
    @endforeach
    </tbody>
    <tfoot><tr><th colspan="3" class="text-end">Total</th><th class="text-end">Rp {{ number_format($po->total, 0, ',', '.') }}</th></tr></tfoot>
</table>

@if (in_array($po->status, ['disetujui', 'selesai']))
    @include('payments._section', ['payable' => $po, 'type' => 'po'])
@endif
@endsection
