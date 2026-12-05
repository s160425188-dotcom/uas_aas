@extends('layouts.app')
@section('title', 'Pesanan (PO)')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>{{ auth()->user()->isCustomer() ? 'Pesanan Saya' : 'Pesanan (PO)' }}</h3>
    @if (auth()->user()->isCustomer())
        <a href="{{ route('po.create') }}" class="btn btn-primary">+ Buat Pesanan</a>
    @endif
</div>
<table class="table table-striped bg-white">
    <thead><tr><th>No. PO</th><th>Tanggal</th>@unless(auth()->user()->isCustomer())<th>Customer</th>@endunless<th>Total</th><th>Status</th><th>Pembayaran</th><th></th></tr></thead>
    <tbody>
    @forelse ($orders as $o)
        <tr>
            <td>{{ $o->po_no }}</td>
            <td>{{ $o->order_date->format('d/m/Y') }}</td>
            @unless(auth()->user()->isCustomer())<td>{{ $o->customer->name }}</td>@endunless
            <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
            <td>@include('partials.status', ['s' => $o->status])</td>
            <td>@include('partials.status', ['s' => $o->payment_status])</td>
            <td><a href="{{ route('po.show', $o) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Belum ada pesanan.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $orders->links() }}
@endsection