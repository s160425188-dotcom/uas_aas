<?php

namespace App\Services;

use App\Models\{Product, StockMovement};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

/**
 * [A04 – Insecure Design / race condition]
 * Semua perubahan stok lewat sini, DI DALAM DB::transaction().
 * lockForUpdate() mengunci baris produk sehingga dua transaksi bersamaan tidak bisa
 * sama-sama "melihat" stok 1 lalu menjualnya dua kali (stok negatif).
 */
class StockService
{
    /** Kunci baris produk (diurutkan berdasarkan id agar tidak deadlock). */
    public static function lockProducts(array $ids): Collection
    {
        return Product::whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
    }

    /** $change positif = stok masuk, negatif = stok keluar. Mencatat StockMovement. */
    public static function move(Product $product, int $change, string $type, Model $reference): void
    {
        $newStock = $product->stock + $change;

        if ($newStock < 0) {
            throw ValidationException::withMessages([
                'items' => "Stok \"{$product->name}\" tidak cukup (tersisa {$product->stock}).",
            ]);
        }

        $product->stock = $newStock;
        $product->save();

        StockMovement::create([
            'product_id'     => $product->id,
            'type'           => $type,
            'qty_change'     => $change,
            'stock_after'    => $newStock,
            'reference_type' => $reference->getMorphClass(),
            'reference_id'   => $reference->getKey(),
            'created_by'     => auth()->id(),
        ]);
    }
}