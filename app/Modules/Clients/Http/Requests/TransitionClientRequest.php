<?php

namespace App\Modules\Clients\Http\Requests;

use App\Core\Enums\ClientStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class TransitionClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('clients.manage');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(ClientStatus::class)],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Status tujuan wajib dipilih.',
            'status.enum' => 'Status tujuan tidak valid.',
            'notes.max' => 'Catatan maksimal 255 karakter.',
        ];
    }
}
