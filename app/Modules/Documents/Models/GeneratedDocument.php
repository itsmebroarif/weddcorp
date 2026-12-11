<?php

namespace App\Modules\Documents\Models;

use App\Core\Enums\DocumentStatus;
use App\Core\Enums\DocumentType;
use App\Core\Traits\Auditable;
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Dokumen hasil generate dari template (tabel generated_documents).
 *
 * document_number unik (mis. 015/SPK-WO/XII/2026) — prd.md M4-04.
 * Draft bisa diedit; Final terkunci (DocumentStatus::isEditable).
 */
class GeneratedDocument extends Model
{
    use Auditable;
    use HasFactory;
    use SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'document_template_id',
        'client_id',
        'created_by',
        'document_number',
        'type',
        'title',
        'content',
        'data',
        'status',
        'finalized_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => DocumentType::class,
            'status' => DocumentStatus::class,
            'data' => 'array',
            'finalized_at' => 'datetime',
        ];
    }

    protected array $auditableAttributes = ['status', 'document_number'];

    /** @return BelongsTo<DocumentTemplate, $this> */
    public function template(): BelongsTo
    {
        return $this->belongsTo(DocumentTemplate::class, 'document_template_id');
    }

    /** @return BelongsTo<Client, $this> */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /** @return BelongsTo<User, $this> */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isEditable(): bool
    {
        return $this->status?->isEditable() ?? false;
    }
}
