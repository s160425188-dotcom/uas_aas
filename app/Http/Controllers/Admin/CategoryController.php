<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    // Akses dibatasi di route: role:admin,pegawai

    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function create() { return view('admin.categories.create'); }

    public function store(CategoryRequest $request)
    {
        Category::create($request->validated());   // hanya field di $fillable & hasil validasi
        return redirect()->route('categories.index')->with('success', 'Kategori ditambahkan.');
    }

    public function edit(Category $category) { return view('admin.categories.edit', compact('category')); }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->update($request->validated());
        return redirect()->route('categories.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        // [A04 – Insecure Design] Jaga integritas data: kategori yang masih dipakai tidak boleh dihapus
        if ($category->products()->exists()) {
            return back()->withErrors(['category' => 'Kategori masih memiliki barang.']);
        }
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Kategori dihapus.');
    }
}