<?php

declare(strict_types=1);

namespace App\Http\Requests\Users;

use App\Enums\ActiveEnum;
use App\Rules\PasswordRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserStoreRequest extends FormRequest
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
            'image' => [
                'bail',
                'nullable',
                'file',
                'image',
                'mimetypes:image/jpeg,image/png',
                'dimensions:min_width=300,min_height=300',
                'max:10000'
            ],
            'login' => [
                'bail',
                'required',
                'string',
                'max:150',
                Rule::unique('users', 'login')
                ->whereNull('deleted_at')
                ->ignore($this->id)
            ],
            'password' => ['bail', Rule::requiredIf($this->id === null), new PasswordRule()],
            'name' => 'bail|required|min:3|max:50',
            'date_of_birth' => 'bail|required|date|before:today',
            'phone' => [
                'bail',
                'required',
                'string',
                Rule::unique('users', 'phone')
                    ->whereNull('deleted_at')
                    ->ignore($this->id)
            ],
            'role' => 'bail|required|exists:roles,id',
            'email' => ['bail',
                'required',
                'email', 'max:50',
                Rule::unique('users', 'email')
                    ->whereNull('deleted_at')
                    ->ignore($this->id)
            ],
            'position' => 'bail|required|string|max:150',
            'passport_series' =>  ['bail','required', 'regex:/^\d{4} \d{6}$/'],
            'passport_issued' => 'bail|required|string|max:150',
            'passport_date' => 'bail|required|date|before:today',
            'passport_code' => ['bail','required', 'regex:/^\d{3}-\d{3}$/'],
            'address' => 'bail|required|string|max:150',
            'comment' => 'bail|nullable|string|max:256',
            'active' => ['bail', Rule::enum(ActiveEnum::class)],
            'delete_avatar' => 'bail|boolean',
            'organization' => 'bail|nullable|string|max:150'
        ];
    }

    /** @return array<string,string> */
    public function attributes(): array
    {
        return __('validation/users.fields');
    }

    public function messages()
    {
        return __('validation/users.messages');
    }
}
