<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class DocumentNumber
{
    /** Contoh: INV-20261205-K3F9A. Kolom di DB berindeks unique sebagai pengaman tabrakan. */
    public static function make(string $prefix): string
    {
        return $prefix . '-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
    }
}