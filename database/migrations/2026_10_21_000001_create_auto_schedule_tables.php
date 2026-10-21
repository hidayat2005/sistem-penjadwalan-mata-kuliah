<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auto_schedule_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('status', ['Preview', 'Saved', 'Discarded'])->default('Preview');
            $table->boolean('replace_existing')->default(false);
            $table->unsignedInteger('total_courses')->default(0);
            $table->unsignedInteger('scheduled_count')->default(0);
            $table->unsignedInteger('failed_count')->default(0);
            $table->unsignedInteger('replaced_count')->default(0);
            $table->unsignedInteger('duration_ms')->default(0);
            $table->json('summary')->nullable();
            $table->timestamps();
        });

        Schema::create('auto_schedule_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('auto_schedule_run_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lecturer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('room_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('status', ['Terjadwal', 'Gagal'])->default('Gagal');
            $table->string('day', 10)->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('class_name', 10)->nullable();
            $table->decimal('skor', 5, 2)->nullable();
            $table->json('detail_skor')->nullable();
            $table->text('alasan_gagal')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auto_schedule_items');
        Schema::dropIfExists('auto_schedule_runs');
    }
};
