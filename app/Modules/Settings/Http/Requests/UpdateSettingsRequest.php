<?php

namespace App\Modules\Settings\Http\Requests;

use App\Modules\Settings\Support\Appearance;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/**
 * Whitelist key yang boleh diubah per grup (prd.md M6).
 * `webhook_api_key` sengaja tidak ada — hanya lewat rotate.
 */
class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('settings.manage');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'company' => ['sometimes', 'array'],
            'company.company_name' => ['sometimes', 'nullable', 'string', 'max:120'],
            'company.company_address' => ['sometimes', 'nullable', 'string', 'max:255'],
            'company.company_phone' => ['sometimes', 'nullable', 'string', 'max:30'],
            'company.company_email' => ['sometimes', 'nullable', 'email', 'max:160'],
            'company.company_bank_name' => ['sometimes', 'nullable', 'string', 'max:80'],
            'company.company_bank_account' => ['sometimes', 'nullable', 'string', 'max:40'],
            'company.company_bank_holder' => ['sometimes', 'nullable', 'string', 'max:120'],
            'company.company_logo' => ['sometimes', 'nullable', 'string'],

            'whatsapp' => ['sometimes', 'array'],
            'whatsapp.wa_enabled' => ['sometimes', 'nullable', 'boolean'],
            'whatsapp.wa_api_url' => ['sometimes', 'nullable', 'string', 'max:255'],
            'whatsapp.wa_api_token' => ['sometimes', 'nullable', 'string', 'max:500'],
            'whatsapp.wa_admin_number' => ['sometimes', 'nullable', 'string', 'max:30'],

            'google_calendar' => ['sometimes', 'array'],
            'google_calendar.gcal_calendar_id' => ['sometimes', 'nullable', 'string', 'max:255'],
            'google_calendar.gcal_service_account_json' => ['sometimes', 'nullable', 'string', 'max:20000'],

            'appearance' => ['sometimes', 'array'],
            'appearance.sidebar_skin' => ['sometimes', 'nullable', 'string', 'max:40', Rule::in(array_keys(Appearance::skins()))],
            'appearance.accent_color' => ['sometimes', 'nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'company.company_email.email' => 'Format email perusahaan tidak valid.',
            'company.company_name.max' => 'Nama perusahaan maksimal 120 karakter.',
            'whatsapp.wa_api_url.max' => 'URL gateway WhatsApp maksimal 255 karakter.',
            'whatsapp.wa_admin_number.max' => 'Nomor admin WhatsApp maksimal 30 karakter.',
            'google_calendar.gcal_calendar_id.max' => 'Calendar ID maksimal 255 karakter.',
            'google_calendar.gcal_service_account_json.max' => 'JSON service account terlalu besar.',
            'appearance.sidebar_skin.in' => 'Skin sidebar tidak dikenal.',
            'appearance.accent_color.regex' => 'Warna aksen harus berformat #RRGGBB.',
        ];
    }
}
