<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekomendasiJadwal extends Model
{
    protected $table = 'rekomendasi_jadwal';

    protected $fillable = [
        'schedule_id',
        'konflik_id',
        'ruang_alternatif_id',
        'hari_alternatif',
        'jam_mulai_alternatif',
        'jam_selesai_alternatif',
        'skor',
        'detail_skor',
        'alasan',
        'urutan',
        'status_pilihan',
    ];

    protected $casts = [
        'detail_skor'           => 'array',
        'skor'                  => 'float',
        'jam_mulai_alternatif'  => 'datetime:H:i',
        'jam_selesai_alternatif' => 'datetime:H:i',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }

    public function konflik(): BelongsTo
    {
        return $this->belongsTo(KonflikJadwal::class, 'konflik_id');
    }

    public function ruangAlternatif(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'ruang_alternatif_id');
    }

    // Scope: hanya yang masih menunggu
    public function scopeMenunggu($query)
    {
        return $query->where('status_pilihan', 'Menunggu');
    }

    // Label bintang berdasarkan skor
    public function getBintangAttribute(): string
    {
        return match(true) {
            $this->skor >= 80 => '★★★★★',
            $this->skor >= 60 => '★★★★☆',
            $this->skor >= 40 => '★★★☆☆',
            $this->skor >= 20 => '★★☆☆☆',
            default           => '★☆☆☆☆',
        };
    }
}
