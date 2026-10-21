<?php

use App\Http\Controllers\Course\FacultyController;
use App\Http\Controllers\Announcement\AnnouncementController;
use App\Http\Controllers\Dashboard\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/search', [\App\Http\Controllers\SearchController::class, 'index'])
    ->middleware('auth')
    ->name('search');

// === ADMIN ONLY: master data + operasi tulis penjadwalan (G5) ===
// Didaftarkan SEBELUM route baca agar `schedules/create` tidak tertangkap
// oleh `schedules/{schedule}` (show).
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Master Data
    Route::resource('faculties', FacultyController::class)->except(['show']);
    Route::resource('study-programs', \App\Http\Controllers\Course\StudyProgramController::class)->except(['show']);
    Route::resource('academic-years', \App\Http\Controllers\Academic\AcademicYearController::class)->except(['show']);
    Route::resource('buildings', \App\Http\Controllers\Room\BuildingController::class)->except(['show']);
    Route::resource('rooms', \App\Http\Controllers\Room\RoomController::class)->except(['show']);
    Route::resource('courses', \App\Http\Controllers\Course\CourseController::class)->except(['show']);

    // Academic Scheduling - operasi tulis
    Route::resource('schedules', \App\Http\Controllers\Academic\ScheduleController::class)->except(['index', 'show']);
    Route::get('schedules/{schedule}/conflict', [\App\Http\Controllers\Academic\ScheduleController::class, 'conflict'])
        ->name('schedules.conflict');
    Route::post('schedules/{schedule}/apply-recommendation', [\App\Http\Controllers\Academic\ScheduleController::class, 'applyRecommendation'])
        ->name('schedules.apply-recommendation');
    Route::post('schedules/{schedule}/publish', [\App\Http\Controllers\Academic\ScheduleController::class, 'publish'])
        ->name('schedules.publish');

    // Penyusunan Jadwal Otomatis (preview -> persetujuan admin)
    Route::get('auto-schedule', [\App\Http\Controllers\Academic\AutoScheduleController::class, 'index'])
        ->name('auto-schedule.index');
    Route::post('auto-schedule', [\App\Http\Controllers\Academic\AutoScheduleController::class, 'run'])
        ->name('auto-schedule.run');
    Route::get('auto-schedule/{run}', [\App\Http\Controllers\Academic\AutoScheduleController::class, 'show'])
        ->whereNumber('run')
        ->name('auto-schedule.show');
    Route::get('auto-schedule/{run}/export', [\App\Http\Controllers\Academic\AutoScheduleController::class, 'export'])
        ->whereNumber('run')
        ->name('auto-schedule.export');
    Route::post('auto-schedule/{run}/approve', [\App\Http\Controllers\Academic\AutoScheduleController::class, 'approve'])
        ->whereNumber('run')
        ->name('auto-schedule.approve');
    Route::post('auto-schedule/{run}/discard', [\App\Http\Controllers\Academic\AutoScheduleController::class, 'discard'])
        ->whereNumber('run')
        ->name('auto-schedule.discard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::delete('/profile/avatar', [\App\Http\Controllers\ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');

    // Jadwal - baca (semua user terautentikasi; filter visibilitas di controller)
    Route::resource('schedules', \App\Http\Controllers\Academic\ScheduleController::class)->only(['index', 'show']);

    // Academic Calendar
    Route::resource('calendar', \App\Http\Controllers\Calendar\CalendarController::class)->except(['create', 'show', 'edit']);

    // Notifications (tidak ada fitur hapus; hanya daftar + tandai dibaca)
    Route::get('notifications', [\App\Http\Controllers\Notification\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{notification}/mark-read', [\App\Http\Controllers\Notification\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('notifications/mark-all-read', [\App\Http\Controllers\Notification\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');

    // Announcements
    Route::resource('announcements', AnnouncementController::class)->except(['show']);

    // Reporting
    Route::get('/reports', [\App\Http\Controllers\Reporting\ReportingController::class, 'index'])
        ->middleware('role:admin')
        ->name('reports.index');

    // Settings
    Route::get('/settings', [\App\Http\Controllers\Settings\SettingsController::class, 'index'])
        ->middleware('role:admin')
        ->name('settings.index');

    Route::put('/settings', [\App\Http\Controllers\Settings\SettingsController::class, 'update'])
        ->middleware('role:admin')
        ->name('settings.update');
});

require __DIR__.'/auth.php';
