<?php

namespace App\Modules\Documents\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Penghitung nomor surat per prefix+periode (tabel document_sequences).
 *
 * Kunci unik (prefix, period) menjamin nomor berurutan aman dari race
 * condition saat transaksi paralel (prd.md R10) — dibaca/dinaikkan dalam
 * transaksi DB oleh DocumentNumberGenerator.
 */
class DocumentSequence extends Model
{
    protected $table = 'document_sequences';

    /** Tabel hanya memiliki updated_at. */
    public const UPDATED_AT = 'updated_at';

    public const CREATED_AT = null;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'prefix',
        'period',
        'current_number',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'current_number' => 'integer',
        ];
    }
}
