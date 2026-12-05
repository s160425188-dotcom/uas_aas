@extends('layouts.app')
@section('content')
<h3>Tambah User</h3>
<form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data">
    @include('admin.users._form')
    <button class="btn btn-primary mt-3">Simpan</button>
    <a href="{{ route('users.index') }}" class="btn btn-link mt-3">Batal</a>
</form>
@endsection