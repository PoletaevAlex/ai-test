<?php

namespace App\Http\Requests\Objects;

use Illuminate\Foundation\Http\FormRequest;

class DesignDocumentationRequest extends FormRequest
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
            'name' => 'bail|required|string|max:1000',
            'date' => 'bail|nullable|date',
            'user_id' => 'sometimes|nullable|exists:users,id,deleted_at,NULL',
            'completion_date' => 'sometimes|nullable|date'
        ];
    }
}
