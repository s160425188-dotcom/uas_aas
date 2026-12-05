<?php

namespace App\Models\Concerns;

use App\Models\Payment;

trait HasPayments
{
    public function payments()
    {
        return $this->morphMany(Payment::class, 'payable');
    }

    /** Pembayaran yang sudah terverifikasi (lunas). */
    public function paidAmount(): float
    {
        return (float) $this->payments()->where('status', 'lunas')->sum('amount');
    }

    /** Lunas + pending: dipakai agar total pembayaran tidak melebihi tagihan. */
    public function committedAmount(): float
    {
        return (float) $this->payments()->whereIn('status', ['lunas', 'pending'])->sum('amount');
    }

    public function refreshPaymentStatus(): void
    {
        if ($this->paidAmount() >= (float) $this->total) {
            $status = 'lunas';
        } elseif ($this->payments()->where('status', 'pending')->exists()) {
            $status = 'pending';
        } else {
            $status = 'belum_lunas';
        }
        $this->forceFill(['payment_status' => $status])->save();
    }
}