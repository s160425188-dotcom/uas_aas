<?php

namespace App\Models;

use App\Models\Concerns\HasPayments;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasPayments;

    protected $fillable = ['po_no', 'customer_id', 'approved_by', 'order_date', 'total', 'status', 'payment_status', 'note', 'approved_at'];
    protected $casts = ['order_date' => 'date', 'approved_at' => 'datetime'];

    public function items()    { return $this->hasMany(PurchaseOrderItem::class); }
    public function customer() { return $this->belongsTo(User::class, 'customer_id')->withTrashed(); }
    public function approver() { return $this->belongsTo(User::class, 'approved_by')->withTrashed(); }
}