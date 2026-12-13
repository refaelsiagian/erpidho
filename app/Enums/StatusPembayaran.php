<?php

namespace App\Enums;

enum StatusPembayaran: string
{
    case Lunas = 'Lunas';
    case BelumLunas = 'Belum Lunas';
    case Dibatalkan = 'Dibatalkan';

    /**
     * @return list<self>
     */
    public static function creationCases(): array
    {
        return [self::Lunas, self::BelumLunas];
    }
}
