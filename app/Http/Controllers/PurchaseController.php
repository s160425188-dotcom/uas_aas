<?php

namespace App\Http\Controllers;

use App\Helpers\DocumentNumber;
use App\Http\Requests\PurchaseRequest;
use App\Models\{AuditLog, Product, Purchase};
use App\Services\StockService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseController extends Controller
{
    // Seluruh route dibatasi role:admin,pegawai

    public function index()
    {
        $purchases = Purchase::with('creator')->latest('purchase_date')->latest('id')->paginate(10);
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        return view('purchases.create', [
            'products' => Product::orderBy('name')->get(['id', 'sku', 'name', 'selling_price', 'stock']),
        ]);
    }

    public function store(PurchaseRequest $request)
    {
        $data = $request->validated();

        $purchase = DB::transaction(function () use ($data) {
            $purchase = Purchase::create([
                'purchase_no'    => DocumentNumber::make('PB'),
                'supplier_name'  => $data['supplier_name'],
                'created_by'     => auth()->id(),
                'purchase_date'  => $data['purchase_date'],
                'total'          => 0,
                'status'         => 'draft',            // stok BELUM bertambah sebelum barang diterima
                'payment_status' => 'belum_lunas',
                'note'           => $data['note'] ?? null,
            ]);

            $total = 0;
            foreach ($data['items'] as $row) {
                $subtotal = round((float) $row['price'] * (int) $row['qty'], 2);
                $purchase->items()->create([
                    'product_id' => (int) $row['product_id'], 'qty' => (int) $row['qty'],
                    'price' => (float) $row['price'], 'subtotal' => $subtotal,
                ]);
                $total += $subtotal;
            }
            $purchase->update(['total' => $total]);
            return $purchase;
        });

        return redirect()->route('purchases.show', $purchase)->with('success', 'Pembelian dicatat (draft).');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load('items.product', 'creator', 'payments.payer');
        return view('purchases.show', compact('purchase'));
    }

    /** Barang diterima: stok bertambah. */
    public function receive(Purchase $purchase)
    {
        DB::transaction(function () use ($purchase) {
            $purchase = Purchase::whereKey($purchase->id)->lockForUpdate()->with('items')->firstOrFail();
            if ($purchase->status !== 'draft') {
                throw ValidationException::withMessages(['purchase' => 'Pembelian ini sudah diproses.']);
            }

            $products = StockService::lockProducts($purchase->items->pluck('product_id')->all());
            foreach ($purchase->items as $item) {
                StockService::move($products[$item->product_id], +$item->qty, 'pembelian', $purchase);
            }
            $purchase->update(['status' => 'diterima']);
        });

        AuditLog::record('purchase_received', auth()->id(), ['purchase' => $purchase->id]);
        return back()->with('success', 'Barang diterima, stok bertambah.');
    }

    public function cancel(Purchase $purchase)
    {
        abort_unless($purchase->status === 'draft', 422, 'Hanya draft yang bisa dibatalkan.');
        $purchase->update(['status' => 'dibatalkan']);
        return back()->with('success', 'Pembelian dibatalkan.');
    }
}