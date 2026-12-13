<?php

namespace App\Enums;

enum StatusPenerimaan: string
{
    case Dipesan = 'Dipesan';
    case Diterima = 'Diterima';
    case Dibatalkan = 'Dibatalkan';
}
