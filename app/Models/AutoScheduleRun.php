<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AutoScheduleStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AutoScheduleRun extends Model
{
    use HasFactory;

    protected $fillable = [
        'semester_id',
        'user_id',
        'status',
        'replace_existing',
        'total_courses',
        'scheduled_count',
        'failed_count',
        'replaced_count',
        'duration_ms',
        'summary',
    ];

    protected $casts = [
        'status' => AutoScheduleStatus::class,
        'replace_existing' => 'boolean',
        'summary' => 'array',
    ];

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(AutoScheduleItem::class)->orderBy('urutan');
    }
}
