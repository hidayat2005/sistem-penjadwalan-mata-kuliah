<?php

declare(strict_types=1);

namespace App\Contracts\Services;

interface DashboardServiceInterface
{
    public function getStatistics(): array;
    public function getRoomStatusSummary(): array;
    public function getTodaySchedule(int $userId = null): array;
    public function getAcademicActivities(): array;
    public function getWeeklyRoomUsage(): array;
    public function getLatestAnnouncements(int $limit = 3): array;
    public function getRecentActivity(int $limit = 3): array;
    public function getSemesterStatistics(): array;
    public function getMiniCalendar(): array;
    public function getRoomPulses(): array;
    public function getActiveSemesterInfo(): array;
}