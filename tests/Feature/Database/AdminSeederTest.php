<?php

declare(strict_types=1);

namespace Tests\Feature\Database;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_seeder_membuat_akun_admin_terverifikasi_dengan_role_admin(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $this->seed(AdminSeeder::class);

        $admin = User::where('email', 'admin@smartacademic.id')->firstOrFail();

        $this->assertNotNull($admin->email_verified_at, 'Akun admin hasil seeder harus sudah terverifikasi.');
        $this->assertTrue($admin->hasRole('admin'));
        $this->assertTrue($admin->is_active);
        $this->assertTrue(Hash::check('password', $admin->password));
    }

    public function test_admin_seeder_menbackfill_akun_lama_tanpa_menimpa_data_lain(): void
    {
        $this->seed(RolePermissionSeeder::class);

        // Akun lama sengaja tanpa verifikasi dan dengan password berbeda
        $existing = User::factory()->unverified()->create([
            'email'    => 'admin@smartacademic.id',
            'name'     => 'Admin Lama',
            'password' => Hash::make('password-lama'),
        ]);

        $this->seed(AdminSeeder::class);

        $existing->refresh();

        $this->assertNotNull($existing->email_verified_at, 'Akun lama harus di-backfill email_verified_at-nya.');
        $this->assertSame('Admin Lama', $existing->name, 'Nama akun lama tidak boleh ditimpa seeder.');
        $this->assertTrue(Hash::check('password-lama', $existing->password), 'Password akun lama tidak boleh ditimpa seeder.');
    }

    public function test_admin_seeder_tidak_mengubah_akun_yang_sudah_terverifikasi(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $verifiedAt = now()->subDays(3)->startOfSecond();
        $existing   = User::factory()->create([
            'email'             => 'admin@smartacademic.id',
            'email_verified_at' => $verifiedAt,
        ]);

        $this->seed(AdminSeeder::class);

        $existing->refresh();

        $this->assertTrue(
            $existing->email_verified_at->equalTo($verifiedAt),
            'email_verified_at akun yang sudah terverifikasi tidak boleh diubah.'
        );
    }

    public function test_dosen_dan_mahasiswa_sample_juga_terverifikasi(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $this->seed(AdminSeeder::class);

        $dosen     = User::where('email', 'andi.wijaya@smartacademic.id')->firstOrFail();
        $mahasiswa = User::where('email', 'ahmad.rizky@smartacademic.id')->firstOrFail();

        $this->assertNotNull($dosen->email_verified_at);
        $this->assertTrue($dosen->hasRole('dosen'));
        $this->assertNotNull($mahasiswa->email_verified_at);
        $this->assertTrue($mahasiswa->hasRole('mahasiswa'));
    }

    public function test_seluruh_user_hasil_database_seeder_terverifikasi(): void
    {
        $this->seed(DatabaseSeeder::class);

        $unverified = User::whereNull('email_verified_at')->count();

        $this->assertSame(0, $unverified, 'Tidak boleh ada user hasil seeder tanpa email_verified_at.');
        $this->assertGreaterThan(0, User::count());
    }

    public function test_admin_bisa_mengakses_dashboard_setelah_seeding(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@smartacademic.id')->firstOrFail();

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk();
    }

    public function test_user_tanpa_verifikasi_diarahkan_ke_halaman_verifikasi(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect(route('verification.notice'));
    }
}
