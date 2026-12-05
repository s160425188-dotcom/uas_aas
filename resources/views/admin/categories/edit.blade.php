@extends('layouts.app')
@section('content')
<h3>Edit Kategori</h3>
<form method="POST" action="{{ route('categories.update', $category) }}">
    @include('admin.categories._form')
    <button class="btn btn-primary">Simpan Perubahan</button>
    <a href="{{ route('categories.index') }}" class="btn btn-link">Batal</a>
</form>
@endsection