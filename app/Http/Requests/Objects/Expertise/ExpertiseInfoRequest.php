<?php

namespace App\Http\Requests\Objects\Expertise;

use Illuminate\Foundation\Http\FormRequest;

class ExpertiseInfoRequest extends FormRequest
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
            'file' => 'nullable|file|mimes:doc,docx,txt,pdf,xls,xlsx,zip,rar,jpeg,jpg,png,mp3,wav,mp4,avi,bmp,gif,tif',
            'agreement' => 'nullable|string|max:150',
            'date' => 'nullable|date',
            'number' => 'nullable|string|max:150',
            'address' => 'nullable|string|max:150',
            'invoice' => 'nullable|string|max:150',
            'cost' => 'bail|nullable|decimal:0,2',
            'period' => 'nullable|array',
            'period.*' => 'nullable|date',
            'period_additional' => 'nullable|array',
            'period_additional.*' => 'nullable|date',
            'expert' => 'nullable|exists:data_banks,id,deleted_at,NULL'
        ];
    }
}
