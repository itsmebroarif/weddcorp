<?php

namespace App\Modules\Clients\Http\Requests;

use App\Core\Enums\RundownStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreRundownRequest extends FormRequest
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
            'vendor_id' => ['nullable', 'integer', Rule::exists('vendors', 'id')->withoutTrashed()],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:10000'],
            'start_time' => ['required', 'date'],
            'end_time' => ['nullable', 'date', 'after:start_time'],
            'location' => ['nullable', 'string', 'max:180'],
            'responsible_person' => ['nullable', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', Rule::enum(RundownStatus::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'vendor_id.exists' => 'Vendor tidak ditemukan.',
            'title.required' => 'Judul rundown wajib diisi.',
            'title.max' => 'Judul rundown maksimal 150 karakter.',
            'start_time.required' => 'Waktu mulai wajib diisi.',
            'start_time.date' => 'Waktu mulai tidak valid.',
            'end_time.after' => 'Waktu selesai harus setelah waktu mulai.',
            'status.enum' => 'Status rundown tidak valid.',
            'location.max' => 'Lokasi maksimal 180 karakter.',
            'responsible_person.max' => 'Penanggung jawab maksimal 120 karakter.',
        ];
    }
}
