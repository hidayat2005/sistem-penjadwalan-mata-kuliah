<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'course_id',
        'lecturer_id',
        'room_id',
        'semester_id',
        'day',
        'start_time',
        'end_time',
        'class_name',
        'status',
        'notes',
        'publikasi_status',
        'published_by',
        'published_at',
    ];

    protected $casts = [
        'start_time'   => 'datetime:H:i',
        'end_time'     => 'datetime:H:i',
        'published_at' => 'datetime',
    ];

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

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'schedule_student')
            ->withTimestamps();
    }

    public function publishedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    public function konflikJadwal()
    {
        return $this->hasMany(KonflikJadwal::class, 'schedule_id');
    }

    public function rekomendasiJadwal()
    {
        return $this->hasMany(RekomendasiJadwal::class, 'schedule_id');
    }

    public function historiJadwal()
    {
        return $this->hasMany(HistoriJadwal::class, 'schedule_id');
    }

    // Cek apakah jadwal ini punya konflik aktif
    public function getHasActiveConflictAttribute(): bool
    {
        return $this->konflikJadwal()->where('status_konflik', 'Terdeteksi')->exists();
    }
}