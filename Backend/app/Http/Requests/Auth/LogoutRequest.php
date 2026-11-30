<?php

namespace App\Http\Requests\Auth;

use App\Enums\RoleEnum;
use App\Utils\UserUtil;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LogoutRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return UserUtil::hasAnyRole(RoleEnum::Admin->label(), RoleEnum::Customer->label());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [];
    }
}
