<?php

declare(strict_types=1);

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class SettingStoreRequest extends FormRequest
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
            'name_company'      => 'bail|required|string|max:50',
            'image_background'  => 'bail|nullable|image|mimes:jpeg,jpg,png|max:25000',
            'logo'              => 'bail|nullable|image|mimes:jpeg,jpg,png|max:5000',
            'delete_logo'       => 'bail|boolean'
        ];
    }
}
