<?php

namespace App\Http\Requests\Objects\Expertise;

use Illuminate\Foundation\Http\FormRequest;

class ExpertiseDateCloseRequest extends FormRequest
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
            'expertise_file_ids' => 'bail|required|array|min:1',
            'expertise_file_ids.*' => 'bail|required|integer|exists:expertise_files,id,deleted_at,NULL',
            'date_close' => 'bail|required|date',
            'notification_days' => 'bail|required|integer|min:0|max:365'
        ];
    }

    public function attributes(): array
    {
        return __('validation/expertise_date_close.fields');
    }
}
