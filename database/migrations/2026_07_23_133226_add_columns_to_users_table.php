<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Custom columns for Smart Academic system
            $table->string('avatar', 255)->nullable()->after('remember_token');
            $table->string('phone', 20)->nullable()->after('avatar');
            $table->string('nidn', 20)->nullable()->unique()->after('phone');
            $table->string('nim', 20)->nullable()->unique()->after('nidn');
            $table->boolean('is_active')->default(true)->after('nim');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
            $table->softDeletes()->after('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'avatar',
                'phone',
                'nidn',
                'nim',
                'is_active',
                'last_login_at',
                'deleted_at',
            ]);
        });
    }
};
