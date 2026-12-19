<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'document_name' => ['required', 'string', 'max:255'],

            'document_type' => [
                'nullable',
                'string',
                'max:100',
            ],

            'document_file' => [
                'required',
                'file',
                'mimes:pdf,doc,docx,jpg,jpeg,png',
                'max:10240',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'document_name.required' => 'Document name is required.',
            'document_file.required' => 'Please select a document.',
            'document_file.mimes' => 'Allowed formats: PDF, DOC, DOCX, JPG and PNG.',
            'document_file.max' => 'The document size cannot exceed 10 MB.',
        ];
    }
}
