<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Throwable;

class WhatsappLog extends Model
{
    protected $fillable = [
        'recipient_name',
        'phone',
        'module',
        'status',
        'message',
        'error_message',
    ];

    public static function record(
        string $phone,
        string $message,
        string $status,
        string $module = 'General',
        ?string $recipientName = null,
        ?string $errorMessage = null
    ): void {
        try {
            static::create([
                'recipient_name' => $recipientName,
                'phone' => $phone,
                'module' => $module,
                'status' => $status,
                'message' => $message,
                'error_message' => $errorMessage,
            ]);

            // Auto-prune old logs beyond latest 300 entries to keep database lean
            if (random_int(1, 15) === 1) {
                $cutoffId = static::query()->orderByDesc('id')->skip(300)->value('id');
                if ($cutoffId) {
                    static::query()->where('id', '<=', $cutoffId)->delete();
                }
            }
        } catch (Throwable) {
            // Never interrupt main workflow if log write fails
        }
    }
}
