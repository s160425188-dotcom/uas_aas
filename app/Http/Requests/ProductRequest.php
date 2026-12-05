<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name'        => strip_tags((string) $this->name),
            'sku'         => strtoupper(preg_replace('/[^A-Za-z0-9\-_]/', '', (string) $this->sku)),
            'description' => strip_tags((string) $this->description),
        ]);
    }

    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'category_id'    => ['required', 'integer', Rule::exists('categories', 'id')],
            'sku'            => ['required', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($product?->id)],
            'name'           => ['required', 'string', 'max:150'],
            'description'    => ['nullable', 'string', 'max:2000'],
            'purchase_price' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'selling_price'  => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'stock'          => ['required', 'integer', 'min:0', 'max:1000000'],
            'min_stock'      => ['required', 'integer', 'min:0', 'max:1000000'],
            'is_active'      => ['nullable', 'boolean'],
            'image'          => ['nullable', 'file'],  // validasi MIME/ukuran/ekstensi di SecureUpload
        ];
    }
}