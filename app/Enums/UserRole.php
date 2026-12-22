<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Manager = 'manager';
    case Owner = 'owner';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin properti',
            self::Manager => 'Manajer operasional',
            self::Owner => 'Pemilik properti',
        };
    }
}
