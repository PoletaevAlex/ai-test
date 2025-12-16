<?php

namespace App\Http\Requests\Objects\Design;

use Illuminate\Foundation\Http\FormRequest;

class TeoReminderRequest extends FormRequest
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
            'notification_days' => 'bail|required|integer|min:0|max:365'
        ];
    }

    public function attributes(): array
    {
        return __('validation/teo.fields');
    }
}
