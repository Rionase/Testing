<?php

namespace App\Http\Requests\Product;

use App\Enums\RoleEnum;
use App\Http\Requests\ApiRequest;
use App\Utils\UserUtil;
use Illuminate\Contracts\Validation\ValidationRule;

class InsertProductRequest extends ApiRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return UserUtil::hasAnyRole(RoleEnum::Admin->label());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:128'],
            'description' => ['nullable', 'string', 'max:15000'],
            'price' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'file_thumbnail' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
            'list_image' => ['nullable', 'array'],
            'list_image.*' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
        ];
    }
}
