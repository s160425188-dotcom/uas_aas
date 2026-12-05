<?php

namespace App\Http\Controllers;

use App\Models\{PurchaseOrder, Sale};

class HistoryController extends Controller
{
    public function index()
    {
        $id = auth()->id();   // selalu milik user login

        return view('history', [
            'orders' => PurchaseOrder::where('customer_id', $id)->latest('id')->limit(50)->get(),
            'sales'  => Sale::where('customer_id', $id)->latest('id')->limit(50)->get(),
        ]);
    }
}