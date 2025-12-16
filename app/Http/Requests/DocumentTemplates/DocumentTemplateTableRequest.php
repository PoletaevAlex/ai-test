<?php

namespace App\Http\Requests\DocumentTemplates;

use App\Enums\DocumentTemplates\ChapterEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DocumentTemplateTableRequest extends FormRequest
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
            'search.value'  => 'bail|nullable|string|max:120',
            'chapter' => 'bail|nullable|array',
            'chapter.*' => ['bail', 'required', Rule::enum(ChapterEnum::class)],
            'document_type_id' => 'bail|nullable|array',
            'document_type_id.*' => 'bail|required|exists:document_types,id,deleted_at,NULL'
        ];
    }
}
