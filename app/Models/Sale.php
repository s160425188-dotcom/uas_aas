<?php

namespace App\Models;

use App\Models\Concerns\HasPayments;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasPayments;

    protected $fillable = ['invoice_no', 'customer_id', 'created_by', 'sale_date', 'total', 'status', 'payment_status', 'note'];
    protected $casts = ['sale_date' => 'date'];

    public function items()    { return $this->hasMany(SaleItem::class); }
    public function customer() { return $this->belongsTo(User::class, 'customer_id')->withTrashed(); }
    public function creator()  { return $this->belongsTo(User::class, 'created_by')->withTrashed(); }
}