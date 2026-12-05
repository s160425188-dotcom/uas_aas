@extends('layouts.app')
@section('title', 'Pembelian')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Pembelian</h3>
    <a href="{{ route('purchases.create') }}" class="btn btn-primary">+ Pembelian Baru</a>
</div>
<table class="table table-striped bg-white">
    <thead><tr><th>No.</th><th>Tanggal</th><th>Supplier</th><th>Total</th><th>Status</th><th>Pembayaran</th><th></th></tr></thead>
    <tbody>
    @forelse ($purchases as $p)
        <tr>
            <td>{{ $p->purchase_no }}</td>
            <td>{{ $p->purchase_date->format('d/m/Y') }}</td>
            <td>{{ $p->supplier_name }}</td>
            <td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
            <td>@include('partials.status', ['s' => $p->status])</td>
            <td>@include('partials.status', ['s' => $p->payment_status])</td>
            <td><a href="{{ route('purchases.show', $p) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Belum ada pembelian.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $purchases->links() }}
@endsection