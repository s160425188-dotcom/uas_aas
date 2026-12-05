<?php

namespace App\Models;

use App\Models\Concerns\HasPayments;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasPayments;

    protected $fillable = ['purchase_no', 'supplier_name', 'created_by', 'purchase_date', 'total', 'status', 'payment_status', 'note'];
    protected $casts = ['purchase_date' => 'date'];

    public function items()   { return $this->hasMany(PurchaseItem::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by')->withTrashed(); }
}