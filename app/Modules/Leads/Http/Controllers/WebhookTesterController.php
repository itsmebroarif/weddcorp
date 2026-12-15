<?php

namespace App\Modules\Leads\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Leads\Services\LeadAutomationService;
use App\Modules\Settings\Services\SettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Simulasi landing page `/webhook-tester` (prd.md M6-05).
 * Menampilkan hasil tiap langkah otomasi (CRM, GCal, WA).
 */
class WebhookTesterController extends Controller
{
    public function __construct(
        private readonly LeadAutomationService $leads,
        private readonly SettingService $settings,
    ) {}

    public function show(): View
    {
        Gate::authorize('webhook_tester');

        return view('leads.webhook-tester', [
            'result' => null,
            'payload' => $this->examplePayload(),
            'apiKeyHint' => $this->apiKeyHint(),
        ]);
    }

    public function run(Request $request): View
    {
        Gate::authorize('webhook_tester');

        $data = $request->validate([
            'groom_name' => ['required', 'string', 'max:120'],
            'bride_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'wedding_date' => ['required', 'date', 'after_or_equal:today'],
            'email' => ['nullable', 'email', 'max:160'],
            'venue_name' => ['nullable', 'string', 'max:180'],
            'guest_count' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'package_id' => ['nullable', 'integer', 'exists:packages,id'],
            'lead_source' => ['nullable', 'in:landing_page,whatsapp,instagram,referral'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'groom_name.required' => 'Nama pria wajib diisi.',
            'bride_name.required' => 'Nama wanita wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'wedding_date.required' => 'Tanggal pernikahan wajib diisi.',
            'wedding_date.after_or_equal' => 'Tanggal pernikahan tidak boleh di masa lalu.',
        ]);

        $result = $this->leads->handle($data);

        return view('leads.webhook-tester', [
            'result' => $result,
            'payload' => $data,
            'apiKeyHint' => $this->apiKeyHint(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function examplePayload(): array
    {
        return [
            'groom_name' => 'Rizky Pratama',
            'bride_name' => 'Nadia Putri',
            'phone' => '6281234567890',
            'email' => 'rizky.nadia@example.com',
            'wedding_date' => now()->addYear()->format('Y-m-d'),
            'venue_name' => 'Gedung Sasana Kriya TMII',
            'guest_count' => 500,
            'package_id' => null,
            'preferred_meeting_date' => now()->addDay()->setTime(14, 0)->format('Y-m-d H:i:s'),
            'lead_source' => 'landing_page',
            'notes' => 'Ingin konsultasi paket Gold All-In.',
        ];
    }

    private function apiKeyHint(): ?string
    {
        $key = $this->settings->webhookApiKey();

        return $key === '' ? null : '••••'.substr($key, -4);
    }
}
