<?php

declare(strict_types=1);

namespace Tests\Feature\Academic;

use App\Enums\AutoScheduleStatus;
use App\Models\AutoScheduleRun;
use App\Models\Course;
use App\Models\Lecturer;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Semester;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AutoScheduleTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private StudyProgram $studyProgram;
    private Lecturer $lecturer;
    private Room $room;
    private Semester $semester;
    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'dosen', 'guard_name' => 'web']);

        $this->admin        = User::factory()->create();
        $this->admin->assignRole('admin');

        $this->studyProgram = StudyProgram::factory()->create();
        $this->lecturer     = Lecturer::factory()->create(['study_program_id' => $this->studyProgram->id]);
        $this->room         = Room::factory()->create(['capacity' => 40, 'type' => 'Kelas']);
        $this->semester     = Semester::factory()->create(['number' => 1, 'is_active' => true]);
        $this->course       = Course::factory()->create([
            'study_program_id' => $this->studyProgram->id,
            'semester_number' => 1,
            'credit' => 3,
            'status' => 'Aktif',
        ]);
    }

    public function test_pengguna_tanpa_role_admin_mendapat_403(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('auto-schedule.index'))
            ->assertForbidden();
    }

    public function test_dosen_tidak_bisa_mengakses_fitur_penyusunan_otomatis(): void
    {
        $dosen = User::factory()->create();
        $dosen->assignRole('dosen');

        $this->actingAs($dosen)->get(route('auto-schedule.index'))->assertForbidden();
        $this->actingAs($dosen)->post(route('auto-schedule.run'), ['semester_id' => $this->semester->id])->assertForbidden();
        $this->actingAs($dosen)->post(route('auto-schedule.approve', 1))->assertForbidden();
        $this->actingAs($dosen)->post(route('auto-schedule.discard', 1))->assertForbidden();
        $this->actingAs($dosen)->get(route('auto-schedule.export', 1))->assertForbidden();
    }

    public function test_index_menampilkan_kesiapan_semester_aktif(): void
    {
        $this->actingAs($this->admin)
            ->get(route('auto-schedule.index'))
            ->assertOk()
            ->assertSee('Penyusunan Jadwal Otomatis')
            ->assertSee($this->semester->name)
            ->assertSee('Kesiapan Data')
            ->assertSee('Riwayat Penyusunan');
    }

    public function test_run_dengan_semester_wajib_diisi(): void
    {
        $this->actingAs($this->admin)
            ->post(route('auto-schedule.run'), [])
            ->assertSessionHasErrors('semester_id');
    }

    public function test_run_dengan_semester_tidak_dikenal_ditolak(): void
    {
        $this->actingAs($this->admin)
            ->post(route('auto-schedule.run'), ['semester_id' => 9999])
            ->assertSessionHasErrors('semester_id');
    }

    public function test_run_membuat_preview_dan_mengarahkan_ke_halaman_tinjauan(): void
    {
        $this->actingAs($this->admin)
            ->post(route('auto-schedule.run'), ['semester_id' => $this->semester->id])
            ->assertRedirect(route('auto-schedule.show', AutoScheduleRun::latest('id')->firstOrFail()->id))
            ->assertSessionHas('success');

        $run = AutoScheduleRun::latest('id')->firstOrFail();

        $this->assertSame(AutoScheduleStatus::PREVIEW, $run->status);
        $this->assertSame(1, $run->scheduled_count);
        $this->assertSame(0, Schedule::count(), 'Preview tidak boleh membuat jadwal resmi.');

        $this->actingAs($this->admin)
            ->get(route('auto-schedule.show', $run->id))
            ->assertOk()
            ->assertSee($this->course->code)
            ->assertSee('Setujui & Simpan', false);
    }

    public function test_run_dengan_mode_ganti_mengganti_jadwal_draft(): void
    {
        $draft = Schedule::factory()->create([
            'course_id' => $this->course->id,
            'lecturer_id' => $this->lecturer->id,
            'room_id' => $this->room->id,
            'semester_id' => $this->semester->id,
            'publikasi_status' => 'Draft',
        ]);

        $this->actingAs($this->admin)
            ->post(route('auto-schedule.run'), [
                'semester_id' => $this->semester->id,
                'replace_existing' => 1,
            ])
            ->assertSessionHas('success');

        $run = AutoScheduleRun::latest('id')->firstOrFail();

        $this->assertTrue($run->replace_existing);
        $this->assertSame(1, $run->replaced_count);
        $this->assertSame([$draft->id], $run->summary['replaced_schedule_ids']);
        $this->assertNotNull(Schedule::find($draft->id), 'Preview tidak boleh menghapus jadwal lama.');
    }

    public function test_show_menampilkan_alasan_gagal_beserta_saran(): void
    {
        $emptyProgram = StudyProgram::factory()->create();
        Course::factory()->create([
            'study_program_id' => $emptyProgram->id,
            'semester_number' => 1,
            'credit' => 3,
            'status' => 'Aktif',
        ]);

        $this->actingAs($this->admin)
            ->post(route('auto-schedule.run'), ['semester_id' => $this->semester->id]);

        $run = AutoScheduleRun::latest('id')->firstOrFail();

        $this->actingAs($this->admin)
            ->get(route('auto-schedule.show', $run->id))
            ->assertOk()
            ->assertSee('belum punya dosen pengampu')
            ->assertSee('Saran:');
    }

    public function test_run_hanya_menyusun_tingkat_yang_dipilih(): void
    {
        $sem3 = Course::factory()->create([
            'study_program_id' => $this->studyProgram->id,
            'semester_number' => 3,
            'credit' => 3,
            'status' => 'Aktif',
        ]);

        $this->actingAs($this->admin)
            ->post(route('auto-schedule.run'), [
                'semester_id' => $this->semester->id,
                'semester_numbers' => [3],
            ])
            ->assertSessionHas('success');

        $run = AutoScheduleRun::latest('id')->firstOrFail();

        $this->assertSame([3], $run->summary['selected_numbers']);
        $this->assertSame(1, $run->total_courses);
        $this->assertSame([$sem3->id], $run->items->pluck('course_id')->all());
    }

    public function test_run_tingkat_di_luar_paritas_ditolak_validasi(): void
    {
        $this->actingAs($this->admin)
            ->post(route('auto-schedule.run'), [
                'semester_id' => $this->semester->id,
                'semester_numbers' => [9],
            ])
            ->assertSessionHasErrors('semester_numbers.0');
    }

    public function test_index_menampilkan_pilihan_tingkat_mk(): void
    {
        $this->actingAs($this->admin)
            ->get(route('auto-schedule.index'))
            ->assertOk()
            ->assertSee('Tingkat MK yang disusun')
            ->assertSee('Semester 1')
            ->assertSee('Semester 3');
    }

    public function test_show_run_tidak_dikenal_mengembalikan_404(): void
    {
        $this->actingAs($this->admin)
            ->get(route('auto-schedule.show', 9999))
            ->assertNotFound();
    }

    public function test_approve_dari_http_menyimpan_jadwal_final(): void
    {
        $this->actingAs($this->admin)
            ->post(route('auto-schedule.run'), ['semester_id' => $this->semester->id]);

        $run = AutoScheduleRun::latest('id')->firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('auto-schedule.approve', $run->id))
            ->assertRedirect(route('auto-schedule.index'))
            ->assertSessionHas('success');

        $run->refresh();
        $this->assertSame(AutoScheduleStatus::SAVED, $run->status);

        $schedule = Schedule::where('semester_id', $this->semester->id)->firstOrFail();
        $this->assertSame('Final', $schedule->publikasi_status);
        $this->assertSame(1, Schedule::count());
    }

    public function test_approve_dua_kali_ditolak_dan_jadwal_tidak_bertambah(): void
    {
        $this->actingAs($this->admin)
            ->post(route('auto-schedule.run'), ['semester_id' => $this->semester->id]);

        $run = AutoScheduleRun::latest('id')->firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('auto-schedule.approve', $run->id))
            ->assertSessionHas('success');

        $count = Schedule::count();

        $this->actingAs($this->admin)
            ->post(route('auto-schedule.approve', $run->id))
            ->assertSessionHasErrors('proposal');

        $this->assertSame($count, Schedule::count());
        $this->assertSame(AutoScheduleStatus::SAVED, $run->fresh()->status);
    }

    public function test_discard_dari_http_mengubah_status_tanpa_menyentuh_jadwal(): void
    {
        $this->actingAs($this->admin)
            ->post(route('auto-schedule.run'), [
                'semester_id' => $this->semester->id,
                'replace_existing' => 1,
            ]);

        $run = AutoScheduleRun::latest('id')->firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('auto-schedule.discard', $run->id))
            ->assertRedirect(route('auto-schedule.index'))
            ->assertSessionHas('success');

        $this->assertSame(AutoScheduleStatus::DISCARDED, $run->fresh()->status);
        $this->assertSame(0, Schedule::count());
    }

    public function test_discard_preview_yang_sudah_diproses_ditolak(): void
    {
        $this->actingAs($this->admin)
            ->post(route('auto-schedule.run'), ['semester_id' => $this->semester->id]);

        $run = AutoScheduleRun::latest('id')->firstOrFail();
        $this->actingAs($this->admin)->post(route('auto-schedule.approve', $run->id));

        $this->actingAs($this->admin)
            ->post(route('auto-schedule.discard', $run->id))
            ->assertSessionHasErrors('proposal');
    }

    public function test_export_csv_mengembalikan_header_dan_baris_terjadwal(): void
    {
        $this->actingAs($this->admin)
            ->post(route('auto-schedule.run'), ['semester_id' => $this->semester->id]);

        $run = AutoScheduleRun::latest('id')->firstOrFail();

        $response = $this->actingAs($this->admin)->get(route('auto-schedule.export', $run->id));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $content = $response->getContent();
        $lines = array_values(array_filter(explode("\n", trim($content))));

        $this->assertStringContainsString('hari,jam_mulai,jam_selesai,kode_mk,nama_mk,dosen,ruangan,kelas,status,skor,keterangan', $lines[0]);
        $this->assertStringContainsString($this->course->code, $content);
        $this->assertStringContainsString('Terjadwal', $content);
    }

    public function test_export_csv_menyertakan_baris_dilewati(): void
    {
        Schedule::factory()->create([
            'course_id' => $this->course->id,
            'lecturer_id' => $this->lecturer->id,
            'room_id' => $this->room->id,
            'semester_id' => $this->semester->id,
            'publikasi_status' => 'Draft',
        ]);

        $this->actingAs($this->admin)
            ->post(route('auto-schedule.run'), ['semester_id' => $this->semester->id]);

        $run = AutoScheduleRun::latest('id')->firstOrFail();

        $content = $this->actingAs($this->admin)
            ->get(route('auto-schedule.export', $run->id))
            ->getContent();

        $this->assertStringContainsString('Dilewati', $content);
        $this->assertStringContainsString($this->course->code, $content);
    }

    public function test_export_run_tidak_dikenal_mengembalikan_404(): void
    {
        $this->actingAs($this->admin)
            ->get(route('auto-schedule.export', 9999))
            ->assertNotFound();
    }
}
