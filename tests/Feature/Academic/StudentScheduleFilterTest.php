<?php

declare(strict_types=1);

namespace Tests\Feature\Academic;

use App\Models\Course;
use App\Models\Schedule;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * R5 — Filter "jadwal saya" untuk mahasiswa harus memakai paritas semester
 * (Ganjil/Genap) dari relasi `schedule->semester`, bukan mencocokkan
 * `course->semester_number` dengan `student->semester`.
 */
class StudentScheduleFilterTest extends TestCase
{
    use RefreshDatabase;

    private function makeStudent(int $semester, StudyProgram $program): User
    {
        $user = User::factory()->create();
        $user->assignRole('mahasiswa');

        Student::factory()->create([
            'user_id' => $user->id,
            'study_program_id' => $program->id,
            'semester' => $semester,
        ]);

        return $user;
    }

    private function makePublishedSchedule(StudyProgram $program, int $courseSemester, int $semesterNumber): Schedule
    {
        $course = Course::factory()->create([
            'study_program_id' => $program->id,
            'semester_number' => $courseSemester,
            'status' => 'Aktif',
        ]);

        $semester = Semester::factory()->create(['number' => $semesterNumber]);

        return Schedule::factory()->create([
            'course_id' => $course->id,
            'semester_id' => $semester->id,
            'publikasi_status' => 'Dipublikasi',
        ]);
    }

    public function test_mahasiswa_melihat_jadwal_paritas_semester_sama_di_prodinya(): void
    {
        Role::firstOrCreate(['name' => 'mahasiswa', 'guard_name' => 'web']);

        $program = StudyProgram::factory()->create();
        $otherProgram = StudyProgram::factory()->create();

        $student = $this->makeStudent(semester: 3, program: $program);

        $ganggil = $this->makePublishedSchedule($program, courseSemester: 5, semesterNumber: 1);
        $genap = $this->makePublishedSchedule($program, courseSemester: 4, semesterNumber: 2);
        $lainProdi = $this->makePublishedSchedule($otherProgram, courseSemester: 5, semesterNumber: 1);

        $response = $this->actingAs($student)->get(route('schedules.index', ['filter' => 'my']));

        $response->assertOk();
        $response->assertSee($ganggil->course->name);
        $response->assertDontSee($genap->course->name);
        $response->assertDontSee($lainProdi->course->name);
    }

    public function test_mahasiswa_semester_genap_melihat_jadwal_genap_saja(): void
    {
        Role::firstOrCreate(['name' => 'mahasiswa', 'guard_name' => 'web']);

        $program = StudyProgram::factory()->create();
        $student = $this->makeStudent(semester: 2, program: $program);

        $ganggil = $this->makePublishedSchedule($program, courseSemester: 1, semesterNumber: 1);
        $genap = $this->makePublishedSchedule($program, courseSemester: 6, semesterNumber: 2);

        $response = $this->actingAs($student)->get(route('schedules.index', ['filter' => 'my']));

        $response->assertOk();
        $response->assertSee($genap->course->name);
        $response->assertDontSee($ganggil->course->name);
    }

    public function test_jadwal_draft_tidak_tampil_untuk_mahasiswa(): void
    {
        Role::firstOrCreate(['name' => 'mahasiswa', 'guard_name' => 'web']);

        $program = StudyProgram::factory()->create();
        $student = $this->makeStudent(semester: 1, program: $program);

        $draft = $this->makePublishedSchedule($program, courseSemester: 1, semesterNumber: 1);
        $draft->update(['publikasi_status' => 'Draft']);

        $this->actingAs($student)
            ->get(route('schedules.index', ['filter' => 'my']))
            ->assertOk()
            ->assertDontSee($draft->course->name);
    }
}
