<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    use Auditable;

    protected $fillable = [
        'participant_id',
        'course_id',
        'status',
    ];

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * @param  array{q?: string, course_id?: string, status?: string, from?: string, to?: string}  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $search = $filters['q'] ?? '';
        $courseId = $filters['course_id'] ?? '';
        $status = $filters['status'] ?? '';
        $from = $filters['from'] ?? '';
        $to = $filters['to'] ?? '';

        return $query
            ->when($courseId !== '', fn (Builder $q) => $q->where('course_id', $courseId))
            ->when($status !== '', fn (Builder $q) => $q->where('status', $status))
            ->when($from !== '', fn (Builder $q) => $q->whereDate('created_at', '>=', $from))
            ->when($to !== '', fn (Builder $q) => $q->whereDate('created_at', '<=', $to))
            ->when($search !== '', function (Builder $q) use ($search) {
                $q->where(function (Builder $sub) use ($search) {
                    $sub->whereHas('participant', fn (Builder $p) => $p->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%"))
                        ->orWhereHas('course', fn (Builder $c) => $c->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%"));
                });
            });
    }

    protected function auditLabel(): string
    {
        $participantName = $this->participant?->name ?? ('Participant #' . $this->participant_id);
        $courseName = $this->course?->name ?? ('Course #' . $this->course_id);

        return "{$participantName} - {$courseName}";
    }
}
