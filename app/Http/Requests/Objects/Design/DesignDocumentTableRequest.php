<?php

namespace App\Http\Requests\Objects\Design;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\Objects\Design\StatusCompletedEnum;
use Illuminate\Validation\Rule;

class DesignDocumentTableRequest extends FormRequest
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
            'search.value'  => 'bail|nullable|string|max:150',
            'status_design_id' => 'bail|nullable|integer|exists:status_designs,id,deleted_at,NULL',
            'period' => 'nullable|array',
            'period.*' => 'nullable|date',
            'status_completed' => ['nullable',  Rule::enum(StatusCompletedEnum::class)],
            'category_folder_id' => 'bail|required|integer|exists:category_folders,id,deleted_at,NULL',
        ];
    }
}
