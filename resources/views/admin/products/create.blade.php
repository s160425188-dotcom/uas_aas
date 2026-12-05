@extends('layouts.app')

@section('content')
<h1>Tambah Barang</h1>

<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
    @include('admin.products._form')
    <button type="submit">Simpan</button>
</form>
@endsection