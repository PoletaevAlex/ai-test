<?php

namespace App\Http\Requests\Objects\Design;

use App\Enums\Folders\CategoryEnum;
use App\Enums\Objects\Design\FolderDesignEnum;
use App\Enums\Objects\Design\StatusCompletedEnum;
use App\Enums\Objects\Expertise\FolderEnum;
use App\Enums\ReferenceBooks\StatusFileEnum;
use App\Models\Folders\CategoryFolder;
use App\Models\ReferenceBooks\StatusFile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DesignDocumentRequest extends FormRequest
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
            'file' => [
                'bail',
                Rule::requiredIf($this->id === null),
                'nullable',
                'file',
                'mimes:doc,docx,txt,pdf,xls,xlsx,zip,rar,jpeg,jpg,png,mp3,wav,mp4,avi,bmp,gif,tif'
            ],
            'cipher' => [
                'required',
                'regex:/^\d{2}-\d{2}-\d{2}-\d{2}-\d{2}$/',
                Rule::unique('design_documents', 'cipher')
                    ->where('part', $this->part)
                    ->where('version', $this->version)
                    ->where('draft', (int) $this->route('design_document')?->draft ?? true)
                    ->where('object_id', $this->route('object_model')->id)
                    ->whereNull('deleted_at')
                    ->ignore($this->id)
            ],
            'part' => 'bail|required|integer|max:1000|min:1',
            'version' => 'bail|required|integer|max:1000|min:1',
            'status_design_id' => 'bail|nullable|integer|exists:status_designs,id,deleted_at,NULL',
            'date_remark' => 'bail|nullable|date',
            'file_remark' => 'bail|nullable|file|mimes:doc,docx,txt,pdf,xls,xlsx,zip,rar,jpeg,jpg,png,mp3,wav,mp4,avi,bmp,gif,tif',
            'remark' => 'bail|nullable|string|max:256',
            'status_completed' => ['nullable', Rule::enum(StatusCompletedEnum::class)],
            'agreed' => 'required|boolean',
            'category_folder_id' => 'bail|required|integer|exists:category_folders,id,deleted_at,NULL',
        ];
    }

    public function prepareForValidation()
    {
        $this->merge([
            'category_folder_id' => $this->category_folder_id
                ?? CategoryFolder::where('system', FolderDesignEnum::UNASSIGNED->value)
                    ->where('object_id', $this->route('object_model')->id)
                    ->where('type', CategoryEnum::DESIGN->value)
                    ->first()->id,
        ]);
    }

    public function attributes(): array
    {
        return __('validation/design_document.fields');
    }
}
