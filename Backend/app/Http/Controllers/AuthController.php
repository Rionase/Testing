<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\Auth\LoginService;
use App\Services\Auth\RegisterService;
use Illuminate\Http\JsonResponse;

class AuthController
{
    public function register(RegisterService $service, RegisterRequest $request): JsonResponse
    {
        return $service->handle($request);
    }

    public function login(LoginService $service, LoginRequest $request): JsonResponse
    {
        return $service->handle($request);
    }
}
