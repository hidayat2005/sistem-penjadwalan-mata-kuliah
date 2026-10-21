<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\Building;
use App\Models\Course;
use App\Models\Faculty;
use App\Models\Lecturer;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@smartacademic.id')->first();

        // ── Faculties ──
        $fteic = Faculty::create(['code' => 'FTEIC', 'name' => 'Fakultas Teknik Elektro, Informatika, dan Komputer', 'description' => 'Fakultas unggulan di bidang teknologi informasi', 'is_active' => true]);
        $fti  = Faculty::create(['code' => 'FTI', 'name' => 'Fakultas Teknologi Industri', 'description' => 'Fakultas teknologi industri dan rekayasa', 'is_active' => true]);
        $feb  = Faculty::create(['code' => 'FEB', 'name' => 'Fakultas Ekonomi dan Bisnis', 'description' => 'Fakultas ekonomi dan manajemen bisnis', 'is_active' => true]);
        $fisip = Faculty::create(['code' => 'FISIP', 'name' => 'Fakultas Ilmu Sosial dan Ilmu Politik', 'description' => 'Fakultas ilmu sosial dan administrasi', 'is_active' => true]);

        // ── Study Programs ──
        $informatika = StudyProgram::create(['faculty_id' => $fteic->id, 'code' => 'TI', 'name' => 'Teknik Informatika', 'degree' => 'S1', 'is_active' => true]);
        $si = StudyProgram::create(['faculty_id' => $fteic->id, 'code' => 'SI', 'name' => 'Sistem Informasi', 'degree' => 'S1', 'is_active' => true]);
        $te = StudyProgram::create(['faculty_id' => $fteic->id, 'code' => 'TE', 'name' => 'Teknik Elektro', 'degree' => 'S1', 'is_active' => true]);
        $mtk = StudyProgram::create(['faculty_id' => $fti->id, 'code' => 'M', 'name' => 'Teknik Mesin', 'degree' => 'S1', 'is_active' => true]);
        $mi = StudyProgram::create(['faculty_id' => $fti->id, 'code' => 'MI', 'name' => 'Teknik Industri', 'degree' => 'S1', 'is_active' => true]);
        $akuntansi = StudyProgram::create(['faculty_id' => $feb->id, 'code' => 'AK', 'name' => 'Akuntansi', 'degree' => 'S1', 'is_active' => true]);
        $manajemen = StudyProgram::create(['faculty_id' => $feb->id, 'code' => 'MJ', 'name' => 'Manajemen', 'degree' => 'S1', 'is_active' => true]);
        $hubint = StudyProgram::create(['faculty_id' => $fisip->id, 'code' => 'HI', 'name' => 'Hubungan Internasional', 'degree' => 'S1', 'is_active' => true]);
        $ilkom = StudyProgram::create(['faculty_id' => $fisip->id, 'code' => 'IK', 'name' => 'Ilmu Komunikasi', 'degree' => 'S1', 'is_active' => true]);

        // ── Academic Year & Semester ──
        $ay = AcademicYear::create(['name' => '2026/2027', 'start_date' => '2026-08-01', 'end_date' => '2027-07-31', 'is_active' => true]);
        $semester = Semester::create(['academic_year_id' => $ay->id, 'name' => 'Ganjil 2026/2027', 'number' => 1, 'start_date' => '2026-08-01', 'end_date' => '2026-12-31', 'is_active' => true]);

        // ── Buildings ──
        $gdA = Building::create(['name' => 'Gedung A', 'code' => 'GDA', 'address' => 'Kampus Utama Blok A', 'floors' => 4, 'is_active' => true]);
        $gdB = Building::create(['name' => 'Gedung B', 'code' => 'GDB', 'address' => 'Kampus Utama Blok B', 'floors' => 3, 'is_active' => true]);
        $gdC = Building::create(['name' => 'Gedung C', 'code' => 'GDC', 'address' => 'Kampus Utama Blok C', 'floors' => 3, 'is_active' => true]);
        $lab = Building::create(['name' => 'Laboratorium', 'code' => 'LAB', 'address' => 'Gedung Laboratorium', 'floors' => 2, 'is_active' => true]);

        // ── Rooms ──
        $rooms = [];
        $roomData = [
            [$gdA->id, 'R. 301', 'GDA-301', 3, 40, 'Kelas', ['AC', 'Proyektor', 'Wi-Fi'], 'Tersedia'],
            [$gdA->id, 'R. 302', 'GDA-302', 3, 35, 'Kelas', ['AC', 'Proyektor'], 'Dipakai'],
            [$gdA->id, 'R. 201', 'GDA-201', 2, 45, 'Kelas', ['AC', 'Proyektor', 'Wi-Fi'], 'Tersedia'],
            [$gdA->id, 'R. 401', 'GDA-401', 4, 60, 'Auditorium', ['AC', 'Proyektor', 'Sound System'], 'Tersedia'],
            [$gdB->id, 'R. 205', 'GDB-205', 2, 35, 'Kelas', ['AC', 'Proyektor'], 'Dipakai'],
            [$gdB->id, 'R. 206', 'GDB-206', 2, 30, 'Kelas', ['AC', 'Proyektor'], 'Tersedia'],
            [$gdB->id, 'R. 101', 'GDB-101', 1, 50, 'Kelas', ['AC', 'Proyektor', 'Wi-Fi'], 'Tersedia'],
            [$gdC->id, 'R. 101', 'GDC-101', 1, 35, 'Kelas', ['Proyektor'], 'Maintenance'],
            [$gdC->id, 'R. 102', 'GDC-102', 1, 40, 'Kelas', ['AC', 'Proyektor'], 'Tersedia'],
            [$lab->id, 'Lab. Komputer', 'LAB-KOM', 1, 30, 'Laboratorium', ['Komputer', 'Proyektor', 'AC'], 'Dipakai'],
            [$lab->id, 'Lab. Jaringan', 'LAB-NET', 1, 25, 'Laboratorium', ['Server', 'Switch', 'Proyektor'], 'Tersedia'],
            [$lab->id, 'Lab. Elektronik', 'LAB-ELK', 2, 20, 'Laboratorium', ['Oscilloscope', 'Solder'], 'Tersedia'],
        ];
        foreach ($roomData as $rd) {
            $rooms[] = Room::create([
                'building_id' => $rd[0], 'name' => $rd[1], 'code' => $rd[2],
                'floor' => $rd[3], 'capacity' => $rd[4], 'type' => $rd[5],
                'facilities' => $rd[6], 'status' => $rd[7], 'is_active' => true,
            ]);
        }

        // ── Courses ──
        $courses = [];
        $courseData = [
            ['IF101', 'Algoritma & Pemrograman', $informatika->id, 1, 3],
            ['IF102', 'Basis Data', $informatika->id, 1, 3],
            ['IF201', 'Basis Data Lanjut', $informatika->id, 3, 3],
            ['IF202', 'Jaringan Komputer', $informatika->id, 3, 3],
            ['IF301', 'Pemrograman Web', $informatika->id, 5, 3],
            ['IF302', 'Kecerdasan Buatan', $informatika->id, 5, 3],
            ['SI101', 'Pengantar Sistem Informasi', $si->id, 1, 3],
            ['SI201', 'Rekayasa Perangkat Lunak', $si->id, 3, 3],
            ['TE101', 'Rangkaian Listrik', $te->id, 1, 3],
            ['TE201', 'Sistem Digital', $te->id, 3, 3],
            ['AK101', 'Pengantar Akuntansi', $akuntansi->id, 1, 3],
            ['AK201', 'Akuntansi Manajemen', $akuntansi->id, 3, 3],
            ['MJ101', 'Pengantar Manajemen', $manajemen->id, 1, 3],
            ['MJ201', 'Manajemen Strategi', $manajemen->id, 3, 3],
            ['HI101', 'Pengantar Hubungan Internasional', $hubint->id, 1, 3],
            ['IK101', 'Pengantar Ilmu Komunikasi', $ilkom->id, 1, 3],
        ];
        foreach ($courseData as $cd) {
            $courses[] = Course::create([
                'code' => $cd[0], 'name' => $cd[1], 'study_program_id' => $cd[2],
                'semester_number' => $cd[3], 'credit' => $cd[4], 'status' => 'Aktif',
            ]);
        }

        // ── Users & Lecturers ──
        $lecturers = [];
        $lecturerData = [
            ['andi.wijaya', 'Dr. Andi Wijaya', '0012345678', $fteic->id, $informatika->id, 'Dosen Tetap', 'S3'],
            ['siti.aminah', 'Prof. Siti Aminah', '0012345679', $fteic->id, $si->id, 'Dosen Tetap', 'S3'],
            ['rudi.hartono', 'Dr. Rudi Hartono', '0012345680', $fteic->id, $informatika->id, 'Dosen Tetap', 'S3'],
            ['budi.santoso', 'Dr. Budi Santoso', '0012345681', $fteic->id, $si->id, 'Dosen Tetap', 'S3'],
            ['maya.putri', 'Dr. Maya Putri', '0012345682', $fti->id, $mi->id, 'Dosen Tetap', 'S3'],
            ['heri.kurniawan', 'Dr. Heri Kurniawan', '0012345683', $feb->id, $akuntansi->id, 'Dosen Tetap', 'S3'],
            ['dewi.lestari', 'Dr. Dewi Lestari', '0012345684', $feb->id, $manajemen->id, 'Dosen Tetap', 'S3'],
            ['agus.pratama', 'Dr. Agus Pratama', '0012345685', $fisip->id, $hubint->id, 'Dosen Tetap', 'S3'],
        ];
        foreach ($lecturerData as $ld) {
            $email = $ld[0] . '@smartacademic.id';
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $ld[1],
                    'password' => Hash::make('password'),
                    'nidn' => $ld[2],
                    'is_active' => true,
                ]
            );
            if (!$user->hasRole('dosen')) {
                $user->assignRole('dosen');
            }
            $this->markVerified($user);
            $lecturers[] = Lecturer::firstOrCreate(
                ['nidn' => $ld[2]],
                [
                    'user_id' => $user->id, 'name' => $ld[1],
                    'faculty_id' => $ld[3], 'study_program_id' => $ld[4],
                    'position' => $ld[5], 'education' => $ld[6],
                    'email' => $email, 'is_active' => true,
                ]
            );
        }

        // ── Students ──
        $students = [];

        // Add Ahmad Rizky from AdminSeeder
        $ahmad = User::where('email', 'ahmad.rizky@smartacademic.id')->first();
        if ($ahmad) {
            $students[] = Student::firstOrCreate(
                ['nim' => '2101234567'],
                [
                    'user_id' => $ahmad->id, 'name' => 'Ahmad Rizky',
                    'faculty_id' => $fteic->id, 'study_program_id' => $informatika->id,
                    'semester' => 5, 'email' => $ahmad->email, 'is_active' => true,
                ]
            );
        }

        $studentNames = [
            ['Siti Nurhaliza', 'siti.nurhaliza', '2101234568', $fteic->id, $informatika->id, 5],
            ['Budi Prasetyo', 'budi.prasetyo', '2101234569', $fteic->id, $si->id, 3],
            ['Rina Wulandari', 'rina.wulandari', '2101234570', $fteic->id, $si->id, 3],
            ['Dimas Aditya', 'dimas.aditya', '2101234571', $feb->id, $akuntansi->id, 1],
            ['Putri Permata', 'putri.permata', '2101234572', $feb->id, $manajemen->id, 1],
            ['Fajar Nugroho', 'fajar.nugroho', '2101234573', $fisip->id, $hubint->id, 3],
            ['Ratna Sari', 'ratna.sari', '2101234574', $fisip->id, $ilkom->id, 1],
            ['Yoga Pratama', 'yoga.pratama', '2101234575', $fti->id, $mi->id, 5],
            ['Lestari Ningrum', 'lestari.ningrum', '2101234576', $fteic->id, $te->id, 3],
        ];
        foreach ($studentNames as $sd) {
            $email = $sd[1] . '@student.smartacademic.id';
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $sd[0],
                    'password' => Hash::make('password'),
                    'nim' => $sd[2],
                    'is_active' => true,
                ]
            );
            if (!$user->hasRole('mahasiswa')) {
                $user->assignRole('mahasiswa');
            }
            $this->markVerified($user);
            $students[] = Student::firstOrCreate(
                ['nim' => $sd[2]],
                [
                    'user_id' => $user->id, 'name' => $sd[0],
                    'faculty_id' => $sd[3], 'study_program_id' => $sd[4],
                    'semester' => $sd[5], 'email' => $email,
                    'is_active' => true,
                ]
            );
        }

        // ── Schedules (realistic distribution for current semester) ──
        $scheduleData = [
            [$courses[0]->id, $lecturers[0]->id, $rooms[0]->id, 'Senin', '08:00', '10:00', 'A', 'Aktif'],
            [$courses[1]->id, $lecturers[2]->id, $rooms[1]->id, 'Senin', '10:00', '12:00', 'A', 'Aktif'],
            [$courses[2]->id, $lecturers[1]->id, $rooms[4]->id, 'Senin', '13:00', '15:00', 'A', 'Aktif'],
            [$courses[3]->id, $lecturers[2]->id, $rooms[10]->id, 'Senin', '15:00', '17:00', 'A', 'Aktif'],
            [$courses[4]->id, $lecturers[3]->id, $rooms[9]->id, 'Selasa', '08:00', '10:00', 'A', 'Aktif'],
            [$courses[0]->id, $lecturers[0]->id, $rooms[2]->id, 'Selasa', '10:00', '12:00', 'B', 'Aktif'],
            [$courses[5]->id, $lecturers[2]->id, $rooms[9]->id, 'Selasa', '13:00', '15:00', 'A', 'Aktif'],
            [$courses[6]->id, $lecturers[1]->id, $rooms[5]->id, 'Rabu', '08:00', '10:00', 'A', 'Aktif'],
            [$courses[10]->id, $lecturers[5]->id, $rooms[6]->id, 'Rabu', '10:00', '12:00', 'A', 'Aktif'],
            [$courses[7]->id, $lecturers[1]->id, $rooms[5]->id, 'Rabu', '13:00', '15:00', 'A', 'Aktif'],
            [$courses[8]->id, $lecturers[4]->id, $rooms[11]->id, 'Rabu', '15:00', '17:00', 'A', 'Aktif'],
            [$courses[2]->id, $lecturers[1]->id, $rooms[4]->id, 'Kamis', '08:00', '10:00', 'B', 'Aktif'],
            [$courses[11]->id, $lecturers[5]->id, $rooms[6]->id, 'Kamis', '10:00', '12:00', 'A', 'Aktif'],
            [$courses[12]->id, $lecturers[6]->id, $rooms[5]->id, 'Kamis', '13:00', '15:00', 'A', 'Aktif'],
            [$courses[3]->id, $lecturers[2]->id, $rooms[10]->id, 'Kamis', '15:00', '17:00', 'B', 'Aktif'],
            [$courses[4]->id, $lecturers[3]->id, $rooms[9]->id, 'Jumat', '08:00', '10:00', 'B', 'Aktif'],
            [$courses[13]->id, $lecturers[6]->id, $rooms[0]->id, 'Jumat', '10:00', '12:00', 'A', 'Aktif'],
            [$courses[14]->id, $lecturers[7]->id, $rooms[2]->id, 'Jumat', '13:00', '15:00', 'A', 'Aktif'],
            [$courses[15]->id, $lecturers[7]->id, $rooms[8]->id, 'Sabtu', '08:00', '10:00', 'A', 'Aktif'],
            [$courses[9]->id, $lecturers[4]->id, $rooms[11]->id, 'Sabtu', '10:00', '12:00', 'A', 'Aktif'],
            [$courses[0]->id, $lecturers[0]->id, $rooms[0]->id, 'Sabtu', '13:00', '15:00', 'C', 'Aktif'],
        ];
        foreach ($scheduleData as $sd) {
            $schedule = Schedule::create([
                'course_id' => $sd[0], 'lecturer_id' => $sd[1], 'room_id' => $sd[2],
                'semester_id' => $semester->id, 'day' => $sd[3],
                'start_time' => $sd[4], 'end_time' => $sd[5],
                'class_name' => $sd[6], 'status' => $sd[7],
            ]);
            $studentCount = min(count($students), rand(3, 8));
            $schedule->students()->attach(
                collect($students)->random($studentCount)->pluck('id')->toArray()
            );
        }

        // ── Announcements ──
        Announcement::create([
            'title' => 'Perubahan Jadwal UTS Semester Ganjil',
            'content' => 'Jadwal UTS dimajukan 1 hari karena adanya kegiatan wisuda. Silakan cek jadwal terbaru di sistem.',
            'category' => 'Akademik', 'priority' => 'Penting',
            'target_audience' => ['Dosen', 'Mahasiswa'], 'status' => 'Published',
            'published_at' => now()->subDays(2), 'created_by' => $admin?->id,
        ]);
        Announcement::create([
            'title' => 'Maintenance AC Gedung C',
            'content' => 'Ruangan 301-305 Gedung C dipindahkan sementara ke Gedung A selama perawatan AC berlangsung.',
            'category' => 'Perubahan Ruangan', 'priority' => 'Normal',
            'target_audience' => ['Dosen', 'Mahasiswa'], 'status' => 'Published',
            'published_at' => now()->subDays(5), 'created_by' => $admin?->id,
        ]);
        Announcement::create([
            'title' => 'Libur Nasional - Idul Adha',
            'content' => 'Kampus libur tanggal 6-7 Juli 2026. Seluruh perkuliahan ditiadakan.',
            'category' => 'Libur', 'priority' => 'Normal',
            'target_audience' => ['Dosen', 'Mahasiswa'], 'status' => 'Published',
            'published_at' => now()->subDays(10), 'created_by' => $admin?->id,
        ]);
        Announcement::create([
            'title' => 'Pendaftaran Magang Semester Genap',
            'content' => 'Pendaftaran magang semester genap telah dibuka. Silakan mendaftar melalui portal akademik.',
            'category' => 'Agenda', 'priority' => 'Normal',
            'target_audience' => ['Mahasiswa'], 'status' => 'Published',
            'published_at' => now()->subDays(1), 'created_by' => $admin?->id,
        ]);

        $this->command->info('Master data seeded: ' .
            Faculty::count() . ' fakultas, ' .
            StudyProgram::count() . ' prodi, ' .
            Course::count() . ' mata kuliah, ' .
            Room::count() . ' ruangan, ' .
            Lecturer::count() . ' dosen, ' .
            Student::count() . ' mahasiswa, ' .
            Schedule::count() . ' jadwal, ' .
            Announcement::count() . ' pengumuman.'
        );
    }

    /**
     * Tandai akun demo terverifikasi agar lolos middleware `verified` pada /dashboard.
     * Hanya diisi bila masih kosong — akun lama yang sudah terverifikasi tidak diubah.
     */
    private function markVerified(User $user): void
    {
        if ($user->email_verified_at === null) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }
    }
}
