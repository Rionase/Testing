<?php

namespace App\Http\Requests;

use App\Exceptions\UnauthorizedException;
use App\Exceptions\ValidationException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Throwable;

class ApiRequest extends FormRequest
{
    /**
     * @throws Throwable
     */
    protected function failedValidation(Validator $validator): void
    {
        $first_error_message = $validator->errors()->first();
        throw new ValidationException($first_error_message);
    }

    protected function failedAuthorization(): void
    {
        throw new UnauthorizedException('Unauthorized.');
    }
}
