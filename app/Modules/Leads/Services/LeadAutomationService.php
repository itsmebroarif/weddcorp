<?php

namespace App\Modules\Leads\Services;

use App\Core\Contracts\CalendarGateway;
use App\Core\Contracts\WhatsappGatewayConfig;
use App\Core\Enums\ClientStatus;
use App\Core\Enums\LeadSource;
use App\Core\Enums\MessageChannel;
use App\Core\Enums\NotificationChannel;
use App\Core\Enums\NotificationStatus;
use App\Core\Enums\WebhookEventStatus;
use App\Core\Integrations\GoogleCalendarLinkBuilder;
use App\Core\Support\PhoneNormalizer;
use App\Modules\Clients\Models\Client;
use App\Modules\Clients\Models\ClientStatusHistory;
use App\Modules\Leads\Models\WebhookEvent;
use App\Modules\Notifications\Models\MessageTemplate;
use App\Modules\Notifications\Services\NotificationService;
use App\Modules\Packages\Models\Package;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Orkestrasi webhook lead (prd.md M1-04, kontrak B2/B4).
 *
 * Prinsip N4: kegagalan salah satu langkah (GCal/WA/notifikasi) TIDAK
 * membatalkan langkah lain dan TIDAK menggagalkan penyimpanan lead —
 * status tiap langkah dikembalikan pada kunci `automation`.
 */
class LeadAutomationService
{
    public function __construct(
        private readonly NotificationService $notifications,
        private readonly CalendarGateway $calendar,
        private readonly WhatsappGatewayConfig $whatsappConfig,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function handle(array $payload): array
    {
        $groomName = trim((string) ($payload['groom_name'] ?? ''));
        $brideName = trim((string) ($payload['bride_name'] ?? ''));
        $phone = PhoneNormalizer::normalize((string) ($payload['phone'] ?? ''));

        if ($phone === null) {
            throw ValidationException::withMessages([
                'phone' => 'Nomor telepon tidak valid.',
            ]);
        }

        $weddingDate = Carbon::parse((string) ($payload['wedding_date'] ?? 'now'))->toDateString();
        $dedupeKey = WebhookEvent::dedupeKey($phone, $weddingDate);

        /* (a) Idempotensi: duplikat dalam jendela 10 menit (prd.md M1-12). */

        $existing = WebhookEvent::query()
            ->where('dedupe_key', $dedupeKey)
            ->latest('id')
            ->first();

        $oldClient = $existing?->client
            ?? Client::query()->where('phone', $phone)->latest('id')->first();

        $withinWindow = $existing !== null
            && $existing->created_at !== null
            && $existing->created_at->gte(now()->subMinutes(10));

        if ($withinWindow && $oldClient !== null) {
            $existing->update(['status' => WebhookEventStatus::Duplicate]);

            return [
                'client_uuid' => $oldClient->uuid,
                'status' => $oldClient->status?->value ?? ClientStatus::Inquiry->value,
                'portal_url' => $oldClient->portalUrl(),
                'calendar_url' => '',
                'automation' => [
                    'duplicate' => true,
                    'crm_notification' => 'duplicate',
                    'google_calendar' => 'duplicate',
                    'whatsapp_client' => 'duplicate',
                    'whatsapp_admin' => 'duplicate',
                ],
                'duplicate' => true,
            ];
        }

        /* (b) Catat webhook (baris unik per dedupe_key — dipakai ulang bila ada). */

        $webhookEvent = $existing ?? new WebhookEvent;
        $webhookEvent->fill([
            'event_type' => 'lead.incoming',
            'dedupe_key' => $dedupeKey,
            'payload' => $payload,
            'status' => WebhookEventStatus::Received,
            'ip_address' => request()->ip(),
        ]);
        $webhookEvent->save();

        $automation = [
            'crm_notification' => 'failed',
            'google_calendar' => 'failed',
            'whatsapp_client' => 'failed',
            'whatsapp_admin' => 'failed',
        ];

        /* (c) Simpan klien + riwayat status (transaksi). */

        $client = DB::transaction(function () use ($payload, $phone, $webhookEvent): Client {
            $packageId = null;

            if (! empty($payload['package_id'])) {
                $package = Package::query()->find($payload['package_id']);

                if ($package !== null && $package->is_active) {
                    $packageId = $package->id;
                }
            }

            $client = Client::create([
                'groom_name' => $payload['groom_name'],
                'bride_name' => $payload['bride_name'],
                'phone' => $phone,
                'email' => $payload['email'] ?? null,
                'wedding_date' => $payload['wedding_date'],
                'venue_name' => $payload['venue_name'] ?? null,
                'guest_count' => $payload['guest_count'] ?? 0,
                'package_id' => $packageId,
                'lead_source' => $payload['lead_source'] ?? LeadSource::LandingPage,
                'status' => ClientStatus::Inquiry,
                'assigned_to' => null,
                'preferred_meeting_date' => $payload['preferred_meeting_date'] ?? null,
                'notes' => $payload['notes'] ?? null,
            ]);

            ClientStatusHistory::create([
                'client_id' => $client->id,
                'from_status' => null,
                'to_status' => ClientStatus::Inquiry,
                'changed_by' => null,
                'notes' => 'Prospek masuk lewat webhook landing page.',
            ]);

            $webhookEvent->fill([
                'status' => WebhookEventStatus::Processed,
                'client_id' => $client->id,
            ])->save();

            return $client;
        });

        /* (d) Notifikasi internal CRM. */

        try {
            $this->notifications->log([
                'channel' => NotificationChannel::CrmInternal,
                'event' => 'lead.created',
                'client_id' => $client->id,
                'recipient' => 'admin',
                'subject' => "Prospek baru: {$groomName} & {$brideName}",
                'body' => sprintf(
                    'Prospek baru dari %s: %s & %s, tanggal nikah %s, %d tamu.',
                    (string) ($payload['lead_source'] ?? LeadSource::LandingPage->value),
                    $groomName,
                    $brideName,
                    $weddingDate,
                    (int) ($payload['guest_count'] ?? 0),
                ),
                'payload' => ['client_uuid' => $client->uuid],
            ]);

            $automation['crm_notification'] = 'created';
        } catch (\Throwable) {
            $automation['crm_notification'] = 'failed';
        }

        /* (e) Google Calendar: link fallback + percobaan sinkronisasi API. */

        $calendarUrl = '';

        try {
            $meetingDate = ! empty($payload['preferred_meeting_date'])
                ? Carbon::parse((string) $payload['preferred_meeting_date'])
                : Carbon::tomorrow('Asia/Jakarta')->setTime(10, 0);

            $calendarEvent = GoogleCalendarLinkBuilder::consultationEvent(
                $groomName,
                $brideName,
                $meetingDate,
                $client->venue_name,
            );

            $calendarUrl = $this->calendar->link($calendarEvent);

            $externalId = $this->calendar->createEvent($calendarEvent);

            if (is_string($externalId) && $externalId !== '') {
                $client->update(['google_calendar_event_id' => $externalId]);
                $automation['google_calendar'] = 'event_created';
            } else {
                $automation['google_calendar'] = 'link_generated';
            }
        } catch (\Throwable) {
            $automation['google_calendar'] = 'failed';
        }

        /* (f) WhatsApp klien + admin (template dapat diubah di Settings). */

        $templateVariables = [
            'groom_name' => $groomName,
            'bride_name' => $brideName,
            'phone' => $phone,
            'wedding_date' => $weddingDate,
            'venue_name' => $client->venue_name ?? '-',
            'guest_count' => (string) ($client->guest_count ?? 0),
            'lead_source' => (string) ($payload['lead_source'] ?? LeadSource::LandingPage->value),
            'portal_url' => $client->portalUrl(),
        ];

        try {
            $template = MessageTemplate::resolve(MessageChannel::Whatsapp, 'lead_welcome_client');

            $message = $template?->render($templateVariables) ?? sprintf(
                'Halo %s & %s! Terima kasih sudah menghubungi WedFlow CRM. Proses konsultasi Anda sudah tercatat (nikah %s). Cek status di: %s',
                $groomName,
                $brideName,
                $weddingDate,
                $client->portalUrl(),
            );

            $log = $this->notifications->notifyWhatsapp(
                $client,
                'lead.created',
                $phone,
                $message,
                ['groom_name' => $groomName, 'bride_name' => $brideName],
            );

            $automation['whatsapp_client'] = $log->status === NotificationStatus::Sent ? 'sent' : 'failed';
        } catch (\Throwable) {
            $automation['whatsapp_client'] = 'failed';
        }

        try {
            $adminNumber = $this->whatsappConfig->adminNumber();

            if ($adminNumber === '') {
                $automation['whatsapp_admin'] = 'failed';
            } else {
                $template = MessageTemplate::resolve(MessageChannel::Whatsapp, 'lead_notify_admin');

                $message = $template?->render($templateVariables) ?? sprintf(
                    'Prospek baru: %s & %s (%s) — nikah %s, sumber %s.',
                    $groomName,
                    $brideName,
                    $phone,
                    $weddingDate,
                    (string) ($payload['lead_source'] ?? LeadSource::LandingPage->value),
                );

                $log = $this->notifications->notifyWhatsapp(
                    $client,
                    'lead.created',
                    $adminNumber,
                    $message,
                    ['groom_name' => $groomName, 'bride_name' => $brideName],
                );

                $automation['whatsapp_admin'] = $log->status === NotificationStatus::Sent ? 'sent' : 'failed';
            }
        } catch (\Throwable) {
            $automation['whatsapp_admin'] = 'failed';
        }

        /* (g) Respons sesuai kontrak B4. */

        return [
            'client_uuid' => $client->uuid,
            'status' => $client->status?->value ?? ClientStatus::Inquiry->value,
            'portal_url' => $client->portalUrl(),
            'calendar_url' => $calendarUrl,
            'automation' => $automation,
        ];
    }
}
