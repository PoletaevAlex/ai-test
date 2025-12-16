<?php

namespace App\Http\Requests\Objects\Information;

use Illuminate\Foundation\Http\FormRequest;

class OfficialRequest extends FormRequest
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
            'data_banks' => 'required|array|min:1',
            'data_banks.*' => 'required|exists:data_banks,id,deleted_at,NULL'
        ];
    }

    public function attributes(): array
    {
        return __('validation/official.fields');
    }
}
