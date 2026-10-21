<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            // Ubah status menjadi 3 state sesuai Activity Diagram
            $table->enum('publikasi_status', ['Draft', 'Final', 'Dipublikasi'])->default('Draft')->after('status');
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete()->after('publikasi_status');
            $table->timestamp('published_at')->nullable()->after('published_by');
        });
    }

    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropConstrainedForeignId('published_by');
            $table->dropColumn(['publikasi_status', 'published_at']);
        });
    }
};
