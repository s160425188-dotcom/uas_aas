<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        $this->merge(['note' => strip_tags((string) $this->note)]);
    }

    public function rules(): array
    {
        return [
            'note'               => ['nullable', 'string', 'max:500'],
            'items'              => ['required', 'array', 'min:1', 'max:50'],
            'items.*.product_id' => ['required', 'integer', 'distinct', Rule::exists('products', 'id')->where('is_active', 1)->whereNull('deleted_at')],
            'items.*.qty'        => ['required', 'integer', 'min:1', 'max:1000'],
            // Tidak ada customer_id & price dari client: customer = user login, harga dari DB
        ];
    }
}