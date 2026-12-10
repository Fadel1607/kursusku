<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'entity_type',
        'entity_id',
        'description',
        'ip_address',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Helper untuk mencatat log aktivitas.
     */
    public static function record(
        string $action,
        string $description,
        $entity = null,
        ?int $userId = null
    ): self {
        return self::create([
            'user_id'     => $userId ?? auth()->id(),
            'action'      => $action,
            'entity_type' => $entity ? class_basename($entity) : null, // Course, Participant, dll
            'entity_id'   => $entity?->id,
            'description' => $description,
            'ip_address'  => request()?->ip(),
        ]);
    }

    public const ALLOWED_ACTIONS = [
        'login',
        'logout',
        'create',
        'update',
        'delete',
        'export',
        'reset_password',
    ];

    public const ALLOWED_MODULES = [
        'Course',
        'Participant',
        'Enrollment',
        'User',
    ];

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $action = $filters['action'] ?? '';
        $module = $filters['entity_type'] ?? '';
        $userId = $filters['user_id'] ?? '';
        $from = $filters['from'] ?? '';
        $to = $filters['to'] ?? '';
        $search = $filters['q'] ?? '';

        return $query
            ->when($action !== '' && in_array($action, self::ALLOWED_ACTIONS, true),
                fn (Builder $q) => $q->where('action', $action))
            ->when($module !== '' && in_array($module, self::ALLOWED_MODULES, true),
                fn (Builder $q) => $q->where('entity_type', $module))
            ->when($userId !== '',
                fn (Builder $q) => $q->where('user_id', $userId))
            ->when($from !== '',
                fn (Builder $q) => $q->whereDate('created_at', '>=', $from))
            ->when($to !== '',
                fn (Builder $q) => $q->whereDate('created_at', '<=', $to))
            ->when($search !== '', function (Builder $q) use ($search) {
                $q->where(function (Builder $sub) use ($search) {
                    $sub->where('description', 'like', "%{$search}%")
                        ->orWhere('entity_type', 'like', "%{$search}%")
                        ->orWhere('ip_address', 'like', "%{$search}%")
                        ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%"));
                });
            });
    }

    public function getActionBadgeClassAttribute(): string
    {
        return match ($this->action) {
            'create'         => 'text-bg-success',
            'update'         => 'text-bg-warning',
            'delete'         => 'text-bg-danger',
            'export'         => 'text-bg-primary',
            'login'          => 'text-bg-info',
            'logout'         => 'text-bg-secondary',
            'reset_password' => 'text-bg-dark',
            default          => 'text-bg-light',
        };
    }
}