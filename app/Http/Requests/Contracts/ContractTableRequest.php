<?php

namespace App\Http\Requests\Contracts;

use Illuminate\Foundation\Http\FormRequest;

class ContractTableRequest extends FormRequest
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
            'search.value'  => 'bail|nullable|string|max:150',
            'period'       => 'bail|array|nullable|max:2',
            'customer' => 'bail|nullable|array',
            'customer.*' => 'bail|required|exists:data_banks,id,deleted_at,NULL',
            'data_bank' => 'bail|nullable|array',
            'data_bank.*' => 'bail|required|exists:data_banks,id,deleted_at,NULL',
        ];
    }
}
