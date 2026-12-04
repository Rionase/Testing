<?php

namespace App\Services\Auth;

use App\Enums\RoleEnum;
use App\Exceptions\BaseException;
use App\Exceptions\UnauthorizedException;
use App\Exceptions\ValidationException;
use App\Http\Requests\Auth\GoogleRequest;
use App\Models\Customer;
use App\Models\User;
use App\Utils\ResponseUtil;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Throwable;

class GoogleService
{
    /**
     * @throws Throwable
     */
    public function handle(GoogleRequest $request): JsonResponse
    {
        $connection = DB::connection('mysql');
        $connection->beginTransaction();

        try {
            $access_token = $request->validated('access_token');

            $response = Http::withToken($access_token)
                ->withOptions([
                    'verify' => !app()->isLocal(),
                ])->timeout(10)
                ->get('https://www.googleapis.com/oauth2/v3/userinfo');

            if ($response->failed()) {
                throw new UnauthorizedException(message: 'Invalid or expired Google access token.');
            }

            $google_user_data = $response->json();
            $google_id = $google_user_data['sub'];
            $google_email = $google_user_data['email'];
            $google_name = $google_user_data['name'];

            if (!$google_id || !$google_email) {
                throw new UnauthorizedException(message: 'Failed to retrieve Google account data.');
            }

            $exist_email = Customer::query()->where('email', $google_email)->exists();
            if ($exist_email) {
                throw new ValidationException('Account has been registered with Email and Password.');
            }

            $customer = Customer::query()
                ->where('google_id', $google_id)
                ->where('google_email', $google_email)
                ->first();
            if (!$customer) {
                $user = User::query()->create([
                    'id_role' => RoleEnum::Customer->id()
                ]);
                $customer = Customer::query()->create([
                    'id_user' => $user->id,
                    'email' => null,
                    'password' => null,
                    'google_id' => $google_id,
                    'google_email' => $google_email,
                    'name' => $google_name,
                    'phone' => null,
                ]);
            }

            $connection->commit();

            $token = auth('customer')->login($customer);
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
