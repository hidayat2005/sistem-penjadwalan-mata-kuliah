<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lecturer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
            $table->enum('exam_type', ['UTS', 'UAS']);
            $table->enum('period', ['Ganjil', 'Genap']);
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('class_name', 10);
            $table->integer('participants')->default(0);
            $table->enum('status', ['Terjadwal', 'Selesai'])->default('Terjadwal');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_schedules');
    }
};