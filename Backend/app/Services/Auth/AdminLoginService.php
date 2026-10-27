<?php

namespace App\Services\Auth;

use App\Exceptions\UnauthorizedException;
use App\Http\Requests\Auth\AdminLoginRequest;
use App\Utils\ResponseUtil;
use Illuminate\Http\JsonResponse;

class AdminLoginService
{
    /**
     * @throws UnauthorizedException
     */
    public function handle(AdminLoginRequest $request): JsonResponse
    {
        $username = $request->validated('username');
        $password = $request->validated('password');

        $token = auth('admin')->attempt(['username' => $username, 'password' => $password]);
        if (!$token) {
            throw new UnauthorizedException(message: 'Username or password is incorrect.');
        }

        return ResponseUtil::success(data: ['token' => $token]);
    }
}
