<?php

namespace App\Modules\Leads\Models;

use App\Core\Enums\WebhookEventStatus;
use App\Modules\Clients\Models\Client;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Inbox masukan webhook lead (tabel webhook_events) — prd.md M1-01/M1-12.
 *
 * dedupe_key unik = sha1(phone|wedding_date) dalam jendela 10 menit —
 * menjamin submit ganda tidak membuat dua klien.
 */
class WebhookEvent extends Model
{
    use HasFactory;

    protected $table = 'webhook_events';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'event_type',
        'dedupe_key',
        'payload',
        'status',
        'client_id',
        'ip_address',
        'error_message',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'status' => WebhookEventStatus::class,
        ];
    }

    /** @return BelongsTo<Client, $this> */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Kunci idempotensi: padanan telepon + tanggal nikah (prd.md M1-12).
     */
    public static function dedupeKey(string $normalizedPhone, string $weddingDate): string
    {
        return sha1($normalizedPhone.'|'.$weddingDate);
    }
}
