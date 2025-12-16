<?php

namespace App\Http\Requests\Objects\Design;

use Illuminate\Foundation\Http\FormRequest;

class AccessLetterRequest extends FormRequest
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
            'document_template_id' => 'bail|required|exists:document_templates,id,deleted_at,NULL',
            'fio' => 'bail|required|string|max:150',
            'passport_series' =>  ['bail','required', 'regex:/^\d{4} \d{6}$/'],
        ];
    }

    public function attributes(): array
    {
        return __('validation/access_letter.fields');
    }
}
