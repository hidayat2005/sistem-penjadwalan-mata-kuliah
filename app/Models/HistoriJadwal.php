<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriJadwal extends Model
{
    protected $table = 'histori_jadwal';

    protected $fillable = [
        'schedule_id',
        'user_id',
        'versi',
        'data_lama',
        'data_baru',
        'aksi',
        'keterangan',
    ];

    protected $casts = [
        'data_lama' => 'array',
        'data_baru' => 'array',
        'versi'     => 'integer',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
