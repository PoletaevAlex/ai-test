<?php

namespace App\Http\Requests\DataBanks;

use Illuminate\Foundation\Http\FormRequest;

class SubcontractorRequest extends FormRequest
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
            'organization' => 'bail|required|string|max:150',
            'designation_organization' => 'bail|required|string|max:150',
            'fio' => 'bail|required|string|max:150',
            'position' => 'bail|required|string|max:150',
            'address' => 'bail|nullable|string|max:150',
            'phone' => 'bail|required|string',
            'private_phone' => 'bail|nullable|string',
            'email' => 'bail|required|email|max:150',
        ];
    }

    public function attributes(): array
    {
        return __('validation/data_banks.fields');
    }
}
