<?php

namespace App\Utils;

use App\Enums\RoleEnum;
use App\Enums\UserEnum;
use Illuminate\Contracts\Auth\Authenticatable;

class UserUtil
{
    public static function getCurrentUser(): ?Authenticatable
    {
        if (auth('admin')->check()) {
            return auth('admin')->user();
        } else if (auth('customer')->check()) {
            return auth('customer')->user();
        }
        return null;
    }

    static public function getCurrentIdUser(): int
    {
        $user = self::getCurrentUser();
        if ($user) return $user->id;
        return UserEnum::id_user_guest->id();
    }

    static public function getCurrentUserRoleName(): string
    {
        $user = self::getCurrentUser();
        if ($user) return $user->role->name;
        return RoleEnum::Guest->label();
    }

    /**
     * Check if the currently authenticated user (admin or customer or guest has any of the specified roles.
     *
     * @param array ...$roles List of role names to check against (case-insensitive, e.g., 'admin', 'customer', 'guest')
     * @return bool Returns true if the user's role matches any of the given roles.
     */
    static public function hasAnyRole(...$roles): bool
    {
        $role_name = self::getCurrentUserRoleName();
        $roles = array_map('strtolower', $roles);
        return in_array(strtolower($role_name), $roles);
    }
}
