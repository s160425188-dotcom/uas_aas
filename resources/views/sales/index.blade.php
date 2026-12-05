@extends('layouts.app')
@section('title', 'Penjualan')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Penjualan</h3>
    <a href="{{ route('sales.create') }}" class="btn btn-primary">+ Penjualan Baru</a>
</div>
<table class="table table-striped bg-white">
    <thead><tr><th>No. Nota</th><th>Tanggal</th><th>Customer</th><th>Total</th><th>Status</th><th>Pembayaran</th><th></th></tr></thead>
    <tbody>
    @forelse ($sales as $s)
        <tr>
            <td>{{ $s->invoice_no }}</td>
            <td>{{ $s->sale_date->format('d/m/Y') }}</td>
            <td>{{ $s->customer->name ?? 'Umum' }}</td>
            <td>Rp {{ number_format($s->total, 0, ',', '.') }}</td>
            <td>@include('partials.status', ['s' => $s->status])</td>
            <td>@include('partials.status', ['s' => $s->payment_status])</td>
            <td><a href="{{ route('sales.show', $s) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Belum ada penjualan.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $sales->links() }}
@endsection