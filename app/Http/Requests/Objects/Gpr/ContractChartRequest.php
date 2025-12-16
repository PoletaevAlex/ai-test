<?php

namespace App\Http\Requests\Objects\Gpr;

use Illuminate\Foundation\Http\FormRequest;

class ContractChartRequest extends FormRequest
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
            'name' => 'required|string|max:150',
            'order' => 'required|numeric',
            'parent_id' => 'nullable|numeric'
        ];
    }
}
