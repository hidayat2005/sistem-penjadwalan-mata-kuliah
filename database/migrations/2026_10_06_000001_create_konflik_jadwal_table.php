<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konflik_jadwal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained('schedules')->cascadeOnDelete();
            $table->enum('jenis_konflik', ['Dosen', 'Ruangan', 'Waktu']);
            $table->text('deskripsi');
            $table->enum('status_konflik', ['Terdeteksi', 'Diselesaikan', 'Diabaikan'])->default('Terdeteksi');
            $table->foreignId('conflicting_schedule_id')->nullable()->constrained('schedules')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konflik_jadwal');
    }
};
