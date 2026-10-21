<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AutoScheduleItemStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AutoScheduleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'auto_schedule_run_id',
        'course_id',
        'lecturer_id',
        'room_id',
        'status',
        'day',
        'start_time',
        'end_time',
        'class_name',
        'skor',
        'detail_skor',
        'alasan_gagal',
        'urutan',
    ];

    protected $casts = [
        'status' => AutoScheduleItemStatus::class,
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'skor' => 'float',
        'detail_skor' => 'array',
    ];

    public function run(): BelongsTo
    {
        return $this->belongsTo(AutoScheduleRun::class, 'auto_schedule_run_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
