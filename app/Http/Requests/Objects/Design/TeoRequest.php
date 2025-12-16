<?php

namespace App\Http\Requests\Objects\Design;

use Illuminate\Foundation\Http\FormRequest;

class TeoRequest extends FormRequest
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
            'file' => 'bail|required|required_without:document_template_id|file|max:10000|mimes:doc,docx,txt,pdf,xls,xlsx,zip,rar,jpeg,jpg,png,mp3,wav,mp4,avi,bmp,gif,tif',
            'deadline' => 'bail|required|date',
        ];
    }

    public function attributes(): array
    {
        return __('validation/teo.fields');
    }
}
