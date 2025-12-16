<?php

namespace App\Http\Requests\DocumentTemplates;

use App\Enums\DocumentTemplates\ChapterEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DocumentTemplateRequest extends FormRequest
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
            'name' => 'bail|required|string|max:150',
            'file' => [
                'bail',
                Rule::requiredIf($this->id === null),
                'nullable',
                'file',
                'mimes:doc,docx,txt,pdf,xls,xlsx,zip,rar,jpeg,jpg,png,mp3,wav,mp4,avi,bmp,gif,tif'
            ],
            'document_type_id' => 'bail|required|exists:document_types,id,deleted_at,NULL',
            'chapter' => 'bail|required|array',
            'chapter.*' => ['bail', Rule::enum(ChapterEnum::class)],
            'comment' => 'bail|nullable|string|max:256'
        ];
    }

    public function attributes(): array
    {
        return __('validation/document_templates.fields');
    }
}
