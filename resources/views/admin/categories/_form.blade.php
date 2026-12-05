@csrf
@isset($category) @method('PUT') @endisset

<div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $category->name ?? '') }}" required maxlength="100">
</div>
<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <input type="text" name="description" class="form-control" value="{{ old('description', $category->description ?? '') }}" maxlength="255">
</div>
