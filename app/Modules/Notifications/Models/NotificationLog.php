<?php

namespace App\Modules\Notifications\Models;

use App\Core\Enums\NotificationChannel;
use App\Core\Enums\NotificationStatus;
use App\Modules\Clients\Models\Client;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Log setiap upaya notifikasi/pesan (tabel notification_logs) — prd.md M1-05/M1-10.
 *
 * Menjadi sumber lonceng navbar (channel crm_internal) dan riwayat
 * WA/kalender dengan tombol Kirim Ulang untuk status failed.
 */
class NotificationLog extends Model
{
    use HasFactory;

    protected $table = 'notification_logs';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'client_id',
        'channel',
        'event',
        'recipient',
        'subject',
        'body',
        'status',
        'payload',
        'error_message',
        'external_id',
        'retry_count',
        'sent_at',
        'read_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'channel' => NotificationChannel::class,
            'status' => NotificationStatus::class,
            'payload' => 'array',
            'retry_count' => 'integer',
            'sent_at' => 'datetime',
            'read_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Client, $this> */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /* -------------------------------------------------------------- Scopes */

    /** Lonceng navbar: hanya notifikasi internal CRM yang belum dibaca. */
    public function scopeUnread(Builder $query): Builder
    {
        return $query->where('channel', NotificationChannel::CrmInternal)
            ->whereIn('status', [
                NotificationStatus::Pending->value,
                NotificationStatus::Sent->value,
                NotificationStatus::Failed->value,
            ]);
    }

    public function scopeChannel(Builder $query, NotificationChannel|string $channel): Builder
    {
        return $query->where('channel', $channel);
    }

    /**
     * Cegah pengingat ganda: apakah event serupa untuk klien ini sudah
     * pernah dicatat (prd.md M5-09).
     */
    public function scopeHasEvent(Builder $query, string $event, ?int $clientId = null): Builder
    {
        return $query->where('event', $event)
            ->when($clientId !== null, fn (Builder $q) => $q->where('client_id', $clientId));
    }
}
