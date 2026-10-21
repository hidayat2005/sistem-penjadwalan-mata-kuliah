<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KonflikJadwal extends Model
{
    protected $table = 'konflik_jadwal';

    protected $fillable = [
        'schedule_id',
        'jenis_konflik',
        'deskripsi',
        'status_konflik',
        'conflicting_schedule_id',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }

    public function conflictingSchedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class, 'conflicting_schedule_id');
    }

    public function rekomendasi()
    {
        return $this->hasMany(RekomendasiJadwal::class, 'konflik_id');
    }

    // Scope: hanya konflik yang belum diselesaikan
    public function scopeAktif($query)
    {
        return $query->where('status_konflik', 'Terdeteksi');
    }
}
