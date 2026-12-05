<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends FormRequest
{
    public function authorize(): bool { return true; } // otorisasi dilakukan di controller via Policy

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name'    => strip_tags((string) $this->name),
            'email'   => strtolower(trim((string) $this->email)),
            'phone'   => preg_replace('/[^0-9+]/', '', (string) $this->phone),
            'address' => strip_tags((string) $this->address),
        ]);
    }

    public function rules(): array
    {
        $user = $this->route('user'); // null saat create

        return [
            'name'      => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email:rfc', 'max:150', Rule::unique('users', 'email')->ignore($user?->id)],
            'password'  => [$user ? 'nullable' : 'required', 'confirmed', Password::defaults()],
            'role'      => ['nullable', Rule::in(['admin', 'pegawai', 'customer'])],   // whitelist nilai role
            'phone'     => ['nullable', 'string', 'max:20'],
            'address'   => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
            'avatar'    => ['nullable', 'file'],  // detail validasi file ada di SecureUpload
        ];
    }
}