<?php
namespace App\Enums;

enum Role: string
{
    case Admin    = 'admin';
    case Pegawai  = 'pegawai';
    case Customer = 'customer';

    /** Level hak akses, dipakai untuk mencegah eskalasi (pegawai tidak boleh menyentuh admin). */
    public function level(): int
    {
        return match ($this) {
            self::Admin => 3, self::Pegawai => 2, self::Customer => 1,
        };
    }
}