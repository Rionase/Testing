<?php

namespace App\Services\Auth;

use App\Enums\RoleEnum;
use App\Http\Requests\Auth\LogoutRequest;
use App\Utils\ResponseUtil;
use App\Utils\UserUtil;
use Illuminate\Http\JsonResponse;

class LogoutService
{
    public function handle(LogoutRequest $request): JsonResponse
    {
        if (UserUtil::getCurrentUserIdRole() == RoleEnum::Admin->id()) {
            auth('admin')->logout();
        } else if (UserUtil::getCurrentUserIdRole() == RoleEnum::Customer->id()) {
            auth('customer')->logout();
        }

        return ResponseUtil::success(data: null, message: 'Successfully logged out');
    }
}
