<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use Auditable;

    protected $fillable = [
        'code',
        'name',
        'description',
        'cover_path',
        'icon_path',
        'video_path',
        'fee',
        'quota',
        'start_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
        ];
    }

    // Pertemuan 12: relasi
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(Participant::class, 'enrollments')
            ->withPivot('status')
            ->withTimestamps();
    }

    public function scopeFilter(Builder $query, string $search = '', string $status = ''): Builder
    {
        return $query
            ->when($search !== '', function (Builder $q) use ($search) {
                $q->where(function (Builder $sub) use ($search) {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['open', 'closed', 'draft'], true),
                fn (Builder $q) => $q->where('status', $status));
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->publicStorageUrl($this->cover_path);
    }

    public function getIconUrlAttribute(): ?string
    {
        return $this->publicStorageUrl($this->icon_path);
    }

    public function getVideoUrlAttribute(): ?string
    {
        return $this->publicStorageUrl($this->video_path);
    }

    private function publicStorageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return asset('storage/' . ltrim($path, '/'));
    }

    protected function auditLabel(): string
    {
        return "{$this->code} - {$this->name}";
    }
}
