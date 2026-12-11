<?php

namespace App\Modules\Clients\Http\Requests;

use App\Core\Enums\MeetingType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreMeetingRequest extends FormRequest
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
            'type' => ['nullable', Rule::enum(MeetingType::class)],
            'meeting_date' => ['required', 'date'],
            'duration_minutes' => ['nullable', 'integer', 'min:5', 'max:1440'],
            'location' => ['nullable', 'string', 'max:180'],
            'agenda' => ['nullable', 'string', 'max:255'],
            'result' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'type.enum' => 'Jenis pertemuan tidak valid.',
            'meeting_date.required' => 'Tanggal pertemuan wajib diisi.',
            'meeting_date.date' => 'Tanggal pertemuan tidak valid.',
            'duration_minutes.integer' => 'Durasi harus berupa angka.',
            'duration_minutes.min' => 'Durasi minimal 5 menit.',
            'location.max' => 'Lokasi maksimal 180 karakter.',
            'agenda.max' => 'Agenda maksimal 255 karakter.',
            'result.max' => 'Hasil maksimal 255 karakter.',
        ];
    }
}
