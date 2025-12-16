<?php

namespace App\Http\Requests\ReferenceBooks;

use Illuminate\Foundation\Http\FormRequest;

class LinkPortalRequest extends FormRequest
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
            'url' => 'bail|required|active_url'
        ];
    }

    public function attributes(): array
    {
        return __('validation/reference_books.linkPortals');
    }
}
