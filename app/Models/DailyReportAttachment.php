<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyReportAttachment extends Model
{
    protected $fillable = [
        'daily_report_id',
        'file_path',
        'file_name',
        'file_mime',
        'file_size',
    ];

    public function dailyReport(): BelongsTo
    {
        return $this->belongsTo(DailyReport::class);
    }
}