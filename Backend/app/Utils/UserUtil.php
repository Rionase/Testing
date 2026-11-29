<?php

namespace App\Utils;

use App\Enums\RoleEnum;
use App\Enums\UserEnum;
use App\Models\User;

class UserUtil
{
    public static function getCurrentUser(): ?User
    {
        if (auth('admin')->check()) {
            return auth('admin')->user()->user;
        } else if (auth('customer')->check()) {
            return auth('customer')->user()->user;
        }
        return null;
    }

    static public function getCurrentIdUser(): int
    {
        return self::getCurrentUser()?->id ?? UserEnum::id_user_guest->id();
    }

    static public function getCurrentUserIdRole(): int
    {
        return self::getCurrentUser()?->id_role ?? RoleEnum::Guest->id();
    }

    static public function getCurrentUserRoleName(): string
    {
        return self::getCurrentUser()?->role?->name ?? RoleEnum::Guest->label();
    }

    /**
     * Check if the currently authenticated user (admin or customer or guest has any of the specified roles.
     *
     * @param string ...$roles List of role names to check against (case-insensitive, e.g., 'admin', 'customer', 'guest')
     * @return bool Returns true if the user's role matches any of the given roles.
     */
    static public function hasAnyRole(string ...$roles): bool
    {
        $role_name = self::getCurrentUserRoleName();
        $roles = array_map('strtolower', $roles);

        return in_array(strtolower($role_name), $roles);
    }
}
