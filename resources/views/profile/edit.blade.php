@extends('layouts.app')
@section('title', 'Profil')

@section('content')
<h3>Profil Saya</h3>
<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required></div>
        <div class="col-md-6"><label class="form-label">Email</label>
            <input type="email" class="form-control" value="{{ $user->email }}" disabled></div>
        <div class="col-md-6"><label class="form-label">Telepon</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}"></div>
        <div class="col-md-6"><label class="form-label">Foto Profil</label>
            <input type="file" name="avatar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
            @if ($user->avatar)<img src="{{ asset('storage/'.$user->avatar) }}" alt="" width="80" class="mt-2 rounded-circle">@endif</div>
        <div class="col-12"><label class="form-label">Alamat</label>
            <textarea name="address" class="form-control" rows="2">{{ old('address', $user->address) }}</textarea></div>
        <div class="col-md-4"><label class="form-label">Password Saat Ini</label>
            <input type="password" name="current_password" class="form-control" autocomplete="current-password"></div>
        <div class="col-md-4"><label class="form-label">Password Baru</label>
            <input type="password" name="password" class="form-control" autocomplete="new-password"></div>
        <div class="col-md-4"><label class="form-label">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password"></div>
    </div>
    <button class="btn btn-primary mt-3">Simpan</button>
</form>
@endsection