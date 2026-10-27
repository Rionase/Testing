<?php

namespace App\Services\Auth;

use App\Exceptions\UnauthorizedException;
use App\Http\Requests\Auth\LoginRequest;
use App\Utils\ResponseUtil;
use Illuminate\Http\JsonResponse;

class LoginService
{
    /**
     * @throws UnauthorizedException
     */
    public function handle(LoginRequest $request): JsonResponse
    {
        $email = $request->validated('email');
        $password = $request->validated('password');

        $token = auth('customer')->attempt(['email' => $email, 'password' => $password]);
        if (!$token) {
            throw new UnauthorizedException(message: 'Email or password is incorrect.');
        }

        return ResponseUtil::success(data: ['token' => $token]);
    }
}
