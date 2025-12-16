<?php

namespace App\Http\Requests\Objects\AuctionDocuments;

use Illuminate\Foundation\Http\FormRequest;

class DownloadFileRequest extends FormRequest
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
            'idFiles' => 'required|array|min:1',
            'idFiles.*' => 'required|exists:auction_documents,id,deleted_at,NULL'
        ];
    }
}
