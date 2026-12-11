<?php

namespace App\Modules\Notifications\Models;

use App\Core\Enums\MessageChannel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Template pesan yang bisa diedit di Settings (tabel message_templates)
 * — prd.md M1-09. Body mendukung placeholder {{variabel}}.
 */
class MessageTemplate extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'channel',
        'key',
        'name',
        'body',
        'description',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'channel' => MessageChannel::class,
            'is_active' => 'boolean',
        ];
    }

    public function scopeForChannel(Builder $query, MessageChannel $channel): Builder
    {
        return $query->where('channel', $channel);
    }

    /**
     * Cari template aktif berdasarkan kanal + key; null bila tidak ada.
     */
    public static function resolve(MessageChannel $channel, string $key): ?self
    {
        return static::query()
            ->where('channel', $channel)
            ->where('key', $key)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Render body dengan variabel; nilai di-escape (anti-injection).
     *
     * @param  array<string, scalar|null>  $variables
     */
    public function render(array $variables): string
    {
        return MessageTemplateRenderer::render($this->body, $variables);
    }
}
