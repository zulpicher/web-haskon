<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

#[Fillable(['name', 'initials', 'email', 'phone', 'role', 'is_active', 'password', 'email_verified_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'group_user')->withTimestamps();
    }

    public function tasks(): BelongsToMany
    {
        return $this->belongsToMany(Task::class, 'task_user')->withTimestamps();
    }

    public function createdTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'created_by');
    }

    public function taskComments(): HasMany
    {
        return $this->hasMany(TaskComment::class);
    }

    public function dailyReports(): HasMany
    {
        return $this->hasMany(DailyReport::class);
    }

    public function reviewedDailyReports(): HasMany
    {
        return $this->hasMany(DailyReport::class, 'reviewed_by');
    }

    public function correspondences(): HasMany
    {
        return $this->hasMany(Correspondence::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isAccountant(): bool
    {
        return $this->groups()
            ->where('name', Group::ACCOUNTANT)
            ->exists();
    }

    public function isFinance(): bool
    {
        return $this->isAccountant();
    }

    public function canAccessBukuKas(): bool
    {
        return $this->isAdmin() || $this->isAccountant();
    }

    /**
     * Normalisasi kode inisial surat ke huruf/angka kapital tanpa spasi (contoh: KD, AR, HRP).
     */
    public static function normalizeInitials(?string $initials): ?string
    {
        if ($initials === null) {
            return null;
        }

        $cleaned = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', trim($initials)) ?? '');

        return $cleaned !== '' ? $cleaned : null;
    }

    /**
     * Normalisasi input nomor HP/WA ke standar internasional tanpa '+' (contoh: 6281234567890).
     */
    public static function normalizePhone(?string $phone): ?string
    {
        if ($phone === null) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', trim($phone));

        if ($digits === '' || $digits === null) {
            return null;
        }

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        return $digits;
    }

    public function formattedPhone(): ?string
    {
        return filled($this->phone) ? '+' . ltrim($this->phone, '+') : null;
    }

    /**
     * Target nomor untuk custom WhatsApp Notification Channel (Baileys).
     */
    public function routeNotificationForWhatsapp(): ?string
    {
        if (! $this->is_active || blank($this->phone)) {
            return null;
        }

        return $this->phone;
    }

    /**
     * Cek apakah user sudah memiliki riwayat data operasional kantor.
     */
    public function hasOperationalHistory(): bool
    {
        return $this->transactions()->withTrashed()->exists()
            || $this->createdTasks()->withTrashed()->exists()
            || DB::table('task_user')->where('user_id', $this->id)->exists()
            || $this->taskComments()->exists()
            || $this->dailyReports()->exists()
            || $this->reviewedDailyReports()->exists()
            || $this->correspondences()->exists();
    }
}