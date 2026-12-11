<?php

namespace App\Core\Traits;

use App\Core\Models\AuditLog;

/**
 * Mencatat perubahan model sensitif ke tabel audit_logs.
 *
 * Aktifkan pada model: `use Auditable;` lalu (opsional) definisikan properti
 * `protected array $auditableActions = ['created', 'updated'];` dan/atau
 * `protected array $auditableAttributes = ['status', ...]` untuk membatasi
 * kolom yang disimpan di old_values/new_values.
 */
trait Auditable
{
    protected static function bootAuditable(): void
    {
        foreach (static::auditableActions() as $action) {
            static::{$action}(function ($model) use ($action): void {
                $model->recordAudit($action);
            });
        }
    }

    /**
     * Aksi model yang dicatat ke audit_logs. Override di model bila perlu,
     * mis. `return ['created', 'updated'];`
     *
     * @return list<string>
     */
    public static function auditableActions(): array
    {
        return ['created', 'updated', 'deleted'];
    }

    protected function recordAudit(string $action): void
    {
        $changes = $this->auditChanges($action);

        AuditLog::record(
            action: $this->auditActionName($action),
            auditable: $this,
            oldValues: $changes['old'],
            newValues: $changes['new'],
        );
    }

    /**
     * @return array{old: array<string, mixed>|null, new: array<string, mixed>|null}
     */
    protected function auditChanges(string $action): array
    {
        $allowed = property_exists($this, 'auditableAttributes')
            ? $this->auditableAttributes
            : null;

        $extract = static function ($values) use ($allowed): ?array {
            if (! is_array($values)) {
                return null;
            }

            if ($allowed !== null) {
                $values = array_intersect_key($values, array_flip($allowed));
            }

            return $values === [] ? null : $values;
        };

        return match ($action) {
            'created' => ['old' => null, 'new' => $extract($this->getAttributes())],
            'updated' => ['old' => $extract($this->getOriginal()), 'new' => $extract($this->getChanges())],
            default => ['old' => $extract($this->getOriginal()), 'new' => null],
        };
    }

    protected function auditActionName(string $action): string
    {
        $table = method_exists($this, 'getTable') ? $this->getTable() : 'unknown';

        return $table.'.'.$action;
    }
}
