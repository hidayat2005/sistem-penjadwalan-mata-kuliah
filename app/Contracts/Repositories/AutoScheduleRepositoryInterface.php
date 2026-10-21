<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\AutoScheduleItem;
use App\Models\AutoScheduleRun;
use Illuminate\Database\Eloquent\Collection;

interface AutoScheduleRepositoryInterface
{
    public function createRun(array $data): AutoScheduleRun;

    public function addItem(AutoScheduleRun $run, array $data): AutoScheduleItem;

    public function findRun(int $id): ?AutoScheduleRun;

    public function findRunWithItems(int $id): ?AutoScheduleRun;

    public function updateRun(AutoScheduleRun $run, array $data): AutoScheduleRun;

    public function latestRuns(int $limit = 10): Collection;
}
