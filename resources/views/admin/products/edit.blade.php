@extends('layouts.app')

@section('content')
<h1>Edit Barang</h1>

<form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
    @include('admin.products._form')
    <button type="submit">Simpan Perubahan</button>
</form>
@endsection