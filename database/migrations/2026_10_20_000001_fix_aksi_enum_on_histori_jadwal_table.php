<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Nilai enum yang benar untuk `histori_jadwal.aksi`.
     */
    private const VALUES = ['Dibuat', 'Diubah', 'Dihapus', 'Dipublikasi', 'Rekomendasi'];

    private const TYPO = 'RekomEnditsi';

    public function up(): void
    {
        // 1. Perluas enum agar nilai baru bisa ditulis (termasuk di MySQL strict mode).
        Schema::table('histori_jadwal', function (Blueprint $table) {
            $table->enum('aksi', [...self::VALUES, self::TYPO])
                ->default('Dibuat')
                ->change();
        });

        // 2. Pindahkan data lama yang memakai nilai typo.
        DB::table('histori_jadwal')
            ->where('aksi', self::TYPO)
            ->update(['aksi' => 'Rekomendasi']);

        // 3. Hapus nilai typo dari enum.
        Schema::table('histori_jadwal', function (Blueprint $table) {
            $table->enum('aksi', self::VALUES)
                ->default('Dibuat')
                ->change();
        });
    }

    public function down(): void
    {
        // Kembalikan skema lama; nilai data tidak dikembalikan ke typo.
        Schema::table('histori_jadwal', function (Blueprint $table) {
            $table->enum('aksi', [...self::VALUES, self::TYPO])
                ->default('Dibuat')
                ->change();
        });

        Schema::table('histori_jadwal', function (Blueprint $table) {
            $table->enum('aksi', ['Dibuat', 'Diubah', 'Dihapus', 'Dipublikasi', self::TYPO])
                ->default('Dibuat')
                ->change();
        });
    }
};
