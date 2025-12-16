<?php

namespace App\Http\Requests\Objects\Design;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\Objects\Design\TeoStatusEnum;
use Illuminate\Validation\Rules\Enum;

class TeoStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['bail', 'required', new Enum(TeoStatusEnum::class)]
        ];
    }

    public function attributes(): array
    {
        return __('validation/teo.fields');
    }
}
