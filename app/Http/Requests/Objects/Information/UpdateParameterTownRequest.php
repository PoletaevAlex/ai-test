<?php

namespace App\Http\Requests\Objects\Information;

use Illuminate\Foundation\Http\FormRequest;

class UpdateParameterTownRequest extends FormRequest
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
            'length' => 'bail|nullable|decimal:0,2',
            'width' => 'bail|nullable|decimal:0,2',
            'count_object' => 'bail|nullable|integer',
            'location' => 'bail|nullable|string|max:150'
        ];
    }
}
