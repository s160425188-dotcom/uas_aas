<?php
namespace App\Policies;

use App\Models\{Product, User};

class ProductPolicy
{
    public function manage(User $user): bool
    {
        return in_array($user->role, ['admin', 'pegawai'], true);
    }
}