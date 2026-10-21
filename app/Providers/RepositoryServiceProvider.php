<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\Repositories\AnnouncementRepositoryInterface;
use App\Contracts\Repositories\AutoScheduleRepositoryInterface;
use App\Contracts\Repositories\NotificationRepositoryInterface;
use App\Contracts\Repositories\AcademicCalendarRepositoryInterface;
use App\Contracts\Repositories\AcademicYearRepositoryInterface;
use App\Contracts\Repositories\BuildingRepositoryInterface;
use App\Contracts\Repositories\CourseRepositoryInterface;
use App\Contracts\Repositories\FacultyRepositoryInterface;
use App\Contracts\Repositories\RoomRepositoryInterface;
use App\Contracts\Repositories\ScheduleRepositoryInterface;
use App\Contracts\Repositories\SemesterRepositoryInterface;
use App\Contracts\Repositories\StudyProgramRepositoryInterface;
use App\Contracts\Repositories\UserRepositoryInterface;
use App\Contracts\Services\AnnouncementServiceInterface;
use App\Contracts\Services\AutoScheduleServiceInterface;
use App\Contracts\Services\AcademicCalendarServiceInterface;
use App\Contracts\Services\NotificationServiceInterface;
use App\Contracts\Services\ReportingServiceInterface;
use App\Contracts\Services\SettingsServiceInterface;
use App\Contracts\Services\AcademicYearServiceInterface;
use App\Contracts\Services\BuildingServiceInterface;
use App\Contracts\Services\CourseServiceInterface;
use App\Contracts\Services\DashboardServiceInterface;
use App\Contracts\Services\FacultyServiceInterface;
use App\Contracts\Services\RoomServiceInterface;
use App\Contracts\Services\ScheduleServiceInterface;
use App\Contracts\Services\StudyProgramServiceInterface;
use App\Repositories\Eloquent\EloquentAnnouncementRepository;
use App\Repositories\Eloquent\EloquentAutoScheduleRepository;
use App\Repositories\Eloquent\EloquentNotificationRepository;
use App\Repositories\Eloquent\EloquentAcademicCalendarRepository;
use App\Repositories\Eloquent\EloquentAcademicYearRepository;
use App\Repositories\Eloquent\EloquentBuildingRepository;
use App\Repositories\Eloquent\EloquentCourseRepository;
use App\Repositories\Eloquent\EloquentFacultyRepository;
use App\Repositories\Eloquent\EloquentRoomRepository;
use App\Repositories\Eloquent\EloquentScheduleRepository;
use App\Repositories\Eloquent\EloquentStudyProgramRepository;
use App\Repositories\Eloquent\EloquentUserRepository;
use App\Services\Academic\AcademicYearService;
use App\Services\Academic\AutoScheduleService;
use App\Services\Academic\ScheduleService;
use App\Services\Academic\StudyProgramService;
use App\Services\Announcement\AnnouncementService;
use App\Services\Calendar\AcademicCalendarService;
use App\Services\Course\CourseService;
use App\Services\Dashboard\DashboardService;
use App\Services\Faculty\FacultyService;
use App\Services\Notification\NotificationService;
use App\Services\Reporting\ReportingService;
use App\Services\Room\BuildingService;
use App\Services\Room\RoomService;
use App\Services\Academic\GreedySchedulingService;
use App\Services\Settings\SettingsService;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
        $this->app->bind(FacultyRepositoryInterface::class, EloquentFacultyRepository::class);
        $this->app->bind(StudyProgramRepositoryInterface::class, EloquentStudyProgramRepository::class);
        $this->app->bind(AcademicYearRepositoryInterface::class, EloquentAcademicYearRepository::class);
        $this->app->bind(BuildingRepositoryInterface::class, EloquentBuildingRepository::class);
        $this->app->bind(RoomRepositoryInterface::class, EloquentRoomRepository::class);
        $this->app->bind(CourseRepositoryInterface::class, EloquentCourseRepository::class);
        $this->app->bind(AnnouncementRepositoryInterface::class, EloquentAnnouncementRepository::class);
        $this->app->bind(AcademicCalendarRepositoryInterface::class, EloquentAcademicCalendarRepository::class);
        $this->app->bind(NotificationRepositoryInterface::class, EloquentNotificationRepository::class);
        $this->app->bind(ScheduleRepositoryInterface::class, EloquentScheduleRepository::class);
        $this->app->bind(AutoScheduleRepositoryInterface::class, EloquentAutoScheduleRepository::class);

        $this->app->bind(DashboardServiceInterface::class, DashboardService::class);
        $this->app->bind(AnnouncementServiceInterface::class, AnnouncementService::class);
        $this->app->bind(NotificationServiceInterface::class, NotificationService::class);
        $this->app->bind(ReportingServiceInterface::class, ReportingService::class);
        $this->app->bind(SettingsServiceInterface::class, SettingsService::class);
        $this->app->bind(FacultyServiceInterface::class, FacultyService::class);
        $this->app->bind(StudyProgramServiceInterface::class, StudyProgramService::class);
        $this->app->bind(AcademicYearServiceInterface::class, AcademicYearService::class);
        $this->app->bind(BuildingServiceInterface::class, BuildingService::class);
        $this->app->bind(RoomServiceInterface::class, RoomService::class);
        $this->app->bind(CourseServiceInterface::class, CourseService::class);
        $this->app->bind(AcademicCalendarServiceInterface::class, AcademicCalendarService::class);
        $this->app->bind(ScheduleServiceInterface::class, ScheduleService::class);
        $this->app->bind(AutoScheduleServiceInterface::class, AutoScheduleService::class);

        // Greedy Scheduling — tidak membutuhkan interface (concrete binding)
        $this->app->singleton(GreedySchedulingService::class, GreedySchedulingService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}