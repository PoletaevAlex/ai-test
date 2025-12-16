<?php

namespace App\Http\Requests\Objects\Expertise;

use Illuminate\Foundation\Http\FormRequest;

class ExpertRequest extends FormRequest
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
            'number' => 'bail|required|integer',
            'design_documentation' => 'bail|required|string|max:150',
            'expert' => 'nullable|array',
            'expert.*' => 'bail|nullable|integer|exists:data_banks,id,deleted_at,NULL'
        ];
    }

    public function attributes(): array
    {
        return __('validation/expert.fields');
    }
}
