<?php

namespace App\Http\Requests\Users;

use Illuminate\Foundation\Http\FormRequest;

class StoreFileDocumentRequest extends FormRequest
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
            'section_id' => 'bail|required|exists:document_users,id,deleted_at,NULL',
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
        return __('validation/document_users.fields');
    }
}
