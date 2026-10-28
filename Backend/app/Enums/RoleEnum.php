<?php

namespace App\Enums;

enum RoleEnum: int
{
    case Guest = 1;
    case Midtrans = 2;
    case Admin = 3;
    case Customer = 4;

    public function id(): int
    {
        return $this->value;
    }

    public function label(): string
    {
        return match ($this) {
            self::Guest => 'Guest',
            self::Midtrans => 'Midtrans',
            self::Admin => 'Admin',
            self::Customer => 'Customer',
        };
    }
}
