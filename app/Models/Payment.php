<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['paid_by', 'verified_by', 'amount', 'method', 'status', 'proof_file', 'reference_no', 'paid_at'];
    protected $casts = ['paid_at' => 'datetime'];

    public function payable()  { return $this->morphTo(); }
    public function payer()    { return $this->belongsTo(User::class, 'paid_by')->withTrashed(); }
    public function verifier() { return $this->belongsTo(User::class, 'verified_by')->withTrashed(); }
}