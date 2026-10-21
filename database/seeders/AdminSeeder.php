<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@smartacademic.id'],
            [
                'name' => 'Admin Akademik',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $this->markVerified($admin);
        $admin->assignRole('admin');


        // Create Sample Dosen
        $dosen = User::firstOrCreate(
            ['email' => 'andi.wijaya@smartacademic.id'],
            [
                'name' => 'Dr. Andi Wijaya',
                'password' => Hash::make('password'),
                'nidn' => '0012345678',
                'is_active' => true,
            ]
        );
        $this->markVerified($dosen);
        $dosen->assignRole('dosen');

        // Create Sample Mahasiswa
        $mahasiswa = User::firstOrCreate(
            ['email' => 'ahmad.rizky@smartacademic.id'],
            [
                'name' => 'Ahmad Rizky',
                'password' => Hash::make('password'),
                'nim' => '2101234567',
                'is_active' => true,
            ]
        );
        $this->markVerified($mahasiswa);
        $mahasiswa->assignRole('mahasiswa');

        $this->command->info('Admin users created successfully!');
        $this->command->info('Login credentials:');
        $this->command->info('Admin: admin@smartacademic.id / password');
        $this->command->info('Dosen: andi.wijaya@smartacademic.id / password');
        $this->command->info('Mahasiswa: ahmad.rizky@smartacademic.id / password');
    }

    /**
     * Tandai akun demo terverifikasi agar lolos middleware `verified` pada /dashboard.
     * Hanya diisi bila masih kosong — akun lama yang sudah terverifikasi tidak diubah.
     */
    private function markVerified(User $user): void
    {
        if ($user->email_verified_at === null) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }
    }
}