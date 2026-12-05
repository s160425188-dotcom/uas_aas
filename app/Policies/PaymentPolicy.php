<?php

namespace App\Policies;

use App\Models\{Payment, Purchase, PurchaseOrder, Sale, User};
use Illuminate\Database\Eloquent\Model;

class PaymentPolicy
{
    private function staff(User $u): bool { return in_array($u->role, ['admin', 'pegawai'], true); }

    /** Boleh membayar tagihan ini? Dipanggil: authorize('create', [Payment::class, $payable]) */
    public function create(User $user, Model $payable): bool
    {
        // Status transaksi harus memungkinkan pembayaran
        $payable_ok = match (true) {
            $payable instanceof Sale          => $payable->status === 'selesai',
            $payable instanceof PurchaseOrder => in_array($payable->status, ['disetujui', 'selesai'], true),
            $payable instanceof Purchase      => $payable->status !== 'dibatalkan',
            default                           => false,
        };
        if (! $payable_ok) return false;

        if ($this->staff($user)) return true;

        // [A01 – IDOR] Customer hanya boleh membayar tagihan MILIKNYA, dan bukan pembelian ke supplier
        return ($payable instanceof Sale || $payable instanceof PurchaseOrder)
            && $payable->customer_id === $user->id;
    }

    /** Bukti bayar bersifat sensitif: hanya staf atau pembayar sendiri. */
    public function view(User $user, Payment $payment): bool
    {
        return $this->staff($user) || $payment->paid_by === $user->id;
    }

    public function verify(User $user, Payment $payment): bool
    {
        return $this->staff($user);
    }
}