<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Contracts\Repositories\CourseRepositoryInterface;
use App\Models\Course;
use Illuminate\Database\Eloquent\Collection;

class EloquentCourseRepository implements CourseRepositoryInterface
{
    public function __construct(protected Course $model) {}

    public function findById(int $id): ?Course
    {
        return $this->model->with('studyProgram')->find($id);
    }

    public function findByCode(string $code): ?Course
    {
        return $this->model->where('code', $code)->first();
    }

    public function create(array $data): Course
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Course
    {
        $course = $this->model->findOrFail($id);
        $course->update($data);
        return $course;
    }

    public function delete(int $id): bool
    {
        $course = $this->model->findOrFail($id);
        return $course->delete();
    }

    public function getActiveCourses(): Collection
    {
        return $this->model->where('status', 'Aktif')
            ->with('studyProgram')
            ->get();
    }

    public function getAllCourses(): Collection
    {
        return $this->model->with('studyProgram')->get();
    }
}