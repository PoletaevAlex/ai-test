<?php

namespace App\Http\Requests\Contracts;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContractRequest extends FormRequest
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
            'date' => 'bail|required|date',
            'subject' => 'bail|required|string|max:150',
            'number' => 'bail|required|string|max:150',
            'customer_id' => 'bail|required|exists:data_banks,id,deleted_at,NULL',
            'data_bank_id' => 'bail|required|exists:data_banks,id,deleted_at,NULL',
            'start_job' => 'bail|required|date',
            'end_job' => 'bail|required|date',
            'amount' => 'bail|required|decimal:0,2',
            'file' => [
                'bail',
                Rule::requiredIf($this->id === null),
                'nullable',
                'file',
                'mimes:doc,docx,txt,pdf,xls,xlsx,zip,rar,jpeg,jpg,png,mp3,wav,mp4,avi,bmp,gif,tif'
            ],
        ];
    }

    public function attributes(): array
    {
        return __('validation/contractors.fields');
    }
}
