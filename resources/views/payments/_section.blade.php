@php
    $isStaff   = ! auth()->user()->isCustomer();
    $remaining = max(0, round((float) $payable->total - $payable->committedAmount(), 2));
@endphp

<h5 class="mt-4">Pembayaran</h5>
<p>Status: @include('partials.status', ['s' => $payable->payment_status])
   &middot; Total: Rp {{ number_format($payable->total, 0, ',', '.') }}
   &middot; Sisa tagihan: <strong>Rp {{ number_format($remaining, 0, ',', '.') }}</strong></p>

<table class="table table-sm bg-white">
    <thead><tr><th>Tanggal</th><th>Metode</th><th>Jumlah</th><th>Ref.</th><th>Status</th><th>Bukti</th><th></th></tr></thead>
    <tbody>
    @forelse ($payable->payments as $pay)
        <tr>
            <td>{{ $pay->created_at->format('d/m/Y H:i') }}</td>
            <td>{{ $pay->method }}</td>
            <td>Rp {{ number_format($pay->amount, 0, ',', '.') }}</td>
            <td>{{ $pay->reference_no }}</td>
            <td>@include('partials.status', ['s' => $pay->status])</td>
            <td>@if ($pay->proof_file)<a href="{{ route('payments.proof', $pay) }}" target="_blank" rel="noopener">Lihat</a>@endif</td>
            <td class="text-nowrap">
                @can('verify', $pay)
                    @if ($pay->status === 'pending')
                        <form method="POST" action="{{ route('payments.verify', $pay) }}" class="d-inline">@csrf <button class="btn btn-sm btn-success">Verifikasi</button></form>
                        <form method="POST" action="{{ route('payments.reject', $pay) }}" class="d-inline">@csrf <button class="btn btn-sm btn-danger">Tolak</button></form>
                    @endif
                @endcan
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-muted text-center">Belum ada pembayaran.</td></tr>
    @endforelse
    </tbody>
</table>

@if ($remaining > 0)
    @can('create', [\App\Models\Payment::class, $payable])
        <form method="POST" action="{{ route('payments.store', [$type, $payable->id]) }}" enctype="multipart/form-data" class="row g-2">
            @csrf
            <div class="col-md-3">
                <input type="number" name="amount" step="0.01" min="0.01" max="{{ $remaining }}" class="form-control"
                       placeholder="Jumlah" value="{{ old('amount', $remaining) }}" required>
            </div>
            <div class="col-md-2">
                <select name="method" class="form-select" required>
                    @foreach ($isStaff ? ['tunai', 'transfer', 'qris', 'kartu'] : ['transfer', 'qris', 'kartu'] as $m)
                        <option value="{{ $m }}">{{ ucfirst($m) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3"><input type="text" name="reference_no" class="form-control" placeholder="No. referensi (opsional)" maxlength="60"></div>
            <div class="col-md-4">
                <input type="file" name="proof" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" @unless($isStaff) required @endunless>
            </div>
            <div class="col-12"><button class="btn btn-primary">Catat Pembayaran</button></div>
        </form>
    @endcan
@endif