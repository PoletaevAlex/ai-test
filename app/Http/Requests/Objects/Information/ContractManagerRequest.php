<?php

namespace App\Http\Requests\Objects\Information;

use Illuminate\Foundation\Http\FormRequest;

class ContractManagerRequest extends FormRequest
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
            'data_banks' => 'array',
            'data_banks.*' => 'exists:data_banks,id,deleted_at,NULL',
            'users' => 'array',
            'users.*' => 'exists:users,id,deleted_at,NULL'
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $dataBanks = $this->input('data_banks', []);
            $users = $this->input('users', []);

            if (empty($dataBanks) && empty($users)) {
                $validator->errors()->add('data_banks', __('validation/contract_manager.error_empty'));
                $validator->errors()->add('users', __('validation/contract_manager.error_empty'));
            }
        });
    }
}
