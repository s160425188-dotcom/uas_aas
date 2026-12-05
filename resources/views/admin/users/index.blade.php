@extends('layouts.app')
@section('title', 'User')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Data User</h3>
    <a href="{{ route('users.create') }}" class="btn btn-primary">+ Tambah User</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / email"></div>
    <div class="col-auto"><button class="btn btn-secondary">Cari</button></div>
</form>

<table class="table table-striped bg-white align-middle">
    <thead><tr><th>Foto</th><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @foreach ($users as $u)
        <tr>
            <td>@if ($u->avatar)<img src="{{ asset('storage/'.$u->avatar) }}" alt="" width="40" class="rounded-circle">@endif</td>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td><span class="badge bg-info text-dark">{{ $u->role }}</span></td>
            <td>{!! $u->is_active ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' !!}</td>
            <td class="text-nowrap">
                {{-- Tombol hanya tampil jika Policy mengizinkan (UI mengikuti hak akses) --}}
                @can('update', $u)
                    <a href="{{ route('users.edit', $u) }}" class="btn btn-sm btn-warning">Edit</a>
                @endcan
                @can('delete', $u)
                    <form method="POST" action="{{ route('users.destroy', $u) }}" class="d-inline" data-confirm="Hapus user ini?">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                @endcan
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
{{ $users->links() }}
@endsection