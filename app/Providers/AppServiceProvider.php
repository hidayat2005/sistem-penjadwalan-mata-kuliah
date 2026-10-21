<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Models\AuditLog;
use App\Models\Building;
use App\Models\Course;
use App\Models\Faculty;
use App\Models\Notification;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Semester;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            if (!Auth::check()) {
                $view->with('unreadNotificationCount', 0);
                $view->with('activeSemester', null);
                return;
            }

            $userId = Auth::id();
            $unreadCount = Notification::where('user_id', $userId)->whereNull('read_at')->count();
            $activeSemester = Semester::with('academicYear')->where('is_active', true)->first();

            $view->with('unreadNotificationCount', $unreadCount);
            $view->with('activeSemester', $activeSemester);
        });

        $entities = [
            Schedule::class => 'Jadwal',
            Room::class => 'Ruangan',
            Course::class => 'Mata Kuliah',
            Announcement::class => 'Pengumuman',
            Building::class => 'Gedung',
            Faculty::class => 'Fakultas',
        ];

        foreach ($entities as $class => $label) {
            $class::created(function ($model) use ($label) {
                $name = $model instanceof Schedule
                    ? ($model->course?->name ?? '#' . $model->id)
                    : ($model->name ?? $model->title ?? '#' . $model->id);
                AuditLog::create([
                    'user_id' => auth()->id(),
                    'action' => 'menambahkan',
                    'entity_type' => $label,
                    'entity_id' => $model->id,
                    'new_values' => ['name' => $name],
                ]);
            });

            $class::updated(function ($model) use ($label) {
                if (count($model->getChanges()) === 0) return;
                $name = $model instanceof Schedule
                    ? ($model->course?->name ?? '#' . $model->id)
                    : ($model->name ?? $model->title ?? '#' . $model->id);
                AuditLog::create([
                    'user_id' => auth()->id(),
                    'action' => 'memperbarui',
                    'entity_type' => $label,
                    'entity_id' => $model->id,
                    'new_values' => ['name' => $name],
                ]);
            });

            $class::deleted(function ($model) use ($label) {
                $name = $model instanceof Schedule
                    ? ($model->course?->name ?? '#' . $model->id)
                    : ($model->name ?? $model->title ?? '#' . $model->id);
                AuditLog::create([
                    'user_id' => auth()->id(),
                    'action' => 'menghapus',
                    'entity_type' => $label,
                    'entity_id' => $model->id,
                    'new_values' => ['name' => $name],
                ]);
            });
        }
    }
}
