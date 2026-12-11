<?php

namespace App\Modules\Documents\Http\Requests;

use App\Core\Enums\DocumentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreDocumentTemplateRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:120', Rule::unique('document_templates', 'name')],
            'type' => ['required', Rule::enum(DocumentType::class)],
            'prefix' => ['nullable', 'string', 'max:30'],
            'body' => ['required', 'string'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama template wajib diisi.',
            'name.unique' => 'Nama template sudah digunakan.',
            'type.required' => 'Jenis dokumen wajib dipilih.',
            'type.enum' => 'Jenis dokumen tidak valid.',
            'prefix.max' => 'Prefix maksimal 30 karakter.',
            'body.required' => 'Isi (body) template wajib diisi.',
            'description.max' => 'Deskripsi maksimal 255 karakter.',
        ];
    }
}
