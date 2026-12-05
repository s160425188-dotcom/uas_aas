<?php

namespace App\Http\Controllers;

use App\Helpers\DocumentNumber;
use App\Http\Requests\SaleRequest;
use App\Models\{AuditLog, Product, Sale, User};
use App\Services\StockService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SalesController extends Controller
{
    public function index()
    {
        $sales = Sale::with('customer')->latest('sale_date')->latest('id')->paginate(10);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        return view('sales.create', [
            'products'  => Product::active()->where('stock', '>', 0)->orderBy('name')->get(['id', 'sku', 'name', 'selling_price', 'stock']),
            'customers' => User::where('role', 'customer')->where('is_active', true)->orderBy('name')->get(['id', 'name', 'email']),
        ]);
    }

    public function store(SaleRequest $request)
    {
        $data = $request->validated();

        // Semua langkah (buat nota, item, kurangi stok) atomik: gagal di tengah = batal semua
        $sale = DB::transaction(function () use ($data) {
            $items    = collect($data['items']);
            $products = StockService::lockProducts($items->pluck('product_id')->all());

            $sale = Sale::create([
                'invoice_no'     => DocumentNumber::make('INV'),
                'customer_id'    => $data['customer_id'] ?? null,
                'created_by'     => auth()->id(),
                'sale_date'      => $data['sale_date'],
                'total'          => 0,
                'status'         => 'selesai',
                'payment_status' => 'belum_lunas',
                'note'           => $data['note'] ?? null,
            ]);

            $total = 0;
            foreach ($items as $row) {
                $product = $products->get((int) $row['product_id'])
                    ?? throw ValidationException::withMessages(['items' => 'Barang tidak tersedia.']);

                $qty      = (int) $row['qty'];
                $price    = (float) $product->selling_price;      // [A04] harga dari DB, bukan dari client
                $subtotal = round($price * $qty, 2);

                $sale->items()->create([
                    'product_id' => $product->id, 'qty' => $qty,
                    'price' => $price, 'subtotal' => $subtotal,    // snapshot harga saat transaksi
                ]);

                StockService::move($product, -$qty, 'penjualan', $sale);  // gagal jika stok kurang
                $total += $subtotal;
            }

            $sale->update(['total' => $total]);
            return $sale;
        });

        AuditLog::record('sale_created', auth()->id(), ['sale' => $sale->id, 'total' => $sale->total]);
        return redirect()->route('sales.show', $sale)->with('success', 'Penjualan tersimpan.');
    }

    public function show(Sale $sale)
    {
        $this->authorize('view', $sale);   // [A01] customer lain mengganti ID di URL -> 403
        $sale->load('items.product', 'customer', 'creator', 'payments.payer');
        return view('sales.show', compact('sale'));
    }

    public function cancel(Sale $sale)
    {
        $this->authorize('cancel', $sale);

        DB::transaction(function () use ($sale) {
            $sale = Sale::whereKey($sale->id)->lockForUpdate()->with('items')->firstOrFail();
            if ($sale->status !== 'selesai') {
                throw ValidationException::withMessages(['sale' => 'Transaksi sudah dibatalkan.']);
            }

            $products = StockService::lockProducts($sale->items->pluck('product_id')->all());
            foreach ($sale->items as $item) {
                StockService::move($products[$item->product_id], +$item->qty, 'pembatalan', $sale);  // stok kembali
            }
            $sale->update(['status' => 'dibatalkan']);
        });

        AuditLog::record('sale_cancelled', auth()->id(), ['sale' => $sale->id]);
        return back()->with('success', 'Penjualan dibatalkan, stok dikembalikan.');
    }
}