<?php
namespace App\Http\Controllers;

use App\Models\{Category, Product};
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        // Customer hanya melihat barang aktif; field harga beli (purchase_price) TIDAK dikirim ke view
        $products = Product::active()
            ->select('id', 'category_id', 'sku', 'name', 'description', 'selling_price', 'stock', 'image')
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', (int) $request->category))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = addcslashes($request->string('q')->toString(), '%_\\');
                $q->where('name', 'like', "%{$term}%");
            })
            ->paginate(12)->withQueryString();

        return view('customer.catalog', [
            'products'   => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(int $product)
    {
        $item = Product::active()->select('id', 'category_id', 'sku', 'name', 'description', 'selling_price', 'stock', 'image')
            ->findOrFail($product);
        return view('customer.product', ['product' => $item]);
    }
}