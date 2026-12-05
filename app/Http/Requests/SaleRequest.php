<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaleRequest extends FormRequest
{
    public function authorize(): bool { return true; } // akses dibatasi di route (role:admin,pegawai)

    protected function prepareForValidation(): void
    {
        $this->merge(['note' => strip_tags((string) $this->note)]);
    }

    public function rules(): array
    {
        return [
            'sale_date'   => ['required', 'date', 'before_or_equal:today'],
            'customer_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where('role', 'customer')->where('is_active', 1)->whereNull('deleted_at')],
            'note'        => ['nullable', 'string', 'max:500'],
            'items'                => ['required', 'array', 'min:1', 'max:50'],
            // 'distinct': barang yang sama tidak boleh muncul dua kali dalam satu transaksi
            'items.*.product_id'   => ['required', 'integer', 'distinct', Rule::exists('products', 'id')->where('is_active', 1)->whereNull('deleted_at')],
            'items.*.qty'          => ['required', 'integer', 'min:1', 'max:100000'],
            // SENGAJA tidak ada 'price': harga jual diambil dari database
        ];
    }
}