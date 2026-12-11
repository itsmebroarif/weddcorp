<?php

namespace App\Modules\Documents\Models;

use App\Core\Enums\DocumentType;
use App\Core\Traits\Auditable;
use App\Modules\Auth\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Template surat (tabel document_templates) — prd.md M4-01.
 *
 * body berisi HTML dengan merge tags {{...}} (prd.md C4).
 * prefix dipakai DocumentNumberGenerator untuk penomoran otomatis.
 */
class DocumentTemplate extends Model
{
    use Auditable;
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'type',
        'prefix',
        'body',
        'description',
        'is_active',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => DocumentType::class,
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return HasMany<GeneratedDocument, $this> */
    public function generatedDocuments(): HasMany
    {
        return $this->hasMany(GeneratedDocument::class);
    }

    /**
     * Prefix penomoran: manual bila diisi, fallback ke default tipe.
     */
    public function effectivePrefix(): string
    {
        $prefix = $this->prefix !== null && trim($this->prefix) !== ''
            ? $this->prefix
            : $this->type?->defaultPrefix() ?? 'DOC-WO';

        return strtoupper($prefix);
    }
}
