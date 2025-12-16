<?php

namespace App\Http\Requests\Objects\Information\Gpr;

use Illuminate\Foundation\Http\FormRequest;

class GanttDateRequest extends FormRequest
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
            'cost' => 'nullable|decimal:0,2',
            'start_time' => 'nullable|date|before:end_time',
            'end_time' => 'nullable|date|after:start_time',
            'real_start' => 'nullable|date|before:real_end',
            'real_end' => 'nullable|date|after:real_start',
        ];
    }
}
