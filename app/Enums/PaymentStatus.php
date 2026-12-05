<?php
namespace App\Enums;

enum PaymentStatus: string
{
    case Pending     = 'pending';
    case BelumLunas  = 'belum_lunas';
    case Lunas       = 'lunas';
}