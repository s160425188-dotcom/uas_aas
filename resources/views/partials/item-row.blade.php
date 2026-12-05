<div class="row g-2 mb-2 item-row">
    <div class="col-md-6">
        <select name="items[{{ $index }}][product_id]" class="form-select" required>
            <option value="">Pilih barang...</option>
            @foreach ($products as $p)
                <option value="{{ $p->id }}" @selected(($row['product_id'] ?? null) == $p->id)>
                    {{ $p->sku }} - {{ $p->name }} (stok {{ $p->stock }})
                    @unless ($showPrice) - Rp {{ number_format($p->selling_price, 0, ',', '.') }} @endunless
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <input type="number" name="items[{{ $index }}][qty]" min="1" class="form-control" placeholder="Qty"
               value="{{ $row['qty'] ?? '' }}" required>
    </div>
    @if ($showPrice)
        <div class="col-md-3">
            <input type="number" name="items[{{ $index }}][price]" min="0" step="0.01" class="form-control"
                   placeholder="Harga beli / unit" value="{{ $row['price'] ?? '' }}" required>
        </div>
    @endif
    <div class="col-auto"><button type="button" class="btn btn-outline-danger remove-item">&times;</button></div>
</div>