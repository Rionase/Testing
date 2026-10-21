<?php

namespace App\Enums;

enum RoleEnum: int
{
    case Admin = 1;

    case Customer = 2;

    public function id(): int
    {
        return $this->value;
    }
}
