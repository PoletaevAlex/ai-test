<?php

namespace App\Http\Requests\Objects\Expertise;

use Illuminate\Foundation\Http\FormRequest;

class ExpertAppointmentRequest extends FormRequest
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
            'appointment_date' => 'bail|required|date',
            'expert_id' => 'bail|required|integer|exists:experts,id,deleted_at,NULL'
        ];
    }

    public function attributes(): array
    {
        return __('validation/expert_appointment.fields');
    }
}
