<?php

declare(strict_types=1);

namespace App\Http\Controllers\Reporting;

use App\Contracts\Services\ReportingServiceInterface;
use App\Http\Controllers\Controller;

class ReportingController extends Controller
{
    public function __construct(protected ReportingServiceInterface $reportingService) {}

    public function index()
    {
        $statistics = $this->reportingService->getStatistics();
        $scheduleStats = $this->reportingService->getScheduleStatistics();
        $roomStats = $this->reportingService->getRoomUsageStatistics();
        $teachingLoad = $this->reportingService->getTeachingLoadStatistics();

        return view('reporting.index', compact('statistics', 'scheduleStats', 'roomStats', 'teachingLoad'));
    }
}