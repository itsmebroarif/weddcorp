<?php

namespace App\Modules\Documents\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreGeneratedDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('documents.manage');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'template_id' => ['required', 'integer', Rule::exists('document_templates', 'id')],
            'client_id' => ['required', 'integer', Rule::exists('clients', 'id')->withoutTrashed()],
            'title' => ['nullable', 'string', 'max:180'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'template_id.required' => 'Template dokumen wajib dipilih.',
            'template_id.exists' => 'Template dokumen tidak ditemukan.',
            'client_id.required' => 'Klien wajib dipilih.',
            'client_id.exists' => 'Klien tidak ditemukan.',
            'title.max' => 'Judul dokumen maksimal 180 karakter.',
        ];
    }
}
