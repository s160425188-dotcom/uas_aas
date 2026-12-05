<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h2, h4 { margin: 0 0 4px; }
        table { width: 100%; border-collapse: collapse; margin: 6px 0 14px; }
        th, td { border: 1px solid #999; padding: 4px 6px; }
        th { background: #eee; text-align: left; }
        .r { text-align: right; }
        .muted { color: #666; }
    </style>
</head>
<body>
    <h2>Laporan Penjualan</h2>
    <p class="muted">Periode: {{ \Carbon\Carbon::parse($from)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($to)->format('d/m/Y') }}<br>
       Dicetak: {{ $printedAt }} oleh {{ $printedBy }}</p>

    <h4>Penjualan Langsung</h4>
    <table>
        <thead><tr><th>Tanggal</th><th>No. Nota</th><th>Customer</th><th class="r">Total</th></tr></thead>
        <tbody>
        @forelse ($sales as $s)
            <tr><td>{{ $s->sale_date->format('d/m/Y') }}</td><td>{{ $s->invoice_no }}</td><td>{{ $s->customer->name ?? 'Umum' }}</td>
                <td class="r">Rp {{ number_format($s->total, 0, ',', '.') }}</td></tr>
        @empty
            <tr><td colspan="4">Tidak ada data.</td></tr>
        @endforelse
        <tr><th colspan="3" class="r">Subtotal</th><th class="r">Rp {{ number_format($totalSales, 0, ',', '.') }}</th></tr>
        </tbody>
    </table>

    <h4>Penjualan via PO</h4>
    <table>
        <thead><tr><th>Tanggal</th><th>No. PO</th><th>Customer</th><th class="r">Total</th></tr></thead>
        <tbody>
        @forelse ($orders as $o)
            <tr><td>{{ $o->order_date->format('d/m/Y') }}</td><td>{{ $o->po_no }}</td><td>{{ $o->customer->name }}</td>
                <td class="r">Rp {{ number_format($o->total, 0, ',', '.') }}</td></tr>
        @empty
            <tr><td colspan="4">Tidak ada data.</td></tr>
        @endforelse
        <tr><th colspan="3" class="r">Subtotal</th><th class="r">Rp {{ number_format($totalOrders, 0, ',', '.') }}</th></tr>
        </tbody>
    </table>

    <h3 class="r">Total Penjualan: Rp {{ number_format($grandTotal, 0, ',', '.') }}</h3>
</body>
</html>