<?php

namespace App\Services\Auth;

use App\Enums\RoleEnum;
use App\Exceptions\BaseException;
use App\Exceptions\ValidationException;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Customer;
use App\Models\User;
use App\Utils\ResponseUtil;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Throwable;

class RegisterService
{
    /**
     * @throws Throwable
     */
    public function handle(RegisterRequest $request): JsonResponse
    {
        $connection = DB::connection('mysql');
        $connection->beginTransaction();

        try {
            $email = $request->validated('email');
            $password = $request->validated('password');

            $email_exist = Customer::query()
                ->where('email', $email)
                ->orWhere('google_email', $email)
                ->exists();
            if ($email_exist) {
                throw new ValidationException('Email has been registered.');
            }

            $user = User::query()->create([
                'id_role' => RoleEnum::Customer->id(),
            ]);
            Customer::query()->create([
                'id_user' => $user->id,
                'email' => $email,
                'password' => Hash::make($password),
                'google_id' => null,
                'google_email' => null,
                'google_token' => null,
                'name' => null,
                'phone' => null,
            ]);

            $connection->commit();

            $token = auth('customer')->attempt(['email' => $email, 'password' => $password]);
            if (!$token) {
                throw new BaseException('Failed to login to registered account.', 500);
            }
            return ResponseUtil::success(data: ['token' => $token]);

        } catch (Throwable $throwable) {
            $connection->rollBack();
            throw new BaseException($throwable->getMessage(), $throwable->getCode());
        }
    }
}
