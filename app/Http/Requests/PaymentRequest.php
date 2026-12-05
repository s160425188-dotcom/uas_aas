<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaymentRequest extends FormRequest
{
    public function authorize(): bool { return true; } // otorisasi lewat PaymentPolicy di controller

    protected function prepareForValidation(): void
    {
        $this->merge(['reference_no' => strip_tags((string) $this->reference_no)]);
    }

    public function rules(): array
    {
        $isStaff = in_array($this->user()->role, ['admin', 'pegawai'], true);

        return [
            'amount'       => ['required', 'numeric', 'min:0.01', 'max:9999999999'],
            // Customer tidak boleh memilih "tunai" (tidak ada petugas yang menerima uangnya)
            'method'       => ['required', Rule::in($isStaff ? ['tunai', 'transfer', 'qris', 'kartu'] : ['transfer', 'qris', 'kartu'])],
            'reference_no' => ['nullable', 'string', 'max:60'],
            'proof'        => ['nullable', 'file'],   // detail validasi gambar ada di SecureUpload
        ];
    }
}