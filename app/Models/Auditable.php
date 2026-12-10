<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function (Model $model) {
            AuditLog::record(
                'create',
                $model->auditDescription('create'),
                $model
            );
        });

        static::updated(function (Model $model) {
            $changes = Arr::except($model->getChanges(), ['updated_at']);
            if (empty($changes)) {
                return;
            }

            AuditLog::record(
                'update',
                $model->auditDescription('update', array_keys($changes)),
                $model
            );
        });

        static::deleted(function (Model $model) {
            AuditLog::record(
                'delete',
                $model->auditDescription('delete'),
                $model
            );
        });
    }

    /**
     * Format deskripsi aktivitas audit untuk model ini.
     *
     * @param  array<int, string>  $changedFields
     */
    public function auditDescription(string $action, array $changedFields = []): string
    {
        $modelName = class_basename($this);
        $label = $this->auditLabel();

        return match ($action) {
            'create' => "Menambahkan {$modelName}: {$label}",
            'update' => "Memperbarui {$modelName}: {$label}"
                . (! empty($changedFields) ? ' (kolom: ' . implode(', ', $changedFields) . ')' : ''),
            'delete' => "Menghapus {$modelName}: {$label} (ID: {$this->getKey()})",
            default  => "{$action} {$modelName}: {$label}",
        };
    }

    protected function auditLabel(): string
    {
        return (string) ($this->name ?? ('#' . $this->getKey()));
    }
}
