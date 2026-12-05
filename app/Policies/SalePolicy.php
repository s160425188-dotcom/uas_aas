<?php

namespace App\Policies;

use App\Models\{Sale, User};

class SalePolicy
{
    private function staff(User $u): bool { return in_array($u->role, ['admin', 'pegawai'], true); }

    /** Customer hanya boleh melihat nota yang atas namanya. */
    public function view(User $user, Sale $sale): bool
    {
        return $this->staff($user) || ($sale->customer_id !== null && $sale->customer_id === $user->id);
    }

    public function cancel(User $user, Sale $sale): bool
    {
        return $this->staff($user) && $sale->status === 'selesai';
    }
}