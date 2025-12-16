<?php

namespace App\Http\Requests\Objects\Information;

use Illuminate\Foundation\Http\FormRequest;

class DocumentOpenRequest extends FormRequest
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
            'file' => 'bail|nullable|required_without:document_template_id|file|max:10000|mimes:doc,docx,txt,pdf,xls,xlsx,zip,rar,jpeg,jpg,png,mp3,wav,mp4,avi,bmp,gif,tif',
            'comment' => 'bail|nullable|string|max:256'
        ];
    }

    public function attributes(): array
    {
        return __('validation/document_open.fields');
    }
}
