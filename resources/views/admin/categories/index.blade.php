@extends('layouts.app')
@section('title', 'Kategori')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Kategori</h3>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
</div>
<table class="table table-striped bg-white">
    <thead><tr><th>Nama</th><th>Deskripsi</th><th>Jumlah Barang</th><th></th></tr></thead>
    <tbody>
    @forelse ($categories as $c)
        <tr>
            <td>{{ $c->name }}</td>
            <td>{{ $c->description }}</td>
            <td>{{ $c->products_count }}</td>
            <td class="text-nowrap">
                <a href="{{ route('categories.edit', $c) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('categories.destroy', $c) }}" class="d-inline" data-confirm="Hapus kategori ini?">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $categories->links() }}
@endsection