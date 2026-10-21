<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekomendasi_jadwal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained('schedules')->cascadeOnDelete();
            $table->foreignId('konflik_id')->nullable()->constrained('konflik_jadwal')->nullOnDelete();

            // Alternatif ruangan (nullable jika hanya hari/jam yang berubah)
            $table->foreignId('ruang_alternatif_id')->nullable()->constrained('rooms')->nullOnDelete();

            // Alternatif waktu
            $table->enum('hari_alternatif', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'])->nullable();
            $table->time('jam_mulai_alternatif')->nullable();
            $table->time('jam_selesai_alternatif')->nullable();

            // Hasil scoring Greedy
            $table->decimal('skor', 5, 2)->default(0);
            $table->json('detail_skor')->nullable(); // breakdown per kriteria
            $table->text('alasan');

            // Urutan rekomendasi (1 = terbaik)
            $table->unsignedTinyInteger('urutan')->default(1);

            $table->enum('status_pilihan', ['Menunggu', 'Dipilih', 'Ditolak'])->default('Menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekomendasi_jadwal');
    }
};
