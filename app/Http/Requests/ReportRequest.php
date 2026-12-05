<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class ReportRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to'   => [
                'nullable', 'date_format:Y-m-d', 'after_or_equal:from',
                // Batasi rentang maksimal 366 hari agar query/PDF tidak membebani server (A04)
                function ($attr, $value, $fail) {
                    if ($this->from && $value && Carbon::parse($value)->diffInDays(Carbon::parse($this->from)) > 366) {
                        $fail('Rentang tanggal maksimal 1 tahun.');
                    }
                },
            ],
        ];
    }
}