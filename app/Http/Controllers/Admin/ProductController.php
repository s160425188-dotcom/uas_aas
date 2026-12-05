<?php
namespace App\Http\Controllers\Admin;

use App\Helpers\SecureUpload;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\{Category, Product, StockMovement};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', (int) $request->category))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = addcslashes($request->string('q')->toString(), '%_\\');
                $q->where(fn ($w) => $w->where('name', 'like', "%{$term}%")->orWhere('sku', 'like', "%{$term}%"));
            })
            ->latest()->paginate(10)->withQueryString();

        return view('admin.products.index', [
            'products'   => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.products.create', ['categories' => Category::orderBy('name')->get()]);
    }

    public function store(ProductRequest $request)
    {
        $data = $request->safe()->except('image');
        $data['is_active'] = $request->boolean('is_active', true);

        DB::transaction(function () use ($request, $data) {
            if ($request->hasFile('image')) {
                $data['image'] = SecureUpload::storeImage($request->file('image'), 'products');
            }
            $product = Product::create($data);

            // Stok awal tercatat sebagai pergerakan stok (audit trail)
            if ($product->stock > 0) {
                StockMovement::create([
                    'product_id' => $product->id, 'type' => 'penyesuaian',
                    'qty_change' => $product->stock, 'stock_after' => $product->stock,
                    'created_by' => auth()->id(),
                ]);
            }
        });

        return redirect()->route('products.index')->with('success', 'Barang ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', [
            'product'    => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product)
    {
        $data = $request->safe()->except('image');
        $data['is_active'] = $request->boolean('is_active');

        DB::transaction(function () use ($request, $product, $data) {
            // Penyesuaian stok manual wajib meninggalkan jejak
            $diff = (int) $data['stock'] - $product->stock;
            if ($diff !== 0) {
                StockMovement::create([
                    'product_id' => $product->id, 'type' => 'penyesuaian',
                    'qty_change' => $diff, 'stock_after' => (int) $data['stock'],
                    'created_by' => auth()->id(),
                ]);
            }

            if ($request->hasFile('image')) {
                $old = $product->image;
                $data['image'] = SecureUpload::storeImage($request->file('image'), 'products');
                SecureUpload::delete($old);
            }
            $product->update($data);
        });

        return redirect()->route('products.index')->with('success', 'Barang diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();   // soft delete: item transaksi lama tetap merujuk produk ini
        return redirect()->route('products.index')->with('success', 'Barang dihapus.');
    }
}
