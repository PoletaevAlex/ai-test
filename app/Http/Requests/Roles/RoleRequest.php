<?php

namespace App\Http\Requests\Roles;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoleRequest extends FormRequest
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
            'display_name' => ['bail','required','string','max:50', Rule::unique('roles', 'display_name')
                ->ignore($this->id)],
            'permissions' => 'bail|nullable|array',
            'permissions.*' => 'exists:permissions,name'
        ];
    }

    public function attributes(): array
    {
        return __('validation/roles.fields');
    }
}
