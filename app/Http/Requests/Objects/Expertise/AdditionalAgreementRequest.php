<?php

namespace App\Http\Requests\Objects\Expertise;

use Illuminate\Foundation\Http\FormRequest;

class AdditionalAgreementRequest extends FormRequest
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
            'file' => 'bail|nullable|file|max:10000|mimes:doc,docx,txt,pdf,xls,xlsx,zip,rar,jpeg,jpg,png,mp3,wav,mp4,avi,bmp,gif,tif',
            'name' => 'bail|required|string|max:150',
            'type' => 'bail|required|string|max:150',
            'final_date' => 'bail|required|date'
        ];
    }

    public function attributes(): array
    {
        return __('validation/additional_agreement.fields');
    }
}
