<?php

namespace App\Enums;;

Enum UserEnum: int
{
    case id_user_guest = 1;
    case id_user_midtrans = 2;

    public function id(): int
    {
        return $this->value;
    }
}
