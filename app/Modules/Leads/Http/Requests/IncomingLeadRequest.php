<?php

namespace App\Modules\Leads\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi payload webhook lead (prd.md B4 / M1-01).
 * Authorization ditangani middleware `webhook.apikey` + throttle.
 */
class IncomingLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'groom_name' => ['required', 'string', 'max:120'],
            'bride_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:160'],
            'wedding_date' => ['required', 'date', 'after_or_equal:today'],
            'venue_name' => ['nullable', 'string', 'max:180'],
            'guest_count' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'package_id' => ['nullable', 'integer', Rule::exists('packages', 'id')->withoutTrashed()],
            'preferred_meeting_date' => ['nullable', 'date', 'after_or_equal:now'],
            'lead_source' => ['nullable', Rule::in(['landing_page', 'whatsapp', 'instagram', 'referral'])],
            'notes' => ['nullable', 'string', 'max:2000'],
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
            'phone.max' => 'Nomor telepon maksimal 30 karakter.',
            'email.email' => 'Format email tidak valid.',
            'wedding_date.required' => 'Tanggal pernikahan wajib diisi.',
            'wedding_date.date' => 'Tanggal pernikahan tidak valid.',
            'wedding_date.after_or_equal' => 'Tanggal pernikahan tidak boleh di masa lalu.',
            'venue_name.max' => 'Nama venue maksimal 180 karakter.',
            'guest_count.integer' => 'Jumlah tamu harus berupa angka.',
            'guest_count.min' => 'Jumlah tamu minimal 1.',
            'guest_count.max' => 'Jumlah tamu maksimal 10000.',
            'package_id.exists' => 'Paket tidak ditemukan.',
            'preferred_meeting_date.date' => 'Jadwal konsultasi tidak valid.',
            'preferred_meeting_date.after_or_equal' => 'Jadwal konsultasi tidak boleh di masa lalu.',
            'lead_source.in' => 'Sumber lead tidak valid.',
            'notes.max' => 'Catatan maksimal 2000 karakter.',
        ];
    }
}
