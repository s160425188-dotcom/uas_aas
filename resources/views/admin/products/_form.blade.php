@csrf
@isset($product) @method('PUT') @endisset

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required maxlength="150">
    </div>
    <div class="col-md-3">
        <label class="form-label">SKU</label>
        <input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku ?? '') }}" required maxlength="50">
    </div>
    <div class="col-md-3">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select" required>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id ?? null) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Harga Beli</label>
        <input type="number" name="purchase_price" class="form-control" min="0" step="0.01" value="{{ old('purchase_price', $product->purchase_price ?? 0) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Harga Jual</label>
        <input type="number" name="selling_price" class="form-control" min="0" step="0.01" value="{{ old('selling_price', $product->selling_price ?? 0) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stock" class="form-control" min="0" value="{{ old('stock', $product->stock ?? 0) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Stok Minimum</label>
        <input type="number" name="min_stock" class="form-control" min="0" value="{{ old('min_stock', $product->min_stock ?? 5) }}" required>
    </div>
    <div class="col-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="3" maxlength="2000">{{ old('description', $product->description ?? '') }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Gambar (jpg, jpeg, png, webp; maks 2 MB)</label>
        <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
        @if (!empty($product?->image))
            <img src="{{ asset('storage/'.$product->image) }}" alt="" width="100" class="mt-2 rounded">
        @endif
    </div>
    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active"
                   @checked(old('is_active', $product->is_active ?? true))>
            <label for="is_active" class="form-check-label">Aktif</label>
        </div>
    </div>
</div>