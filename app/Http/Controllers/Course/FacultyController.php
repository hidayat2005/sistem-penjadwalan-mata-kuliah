<?php

declare(strict_types=1);

namespace App\Http\Controllers\Course;

use App\Contracts\Services\FacultyServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Faculty\StoreFacultyRequest;
use App\Http\Requests\Faculty\UpdateFacultyRequest;

class FacultyController extends Controller
{
    public function __construct(
        protected FacultyServiceInterface $facultyService,
    ) {}

    public function index()
    {
        $faculties = $this->facultyService->getAllFaculties();
        return view('faculty.index', compact('faculties'));
    }

    public function create()
    {
        return view('faculty.create');
    }

    public function store(StoreFacultyRequest $request)
    {
        $this->facultyService->create($request->validated());
        return redirect()->route('faculties.index')
            ->with('success', 'Fakultas berhasil ditambahkan');
    }

    public function show(int $id)
    {
        $faculty = $this->facultyService->findById($id);
        abort_if(!$faculty, 404);
        return view('faculty.show', compact('faculty'));
    }

    public function edit(int $id)
    {
        $faculty = $this->facultyService->findById($id);
        abort_if(!$faculty, 404);
        return view('faculty.edit', compact('faculty'));
    }

    public function update(UpdateFacultyRequest $request, int $id)
    {
        $this->facultyService->update($id, $request->validated());
        return redirect()->route('faculties.index')
            ->with('success', 'Fakultas berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        $this->facultyService->delete($id);
        return redirect()->route('faculties.index')
            ->with('success', 'Fakultas berhasil dihapus');
    }
}