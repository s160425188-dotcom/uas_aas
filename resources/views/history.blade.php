@extends('layouts.app')
@section('title', 'Riwayat Transaksi')

@section('content')
<h3>Riwayat Pesanan (PO)</h3>
<table class="table bg-white">
    <thead><tr><th>No. PO</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Pembayaran</th><th></th></tr></thead>
    <tbody>
    @forelse ($orders as $o)
        <tr><td>{{ $o->po_no }}</td><td>{{ $o->order_date->format('d/m/Y') }}</td><td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
            <td>@include('partials.status', ['s' => $o->status])</td><td>@include('partials.status', ['s' => $o->payment_status])</td>
            <td><a href="{{ route('po.show', $o) }}">Detail</a></td></tr>
    @empty
        <tr><td colspan="6" class="text-muted text-center">Belum ada pesanan.</td></tr>
    @endforelse
    </tbody>
</table>

<h3 class="mt-4">Riwayat Pembelian Langsung</h3>
<table class="table bg-white">
    <thead><tr><th>No. Nota</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Pembayaran</th><th></th></tr></thead>
    <tbody>
    @forelse ($sales as $s)
        <tr><td>{{ $s->invoice_no }}</td><td>{{ $s->sale_date->format('d/m/Y') }}</td><td>Rp {{ number_format($s->total, 0, ',', '.') }}</td>
            <td>@include('partials.status', ['s' => $s->status])</td><td>@include('partials.status', ['s' => $s->payment_status])</td>
            <td><a href="{{ route('sales.show', $s) }}">Detail</a></td></tr>
    @empty
        <tr><td colspan="6" class="text-muted text-center">Belum ada transaksi.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection