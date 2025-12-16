<?php

namespace App\Http\Requests\Objects\Design;

use App\Enums\Objects\Design\StatusCompletedEnum;
use App\Models\Objects\Design\DesignStatusTzk;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PhotoReportRequest extends FormRequest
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
            'photos' => 'bail|required|array|min:1',
            'photos.*' => ['bail', 'required', 'mimes:jpg,jpeg,png,webp,avif,heic,heif,bmp,gif,tif,tiff']
        ];
    }

    public function attributes(): array
    {
        return __('validation/status_tzk_photo.fields');
    }
}
