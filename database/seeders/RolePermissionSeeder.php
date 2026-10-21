<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Roles
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $dosen = Role::firstOrCreate(['name' => 'dosen', 'guard_name' => 'web']);
        $mahasiswa = Role::firstOrCreate(['name' => 'mahasiswa', 'guard_name' => 'web']);

        // Create Permissions - Dashboard
        Permission::firstOrCreate(['name' => 'dashboard.view', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'dashboard.export', 'guard_name' => 'web']);

        // Academic Scheduling
        Permission::firstOrCreate(['name' => 'schedule.view-any', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'schedule.view', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'schedule.create', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'schedule.update', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'schedule.delete', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'schedule.export', 'guard_name' => 'web']);

        // Academic Calendar
        Permission::firstOrCreate(['name' => 'calendar.view-any', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'calendar.view', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'calendar.create', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'calendar.update', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'calendar.delete', 'guard_name' => 'web']);

        // Exam Scheduling
        Permission::firstOrCreate(['name' => 'exam.view-any', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'exam.view', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'exam.create', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'exam.update', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'exam.delete', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'exam.export', 'guard_name' => 'web']);

        // Lecturer Schedule
        Permission::firstOrCreate(['name' => 'lecturer-schedule.view-any', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'lecturer-schedule.view', 'guard_name' => 'web']);

        // Student Schedule
        Permission::firstOrCreate(['name' => 'student-schedule.view', 'guard_name' => 'web']);

        // Course Management
        Permission::firstOrCreate(['name' => 'course.view-any', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'course.view', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'course.create', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'course.update', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'course.delete', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'course.import', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'course.export', 'guard_name' => 'web']);

        // Room Management
        Permission::firstOrCreate(['name' => 'room.view-any', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'room.view', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'room.create', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'room.update', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'room.delete', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'room.export', 'guard_name' => 'web']);

        // Room Status
        Permission::firstOrCreate(['name' => 'room-status.view', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'room-status.finder', 'guard_name' => 'web']);

        // Announcement
        Permission::firstOrCreate(['name' => 'announcement.view-any', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'announcement.view', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'announcement.create', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'announcement.update', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'announcement.delete', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'announcement.publish', 'guard_name' => 'web']);

        // Notification
        Permission::firstOrCreate(['name' => 'notification.view', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'notification.read', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'notification.delete', 'guard_name' => 'web']);

        // Reporting
        Permission::firstOrCreate(['name' => 'report.view', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'report.export', 'guard_name' => 'web']);

        // Profile
        Permission::firstOrCreate(['name' => 'profile.view', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'profile.update', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'profile.change-password', 'guard_name' => 'web']);

        // Settings
        Permission::firstOrCreate(['name' => 'settings.view', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'settings.update', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'settings.backup', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'settings.restore', 'guard_name' => 'web']);

        // User Management
        Permission::firstOrCreate(['name' => 'user.view-any', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'user.view', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'user.create', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'user.update', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'user.delete', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'user.assign-role', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'user.remove-role', 'guard_name' => 'web']);

        // Audit Log
        Permission::firstOrCreate(['name' => 'audit-log.view', 'guard_name' => 'web']);

        // Assign Permissions to Roles
        // Admin - All Permissions
        $admin->givePermissionTo(Permission::all());

        // Dosen
        $dosen->givePermissionTo([
            'dashboard.view',
            'schedule.view-any', 'schedule.view',
            'calendar.view-any', 'calendar.view',
            'exam.view-any', 'exam.view',
            'lecturer-schedule.view-any', 'lecturer-schedule.view',
            'student-schedule.view',
            'course.view-any', 'course.view',
            'room.view-any', 'room.view',
            'room-status.view',
            'announcement.view-any', 'announcement.view',
            'notification.view', 'notification.read',
            'profile.view', 'profile.update', 'profile.change-password',
        ]);

        // Mahasiswa
        $mahasiswa->givePermissionTo([
            'dashboard.view',
            'calendar.view-any', 'calendar.view',
            'exam.view-any', 'exam.view',
            'student-schedule.view',
            'course.view-any', 'course.view',
            'room-status.view',
            'announcement.view-any', 'announcement.view',
            'notification.view', 'notification.read',
            'profile.view', 'profile.update', 'profile.change-password',
        ]);

        $this->command->info('Roles and Permissions created successfully!');
    }
}