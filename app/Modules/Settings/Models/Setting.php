<?php

namespace App\Modules\Settings\Models;

use App\Core\Enums\SettingType;
use App\Core\Traits\Auditable;
use App\Modules\Auth\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pengaturan aplikasi key/value (tabel settings) — prd.md M6.
 *
 * Nilai bertipe `encrypted` disimpan terenkripsi (Crypt) dan hanya
 * dibaca penuh lewat SettingService::secret(). `webhook_api_key` dan
 * token gateway memakai tipe ini.
 */
class Setting extends Model
{
    use Auditable;
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'group',
        'key',
        'value',
        'type',
        'description',
        'updated_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => SettingType::class,
        ];
    }

    protected array $auditableAttributes = ['value', 'type'];

    /** @return BelongsTo<User, $this> */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
