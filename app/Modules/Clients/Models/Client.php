<?php

namespace App\Modules\Clients\Models;

use App\Core\Enums\ClientStatus;
use App\Core\Enums\LeadSource;
use App\Core\Enums\PaymentStatus;
use App\Core\Traits\Auditable;
use App\Core\Traits\HasUuid;
use App\Modules\Auth\Models\User;
use App\Modules\Documents\Models\GeneratedDocument;
use App\Modules\Leads\Models\WebhookEvent;
use App\Modules\Notifications\Models\NotificationLog;
use App\Modules\Packages\Models\Package;
use App\Modules\Payments\Models\Expense;
use App\Modules\Payments\Models\Payment;
use App\Modules\Payments\Models\PaymentTerm;
use App\Modules\Spreadsheets\Models\Spreadsheet;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Klien / calon pengantin — entitas utama CRM (prd.md C2 #9).
 *
 * `uuid` menjadi kunci portal klien publik (/client-portal/{uuid}).
 * total_budget & total_cost adalah agregat dari client_package_items
 * (direkalkulasi ClientService::recalculateTotals).
 */
class Client extends Model
{
    use Auditable;
    use HasFactory;
    use HasUuid;
    use SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'groom_name',
        'bride_name',
        'phone',
        'email',
        'wedding_date',
        'venue_name',
        'guest_count',
        'package_id',
        'lead_source',
        'status',
        'assigned_to',
        'total_budget',
        'total_cost',
        'preferred_meeting_date',
        'google_calendar_event_id',
        'deal_at',
        'completed_at',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'uuid' => 'string',
            'wedding_date' => 'date',
            'preferred_meeting_date' => 'datetime',
            'deal_at' => 'datetime',
            'completed_at' => 'datetime',
            'guest_count' => 'integer',
            'lead_source' => LeadSource::class,
            'status' => ClientStatus::class,
        ];
    }

    protected array $auditableAttributes = ['status', 'assigned_to', 'package_id', 'total_budget'];

    /* ----------------------------------------------------------- Relations */

    /** @return BelongsTo<Package, $this> */
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class, 'package_id');
    }

    /** @return BelongsTo<User, $this> */
    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /** @return HasMany<AgendaItem, $this> */
    public function agendaItems(): HasMany
    {
        return $this->hasMany(AgendaItem::class)->orderBy('sort_order')->orderBy('scheduled_at');
    }

    /** @return HasMany<ClientStatusHistory, $this> */
    public function statusHistories(): HasMany
    {
        return $this->hasMany(ClientStatusHistory::class)->latest('id');
    }

    /** @return HasMany<ClientPackageItem, $this> */
    public function packageItems(): HasMany
    {
        return $this->hasMany(ClientPackageItem::class)->orderBy('sort_order')->orderBy('id');
    }

    /** @return HasMany<ClientVendor, $this> */
    public function vendorAssignments(): HasMany
    {
        return $this->hasMany(ClientVendor::class)->orderBy('id');
    }

    /** @return HasMany<ClientGuest, $this> */
    public function guests(): HasMany
    {
        return $this->hasMany(ClientGuest::class)->orderBy('table_number')->orderBy('name');
    }

    /** @return HasMany<Meeting, $this> */
    public function meetings(): HasMany
    {
        return $this->hasMany(Meeting::class)->orderByDesc('meeting_date');
    }

    /** @return HasMany<Rundown, $this> */
    public function rundowns(): HasMany
    {
        return $this->hasMany(Rundown::class)->orderBy('start_time')->orderBy('sort_order');
    }

    /** @return HasMany<PaymentTerm, $this> */
    public function paymentTerms(): HasMany
    {
        return $this->hasMany(PaymentTerm::class)->orderBy('sequence');
    }

    /** @return HasMany<Payment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->orderByDesc('paid_at');
    }

    /** @return HasMany<Expense, $this> */
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class)->orderByDesc('incurred_at');
    }

    /** @return HasMany<GeneratedDocument, $this> */
    public function documents(): HasMany
    {
        return $this->hasMany(GeneratedDocument::class)->latest('id');
    }

    /** @return HasMany<Spreadsheet, $this> */
    public function spreadsheets(): HasMany
    {
        return $this->hasMany(Spreadsheet::class)->latest('id');
    }

    /** @return HasMany<NotificationLog, $this> */
    public function notificationLogs(): HasMany
    {
        return $this->hasMany(NotificationLog::class)->latest('id');
    }

    /** @return HasMany<WebhookEvent, $this> */
    public function webhookEvents(): HasMany
    {
        return $this->hasMany(WebhookEvent::class)->latest('id');
    }

    /* ------------------------------------------------------------- Helpers */

    public function fullName(): string
    {
        return trim($this->groom_name.' & '.$this->bride_name);
    }

    public function portalUrl(): string
    {
        return route('clients.portal', $this->uuid);
    }

    public function totalPaid(): float
    {
        return (float) $this->payments()
            ->where('status', PaymentStatus::Paid)
            ->sum('amount');
    }

    public function outstandingBalance(): float
    {
        return max(0, (float) $this->total_budget - $this->totalPaid());
    }

    public function hasStatus(ClientStatus $status): bool
    {
        return $this->status === $status;
    }

    /* -------------------------------------------------------------- Scopes */

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if ($term === null || trim($term) === '') {
            return $query;
        }

        $like = '%'.trim($term).'%';

        return $query->where(function (Builder $q) use ($like, $term): void {
            $q->where('groom_name', 'like', $like)
                ->orWhere('bride_name', 'like', $like)
                ->orWhere('phone', 'like', $like)
                ->orWhere('email', 'like', $like)
                ->orWhere('uuid', $term);
        });
    }

    public function scopeStatus(Builder $query, ClientStatus|string|null $status): Builder
    {
        if ($status === null || $status === '') {
            return $query;
        }

        return $query->where('status', $status instanceof ClientStatus ? $status->value : $status);
    }

    public function scopeAssignedTo(Builder $query, int|string|null $userId): Builder
    {
        if ($userId === null) {
            return $query;
        }

        return $query->where('assigned_to', $userId);
    }

    public function scopeUpcomingWeddings(Builder $query, int $days = 30): Builder
    {
        return $query->whereDate('wedding_date', '>=', now()->toDateString())
            ->whereDate('wedding_date', '<=', now()->addDays($days)->toDateString());
    }
}
