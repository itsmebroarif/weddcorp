<?php

namespace App\Modules\Payments\Models;

use App\Core\Enums\PaymentTermStatus;
use App\Modules\Clients\Models\Client;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Termin pembayaran per klien (tabel payment_terms) — prd.md M5-06.
 *
 * paid_amount direkalkulasi dari payments (PaymentService::recalculateTerm)
 * dan status diturunkan via PaymentTermStatus::fromAmounts().
 */
class PaymentTerm extends Model
{
    use HasFactory;

    protected $table = 'payment_terms';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'client_id',
        'label',
        'sequence',
        'due_date',
        'amount',
        'paid_amount',
        'status',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'sequence' => 'integer',
            'status' => PaymentTermStatus::class,
        ];
    }

    /** @return BelongsTo<Client, $this> */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /** @return HasMany<Payment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function remainingAmount(): float
    {
        return max(0, (float) $this->amount - (float) $this->paid_amount);
    }

    public function progressPercent(): float
    {
        $amount = (float) $this->amount;

        return $amount > 0
            ? min(100, round((float) $this->paid_amount / $amount * 100, 1))
            : 0.0;
    }
}
