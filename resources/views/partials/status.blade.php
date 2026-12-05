@php
    $map = ['selesai' => 'success', 'disetujui' => 'success', 'diterima' => 'success', 'lunas' => 'success',
            'diajukan' => 'warning', 'pending' => 'warning', 'draft' => 'secondary',
            'belum_lunas' => 'danger', 'ditolak' => 'danger', 'dibatalkan' => 'dark'];
@endphp
<span class="badge bg-{{ $map[$s] ?? 'secondary' }}">{{ str_replace('_', ' ', $s) }}</span>