<?php

namespace App\Services\Auth;

use App\Enums\RoleEnum;
use App\Http\Requests\Auth\MeRequest;
use App\Models\Admin;
use App\Models\Customer;
use App\Utils\ResponseUtil;
use App\Utils\UserUtil;
use Illuminate\Http\JsonResponse;

class MeService
{
    public function handle(MeRequest $request): JsonResponse
    {
        $user = UserUtil::getCurrentUser();

        $result = [
            'id_user' => $user->id,
            'role_name' => $user->role->name,
            'name' => null,
        ];

        if (UserUtil::getCurrentUserIdRole() == RoleEnum::Admin->id()) {
            $admin = Admin::query()->where('id_user', $user->id)->firstOrFail();
            $result['name'] = $admin->username;

        } else if (UserUtil::getCurrentUserIdRole() == RoleEnum::Customer->id()) {
            $customer = Customer::query()->where('id_user', $user->id)->firstOrFail();
            $result['name'] = $customer->name;
        }

        return ResponseUtil::success($result);
    }
}
