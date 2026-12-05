@extends('layouts.app')
@section('content')
<h3>Edit User</h3>
<form method="POST" action="{{ route('users.update', $user) }}" enctype="multipart/form-data">
    @include('admin.users._form')
    <button class="btn btn-primary mt-3">Simpan Perubahan</button>
    <a href="{{ route('users.index') }}" class="btn btn-link mt-3">Batal</a>
</form>
@endsection