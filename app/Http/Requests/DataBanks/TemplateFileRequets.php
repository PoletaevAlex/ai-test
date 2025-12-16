<?php

namespace App\Http\Requests\DataBanks;

use Illuminate\Foundation\Http\FormRequest;

class TemplateFileRequets extends FormRequest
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
            'document_template_id' => 'bail|nullable|exists:document_templates,id,deleted_at,NULL',
            'name' => 'bail|required|string|max:256',
            'file' => 'bail|nullable|required_without:document_template_id|file|max:10000|mimes:docx,txt,pdf',
        ];
    }

    public function attributes(): array
    {
        return __('validation/data_banks.fields');
    }
}
