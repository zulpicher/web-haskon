<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Task extends Model
{
    use SoftDeletes;

    /**
     * Penanda sementara saat updateStatus disertai unggahan file bukti,
     * agar catatan tidak tertulis ganda di log sistem dan kartu dokumentasi.
     */
    public bool $hasCompletionAttachment = false;

    protected $fillable = [
        'title',
        'description',
        'created_by',
        'group_id',
        'status',
        'priority',
        'due_date',
        'completed_at',
        'completion_note',
    ];

    protected $casts = [
        'due_date' => 'date',
        'completed_at' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignees(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'task_user'
        )->withTimestamps();
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(TaskComment::class);
    }

    public function isOverdue(): bool
    {
        return $this->due_date !== null
            && $this->due_date->lt(today())
            && ! in_array($this->status, ['completed', 'cancelled']);
    }

    public function canBeManagedBy(User $user): bool
    {
        return $user->isAdmin() || (int) $this->created_by === (int) $user->id;
    }

    public function canUpdateStatusBy(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($this->relationLoaded('assignees')) {
            return $this->assignees->contains('id', $user->id);
        }

        return $this->assignees()->where('users.id', $user->id)->exists();
    }

    public function canBeAccessedBy(User $user): bool
    {
        if ($user->isAdmin() || (int) $this->created_by === (int) $user->id) {
            return true;
        }

        if ($this->relationLoaded('assignees')) {
            return $this->assignees->contains('id', $user->id);
        }

        return $this->assignees()->where('users.id', $user->id)->exists();
    }
}