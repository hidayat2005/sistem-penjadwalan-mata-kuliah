<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dashboard;

use App\Contracts\Services\DashboardServiceInterface;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardServiceInterface $dashboardService,
    ) {}

    public function index()
    {
        $user = auth()->user();
        $role = $user->getRoleNames()->first();

        $statistics = $this->dashboardService->getStatistics();
        $roomStatus = $this->dashboardService->getRoomStatusSummary();
        $todaySchedule = $this->dashboardService->getTodaySchedule();
        $weeklyUsage = $this->dashboardService->getWeeklyRoomUsage();
        $announcements = $this->dashboardService->getLatestAnnouncements();
        $recentActivity = $this->dashboardService->getRecentActivity();
        $semesterStats = $this->dashboardService->getSemesterStatistics();
        $miniCalendar = $this->dashboardService->getMiniCalendar();
        $roomPulses = $this->dashboardService->getRoomPulses();
        $activeSemester = $this->dashboardService->getActiveSemesterInfo();

        return view('dashboard.index', compact(
            'user', 'role', 'statistics', 'roomStatus', 'todaySchedule',
            'weeklyUsage', 'announcements',
            'recentActivity', 'semesterStats', 'miniCalendar', 'roomPulses',
            'activeSemester'
        ));
    }
}
