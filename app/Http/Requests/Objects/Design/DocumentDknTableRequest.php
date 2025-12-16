<?php

namespace App\Http\Requests\Objects\Design;

use App\Enums\Objects\Design\DefaultStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use App\Enums\Objects\Design\StatusCompletedEnum;
use Illuminate\Validation\Rule;

class DocumentDknTableRequest extends FormRequest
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
            'search.value' => 'bail|nullable|string|max:150',
            'status' => ['nullable', Rule::enum(DefaultStatusEnum::class)],
            'period' => 'nullable|array',
            'period.*' => 'nullable|date',
            'status_completed' => ['nullable', Rule::enum(StatusCompletedEnum::class)],
        ];
    }
}
