<?php

declare(strict_types=1);

namespace App\Http\Controllers\Course;

use App\Contracts\Services\CourseServiceInterface;
use App\Contracts\Services\StudyProgramServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;

class CourseController extends Controller
{
    public function __construct(
        protected CourseServiceInterface $courseService,
        protected StudyProgramServiceInterface $studyProgramService,
    ) {}

    public function index()
    {
        $courses = $this->courseService->getAllCourses();
        return view('course.index', compact('courses'));
    }

    public function create()
    {
        $studyPrograms = $this->studyProgramService->getAllStudyPrograms();
        return view('course.create', compact('studyPrograms'));
    }

    public function store(StoreCourseRequest $request)
    {
        $this->courseService->create($request->validated());
        return redirect()->route('courses.index')
            ->with('success', 'Mata kuliah berhasil ditambahkan');
    }

    public function edit(int $id)
    {
        $course = $this->courseService->findById($id);
        $studyPrograms = $this->studyProgramService->getAllStudyPrograms();
        abort_if(!$course, 404);
        return view('course.edit', compact('course', 'studyPrograms'));
    }

    public function update(UpdateCourseRequest $request, int $id)
    {
        $this->courseService->update($id, $request->validated());
        return redirect()->route('courses.index')
            ->with('success', 'Mata kuliah berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        $this->courseService->delete($id);
        return redirect()->route('courses.index')
            ->with('success', 'Mata kuliah berhasil dihapus');
    }
}