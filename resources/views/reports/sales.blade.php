@extends('layouts.app')
@section('title', 'Laporan Penjualan')

@section('content')
<h3>Laporan Penjualan</h3>
<form method="GET" class="row g-2 mb-3 align-items-end">
    <div class="col-md-3"><label class="form-label">Dari</label>
        <input type="date" name="from" class="form-control" value="{{ $from }}"></div>
    <div class="col-md-3"><label class="form-label">Sampai</label>
        <input type="date" name="to" class="form-control" value="{{ $to }}"></div>
    <div class="col-auto"><button class="btn btn-secondary">Tampilkan</button></div>
    <div class="col-auto"><a class="btn btn-danger" href="{{ route('reports.sales.pdf', ['from' => $from, 'to' => $to]) }}">Export PDF</a></div>
</form>

<h5>Penjualan Langsung</h5>
<table class="table table-sm bg-white">
    <thead><tr><th>Tanggal</th><th>No. Nota</th><th>Customer</th><th class="text-end">Total</th></tr></thead>
    <tbody>
    @forelse ($sales as $s)
        <tr><td>{{ $s->sale_date->format('d/m/Y') }}</td><td>{{ $s->invoice_no }}</td><td>{{ $s->customer->name ?? 'Umum' }}</td>
            <td class="text-end">Rp {{ number_format($s->total, 0, ',', '.') }}</td></tr>
    @empty
        <tr><td colspan="4" class="text-muted text-center">Tidak ada data.</td></tr>
    @endforelse
    </tbody>
    <tfoot><tr><th colspan="3" class="text-end">Subtotal</th><th class="text-end">Rp {{ number_format($totalSales, 0, ',', '.') }}</th></tr></tfoot>
</table>

<h5>Penjualan via PO (disetujui/selesai)</h5>
<table class="table table-sm bg-white">
    <thead><tr><th>Tanggal</th><th>No. PO</th><th>Customer</th><th class="text-end">Total</th></tr></thead>
    <tbody>
    @forelse ($orders as $o)
        <tr><td>{{ $o->order_date->format('d/m/Y') }}</td><td>{{ $o->po_no }}</td><td>{{ $o->customer->name }}</td>
            <td class="text-end">Rp {{ number_format($o->total, 0, ',', '.') }}</td></tr>
    @empty
        <tr><td colspan="4" class="text-muted text-center">Tidak ada data.</td></tr>
    @endforelse
    </tbody>
    <tfoot><tr><th colspan="3" class="text-end">Subtotal</th><th class="text-end">Rp {{ number_format($totalOrders, 0, ',', '.') }}</th></tr></tfoot>
</table>

<h4 class="text-end">Total Penjualan: Rp {{ number_format($grandTotal, 0, ',', '.') }}</h4>
@endsection