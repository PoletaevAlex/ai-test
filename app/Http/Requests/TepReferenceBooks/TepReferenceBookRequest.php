<?php

namespace App\Http\Requests\TepReferenceBooks;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TepReferenceBookRequest extends FormRequest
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
            'address' => 'bail|required|string|max:150',
            'parameters' => 'bail|required|array',
            'parameters.*' => 'bail|required|array',
            'parameters.*.id' => 'bail|required|numeric',
            'parameters.*.name' => 'bail|required|string|max:150',
            'parameters.*.unit' => 'bail|nullable|string|max:150',
            'parameters.*.value' => 'bail|required|string|max:150',
        ];
    }
}
