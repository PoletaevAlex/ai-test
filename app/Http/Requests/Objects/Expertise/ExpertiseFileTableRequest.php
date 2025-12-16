<?php

namespace App\Http\Requests\Objects\Expertise;

use Illuminate\Foundation\Http\FormRequest;

class ExpertiseFileTableRequest extends FormRequest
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
            'category_folder_id' => 'required|integer|exists:category_folders,id'
        ];
    }
}
