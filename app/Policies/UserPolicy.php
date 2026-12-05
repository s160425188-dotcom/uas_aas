<?php
namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /** Admin: semua. Pegawai: hanya boleh melihat daftar customer. */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'pegawai'], true);
    }

    public function update(User $actor, User $target): bool
    {
        if ($actor->role === 'admin') return true;

        // Pegawai hanya boleh mengubah customer, tidak boleh menyentuh admin / pegawai lain
        return $actor->role === 'pegawai' && $target->role === 'customer';
    }

    /** Hanya admin yang boleh mengganti role (anti privilege escalation). */
    public function changeRole(User $actor, User $target): bool
    {
        return $actor->role === 'admin' && $actor->id !== $target->id; // admin tidak bisa mengubah rolenya sendiri
    }

    public function delete(User $actor, User $target): bool
    {
        if ($actor->id === $target->id) return false;       // tidak boleh hapus diri sendiri
        if ($target->role === 'admin') return false;        // admin tidak bisa dihapus lewat aplikasi
        return $actor->role === 'admin';
    }
}