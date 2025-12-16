<?php

namespace App\Http\Requests\Objects;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserDataRequest extends FormRequest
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
            'user_id' => 'bail|nullable|exists:users,id,deleted_at,NULL',
            'data_bank_id' => 'bail|nullable|exists:data_banks,id,deleted_at,NULL'
        ];
    }
}
