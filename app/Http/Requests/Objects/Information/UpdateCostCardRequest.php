<?php

namespace App\Http\Requests\Objects\Information;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCostCardRequest extends FormRequest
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
            'cost_card' => 'bail|required|file|max:10000|mimes:doc,docx,txt,pdf,xls,xlsx,zip,rar,jpeg,jpg,png,mp3,wav,mp4,avi,bmp,gif,tif',
        ];
    }

    public function attributes(): array
    {
        return __('validation/objects.fields');
    }
}
