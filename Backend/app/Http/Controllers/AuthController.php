<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\AdminLoginRequest;
use App\Http\Requests\Auth\GoogleRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\LogoutRequest;
use App\Http\Requests\Auth\MeRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\Auth\AdminLoginService;
use App\Services\Auth\GoogleService;
use App\Services\Auth\LoginService;
use App\Services\Auth\LogoutService;
use App\Services\Auth\MeService;
use App\Services\Auth\RegisterService;
use Illuminate\Http\JsonResponse;

class AuthController
{
    public function me(MeService $service, MeRequest $request): JsonResponse
    {
        return $service->handle($request);
    }

    public function register(RegisterService $service, RegisterRequest $request): JsonResponse
    {
        return $service->handle($request);
    }

    public function login(LoginService $service, LoginRequest $request): JsonResponse
    {
        return $service->handle($request);
    }

    public function google(GoogleService $service, GoogleRequest $request): JsonResponse
    {
        return $service->handle($request);
    }

    public function adminLogin(AdminLoginService $service, AdminLoginRequest $request): JsonResponse
    {
        return $service->handle($request);
    }

    public function logout(LogoutService $service, LogoutRequest $request): JsonResponse
    {
        return $service->handle($request);
    }
}
