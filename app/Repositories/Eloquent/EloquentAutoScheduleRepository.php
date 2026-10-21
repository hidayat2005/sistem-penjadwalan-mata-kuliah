<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\AutoScheduleRepositoryInterface;
use App\Models\AutoScheduleItem;
use App\Models\AutoScheduleRun;
use Illuminate\Database\Eloquent\Collection;

class EloquentAutoScheduleRepository implements AutoScheduleRepositoryInterface
{
    public function __construct(
        protected AutoScheduleRun $run,
        protected AutoScheduleItem $item,
    ) {}

    public function createRun(array $data): AutoScheduleRun
    {
        return $this->run->create($data);
    }

    public function addItem(AutoScheduleRun $run, array $data): AutoScheduleItem
    {
        return $run->items()->create($data);
    }

    public function findRun(int $id): ?AutoScheduleRun
    {
        return $this->run->with(['semester.academicYear', 'user'])->find($id);
    }

    public function findRunWithItems(int $id): ?AutoScheduleRun
    {
        return $this->run->with([
            'semester.academicYear',
            'user',
            'items.course.studyProgram',
            'items.lecturer',
            'items.room',
        ])->find($id);
    }

    public function updateRun(AutoScheduleRun $run, array $data): AutoScheduleRun
    {
        $run->update($data);

        return $run->refresh();
    }

    public function latestRuns(int $limit = 10): Collection
    {
        return $this->run->with(['semester.academicYear', 'user'])
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }
}
