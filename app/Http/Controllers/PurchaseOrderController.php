<?php

namespace App\Http\Controllers;

use App\Helpers\DocumentNumber;
use App\Http\Requests\OrderRequest;
use App\Models\{AuditLog, Product, PurchaseOrder};
use App\Services\StockService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $orders = PurchaseOrder::with('customer')
            // [A01 – IDOR] Customer HANYA melihat PO miliknya; filter di query, bukan dari parameter
            ->when($user->isCustomer(), fn ($q) => $q->where('customer_id', $user->id))
            ->latest('id')->paginate(10);

        return view('po.index', compact('orders'));
    }

    public function create()   // route: role:customer
    {
        return view('po.create', [
            // Hanya kolom publik; harga beli tidak ikut terkirim ke customer
            'products' => Product::active()->where('stock', '>', 0)->orderBy('name')->get(['id', 'sku', 'name', 'selling_price', 'stock']),
        ]);
    }

    public function store(OrderRequest $request)   // route: role:customer
    {
        $data  = $request->validated();
        $items = collect($data['items']);
        $products = Product::active()->whereIn('id', $items->pluck('product_id'))->get()->keyBy('id');

        $po = DB::transaction(function () use ($data, $items, $products) {
            $po = PurchaseOrder::create([
                'po_no'          => DocumentNumber::make('PO'),
                'customer_id'    => auth()->id(),          // dari sesi, bukan dari request
                'order_date'     => now()->toDateString(),
                'total'          => 0,
                'status'         => 'diajukan',            // stok baru berkurang saat disetujui
                'payment_status' => 'belum_lunas',
                'note'           => $data['note'] ?? null,
            ]);

            $total = 0;
            foreach ($items as $row) {
                $product = $products->get((int) $row['product_id'])
                    ?? throw ValidationException::withMessages(['items' => 'Barang tidak tersedia.']);
                $qty      = (int) $row['qty'];
                $subtotal = round((float) $product->selling_price * $qty, 2);

                $po->items()->create([
                    'product_id' => $product->id, 'qty' => $qty,
                    'price' => $product->selling_price, 'subtotal' => $subtotal,
                ]);
                $total += $subtotal;
            }
            $po->update(['total' => $total]);
            return $po;
        });

        return redirect()->route('po.show', $po)->with('success', 'Pesanan diajukan. Menunggu persetujuan.');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $this->authorize('view', $purchaseOrder);
        $purchaseOrder->load('items.product', 'customer', 'approver', 'payments.payer');
        return view('po.show', ['po' => $purchaseOrder]);
    }

    /** Setujui PO: stok berkurang (reservasi). */
    public function approve(PurchaseOrder $purchaseOrder)
    {
        $this->authorize('approve', $purchaseOrder);

        DB::transaction(function () use ($purchaseOrder) {
            $po = PurchaseOrder::whereKey($purchaseOrder->id)->lockForUpdate()->with('items')->firstOrFail();
            if ($po->status !== 'diajukan') {
                throw ValidationException::withMessages(['po' => 'PO sudah diproses sebelumnya.']);
            }

            $products = StockService::lockProducts($po->items->pluck('product_id')->all());
            foreach ($po->items as $item) {
                $product = $products->get($item->product_id)
                    ?? throw ValidationException::withMessages(['po' => 'Salah satu barang sudah tidak tersedia.']);
                StockService::move($product, -$item->qty, 'po', $po);
            }

            $po->update(['status' => 'disetujui', 'approved_by' => auth()->id(), 'approved_at' => now()]);
        });

        AuditLog::record('po_approved', auth()->id(), ['po' => $purchaseOrder->id]);
        return back()->with('success', 'PO disetujui, stok berkurang.');
    }

    public function reject(PurchaseOrder $purchaseOrder)
    {
        $this->authorize('approve', $purchaseOrder);
        abort_unless($purchaseOrder->status === 'diajukan', 422);
        $purchaseOrder->update(['status' => 'ditolak', 'approved_by' => auth()->id(), 'approved_at' => now()]);
        AuditLog::record('po_rejected', auth()->id(), ['po' => $purchaseOrder->id]);
        return back()->with('success', 'PO ditolak.');
    }

    public function complete(PurchaseOrder $purchaseOrder)
    {
        $this->authorize('approve', $purchaseOrder);
        abort_unless($purchaseOrder->status === 'disetujui', 422);
        $purchaseOrder->update(['status' => 'selesai']);
        return back()->with('success', 'PO selesai.');
    }

    public function cancel(PurchaseOrder $purchaseOrder)   // oleh customer pemilik, selama belum diproses
    {
        $this->authorize('cancel', $purchaseOrder);
        $purchaseOrder->update(['status' => 'dibatalkan']);
        return back()->with('success', 'PO dibatalkan.');
    }
}