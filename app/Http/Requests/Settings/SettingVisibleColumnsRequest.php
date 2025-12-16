<?php

declare(strict_types=1);

namespace App\Http\Requests\Settings;

use App\Enums\Settings\SettingTableNameEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingVisibleColumnsRequest extends FormRequest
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
            'table' => ['required', 'string', Rule::enum(SettingTableNameEnum::class)]
        ];
    }
}
