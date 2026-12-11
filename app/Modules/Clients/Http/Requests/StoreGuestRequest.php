<?php

namespace App\Modules\Clients\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreGuestRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:20'],
            'table_number' => ['nullable', 'string', 'max:20'],
            'group_name' => ['nullable', 'string', 'max:80'],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama tamu wajib diisi.',
            'name.max' => 'Nama tamu maksimal 120 karakter.',
            'category.max' => 'Kategori maksimal 50 karakter.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'table_number.max' => 'Nomor meja maksimal 20 karakter.',
            'group_name.max' => 'Nama rombongan maksimal 80 karakter.',
            'notes.max' => 'Catatan maksimal 255 karakter.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama tamu',
            'category' => 'kategori',
            'table_number' => 'nomor meja',
        ];
    }
}
