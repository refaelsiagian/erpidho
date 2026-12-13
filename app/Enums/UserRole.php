<?php

namespace App\Enums;

enum UserRole: string
{
    case Superadmin = 'Superadmin';
    case Admin = 'Admin';
}
