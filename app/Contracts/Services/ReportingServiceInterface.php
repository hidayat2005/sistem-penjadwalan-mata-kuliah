<?php

declare(strict_types=1);

namespace App\Contracts\Services;

interface ReportingServiceInterface
{
    public function getStatistics(): array;
    public function getScheduleStatistics(): array;
    public function getRoomUsageStatistics(): array;
    public function getTeachingLoadStatistics(): array;
}