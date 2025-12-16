<?php

namespace App\Http\Requests\Objects;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ObjectRequest extends FormRequest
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
            'date' => 'bail|nullable|date',
            'county' => 'bail|required|string|max:150',
            'district' => 'bail|required|string|max:150',
            'address' => 'bail|required|string|max:150',
            'subject' => 'bail|nullable|string|max:150',
            'number' => 'bail|nullable|string|max:150',
            'customer_id' => 'bail|required|exists:data_banks,id,deleted_at,NULL',
            'contract_id' => 'bail|nullable|exists:contracts,id,deleted_at,NULL',
            'start_job' => 'bail|required|date',
            'end_job' => 'bail|required|date',
            'amount' => 'bail|nullable|decimal:0,2',
            'file' => [
                'bail',
                'nullable',
                'file',
                'mimes:doc,docx,txt,pdf,xls,xlsx,zip,rar,jpeg,jpg,png,mp3,wav,mp4,avi,bmp,gif,tif'
            ],
        ];
    }

    public function attributes(): array
    {
        return __('validation/objects.fields');
    }
}
