<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DailyReport extends Model
{
    protected $fillable = [
        'user_id',
        'report_date',
        'location',
        'activities',
        'obstacles',
        'next_plan',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'report_date' => 'date',
        'reviewed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(DailyReportAttachment::class);
    }

    public function isReviewed(): bool
    {
        return $this->reviewed_at !== null;
    }

    public function canBeViewedBy(User $user): bool
    {
        return $user->isAdmin() || (int) $this->user_id === (int) $user->id;
    }

    /**
     * Karyawan hanya bisa mengedit/menghapus laporannya sendiri pada hari-H atau H+1.
     * Admin tetap dapat mengelola laporan kapan saja.
     */
    public function canBeModifiedBy(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ((int) $this->user_id !== (int) $user->id) {
            return false;
        }

        return $this->report_date
            ->copy()
            ->startOfDay()
            ->gte(today()->subDay());
    }
}