# 03 — Rincian Database

Dokumen ini menjelaskan **skema database aktual** Smart Academic sesuai 28 file migrasi yang ada di `database/migrations/`, meliputi: seluruh tabel, kolom, tipe data, batasan (constraint), foreign key, serta relasi antar entitas.

---

## 1. Ringkasan Skema

| Kelompok Tabel | Jumlah | Keterangan |
|---|---|---|
| Sistem bawaan Laravel | 6 | `users`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` |
| Master akademik | 5 | `faculties`, `study_programs`, `academic_years`, `semesters`, `courses` |
| Sarana/prasarana | 2 | `buildings`, `rooms` |
| Sumber daya manusia | 2 | `lecturers`, `students` |
| Penjadwalan | 4 | `schedules`, `schedule_student`, `exam_schedules`, `academic_calendars` |
| Komunikasi | 2 | `announcements`, `notifications` |
| Sistem & tata kelola | 2 | `system_settings`, `audit_logs` |
| Otorisasi (Spatie) | 5 | `permissions`, `roles`, `model_has_roles`, `model_has_permissions`, `role_has_permissions` |
| **Mesin penjadwalan (Greedy)** | **3** | **`konflik_jadwal`, `rekomendasi_jadwal`, `histori_jadwal`** |
| **Penyusunan jadwal otomatis** | **2** | **`auto_schedule_runs`, `auto_schedule_items`** |

---

## 2. Diagram Relasi (ERD Aktual — Textual)

```
faculties 1────∞ study_programs 1────∞ courses
    │                   │                  │
    │                   │                  │
    │              students │          schedules ◄────┐
    │              lecturers│             │          │
    │                       │             │          │
academic_years 1────∞ semesters 1─────────┘          │
    │                                                │
    │                                                │
    └────∞ academic_calendars                   schedule_student ∞──── students

buildings 1────∞ rooms ───────────────────────────┐
                                │                 │
                                └──── exam_schedules (course, lecturer, room, semester)

users 1────1 lecturers / students
users 1────∞ announcements (created_by)
users 1────∞ notifications
users 1────∞ audit_logs

═══ MESIN PENJADWALAN (Greedy) ═══
schedules 1────∞ konflik_jadwal (∞─1 schedules via conflicting_schedule_id)
konflik_jadwal 1────∞ rekomendasi_jadwal (∞─1 rooms via ruang_alternatif_id)
schedules 1────∞ histori_jadwal (∞─1 users)
```

---

## 3. Rincian Tabel per Migrasi (Urutan Eksekusi)

### 3.1 Tabel Sistem Bawaan Laravel

#### `users` (migrasi `0001_01_01_000000` + alterasi `2026_07_23_133226`)

| Kolom | Tipe | Batasan | Keterangan |
|---|---|---|---|
| `id` | bigint | PK, auto-increment | — |
| `name` | varchar(255) | — | Nama lengkap |
| `email` | varchar(255) | unique | Alamat email login |
| `email_verified_at` | timestamp | nullable | Waktu verifikasi email |
| `password` | varchar(255) | — | Hash bcrypt |
| `remember_token` | varchar(100) | nullable | Token "ingat saya" |
| `created_at`/`updated_at` | timestamp | — | Timestamp otomatis |
| `avatar` | varchar | nullable | Path file avatar (disk `public`, folder `avatars/`) |
| `phone` | varchar(20) | nullable | Nomor telepon |
| `nidn` | varchar(20) | **unique**, nullable | Nomor Induk Dosen Nasional |
| `nim` | varchar(20) | **unique**, nullable | Nomor Induk Mahasiswa |
| `is_active` | boolean | default `true` | Status aktif akun |
| `last_login_at` | timestamp | nullable | Login terakhir |
| `deleted_at` | timestamp | nullable | Soft delete |

Tabel turunan dalam migrasi yang sama: **`password_reset_tokens`** (PK `email`), **`sessions`** (PK `id`, FK `user_id`, indeks `last_activity`).

#### `cache` / `cache_locks` (migrasi `0001_01_01_000001`)
Tabel cache berbasis database (key PK, value, expiration).

#### `jobs` / `job_batches` / `failed_jobs` (migrasi `0001_01_01_000002`)
Tabel standar Laravel Queue (siap dipakai meskipun belum ada job custom yang didefinisikan).

---

### 3.2 Tabel Master Akademik

#### `faculties` (migrasi `2026_07_23_010001`)

| Kolom | Tipe | Batasan |
|---|---|---|
| `id` | bigint | PK |
| `code` | varchar(10) | unique |
| `name` | varchar(255) | — |
| `description` | text | nullable |
| `is_active` | boolean | default `true` |
| `created_at`/`updated_at` | timestamp | — |
| `deleted_at` | timestamp | nullable (soft delete) |

#### `study_programs` (migrasi `2026_07_23_010002`)

| Kolom | Tipe | Batasan |
|---|---|---|
| `id` | bigint | PK |
| `faculty_id` | bigint | **FK → faculties.id, cascadeOnDelete** |
| `code` | varchar | unique |
| `name` | varchar(255) | — |
| `degree` | enum | `'S1','S2','S3'` |
| `description` | text | nullable |
| `is_active` | boolean | default `true` |
| timestamps + softDeletes | | |

#### `academic_years` (migrasi `2026_07_23_010003`)

| Kolom | Tipe | Batasan |
|---|---|---|
| `id` | bigint | PK |
| `name` | varchar(20) | unique (contoh: `2026/2027`) |
| `start_date` | date | — |
| `end_date` | date | — |
| `is_active` | boolean | default `false` (hanya 1 tahun akademik aktif) |
| timestamps | | *(tanpa soft delete)* |

#### `semesters` (migrasi `2026_07_23_010004`)

| Kolom | Tipe | Batasan |
|---|---|---|
| `id` | bigint | PK |
| `academic_year_id` | bigint | **FK → academic_years.id, cascade** |
| `name` | varchar(255) | contoh: `Ganjil 2026/2027` |
| `number` | tinyint | nomor semester dalam tahun akademik |
| `start_date` / `end_date` | date | rentang semester |
| `is_active` | boolean | default `false` |
| timestamps | | |

#### `courses` (migrasi `2026_07_23_010005`)

| Kolom | Tipe | Batasan |
|---|---|---|
| `id` | bigint | PK |
| `code` | varchar | unique (contoh: `IF101`) |
| `name` | varchar(255) | nama mata kuliah |
| `study_program_id` | bigint | **FK → study_programs.id, cascade** |
| `semester_number` | tinyint | semester ke (1–8, divalidasi di FormRequest) |
| `credit` | int | jumlah SKS (1–6) |
| `description` | text | nullable |
| `status` | enum | `'Aktif','Nonaktif'` |
| timestamps + softDeletes | | |

---

### 3.3 Tabel Sarana/Prasarana

#### `buildings` (migrasi `2026_07_23_010006`)

| Kolom | Tipe | Batasan |
|---|---|---|
| `id` | bigint | PK |
| `name` | varchar(100) | unique |
| `code` | varchar(10) | unique |
| `address` | text | nullable |
| `floors` | int | jumlah lantai |
| `is_active` | boolean | default `true` |
| timestamps + softDeletes | | |

#### `rooms` (migrasi `2026_07_23_010007`)

| Kolom | Tipe | Batasan |
|---|---|---|
| `id` | bigint | PK |
| `building_id` | bigint | **FK → buildings.id, cascade** |
| `name` | varchar(255) | — |
| `code` | varchar(20) | unique |
| `floor` | varchar/int | lantai |
| `capacity` | int | kapasitas (mahasiswa) — **dipakai skoring kapasitas ruangan** |
| `type` | enum | `'Kelas','Laboratorium','Auditorium'` |
| `facilities` | **json** | daftar fasilitas (array) |
| `status` | enum | `'Tersedia','Dipakai','Maintenance'` |
| `is_active` | boolean | default `true` |
| timestamps + softDeletes | | |

---

### 3.4 Tabel Sumber Daya Manusia

#### `lecturers` (migrasi `2026_07_23_010008`)

| Kolom | Tipe | Batasan |
|---|---|---|
| `id` | bigint | PK |
| `user_id` | bigint | **FK → users.id, unique, cascade** (1 user = 1 dosen) |
| `nidn` | varchar(20) | unique |
| `name` | varchar(255) | — |
| `faculty_id` | bigint | **FK → faculties.id, cascade** |
| `study_program_id` | bigint | **FK → study_programs.id, cascade** |
| `position` | varchar | jabatan |
| `education` | varchar | pendidikan terakhir |
| `email` | varchar(255) | unique |
| `phone` / `address` | — | nullable |
| `is_active` | boolean | default `true` |
| timestamps + softDeletes | | |

#### `students` (migrasi `2026_07_23_010009`)

| Kolom | Tipe | Batasan |
|---|---|---|
| `id` | bigint | PK |
| `user_id` | bigint | **FK → users.id, unique, cascade** |
| `nim` | varchar(20) | unique |
| `name` | varchar(255) | — |
| `faculty_id` | bigint | **FK → faculties.id, cascade** |
| `study_program_id` | bigint | **FK → study_programs.id, cascade** |
| `semester` | tinyint | default `1` (semester berjalan) |
| `email` | varchar(255) | unique |
| `phone` / `address` | — | nullable |
| `is_active` | boolean | default `true` |
| timestamps + softDeletes | | |

---

### 3.5 Tabel Penjadwalan

#### `schedules` (migrasi `2026_07_23_010010` + alterasi `2026_10_06_000004`) — **ENTITAS INTI**

| Kolom | Tipe | Batasan | Keterangan |
|---|---|---|---|
| `id` | bigint | PK | — |
| `course_id` | bigint | **FK → courses.id, cascade** | Mata kuliah |
| `lecturer_id` | bigint | **FK → lecturers.id, cascade** | Dosen pengampu |
| `room_id` | bigint | **FK → rooms.id, cascade** | Ruangan |
| `semester_id` | bigint | **FK → semesters.id, cascade** | Semester |
| `day` | enum | `'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'` | Hari kuliah |
| `start_time` | time | — | Jam mulai (format `H:i`) |
| `end_time` | time | — | Jam selesai (divalidasi `after:start_time`) |
| `class_name` | varchar(10) | — | Nama kelas (contoh: `A`, `B1`) |
| `status` | enum | `'Aktif','Dipesan'` | Status operasional jadwal |
| `notes` | text | nullable | Catatan |
| `publikasi_status` | enum | `'Draft','Final','Dipublikasi'` default `'Draft'` | **Status alur publikasi jadwal** |
| `published_by` | bigint | nullable, **FK → users.id, nullOnDelete** | Admin yang mempublikasikan |
| `published_at` | timestamp | nullable | Waktu publikasi |
| timestamps + softDeletes | | | |

Aksesor model: `has_active_conflict` → `true` jika ada `KonflikJadwal` berstatus `Terdeteksi`.

#### `schedule_student` (migrasi `2026_07_23_010011`) — **Tabel Pivot**

| Kolom | Tipe | Batasan |
|---|---|---|
| `schedule_id` | bigint | **FK → schedules.id, cascade**, bagian composite PK |
| `student_id` | bigint | **FK → students.id, cascade**, bagian composite PK |
| `created_at`/`updated_at` | timestamp | — |

Relasi many-to-many: `Schedule::students()` ↔ `Student::schedules()`.

#### `exam_schedules` (migrasi `2026_07_23_010013`)

| Kolom | Tipe | Batasan |
|---|---|---|
| `id` | bigint | PK |
| `course_id`, `lecturer_id`, `room_id`, `semester_id` | bigint | FK cascade (ke masing-masing tabel) |
| `exam_type` | enum | `'UTS','UAS'` (Ujian Tengah/Akhir Semester) |
| `period` | enum | `'Ganjil','Genap'` |
| `date` | date | Tanggal ujian |
| `start_time` / `end_time` | time | Jam ujian |
| `class_name` | varchar | Kelas |
| `participants` | int | default `0` — jumlah peserta |
| `status` | enum | `'Terjadwal','Selesai'` |
| timestamps + softDeletes | | |

#### `academic_calendars` (migrasi `2026_07_23_010012`)

| Kolom | Tipe | Batasan |
|---|---|---|
| `id` | bigint | PK |
| `academic_year_id` | bigint | **FK → academic_years.id, cascade** |
| `name` | varchar(255) | Nama kegiatan |
| `type` | enum | `'Awal Semester','Akhir Semester','UTS','UAS','Wisuda','Libur','Umum','Registrasi'` |
| `start_date` | date | — |
| `end_date` | date | nullable |
| `description` | text | nullable |
| timestamps + softDeletes | | |

---

### 3.6 Tabel Komunikasi

#### `announcements` (migrasi `2026_07_23_010014`)

| Kolom | Tipe | Batasan |
|---|---|---|
| `id` | bigint | PK |
| `title` | varchar(255) | Judul |
| `content` | text | Isi pengumuman |
| `category` | enum | `'Perubahan Jadwal','Perubahan Ruangan','Libur','Agenda','Akademik'` |
| `priority` | enum | `'Normal','Penting','Mendesak'` |
| `target_audience` | **json** | Array target: `mahasiswa`, `dosen`, `admin` |
| `status` | enum | `'Draft','Published'` |
| `published_at` | timestamp | nullable |
| `created_by` | bigint | **FK → users.id, cascade** |
| timestamps + softDeletes | | |

#### `notifications` (migrasi `2026_07_23_010015`) — **notifikasi in-app kustom (bukan tabel bawaan Laravel)**

| Kolom | Tipe | Batasan |
|---|---|---|
| `id` | bigint | PK |
| `user_id` | bigint | **FK → users.id, cascade** |
| `title` | varchar(255) | — |
| `message` | text | — |
| `type` | enum | `'Jadwal','Ruangan','Pengingat','Umum'` |
| `data` | **json** | Payload tambahan |
| `read_at` | timestamp | nullable (`NULL` = belum dibaca) |
| timestamps | | |

---

### 3.7 Tabel Sistem & Tata Kelola

#### `system_settings` (migrasi `2026_07_23_010016`)

| Kolom | Tipe | Batasan |
|---|---|---|
| `id` | bigint | PK |
| `key` | varchar(100) | unique (contoh: `app_name`, `active_semester`, `session_start`, `session_end`) |
| `value` | text | nilai pengaturan |
| `type` | enum | `'string','integer','boolean','json'` |
| `group` | varchar | default `'general'` |
| `description` | text | nullable |
| timestamps | | |

#### `audit_logs` (migrasi `2026_07_23_010017`)

| Kolom | Tipe | Batasan |
|---|---|---|
| `id` | bigint | PK |
| `user_id` | bigint | nullable, **FK → users.id, nullOnDelete** |
| `action` | varchar | contoh: `menambahkan`, `memperbarui`, `menghapus` |
| `entity_type` | varchar | Label entitas: `Jadwal`, `Ruangan`, `Mata Kuliah`, `Pengumuman`, `Gedung`, `Fakultas` |
| `entity_id` | bigint | nullable |
| `old_values` | **json** | — |
| `new_values` | **json** | — |
| `ip_address` | varchar | — |
| `user_agent` | text | — |
| timestamps | | |

---

### 3.8 Tabel Spatie Permission (migrasi `2026_07_23_061717`)

Tabel standar `spatie/laravel-permission`:

| Tabel | Fungsi |
|---|---|
| `permissions` | Daftar izin (`name` + `guard_name`, unique combination) |
| `roles` | Daftar peran (`admin`, `dosen`, `mahasiswa`) |
| `role_has_permissions` | Pivot role ↔ permission |
| `model_has_roles` | Pivot model (User) ↔ role (polymorphic `model_type` + `model_id`) |
| `model_has_permissions` | Pivot model (User) ↔ permission (polymorphic) |

---

### 3.9 Tabel Mesin Penjadwalan Greedy — **FITUR INTI SKRIPSI**

#### `konflik_jadwal` (migrasi `2026_10_06_000001`)

Menyimpan hasil **deteksi konflik** jadwal.

| Kolom | Tipe | Batasan | Keterangan |
|---|---|---|---|
| `id` | bigint | PK | — |
| `schedule_id` | bigint | **FK → schedules.id, cascade** | Jadwal yang bermasalah |
| `jenis_konflik` | enum | `'Dosen','Ruangan','Waktu'` | Jenis konflik terdeteksi |
| `deskripsi` | text | — | Penjelasan manusiawi (Bahasa Indonesia) |
| `status_konflik` | enum | `'Terdeteksi','Diselesaikan','Diabaikan'` default `'Terdeteksi'` | Status penanganan |
| `conflicting_schedule_id` | bigint | nullable, **FK → schedules.id, nullOnDelete** | Jadwal yang menjadi penyebab bentrok |
| timestamps | | | |

Scope model: `scopeAktif()` → `status_konflik = 'Terdeteksi'`.

#### `rekomendasi_jadwal` (migrasi `2026_10_06_000002`)

Menyimpan **output algoritma Greedy**: pilihan alternatif jadwal yang diberi skor.

| Kolom | Tipe | Batasan | Keterangan |
|---|---|---|---|
| `id` | bigint | PK | — |
| `schedule_id` | bigint | **FK → schedules.id, cascade** | Jadwal yang direkomendasikan |
| `konflik_id` | bigint | nullable, **FK → konflik_jadwal.id, nullOnDelete** | Konflik terkait |
| `ruang_alternatif_id` | bigint | nullable, **FK → rooms.id, nullOnDelete** | Ruangan alternatif (NULL = ruangan tetap) |
| `hari_alternatif` | enum | hari (Senin–Sabtu) | Hari alternatif (NULL = hari tetap) |
| `jam_mulai_alternatif` | time | nullable | Jam mulai alternatif |
| `jam_selesai_alternatif` | time | nullable | Jam selesai alternatif |
| `skor` | **decimal(5,2)** | — | Skor kualitas 0–100 (hasil penjumlahan 5 kriteria) |
| `detail_skor` | **json** | — | Rincian skor per kriteria (untuk transparansi) |
| `alasan` | text | — | Alasan rekomendasi (kalimat manusiawi) |
| `urutan` | tinyint | — | Peringkat (1 = terbaik) |
| `status_pilihan` | enum | `'Menunggu','Dipilih','Ditolak'` | Keputusan admin |
| timestamps | | | |

Scope: `scopeMenunggu()`; aksesor: `bintang` (rating 1–5 ★ dari nilai `skor`).

#### `histori_jadwal` (migrasi `2026_10_06_000003`)

Menyimpan **riwayat perubahan jadwal berversi** (audit trail domain penjadwalan).

| Kolom | Tipe | Batasan | Keterangan |
|---|---|---|---|
| `id` | bigint | PK | — |
| `schedule_id` | bigint | **FK → schedules.id, cascade** | Jadwal terkait |
| `user_id` | bigint | nullable, **FK → users.id, nullOnDelete** | Pelaku perubahan |
| `versi` | smallint | default `1` | Nomor versi (auto-naik per jadwal) |
| `data_lama` | **json** | — | Snapshot data sebelum perubahan |
| `data_baru` | **json** | — | Snapshot data sesudah perubahan |
| `aksi` | enum | `'Dibuat','Diubah','Dihapus','Dipublikasi','Rekomendasi'` | Jenis aksi |
| `keterangan` | text | nullable | Keterangan tambahan |
| timestamps | | | |

> Catatan revisi (S6): migrasi `2026_10_20_000001_fix_aksi_enum_on_histori_jadwal_table` memperbaiki typo enum lama `RekomEnditsi` → `Rekomendasi` (perluas enum → konversi data → persempit). Nilai final: `Dibuat`, `Diubah`, `Dihapus`, `Dipublikasi`, `Rekomendasi`.

---

### 3.10 Tabel Penyusunan Jadwal Otomatis — **FITUR TAMBAHAN**

#### `auto_schedule_runs` (migrasi `2026_10_21_000001`)

Satu baris per kali admin menjalankan penyusunan otomatis (mode preview).

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | bigint | PK, auto-increment | |
| `semester_id` | bigint | FK → `semesters`, cascadeOnDelete | Semester yang disusun |
| `user_id` | bigint | FK → `users`, cascadeOnDelete | Admin pelaku |
| `status` | enum | `'Preview','Saved','Discarded'`, default `Preview` | Alur persetujuan |
| `replace_existing` | boolean | default `false` | Mode ganti jadwal `Draft` |
| `total_courses` | int | | Jumlah MK sasaran (paritas semester) |
| `scheduled_count` | int | | MK berhasil ditempatkan |
| `failed_count` | int | | MK gagal (alasan di item) |
| `replaced_count` | int | | Jumlah jadwal `Draft` yang akan diganti |
| `duration_ms` | int | | Durasi proses greedy |
| `summary` | **json** | — | Paritas, menit/SKS, `replaced_schedule_ids`, `skipped`, `rules`, info persetujuan |
| timestamps | | | |

#### `auto_schedule_items` (migrasi `2026_10_21_000001`)

Satu baris per mata kuliah dalam satu run (usulan atau kegagalan).

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| `id` | bigint | PK, auto-increment | |
| `auto_schedule_run_id` | bigint | FK → `auto_schedule_runs`, cascadeOnDelete | Induk run |
| `course_id` | bigint | FK → `courses`, cascadeOnDelete | MK |
| `lecturer_id` | bigint | nullable, FK → `lecturers`, cascadeOnDelete | Dosen pengampu (null bila gagal) |
| `room_id` | bigint | nullable, FK → `rooms`, cascadeOnDelete | Ruangan (null bila gagal) |
| `status` | enum | `'Terjadwal','Gagal'` | Hasil per MK |
| `day` | enum | nullable, `Day` | Hari (null bila gagal) |
| `start_time` | time | nullable | Jam mulai (null bila gagal) |
| `end_time` | time | nullable | Jam selesai (null bila gagal) |
| `class_name` | varchar(10) | default `'A'` | Nama kelas |
| `skor` | decimal(5,2) | nullable | Total skor kandidat terpilih |
| `detail_skor` | **json** | nullable | Rincian 5 kriteria berbobot |
| `alasan_gagal` | text | nullable | Alasan diagnostik kegagalan |
| `urutan` | int | | Urutan pemrosesan (MRV) |
| timestamps | | | |

> Catatan: tabel ini **tidak** menyimpan data jadwal resmi. Jadwal resmi hanya dibuat di `schedules`
> ketika run berstatus `Preview` **disetujui** (`approve()`). Rincian alur: [08-penyusunan-jadwal-otomatis.md](08-penyusunan-jadwal-otomatis.md).

---

## 4. Ringkasan Relasi Antar Model

| Relasi | Jenis | Keterangan |
|---|---|---|
| Faculty → StudyProgram | HasMany / BelongsTo | Satu fakultas banyak program studi |
| StudyProgram → Course | HasMany / BelongsTo | Satu prodi banyak mata kuliah |
| AcademicYear → Semester | HasMany / BelongsTo | Satu tahun akademik banyak semester |
| Semester → Schedule | HasMany / BelongsTo | Satu semester banyak jadwal |
| Course / Lecturer / Room → Schedule | HasMany / BelongsTo | Masing-masing terhubung ke jadwal |
| Schedule ↔ Student | **BelongsToMany** (pivot `schedule_student`) | Mahasiswa terdaftar pada jadwal |
| User → Lecturer | HasOne / BelongsTo | 1 user dosen ↔ 1 record dosen |
| User → Student | HasOne / BelongsTo | 1 user mahasiswa ↔ 1 record mahasiswa |
| Building → Room | HasMany / BelongsTo | Satu gedung banyak ruangan |
| User → Announcement | HasMany (FK `created_by`) | Pembuat pengumuman |
| User → Notification | HasMany | Notifikasi per user |
| User → AuditLog | HasMany | Log aktivitas per user |
| **Schedule → KonflikJadwal** | **HasMany** | Satu jadwal bisa punya banyak record konflik |
| KonflikJadwal → Schedule (penyebab) | BelongsTo (`conflicting_schedule_id`) | Jadwal yang menyebabkan bentrok |
| KonflikJadwal → RekomendasiJadwal | HasMany (FK `konflik_id`) | Rekomendasi per konflik |
| RekomendasiJadwal → Room | BelongsTo (`ruang_alternatif_id`) | Ruangan alternatif |
| **Schedule → HistoriJadwal** | **HasMany** | Riwayat versi per jadwal |
| HistoriJadwal → User | BelongsTo | Siapa yang mengubah |
| Semester / User → AutoScheduleRun | HasMany / BelongsTo | Run penyusunan otomatis per semester & pelaku |
| **AutoScheduleRun → AutoScheduleItem** | **HasMany** | Satu run banyak item (per MK) |
| Item → Course / Lecturer / Room | BelongsTo | Usulan atau kegagalan per MK |

---

## 5. Strategi Integritas & Penghapusan

| Strategi | Tabel yang Menggunakan |
|---|---|
| **cascadeOnDelete** (hapus turunan saat induk dihapus) | Hampir semua FK utama: study_programs→faculties, courses→study_programs, schedules→course/lecturer/room/semester, dll. |
| **nullOnDelete** (set NULL saat induk dihapus) | `konflik_jadwal.conflicting_schedule_id`, `rekomendasi_jadwal.konflik_id/ruang_alternatif_id`, `histori_jadwal.user_id`, `schedules.published_by`, `audit_logs.user_id` |
| **Soft Deletes** (hapus lunak) | `users`, `faculties`, `study_programs`, `courses`, `buildings`, `rooms`, `lecturers`, `students`, `schedules`, `exam_schedules`, `academic_calendars`, `announcements` |
| **Composite Primary Key** | `schedule_student` (`schedule_id` + `student_id`) |

---

## 6. Seeder Data Awal

Dijalankan dengan `php artisan db:seed` (`DatabaseSeeder` → `RolePermissionSeeder` → `AdminSeeder` → `DataSeeder`):

| Seeder | Isi |
|---|---|
| `RolePermissionSeeder` | 3 role (admin, dosen, mahasiswa) + ±53 permission + mapping role→permission |
| `AdminSeeder` | 3 user akun (admin, dosen, mahasiswa) dengan password `password` |
| `DataSeeder` | 4 fakultas, 9 program studi, 1 tahun akademik + 1 semester aktif, 4 gedung, 12 ruangan, 16 mata kuliah, 8 dosen, 10 mahasiswa, 21 jadwal (dengan pendaftaran mahasiswa acak 3–8/orang), 4 pengumuman |

---

## Referensi

- `database/migrations/*` — 28 file definisi skema
- `app/Models/*.php` — 20 model dengan fillable, cast, dan relasi
- `docs/09-erd/entity-relationship-diagram-specification.md` — ERD desain awal
- `docs/10-physical-database/physical-database-schema.md` — spesifikasi skema fisik
