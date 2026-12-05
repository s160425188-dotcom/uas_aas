<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'product_id', 'type', 'qty_change', 'stock_after',
        'reference_type', 'reference_id', 'created_by',
    ];
}