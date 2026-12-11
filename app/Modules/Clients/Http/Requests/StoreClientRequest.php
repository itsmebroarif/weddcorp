<?php

namespace App\Modules\Clients\Http\Requests;

use App\Core\Support\PhoneNormalizer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreClientRequest extends FormRequest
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
            'groom_name' => ['required', 'string', 'max:120'],
            'bride_name' => ['required', 'string', 'max:120'],
            'phone' => [
                'required',
                'string',
                'max:30',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! is_string($value) || ! PhoneNormalizer::isValid($value)) {
                        $fail('Nomor telepon tidak valid.');
                    }
                },
            ],
            'email' => ['nullable', 'email', 'max:160'],
            'wedding_date' => ['required', 'date'],
            'venue_name' => ['nullable', 'string', 'max:180'],
            'guest_count' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'package_id' => ['nullable', 'integer', Rule::exists('packages', 'id')->withoutTrashed()],
            'lead_source' => ['nullable', Rule::in(['landing_page', 'whatsapp', 'instagram', 'referral'])],
            'assigned_to' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'preferred_meeting_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'groom_name.required' => 'Nama pria wajib diisi.',
            'groom_name.max' => 'Nama pria maksimal 120 karakter.',
            'bride_name.required' => 'Nama wanita wajib diisi.',
            'bride_name.max' => 'Nama wanita maksimal 120 karakter.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'wedding_date.required' => 'Tanggal pernikahan wajib diisi.',
            'wedding_date.date' => 'Tanggal pernikahan tidak valid.',
            'guest_count.integer' => 'Jumlah tamu harus berupa angka.',
            'guest_count.max' => 'Jumlah tamu maksimal 10000.',
            'package_id.exists' => 'Paket tidak ditemukan.',
            'lead_source.in' => 'Sumber lead tidak valid.',
            'assigned_to.exists' => 'Penanggung jawab tidak ditemukan.',
            'notes.max' => 'Catatan maksimal 10000 karakter.',
        ];
    }
}
