<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class ProfileRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name'    => strip_tags((string) $this->name),
            'phone'   => preg_replace('/[^0-9+]/', '', (string) $this->phone),
            'address' => strip_tags((string) $this->address),
        ]);
    }

    public function rules(): array
    {
        return [
            'name'             => ['required', 'string', 'max:100'],
            'phone'            => ['nullable', 'string', 'max:20'],
            'address'          => ['nullable', 'string', 'max:500'],
            'avatar'           => ['nullable', 'file'],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password'         => ['nullable', 'confirmed', Password::defaults()],
        ];
    }
}