<?php

namespace App\Http\Requests\DataBanks;

use Illuminate\Foundation\Http\FormRequest;

class FileRequest extends FormRequest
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
            'name' => 'bail|required|string|max:50',
            'file' => [
                'bail',
                'required',
                'file',
                'mimes:docx,txt,pdf',
                'max:10240'
            ]
        ];
    }

    public function attributes(): array
    {
        return __('validation/data_banks.fields');
    }
}
