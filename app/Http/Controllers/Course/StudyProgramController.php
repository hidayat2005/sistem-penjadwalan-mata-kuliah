<?php

declare(strict_types=1);

namespace App\Http\Controllers\Course;

use App\Contracts\Services\FacultyServiceInterface;
use App\Contracts\Services\StudyProgramServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\StudyProgram\StoreStudyProgramRequest;
use App\Http\Requests\StudyProgram\UpdateStudyProgramRequest;

class StudyProgramController extends Controller
{
    public function __construct(
        protected StudyProgramServiceInterface $studyProgramService,
        protected FacultyServiceInterface $facultyService,
    ) {}

    public function index()
    {
        $studyPrograms = $this->studyProgramService->getAllStudyPrograms();
        return view('study-program.index', compact('studyPrograms'));
    }

    public function create()
    {
        $faculties = $this->facultyService->getActiveFaculties();
        return view('study-program.create', compact('faculties'));
    }

    public function store(StoreStudyProgramRequest $request)
    {
        $this->studyProgramService->create($request->validated());
        return redirect()->route('study-programs.index')
            ->with('success', 'Program studi berhasil ditambahkan');
    }

    public function edit(int $id)
    {
        $studyProgram = $this->studyProgramService->findById($id);
        $faculties = $this->facultyService->getActiveFaculties();
        abort_if(!$studyProgram, 404);
        return view('study-program.edit', compact('studyProgram', 'faculties'));
    }

    public function update(UpdateStudyProgramRequest $request, int $id)
    {
        $this->studyProgramService->update($id, $request->validated());
        return redirect()->route('study-programs.index')
            ->with('success', 'Program studi berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        $this->studyProgramService->delete($id);
        return redirect()->route('study-programs.index')
            ->with('success', 'Program studi berhasil dihapus');
    }
}