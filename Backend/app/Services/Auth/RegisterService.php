<?php

namespace App\Services\Auth;

use App\Enums\RoleEnum;
use App\Exceptions\ValidationException;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Utils\ResponseUtil;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class RegisterService
{
    /**
     * @throws ValidationException
     */
    public function handle(RegisterRequest $request): JsonResponse
    {
        $email = $request->validated('email');
        $password = $request->validated('password');

        $email_exist = User::query()
            ->where('email', $email)
            ->orWhere('google_email', $email)
            ->exists();
        if ($email_exist) {
            throw new ValidationException('Email has been registered.');
        }

        User::query()->create([
            'id_role' => RoleEnum::Customer->id(),
            'email' => $email,
            'password' => Hash::make($password),
            'google_id' => null,
            'google_email' => null,
            'google_token' => null,
        ]);

        return ResponseUtil::success(data: null, message: 'Email successfully registered.');
    }
}
