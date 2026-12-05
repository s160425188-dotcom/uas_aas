@extends('layouts.app')
@section('content')
<h3>Tambah Kategori</h3>
<form method="POST" action="{{ route('categories.store') }}">
    @include('admin.categories._form')
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('categories.index') }}" class="btn btn-link">Batal</a>
</form>
@endsection