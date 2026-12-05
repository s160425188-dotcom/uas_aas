<?php

namespace App\Policies;

use App\Models\{PurchaseOrder, User};

class PurchaseOrderPolicy
{
    private function staff(User $u): bool { return in_array($u->role, ['admin', 'pegawai'], true); }

    public function view(User $user, PurchaseOrder $po): bool
    {
        return $this->staff($user) || $po->customer_id === $user->id;   // cek kepemilikan dari DB
    }

    /** Approve / reject / complete: hanya staf. */
    public function approve(User $user, PurchaseOrder $po): bool
    {
        return $this->staff($user);
    }

    public function cancel(User $user, PurchaseOrder $po): bool
    {
        return $po->customer_id === $user->id && $po->status === 'diajukan';
    }
}