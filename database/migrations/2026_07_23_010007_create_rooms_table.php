<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('building_id')->constrained()->cascadeOnDelete();
            $table->string('name', 50);
            $table->string('code', 20)->unique();
            $table->tinyInteger('floor')->default(1);
            $table->integer('capacity');
            $table->enum('type', ['Kelas', 'Laboratorium', 'Auditorium'])->default('Kelas');
            $table->json('facilities')->nullable();
            $table->enum('status', ['Tersedia', 'Dipakai', 'Maintenance'])->default('Tersedia');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};