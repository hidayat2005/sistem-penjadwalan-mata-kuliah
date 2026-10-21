<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('histori_jadwal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained('schedules')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedSmallInteger('versi')->default(1);
            $table->json('data_lama')->nullable(); // snapshot sebelum perubahan
            $table->json('data_baru')->nullable();  // snapshot sesudah perubahan
            $table->enum('aksi', ['Dibuat', 'Diubah', 'Dihapus', 'Dipublikasi', 'RekomEnditsi'])->default('Dibuat');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('histori_jadwal');
    }
};
