# 02 — Arsitektur Sistem

Dokumen ini menjelaskan **arsitektur perangkat lunak** Smart Academic secara aktual sesuai implementasi di basis kode: arsitektur berlapis, pola desain yang dipakai, Dependency Injection, alur request, dan struktur folder.

---

## 1. Arsitektur Berlapis (Layered Architecture)

Sistem menggunakan pendekatan **Clean Architecture ringan** dengan pemisahan tanggung jawab per lapisan:

```
┌─────────────────────────────────────────────────────────────┐
│  LAYER 1 — PRESENTATION (Blade Views + View Components)     │
│  resources/views/**, app/View/Components/**                 │
├─────────────────────────────────────────────────────────────┤
│  LAYER 2 — HTTP (Routes, Controllers, Form Requests,        │
│  Middleware)                                                 │
│  routes/**, app/Http/**                                     │
├─────────────────────────────────────────────────────────────┤
│  LAYER 3 — APPLICATION / BUSINESS LOGIC (Services)          │
│  app/Services/**  +  app/Contracts/Services/**              │
│  ── GreedySchedulingService (inti algoritma) ──             │
├─────────────────────────────────────────────────────────────┤
│  LAYER 4 — DATA ACCESS (Repositories)                       │
│  app/Repositories/Eloquent/** + app/Contracts/Repositories/**│
├─────────────────────────────────────────────────────────────┤
│  LAYER 5 — DOMAIN / PERSISTENCE (Eloquent Models, Enums)    │
│  app/Models/**, app/Enums/**, database/migrations/**        │
└─────────────────────────────────────────────────────────────┘
```

| Lapisan | Tanggung Jawab | Aturan |
|---|---|---|
| **Presentation** | Menampilkan data & menangkap input pengguna | Tidak memanggil database langsung |
| **HTTP** | Routing, otorisasi, validasi input, koordinasi | Controller bersih (*thin controller*) — hanya mendelegasikan ke Service |
| **Application/Service** | Business logic (termasuk algoritma Greedy) | Tahu interface Repository, tidak tahu detail query |
| **Repository** | Akses data & query spesifik | Satu-satunya tempat query Eloquent kompleks |
| **Domain/Model** | Struktur data & relasi | Definisi tabel, relasi, cast, aksesor |

---

## 2. Pola Desain yang Diimplementasikan

### 2.1 Contract (Interface) — Dependency Inversion Principle

Setiap layanan dan repository didefinisikan terlebih dahulu sebagai **interface** di `app/Contracts/`:

```
app/Contracts/
├── Repositories/   (12 interface)
│   ├── ScheduleRepositoryInterface.php
│   ├── CourseRepositoryInterface.php
│   ├── RoomRepositoryInterface.php
│   ├── FacultyRepositoryInterface.php
│   ├── StudyProgramRepositoryInterface.php
│   ├── AcademicYearRepositoryInterface.php
│   ├── AcademicCalendarRepositoryInterface.php
│   ├── AnnouncementRepositoryInterface.php
│   ├── BuildingRepositoryInterface.php
│   ├── NotificationRepositoryInterface.php
│   ├── SemesterRepositoryInterface.php
│   └── UserRepositoryInterface.php
└── Services/       (15 interface)
    ├── ScheduleServiceInterface.php
    ├── CourseServiceInterface.php
    ├── RoomServiceInterface.php
    ├── BuildingServiceInterface.php
    ├── FacultyServiceInterface.php
    ├── StudyProgramServiceInterface.php
    ├── AcademicYearServiceInterface.php
    ├── AcademicCalendarServiceInterface.php
    ├── AnnouncementServiceInterface.php
    ├── NotificationServiceInterface.php
    ├── DashboardServiceInterface.php
    ├── ReportingServiceInterface.php
    ├── SettingsServiceInterface.php
    ├── AuthServiceInterface.php
    └── ProfileServiceInterface.php
```

Contoh interface repository inti (`ScheduleRepositoryInterface`) menyediakan kontrak:

- `findById(int $id): ?Schedule`
- `getAllSchedules()`, `findBySemester()`, `findByLecturer()`, `findByRoom()`, `findByStudent()`
- `checkConflict(array $data, ?int $excludeId = null): ?Schedule` — deteksi konflik di level data
- `create(array $data): Schedule`, `update(int $id, array $data): Schedule`, `delete(int $id): bool`

### 2.2 Repository Pattern

Implementasi konkret berada di `app/Repositories/Eloquent/` (11 kelas). Repository bertugas **menyembunyikan detail query** dari service:

| Repository | Keunggulan Implementasi |
|---|---|
| `EloquentScheduleRepository` | Eager loading `course, lecturer, room, semester`; metode `checkConflict()` dengan predikat overlap waktu |
| `EloquentRoomRepository` | `getAvailableRooms()` → filter `status = 'Tersedia'` + `is_active = true` |
| `EloquentAnnouncementRepository` | `getPublished()` → filter `status = 'Published'`, urut `published_at` terbaru |
| `EloquentNotificationRepository` | Logika status baca (`markAsRead(int $userId, int $id)` ter-scope per user, `markAllAsRead(int $userId)`) |
| `EloquentUserRepository`, `EloquentFacultyRepository`, `EloquentStudyProgramRepository`, `EloquentAcademicYearRepository`, `EloquentAcademicCalendarRepository`, `EloquentCourseRepository`, `EloquentBuildingRepository` | CRUD + filter aktif + eager loading relasi |

### 2.3 Service Layer

Service berada di `app/Services/` yang dikelompokkan per modul:

```
app/Services/
├── Academic/     → ScheduleService, AcademicYearService, StudyProgramService, GreedySchedulingService ★
├── Announcement/ → AnnouncementService
├── Auth/         → AuthService
├── Calendar/     → AcademicCalendarService
├── Course/       → CourseService
├── Dashboard/    → DashboardService (read-model terberat)
├── Faculty/      → FacultyService
├── Notification/ → NotificationService
├── Profile/      → ProfileService
├── Reporting/    → ReportingService
├── Room/         → RoomService, BuildingService
└── Settings/     → SettingsService
```

Karakteristik:

- **Service CRUD** umumnya mendelegasikan ke repository (business logic tipis).
- **Service khusus** membawa logika nyata:
  - `GreedySchedulingService` — deteksi konflik, generasi kandidat, penilaian (skoring), penerapan rekomendasi (±709 baris).
  - `AutoScheduleService` — penyusunan jadwal otomatis satu semester (preview, persetujuan, pembatalan) yang memakai ulang helper `GreedySchedulingService` (±703 baris).
  - `DashboardService` — agregasi statistik dashboard (statistik, jadwal hari ini, okupansi mingguan, pulse ruangan, minggu akademik).
  - `ReportingService` — agregasi statistik pelaporan (per hari, okupansi ruangan, beban mengajar).
  - `AuthService` — validasi login + pengecekan status aktif user + pencatatan `last_login_at`.
  - `ProfileService` — perubahan password dengan verifikasi password lama.
  - `SettingsService` — pembacaan/pengaturan key-value pengaturan sistem.

### 2.4 Dependency Injection

Controller **tidak pernah** membuat service secara langsung (`new`). Semua service ditanam lewat **constructor injection** menggunakan interface:

```php
// app/Http/Controllers/Academic/ScheduleController.php
public function __construct(
    protected ScheduleServiceInterface $scheduleService,
    protected GreedySchedulingService $greedyService,
) {}
```

Binding interface → implementasi didefinisikan di `app/Providers/RepositoryServiceProvider.php`:

```php
$this->app->bind(ScheduleRepositoryInterface::class, EloquentScheduleRepository::class);
$this->app->bind(ScheduleServiceInterface::class, ScheduleService.class);
// ... 11 binding repository + 13 binding service
$this->app->singleton(GreedySchedulingService::class, GreedySchedulingService::class);
```

> `GreedySchedulingService` didaftarkan sebagai **singleton konkret** (tanpa interface) karena merupakan komponen inti algoritma yang menjadi fokus skripsi.

### 2.5 Model-Event Audit Logging

`AppServiceProvider::boot()` memasang listener *closure* pada model `Schedule`, `Room`, `Course`, `Announcement`, `Building`, dan `Faculty` untuk otomatis menulis `AuditLog` saat event `created`, `updated`, dan `deleted` — audit trail tanpa perlu menyebarkan kode logging di setiap controller.

---

## 3. Alur Request (Request Lifecycle)

### 3.1 Alur Umum CRUD

```
Browser (Blade/AJAX)
    │  GET/POST/PATCH/DELETE /resource
    ▼
routes/web.php
    │  middleware: auth (+ role:admin untuk /reports, /settings)
    ▼
Controller (app/Http/Controllers/**)
    │  1. FormRequest → validasi input (otomatis sebelum method jalan)
    │  2. Method controller memanggil Service via interface (DI)
    ▼
Service (app/Services/**)
    │  Business logic / koordinasi
    ▼
Repository (app/Repositories/Eloquent/**)
    │  Query Eloquent + eager loading
    ▼
Model Eloquent (app/Models/**)  →  Database (28 tabel)
    ▲
    │  data kembali sebagai Collection/Model
Service → Controller → Blade View (resources/views/**) → HTML ke Browser
```

### 3.2 Alur Khusus Pembuatan Jadwal dengan Algoritma Greedy

Ini adalah **alur inti sistem** (fitur skripsi):

```
Admin mengisi form jadwal (create/edit)
    ▼
StoreScheduleRequest / UpdateScheduleRequest  →  validasi field
    ▼
ScheduleController::store() / update()
    ▼
GreedySchedulingService::detectConflicts(data)
    │
    ├─ TIDAK ADA konflik ──────────────────────────────┐
    │                                                  ▼
    │                              Simpan jadwal (publikasi_status = 'Final')
    │                              recordHistory('Dibuat'/'Diubah')
    │                              redirect → index
    │
    └─ ADA KONFLIK (ruangan / dosen) ──────────────────┐
                                                       ▼
                          Simpan jadwal (publikasi_status = 'Draft')
                          recordHistory() → HistoriJadwal (versi 1)
                                                       ▼
                          GreedySchedulingService::generateCandidates()
                          (Strategi A: ganti ruangan, B: geser jam, C: ganti hari)
                                                       ▼
                          GreedySchedulingService::evaluateCandidates(top N = 3)
                          (skoring 5 kriteria berbobot → urut descending → top-3)
                                                       ▼
                          saveConflictsAndRecommendations() [DB::transaction]
                          → tabel konflik_jadwal + rekomendasi_jadwal
                                                       ▼
                          redirect → halaman konflik (schedules/{id}/conflict)
                                                       ▼
                          Admin memilih rekomendasi → applyRecommendation()
                          [jadwal diperbarui, konflik 'Diselesaikan',
                           status_pilihan 'Dipilih'/'Ditolak', histori versi berikutnya]
                                                       ▼
                          Admin menekan "Publikasi" → publish()
                          (Draft/Final → 'Dipublikasi', catat published_by/at + histori)
```

---

## 4. Struktur Folder Proyek

```
smart-academic/
├── app/
│   ├── Contracts/            # Interface (12 repository + 15 service)
│   ├── Enums/                # 18 PHP Backed Enum (Day, RoomStatus, ScheduleStatus, dll.)
│   ├── Http/
│   │   ├── Controllers/      # 25+ controller per modul (Academic, Room, Course, dll.)
│   │   ├── Middleware/       # RoleMiddleware, PermissionMiddleware
│   │   └── Requests/         # 26 FormRequest validasi per domain
│   ├── Models/               # 20 Model Eloquent
│   ├── Providers/            # AppServiceProvider, AuthServiceProvider, RepositoryServiceProvider
│   ├── Repositories/
│   │   └── Eloquent/         # 11 Eloquent Repository
│   ├── Services/             # 16 Service (termasuk GreedySchedulingService)
│   └── View/Components/      # AppLayout, GuestLayout
├── bootstrap/
│   ├── app.php               # Konfigurasi middleware alias (role, permission), routing
│   └── providers.php         # Registrasi provider aplikasi
├── config/                   # 12 file konfigurasi (database, auth, permission, dll.)
├── database/
│   ├── migrations/           # 28 file migrasi
│   └── seeders/              # DatabaseSeeder, RolePermissionSeeder, AdminSeeder, DataSeeder
├── docs/                     # Dokumen proyek (termasuk dokumen ini)
├── public/                   # Entry web, aset publik, gambar logo ITICM
├── resources/
│   ├── css/app.css           # Sistem desain CSS kustom
│   ├── js/app.js             # Alpine.js + store sidebar
│   └── views/                # Template Blade per modul
├── routes/
│   ├── web.php               # Route utama aplikasi
│   ├── auth.php              # Route autentikasi (Breeze)
│   └── console.php           # Command closure (inspire)
├── storage/                  # Log, cache, session, view compile
└── tests/
    ├── Feature/              # 17 test (Academic/*, Auth/*, Database/*, Notification/*, ProfileTest, ExampleTest)
    └── Unit/                 # ExampleTest + Services/GreedySchedulingServiceTest
```

---

## 5. Diagram Komponen (Textual)

```
                        ┌──────────────────────┐
                        │       Browser        │
                        └──────────┬───────────┘
                                   │ HTTP
                        ┌──────────▼───────────┐
                        │   routes/web.php     │
                        │  + middleware auth/   │
                        │     role:admin        │
                        └──────────┬───────────┘
                                   │
              ┌────────────────────┼─────────────────────┐
              ▼                    ▼                     ▼
      ┌───────────────┐  ┌─────────────────┐   ┌──────────────────┐
      │  Controller   │  │  Controller     │   │  Controller      │
      │  Master Data  │  │  Schedule ★     │   │  Reporting/      │
      │  (CRUD)       │  │                 │   │  Settings        │
      └───────┬───────┘  └────────┬────────┘   └──────────────────┘
              │                   │
              ▼                   ▼
      ┌───────────────┐  ┌─────────────────────────┐
      │ Service CRUD  │  │ GreedySchedulingService │
      │ (delegasi)    │  │ • detectConflicts()     │
      └───────┬───────┘  │ • generateCandidates()  │
              │          │ • evaluateCandidates()  │
              │          │ • applyRecommendation() │
              │          └───────────┬─────────────┘
              ▼                      │
      ┌───────────────┐              │
      │  Repository   │◄─────────────┘
      │  (Eloquent)   │
      └───────┬───────┘
              ▼
      ┌───────────────┐     ┌──────────────────────────┐
      │ Model Eloquent│────►│  Database (28 tabel)     │
      │ (20 model)    │     │  schedules, konflik_*,   │
      └───────────────┘     │  rekomendasi_*, histori_*│
                            └──────────────────────────┘
```

---

## 6. Perbandingan Blueprint vs Implementasi

| Aspek Blueprint (docs/11) | Implementasi Aktual |
|---|---|
| Clean Architecture + Repository Pattern | ✅ Diimplementasikan (Contract → Repository → Service → Controller) |
| Policy Mapping | ⬜ Belum ada `app/Policies`; otorisasi via middleware `role` + pengecekan `hasRole()` di view/controller |
| Event & Listener custom | ⬜ Direncanakan; yang dipakai hanya event auth bawaan (`Registered`, `Verified`, `PasswordReset`, `Lockout`) |
| Queue job (export/import/backup) | ⬜ Tabel queue tersedia, belum ada job yang didefinisikan |
| DTO (Data Transfer Object) | ⬜ Data antar layer berupa array tervalidasi (bentuk array didefinisikan lewat PHPDoc) |
| Audit log | ✅ Implementasi via model-event closure di `AppServiceProvider` + histori jadwal berversi |

> Catatan: folder scaffolding `app/Actions`, `app/DTOs`, `app/Helpers`, `app/Traits`, `app/Rules`, `app/Exceptions`, `app/Jobs`, `app/Events`, `app/Listeners`, `app/Mail`, `app/Observers`, `app/Policies` sudah disiapkan mengikuti standar struktur (docs/12) tetapi belum berisi kode — fleksibilitas pengembangan di masa depan.

---

## Referensi

- `app/Providers/RepositoryServiceProvider.php` — seluruh binding DI
- `app/Providers/AppServiceProvider.php` — view composer + audit log
- `bootstrap/app.php` — registrasi middleware alias
- `routes/web.php` — peta route
- `docs/11-architecture/laravel-software-architecture-blueprint.md` — blueprint awal
