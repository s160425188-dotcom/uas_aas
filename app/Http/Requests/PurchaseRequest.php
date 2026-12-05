<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PurchaseRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'supplier_name' => strip_tags((string) $this->supplier_name),
            'note'          => strip_tags((string) $this->note),
        ]);
    }

    public function rules(): array
    {
        return [
            'supplier_name'      => ['required', 'string', 'max:150'],
            'purchase_date'      => ['required', 'date', 'before_or_equal:today'],
            'note'               => ['nullable', 'string', 'max:500'],
            'items'              => ['required', 'array', 'min:1', 'max:50'],
            'items.*.product_id' => ['required', 'integer', 'distinct', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'items.*.qty'        => ['required', 'integer', 'min:1', 'max:100000'],
            'items.*.price'      => ['required', 'numeric', 'min:0', 'max:9999999999'], // harga beli diinput staf
        ];
    }
}