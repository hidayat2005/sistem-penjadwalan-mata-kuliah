# Laravel Software Architecture Blueprint

## Smart Academic Scheduling & Classroom Management System

| **Dokumen** | Laravel Software Architecture Blueprint |
|---|---|
| **Project** | Smart Academic Scheduling & Classroom Management System |
| **Framework** | Laravel 13 |
| **Architecture** | Clean Architecture + Repository Pattern |
| **Versi** | 1.0 |
| **Status** | Final |
| **Tanggal** | 23 Juli 2026 |
| **Penulis** | Tim Arsitek Perangkat Lunak |
| **Referensi** | Seluruh Dokumen Project Knowledge Base |

---

# Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Architecture Overview](#2-architecture-overview)
3. [Layer Architecture](#3-layer-architecture)
4. [Module Architecture](#4-module-architecture)
5. [Folder Responsibility](#5-folder-responsibility)
6. [Request Flow](#6-request-flow)
7. [Dependency Diagram Specification](#7-dependency-diagram-specification)
8. [Repository Mapping](#8-repository-mapping)
9. [Service Mapping](#9-service-mapping)
10. [Controller Mapping](#10-controller-mapping)
11. [Middleware Mapping](#11-middleware-mapping)
12. [Policy Mapping](#12-policy-mapping)
13. [Event & Listener Planning](#13-event--listener-planning)
14. [Queue Planning](#14-queue-planning)
15. [Cache Strategy](#15-cache-strategy)
16. [Logging Strategy](#16-logging-strategy)
17. [Configuration Strategy](#17-configuration-strategy)
18. [Error Handling Strategy](#18-error-handling-strategy)
19. [Architecture Decision Record](#19-architecture-decision-record)
20. [Traceability Matrix](#20-traceability-matrix)
21. [Ringkasan](#21-ringkasan)
22. [Referensi Dokumen](#22-referensi-dokumen)
23. [Change Log](#23-change-log)
24. [Version History](#24-version-history)

---

# 1. Pendahuluan

## 1.1 Tujuan Dokumen

Dokumen Laravel Software Architecture Blueprint ini bertujuan untuk mendefinisikan arsitektur perangkat lunak sistem **Smart Academic Scheduling & Classroom Management System** menggunakan framework Laravel 13 dengan pendekatan **Clean Architecture**. Dokumen ini menjadi acuan seluruh proses pengembangan dan memastikan:

- Konsistensi arsitektur di seluruh tim
- Scalability sistem
- Maintainability kode
- Testability komponen
- Enterprise standard

## 1.2 Prinsip Arsitektur

| Prinsip | Deskripsi |
|---|---|
| **Clean Architecture** | Pemisahan concern berdasarkan layer |
| **SOLID Principle** | Single Responsibility, Open-Closed, Liskov Substitution, Interface Segregation, Dependency Inversion |
| **Repository Pattern** | Abstraksi akses data |
| **Service Layer** | Pemisahan business logic |
| **Dependency Injection** | Loose coupling antar komponen |
| **DRY** | Don't Repeat Yourself |
| **KISS** | Keep It Simple, Stupid |

## 1.3 Referensi Dokumen

| No | Dokumen | Versi | Deskripsi |
|---|---|---|---|
| 1 | PRD_Smart_Academic_Scheduling.md | 1.0 | Product Requirement Document |
| 2 | SRS_Smart_Academic_Scheduling.md | 1.0 | Software Requirement Specification |
| 3 | user-stories.md | 1.0 | User Stories |
| 4 | use-case-specification.md | 1.0 | Use Case Specification |
| 5 | activity-flow-specification.md | 1.0 | Activity Flow |
| 6 | sequence-diagram-specification.md | 1.0 | Sequence Diagram |
| 7 | domain-model-class-specification.md | 1.0 | Domain Model |
| 8 | database-requirement-analysis.md | 1.0 | Database Analysis |
| 9 | entity-relationship-diagram-specification.md | 1.0 | ERD |
| 10 | physical-database-schema.md | 1.0 | Physical Schema |

## 1.4 Ringkasan

| Aspek | Detail |
|---|---|
| **Framework** | Laravel 13 |
| **PHP Version** | 8.3+ |
| **Architecture** | Clean Architecture |
| **Database** | MySQL 8.x |
| **Total Module** | 14 |
| **Total Controller** | 14 |
| **Total Service** | 18 |
| **Total Repository** | 18 |
| **Total Policy** | 12 |
| **Total Event** | 8 |
| **Total Listener** | 12 |

---

# 2. Architecture Overview

## 2.1 Architecture Layers

```
┌─────────────────────────────────────────────────────────────────┐
│                    PRESENTATION LAYER                           │
│  ┌─────────┐  ┌─────────┐  ┌─────────┐  ┌──────────────────┐  │
│  │  Blade   │  │  Livewire│  │  Views  │  │   Components     │  │
│  └─────────┘  └─────────┘  └─────────┘  └──────────────────┘  │
├─────────────────────────────────────────────────────────────────┤
│                    APPLICATION LAYER                            │
│  ┌─────────┐  ┌─────────┐  ┌─────────┐  ┌──────────────────┐  │
│  │Controller│  │Middleware│  │  Route  │  │   FormRequest    │  │
│  └─────────┘  └─────────┘  └─────────┘  └──────────────────┘  │
├─────────────────────────────────────────────────────────────────┤
│                      DOMAIN LAYER                               │
│  ┌─────────┐  ┌─────────┐  ┌─────────┐  ┌──────────────────┐  │
│  │ Service  │  │  Policy │  │  Event  │  │   Listener       │  │
│  └─────────┘  └─────────┘  └─────────┘  └──────────────────┘  │
├─────────────────────────────────────────────────────────────────┤
│                 INFRASTRUCTURE LAYER                            │
│  ┌─────────┐  ┌─────────┐  ┌─────────┐  ┌──────────────────┐  │
│  │  Queue   │  │  Mail   │  │  Cache  │  │   Notification   │  │
│  └─────────┘  └─────────┘  └─────────┘  └──────────────────┘  │
├─────────────────────────────────────────────────────────────────┤
│                  PERSISTENCE LAYER                              │
│  ┌─────────┐  ┌─────────┐  ┌─────────┐  ┌──────────────────┐  │
│  │Repository│  │  Model  │  │ Eloquent│  │   Migration      │  │
│  └─────────┘  └─────────┘  └─────────┘  └──────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
```

## 2.2 Data Flow

```
User Request
     ↓
Browser/Client
     ↓
HTTP Request
     ↓
┌─────────────────┐
│     Route       │ ← Web.php / api.php
└────────┬────────┘
         ↓
┌─────────────────┐
│   Middleware     │ ← Auth, Role, CSRF, Rate Limit
└────────┬────────┘
         ↓
┌─────────────────┐
│  FormRequest    │ ← Validation Rules
└────────┬────────┘
         ↓
┌─────────────────┐
│   Controller    │ ← Orchestration Layer
└────────┬────────┘
         ↓
┌─────────────────┐
│    Service      │ ← Business Logic
└────────┬────────┘
         ↓
┌─────────────────┐
│  Repository     │ ← Data Access Abstraction
└────────┬────────┘
         ↓
┌─────────────────┐
│     Model       │ ← Eloquent ORM
└────────┬────────┘
         ↓
┌─────────────────┐
│    Database     │ ← MySQL 8.x
└─────────────────┘
```

## 2.3 Dependency Rules

| Layer | Boleh Diakses Oleh | Boleh Mengakses |
|---|---|---|
| **Presentation** | Semua layer | Application, Domain |
| **Application** | Presentation | Domain, Infrastructure |
| **Domain** | Semua layer | Tidak ada (Independent) |
| **Infrastructure** | Application | Persistence |
| **Persistence** | Application, Infrastructure | Database |

## 2.4 Responsibility Matrix

| Layer | Tanggung Jawab |
|---|---|
| **Presentation** | UI rendering, user interaction, HTTP response |
| **Application** | Request handling, validation, orchestration |
| **Domain** | Business logic, rules, entities |
| **Infrastructure** | External services, queues, mail, cache |
| **Persistence** | Data access, CRUD operations, queries |

---

# 3. Layer Architecture

## 3.1 Presentation Layer

| Komponen | Tanggung Jawab | Lokasi |
|---|---|---|
| **Blade Templates** | Rendering HTML, layout | resources/views/ |
| **Blade Components** | Reusable UI components | resources/views/components/ |
| **Livewire Components** | Interactive components (jika diperlukan) | app/Livewire/ |
| **Assets** | CSS, JS, images | public/, resources/css/, resources/js/ |

## 3.2 Application Layer

| Komponen | Tanggung Jawab | Lokasi |
|---|---|---|
| **Controllers** | Handle HTTP requests, orchestrate services | app/Http/Controllers/ |
| **FormRequests** | Validate incoming data | app/Http/Requests/ |
| **Middleware** | Cross-cutting concerns (auth, role, etc.) | app/Http/Middleware/ |
| **Resources** | Transform Eloquent models to JSON | app/Http/Resources/ |
| **Routes** | Define URL endpoints | routes/web.php, routes/api.php |

## 3.3 Domain Layer

| Komponen | Tanggung Jawab | Lokasi |
|---|---|---|
| **Services** | Business logic, use cases | app/Services/ |
| **Policies** | Authorization rules | app/Policies/ |
| **Events** | Domain events | app/Events/ |
| **Listeners** | Event handlers | app/Listeners/ |
| **Actions** | Single-purpose operations | app/Actions/ |
| **DTOs** | Data Transfer Objects | app/DTOs/ |
| **Enums** | Enumeration types | app/Enums/ |
| **Rules** | Custom validation rules | app/Rules/ |
| **Traits** | Reusable behaviors | app/Traits/ |
| **Helpers** | Utility functions | app/Helpers/ |

## 3.4 Infrastructure Layer

| Komponen | Tanggung Jawab | Lokasi |
|---|---|---|
| **Queue Jobs** | Async processing | app/Jobs/ |
| **Mails** | Email sending | app/Mail/ |
| **Notifications** | System notifications | app/Notifications/ |
| **Console Commands** | CLI commands | app/Console/Commands/ |
| **Exceptions** | Error handling | app/Exceptions/ |

## 3.5 Persistence Layer

| Komponen | Tanggung Jawab | Lokasi |
|---|---|---|
| **Repositories** | Data access abstraction | app/Repositories/ |
| **Contracts** | Repository interfaces | app/Contracts/ |
| **Models** | Eloquent models | app/Models/ |
| **Migrations** | Database schema | database/migrations/ |
| **Seeders** | Default data | database/seeders/ |
| **Factories** | Test data generation | database/factories/ |
| **Observers** | Model lifecycle events | app/Observers/ |

---

# 4. Module Architecture

## 4.1 Module Definition

| No | Module | Deskripsi | Domain |
|---|---|---|---|
| 1 | **Dashboard** | Ringkasan statistik dan widget | Presentation |
| 2 | **Authentication** | Login, logout, session | Application |
| 3 | **Academic Scheduling** | CRUD jadwal perkuliahan | Domain (Core) |
| 4 | **Academic Calendar** | Event kalender akademik | Domain (Core) |
| 5 | **Exam Scheduling** | Jadwal ujian UTS/UAS | Domain |
| 6 | **Lecturer Schedule** | Jadwal mengajar dosen | Domain |
| 7 | **Student Schedule** | Jadwal mahasiswa | Domain |
| 8 | **Course Management** | CRUD mata kuliah | Domain (Supporting) |
| 9 | **Room Management** | CRUD ruangan | Domain (Supporting) |
| 10 | **Room Status** | Status real-time ruangan | Domain (Core) |
| 11 | **Announcement** | Pengumuman akademik | Domain (Supporting) |
| 12 | **Notification** | Notifikasi sistem | Domain (Supporting) |
| 13 | **Reporting** | Laporan dan analitik | Domain (Supporting) |
| 14 | **Settings** | Pengaturan sistem | Infrastructure |

## 4.2 Module Structure

```
app/
├── Http/
│   └── Controllers/
│       ├── Dashboard/
│       ├── Auth/
│       ├── Academic/
│       ├── Calendar/
│       ├── Exam/
│       ├── Lecturer/
│       ├── Student/
│       ├── Course/
│       ├── Room/
│       ├── RoomStatus/
│       ├── Announcement/
│       ├── Notification/
│       ├── Reporting/
│       └── Settings/
├── Services/
│   ├── Dashboard/
│   ├── Auth/
│   ├── Academic/
│   ├── Calendar/
│   ├── Exam/
│   ├── Lecturer/
│   ├── Student/
│   ├── Course/
│   ├── Room/
│   ├── RoomStatus/
│   ├── Announcement/
│   ├── Notification/
│   ├── Reporting/
│   └── Settings/
├── Repositories/
│   ├── Eloquent/
│   └── Contracts/
├── Models/
├── Policies/
├── Events/
├── Listeners/
└── ...
```

## 4.3 Module Dependency

| Module | Dependencies |
|---|---|
| Dashboard | All modules (read-only) |
| Authentication | User, Role |
| Academic Scheduling | Course, Lecturer, Room, Semester |
| Academic Calendar | AcademicYear |
| Exam Scheduling | Course, Lecturer, Room, Semester |
| Lecturer Schedule | Lecturer, Schedule |
| Student Schedule | Student, Schedule |
| Course Management | StudyProgram, Semester |
| Room Management | Building |
| Room Status | Room, Schedule |
| Announcement | User |
| Notification | User |
| Reporting | All modules (read-only) |
| Settings | SystemSetting |

---

# 5. Folder Responsibility

## 5.1 app/ Root

| Folder | Tanggung Jawab |
|---|---|
| **Actions/** | Single-purpose operation classes (Command pattern) |
| **Console/** | Artisan commands dan scheduled tasks |
| **Contracts/** | Interface contracts (Repository, Service interfaces) |
| **DTOs/** | Data Transfer Objects untuk passing data |
| **Enums/** | Enumeration types (Status, Role, Day, etc.) |
| **Events/** | Event classes untuk domain events |
| **Exceptions/** | Custom exception classes |
| **Helpers/** | Utility helper functions |
| **Http/** | Controllers, Requests, Middleware, Resources |
| **Jobs/** | Queue jobs untuk async processing |
| **Listeners/** | Event listener classes |
| **Mail/** | Mailable classes untuk email |
| **Models/** | Eloquent model classes |
| **Notifications/** | Database/Slack notification classes |
| **Observers/** | Model observer classes |
| **Policies/** | Authorization policy classes |
| **Providers/** | Service providers |
| **Repositories/** | Repository implementations |
| **Rules/** | Custom validation rule classes |
| **Services/** | Business logic service classes |
| **Traits/** | Reusable trait behaviors |

## 5.2 app/Http/

| Folder | Tanggung Jawab |
|---|---|
| **Controllers/** | Handle HTTP requests |
| **Controllers/Dashboard/** | Dashboard controller |
| **Controllers/Auth/** | Authentication controllers |
| **Controllers/Academic/** | Academic scheduling controllers |
| **Controllers/Calendar/** | Calendar controllers |
| **Controllers/Exam/** | Exam scheduling controllers |
| **Controllers/Lecturer/** | Lecturer schedule controllers |
| **Controllers/Student/** | Student schedule controllers |
| **Controllers/Course/** | Course management controllers |
| **Controllers/Room/** | Room management controllers |
| **Controllers/RoomStatus/** | Room status controllers |
| **Controllers/Announcement/** | Announcement controllers |
| **Controllers/Notification/** | Notification controllers |
| **Controllers/Reporting/** | Reporting controllers |
| **Controllers/Settings/** | Settings controllers |
| **Middleware/** | HTTP middleware |
| **Requests/** | Form request validation |
| **Resources/** | API resource transformers |

## 5.3 app/Services/

| Folder | Tanggung Jawab |
|---|---|
| **Dashboard/** | Dashboard aggregation services |
| **Auth/** | Authentication services |
| **Academic/** | Academic scheduling services |
| **Calendar/** | Calendar services |
| **Exam/** | Exam scheduling services |
| **Lecturer/** | Lecturer schedule services |
| **Student/** | Student schedule services |
| **Course/** | Course management services |
| **Room/** | Room management services |
| **RoomStatus/** | Room status services |
| **Announcement/** | Announcement services |
| **Notification/** | Notification services |
| **Reporting/** | Reporting services |
| **Settings/** | Settings services |

## 5.4 app/Repositories/

| Folder | Tanggung Jawab |
|---|---|
| **Contracts/** | Repository interfaces |
| **Eloquent/** | Eloquent repository implementations |

## 5.5 resources/views/

| Folder | Tanggung Jawab |
|---|---|
| **layouts/** | Layout templates |
| **components/** | Blade components |
| **dashboard/** | Dashboard views |
| **auth/** | Authentication views |
| **academic/** | Academic scheduling views |
| **calendar/** | Calendar views |
| **exam/** | Exam scheduling views |
| **lecturer/** | Lecturer schedule views |
| **student/** | Student schedule views |
| **course/** | Course management views |
| **room/** | Room management views |
| **room-status/** | Room status views |
| **announcement/** | Announcement views |
| **notification/** | Notification views |
| **reporting/** | Reporting views |
| **settings/** | Settings views |
| **profile/** | Profile views |

## 5.6 routes/

| File | Tanggung Jawab |
|---|---|
| **web.php** | Web routes (session-based) |
| **api.php** | API routes (token-based) |
| **console.php** | Console routes |
| **channels.php** | Broadcasting channels |

## 5.7 config/

| File | Tanggung Jawab |
|---|---|
| **app.php** | Application configuration |
| **database.php** | Database configuration |
| **cache.php** | Cache configuration |
| **queue.php** | Queue configuration |
| **mail.php** | Mail configuration |
| **auth.php** | Authentication configuration |

---

# 6. Request Flow

## 6.1 Complete Request Flow

```
┌─────────────────────────────────────────────────────────────────┐
│                         USER                                    │
│                     (Browser/Client)                            │
└──────────────────────────┬──────────────────────────────────────┘
                           │ HTTP Request
                           ↓
┌─────────────────────────────────────────────────────────────────┐
│                        ROUTE                                    │
│                    routes/web.php                               │
│              Route::get('/schedules', ...)                      │
└──────────────────────────┬──────────────────────────────────────┘
                           │ Route matched
                           ↓
┌─────────────────────────────────────────────────────────────────┐
│                     MIDDLEWARE                                  │
│  ┌─────────────┐  ┌─────────────┐  ┌────────────────────────┐ │
│  │   Auth      │  │   Role      │  │  RateLimiter            │ │
│  └─────────────┘  └─────────────┘  └────────────────────────┘ │
└──────────────────────────┬──────────────────────────────────────┘
                           │ Authentication passed
                           ↓
┌─────────────────────────────────────────────────────────────────┐
│                  FORM REQUEST                                   │
│              StoreScheduleRequest                              │
│         (Validates incoming data)                              │
└──────────────────────────┬──────────────────────────────────────┘
                           │ Validation passed
                           ↓
┌─────────────────────────────────────────────────────────────────┐
│                    CONTROLLER                                   │
│              ScheduleController                                │
│          (Orchestration layer)                                 │
└──────────────────────────┬──────────────────────────────────────┘
                           │ Calls service
                           ↓
┌─────────────────────────────────────────────────────────────────┐
│                     SERVICE                                     │
│              ScheduleService                                   │
│         (Business logic)                                       │
└────────┬───────────────────────────────┬────────────────────────┘
         │                               │
         ↓                               ↓
┌─────────────────┐            ┌─────────────────┐
│   REPOSITORY    │            │  EVENT/QUEUE    │
│ ScheduleRepo    │            │  (if needed)    │
└────────┬────────┘            └─────────────────┘
         │
         ↓
┌─────────────────┐
│     MODEL       │
│  Schedule       │
└────────┬────────┘
         │
         ↓
┌─────────────────┐
│    DATABASE     │
│    MySQL        │
└─────────────────┘
```

## 6.2 Flow Description

| Step | Layer | Komponen | Tanggung Jawab |
|---|---|---|---|
| 1 | - | User | Mengirim HTTP request |
| 2 | Application | Route | Memetakan URL ke controller |
| 3 | Application | Middleware | Validasi autentikasi & otorisasi |
| 4 | Application | FormRequest | Validasi data input |
| 5 | Application | Controller | Mengkoordinasi service |
| 6 | Domain | Service | Menjalankan business logic |
| 7 | Persistence | Repository | Mengakses data |
| 8 | Persistence | Model | ORM operations |
| 9 | Persistence | Database | Menyimpan/mengambil data |
| 10 | Application | Controller | Mengembalikan response |
| 11 | Presentation | View/JSON | Menampilkan hasil |

---

# 7. Dependency Diagram Specification

## 7.1 Dependency Rules

```
┌─────────────────────────────────────────────────────────────────┐
│                    PRESENTATION LAYER                           │
│                                                                 │
│  ✅ BOLEH:                                                     │
│  - Memanggil Application Layer (Controller)                    │
│  - Menggunakan Blade Components                                │
│                                                                 │
│  ❌ TIDAK BOLEH:                                               │
│  - Memanggil Persistence Layer langsung                        │
│  - Mengakses Database langsung                                 │
└──────────────────────────┬──────────────────────────────────────┘
                           │
                           ↓
┌─────────────────────────────────────────────────────────────────┐
│                    APPLICATION LAYER                            │
│                                                                 │
│  ✅ BOLEH:                                                     │
│  - Memanggil Domain Layer (Service, Policy)                    │
│  - Menggunakan FormRequest                                     │
│  - Menggunakan Middleware                                      │
│                                                                 │
│  ❌ TIDAK BOLEH:                                               │
│  - Memanggil Persistence Layer langsung                        │
│  - Mengakses Model langsung dari Controller                    │
└──────────────────────────┬──────────────────────────────────────┘
                           │
                           ↓
┌─────────────────────────────────────────────────────────────────┐
│                      DOMAIN LAYER                               │
│                                                                 │
│  ✅ BOLEH:                                                     │
│  - Menggunakan Contracts (Interfaces)                          │
│  - Memanggil Service lain                                     │
│  - Dispatch Events                                            │
│                                                                 │
│  ❌ TIDAK BOLEH:                                               │
│  - Mengakses Framework tertentu (Laravel, Eloquent)            │
│  - Direct database access                                     │
└──────────────────────────┬──────────────────────────────────────┘
                           │
                           ↓
┌─────────────────────────────────────────────────────────────────┐
│                 INFRASTRUCTURE LAYER                            │
│                                                                 │
│  ✅ BOLEH:                                                     │
│  - Mengimplementasi Contracts                                  │
│  - Menggunakan Queue, Mail, Cache                             │
│  - Mengakses External Services                                │
│                                                                 │
│  ❌ TIDAK BOLEH:                                               │
│  - Direct UI rendering                                        │
│  - Business logic                                             │
└──────────────────────────┬──────────────────────────────────────┘
                           │
                           ↓
┌─────────────────────────────────────────────────────────────────┐
│                  PERSISTENCE LAYER                              │
│                                                                 │
│  ✅ BOLEH:                                                     │
│  - Mengakses Database                                         │
│  - Menggunakan Eloquent ORM                                   │
│  - Menjalankan Migration                                      │
│                                                                 │
│  ❌ TIDAK BOLEH:                                               │
│  - Business logic                                             │
│  - UI rendering                                               │
└─────────────────────────────────────────────────────────────────┘
```

## 7.2 Dependency Matrix

| Dari \ Ke | Presentation | Application | Domain | Infrastructure | Persistence |
|---|---|---|---|---|---|
| **Presentation** | ✅ | ✅ | ✅ | ❌ | ❌ |
| **Application** | ❌ | ✅ | ✅ | ✅ | ❌ |
| **Domain** | ❌ | ❌ | ✅ | ❌ | ❌ |
| **Infrastructure** | ❌ | ✅ | ✅ | ✅ | ✅ |
| **Persistence** | ❌ | ✅ | ✅ | ❌ | ✅ |

---

# 8. Repository Mapping

## 8.1 Repository Contracts (Interfaces)

| Interface | Implementasi | Entity |
|---|---|---|
| UserRepositoryInterface | EloquentUserRepository | User |
| RoleRepositoryInterface | EloquentRoleRepository | Role |
| FacultyRepositoryInterface | EloquentFacultyRepository | Faculty |
| StudyProgramRepositoryInterface | EloquentStudyProgramRepository | StudyProgram |
| AcademicYearRepositoryInterface | EloquentAcademicYearRepository | AcademicYear |
| SemesterRepositoryInterface | EloquentSemesterRepository | Semester |
| CourseRepositoryInterface | EloquentCourseRepository | Course |
| BuildingRepositoryInterface | EloquentBuildingRepository | Building |
| RoomRepositoryInterface | EloquentRoomRepository | Room |
| LecturerRepositoryInterface | EloquentLecturerRepository | Lecturer |
| StudentRepositoryInterface | EloquentStudentRepository | Student |
| ScheduleRepositoryInterface | EloquentScheduleRepository | Schedule |
| AcademicCalendarRepositoryInterface | EloquentAcademicCalendarRepository | AcademicCalendar |
| ExamScheduleRepositoryInterface | EloquentExamScheduleRepository | ExamSchedule |
| AnnouncementRepositoryInterface | EloquentAnnouncementRepository | Announcement |
| NotificationRepositoryInterface | EloquentNotificationRepository | Notification |
| SystemSettingRepositoryInterface | EloquentSystemSettingRepository | SystemSetting |
| AuditLogRepositoryInterface | EloquentAuditLogRepository | AuditLog |

## 8.2 Repository Methods

| Repository | Methods |
|---|---|
| **UserRepositoryInterface** | findById, findByEmail, create, update, delete, getActiveUsers |
| **RoleRepositoryInterface** | findById, findByName, create, getAllRoles |
| **FacultyRepositoryInterface** | findById, findByCode, create, update, delete, getActiveFaculties |
| **StudyProgramRepositoryInterface** | findById, findByFaculty, create, update |
| **AcademicYearRepositoryInterface** | findById, getActiveYear, create |
| **SemesterRepositoryInterface** | findById, getActiveSemester, findByYear, create |
| **CourseRepositoryInterface** | findById, findByCode, findByStudyProgram, findBySemester, create, update, delete |
| **BuildingRepositoryInterface** | findById, findByName, create, update, getAllBuildings |
| **RoomRepositoryInterface** | findById, findByCode, findByBuilding, findByType, create, update, delete, getAvailableRooms |
| **LecturerRepositoryInterface** | findById, findByNidn, findByName, findByFaculty, create, update |
| **StudentRepositoryInterface** | findById, findByNim, findByFaculty, create, update |
| **ScheduleRepositoryInterface** | findById, findBySemester, findByLecturer, findByRoom, findByDay, findByStudent, checkConflict, create, update, delete |
| **AcademicCalendarRepositoryInterface** | findById, findByYear, findByMonth, findByType, create, update, delete |
| **ExamScheduleRepositoryInterface** | findById, findBySemester, findByType, findByCourse, create, update, delete |
| **AnnouncementRepositoryInterface** | findById, getPublished, findByCategory, findByAudience, create, update, delete |
| **NotificationRepositoryInterface** | findById, findByUser, getUnread, markAsRead, markAllAsRead |
| **SystemSettingRepositoryInterface** | getByKey, getGroup, set, getAll |
| **AuditLogRepositoryInterface** | create, findByUser, findByEntity, getRecentLogs |

---

# 9. Service Mapping

## 9.1 Service Contracts (Interfaces)

| Interface | Implementasi | Domain |
|---|---|---|
| DashboardServiceInterface | DashboardService | Dashboard |
| AuthServiceInterface | AuthService | Authentication |
| ScheduleServiceInterface | ScheduleService | Academic Scheduling |
| CalendarServiceInterface | CalendarService | Academic Calendar |
| ExamServiceInterface | ExamService | Exam Scheduling |
| LecturerScheduleServiceInterface | LecturerScheduleService | Lecturer Schedule |
| StudentScheduleServiceInterface | StudentScheduleService | Student Schedule |
| CourseServiceInterface | CourseService | Course Management |
| RoomServiceInterface | RoomService | Room Management |
| RoomStatusServiceInterface | RoomStatusService | Room Status |
| AnnouncementServiceInterface | AnnouncementService | Announcement |
| NotificationServiceInterface | NotificationService | Notification |
| ReportingServiceInterface | ReportingService | Reporting |
| SettingsServiceInterface | SettingsService | Settings |
| ScheduleConflictServiceInterface | ScheduleConflictService | Conflict Detection |
| ExportServiceInterface | ExportService | Export Operations |
| ImportServiceInterface | ImportService | Import Operations |
| BackupServiceInterface | BackupService | Backup/Restore |

## 9.2 Service Methods

### DashboardServiceInterface

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| getStatistics() | - | StatisticsData | Total MK, dosen, mahasiswa, ruangan |
| getRoomStatusSummary() | - | RoomSummary | Status ruangan ringkas |
| getTodaySchedule() | - | Collection | Jadwal hari ini |
| getLatestAnnouncements() | - | Collection | Pengumuman terbaru |
| getWeeklyRoomUsage() | - | Collection | Grafik penggunaan ruangan |
| getSemesterStatistics() | - | StatisticsData | Statistik perkuliahan semester |

### ScheduleServiceInterface

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| getSchedules() | filters | Collection | Ambil jadwal dengan filter |
| getScheduleById() | id | Schedule | Ambil detail jadwal |
| createSchedule() | data | Schedule | Buat jadwal baru |
| updateSchedule() | id, data | Schedule | Update jadwal |
| deleteSchedule() | id | boolean | Hapus jadwal |
| checkConflict() | data | ConflictResult | Cek bentrok |
| getTodaySchedule() | - | Collection | Jadwal hari ini |
| getWeeklySchedule() | lecturerId | Collection | Jadwal mingguan |
| getStudentSchedule() | studentId | Collection | Jadwal mahasiswa |

### ScheduleConflictServiceInterface

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| checkRoomConflict() | roomId, day, start, end, excludeId | ConflictResult | Cek bentrok ruangan |
| checkLecturerConflict() | lecturerId, day, start, end, excludeId | ConflictResult | Cek bentrok dosen |
| checkAllConflicts() | scheduleData | List\<ConflictResult\> | Cek semua bentrok |

### NotificationServiceInterface

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| notifyScheduleChange() | schedule, type | Notification | Notifikasi perubahan jadwal |
| notifyRoomChange() | schedule, oldRoom, newRoom | Notification | Notifikasi perubahan ruangan |
| notifyExamReminder() | exam | Notification | Notifikasi pengingat ujian |
| markAsRead() | notificationId | boolean | Tandai sudah dibaca |
| getUnreadCount() | userId | int | Jumlah belum dibaca |

---

# 10. Controller Mapping

## 10.1 Controller Specification

| Controller | Module | Routes | Methods |
|---|---|---|---|
| **DashboardController** | Dashboard | GET /dashboard | index, export |
| **LoginController** | Auth | GET/POST /login | showLoginForm, login, logout |
| **ScheduleController** | Academic | /schedules/* | index, create, store, show, edit, update, destroy, checkConflict |
| **CalendarController** | Calendar | /calendar/* | index, store, update, destroy |
| **ExamController** | Exam | /exams/* | index, create, store, show, edit, update, destroy, export |
| **LecturerScheduleController** | Lecturer | /lecturer-schedule/* | index, show |
| **StudentScheduleController** | Student | /student-schedule/* | index, print, exportIcs |
| **CourseController** | Course | /courses/* | index, create, store, show, edit, update, destroy, import |
| **RoomController** | Room | /rooms/* | index, create, store, show, edit, update, destroy, export |
| **RoomStatusController** | RoomStatus | /room-status/* | index, show, finder |
| **AnnouncementController** | Announcement | /announcements/* | index, create, store, show, edit, update, destroy |
| **NotificationController** | Notification | /notifications/* | index, markAsRead, markAllAsRead |
| **ReportingController** | Reporting | /reports/* | index, getStatistics, export |
| **SettingsController** | Settings | /settings/* | index, update, backup, restore, reset |
| **ProfileController** | Profile | /profile/* | index, update, updatePassword |

## 10.2 Controller - Service Mapping

| Controller | Service Dependency |
|---|---|
| DashboardController | DashboardService, ReportingService |
| LoginController | AuthService |
| ScheduleController | ScheduleService, ScheduleConflictService |
| CalendarController | CalendarService |
| ExamController | ExamService |
| LecturerScheduleController | LecturerScheduleService |
| StudentScheduleController | StudentScheduleService, ExportService |
| CourseController | CourseService, ImportService |
| RoomController | RoomService, ExportService |
| RoomStatusController | RoomStatusService |
| AnnouncementController | AnnouncementService |
| NotificationController | NotificationService |
| ReportingController | ReportingService |
| SettingsController | SettingsService, BackupService |
| ProfileController | UserService |

---

# 11. Middleware Mapping

## 11.1 Middleware Definition

| Middleware | Alias | Tanggung Jawab | Lokasi |
|---|---|---|---|
| **Authenticate** | auth | Cek apakah user sudah login | Illuminate\Auth\Middleware\Authenticate |
| **RoleMiddleware** | role | Cek role user | App\Http\Middleware\RoleMiddleware |
| **AdminMiddleware** | admin | Cek apakah admin | App\Http\Middleware\AdminMiddleware |
| **SuperAdminMiddleware** | superadmin | Cek apakah super admin | App\Http\Middleware\SuperAdminMiddleware |
| **ActiveSemesterMiddleware** | active.semester | Cek semester aktif | App\Http\Middleware\ActiveSemesterMiddleware |
| **MaintenanceMiddleware** | maintenance | Cek mode maintenance | Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance |
| **ThrottleRequests** | throttle | Rate limiting | Illuminate\Routing\Middleware\ThrottleRequests |
| **VerifyCsrfToken** | csrf | CSRF protection | Illuminate\Foundation\Http\Middleware\VerifyCsrfToken |
| **TrimStrings** | - | Trim whitespace | Illuminate\Foundation\Http\Middleware\TrimStrings |
| **ConvertEmptyStringsToNull** | - | Convert empty strings | Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull |

## 11.2 Middleware Group

| Group | Middlewares | Keterangan |
|---|---|---|
| **web** | EncryptCookies, AddQueuedCookiesToResponse, StartSession, ShareErrorsFromSession, VerifyCsrfToken, TrimStrings, ConvertEmptyStringsToNull | Default web middleware |
| **auth** | Authenticate | Autentikasi |
| **role:admin** | Authenticate, RoleMiddleware (admin) | Admin only |
| **role:superadmin** | Authenticate, SuperAdminMiddleware | Super admin only |
| **throttle:api** | ThrottleRequests (60,1) | Rate limit 60/menit |

## 11.3 Route Middleware Usage

| Route Group | Middlewares |
|---|---|
| Guest Routes (login, register) | web, throttle:api |
| Authenticated Routes | web, auth |
| Admin Routes | web, auth, role:admin |
| Super Admin Routes | web, auth, role:superadmin |
| API Routes | api, auth:api, throttle:api |

---

# 12. Policy Mapping

## 12.1 Policy Definition

| Policy | Entity | Roles |
|---|---|---|
| **SchedulePolicy** | Schedule | - create: admin<br>- update: admin<br>- delete: admin<br>- viewAny: all |
| **CoursePolicy** | Course | - create: admin<br>- update: admin<br>- delete: admin<br>- viewAny: all |
| **RoomPolicy** | Room | - create: admin<br>- update: admin<br>- delete: admin<br>- viewAny: all |
| **BuildingPolicy** | Building | - create: admin<br>- update: admin<br>- delete: admin<br>- viewAny: all |
| **AcademicCalendarPolicy** | AcademicCalendar | - create: admin<br>- update: admin<br>- delete: admin<br>- viewAny: all |
| **ExamSchedulePolicy** | ExamSchedule | - create: admin<br>- update: admin<br>- delete: admin<br>- viewAny: all |
| **AnnouncementPolicy** | Announcement | - create: admin<br>- update: admin<br>- delete: admin<br>- viewAny: all |
| **NotificationPolicy** | Notification | - viewAny: owner<br>- markAsRead: owner |
| **ProfilePolicy** | User | - update: owner<br>- updatePassword: owner |
| **SettingsPolicy** | SystemSetting | - update: superadmin<br>- viewAny: superadmin |
| **ReportPolicy** | Report | - viewAny: admin |
| **AuditLogPolicy** | AuditLog | - viewAny: superadmin |

## 12.2 Policy Methods

| Policy | Methods |
|---|---|
| **SchedulePolicy** | viewAny, view, create, update, delete |
| **CoursePolicy** | viewAny, view, create, update, delete |
| **RoomPolicy** | viewAny, view, create, update, delete |
| **AcademicCalendarPolicy** | viewAny, view, create, update, delete |
| **ExamSchedulePolicy** | viewAny, view, create, update, delete |
| **AnnouncementPolicy** | viewAny, view, create, update, delete |
| **NotificationPolicy** | viewAny, view, markAsRead |
| **ProfilePolicy** | view, update, updatePassword |
| **SettingsPolicy** | viewAny, update |

---

# 13. Event & Listener Planning

## 13.1 Event Definition

| No | Event | Deskripsi | Trigger |
|---|---|---|---|
| 1 | **ScheduleCreated** | Jadwal baru dibuat | StoreSchedule |
| 2 | **ScheduleUpdated** | Jadwal diubah | UpdateSchedule |
| 3 | **ScheduleDeleted** | Jadwal dihapus | DeleteSchedule |
| 4 | **ScheduleConflictDetected** | Bentrok terdeteksi | CheckConflict |
| 5 | **RoomStatusChanged** | Status ruangan berubah | UpdateRoomStatus |
| 6 | **AnnouncementPublished** | Pengumuman dipublikasikan | PublishAnnouncement |
| 7 | **ExamReminder** | Pengingat ujian | Scheduled Command |
| 8 | **UserLoggedIn** | User berhasil login | Login |

## 13.2 Listener Definition

| No | Listener | Events | Actions |
|---|---|---|---|
| 1 | **SendScheduleNotification** | ScheduleCreated, ScheduleUpdated, ScheduleDeleted | Kirim notifikasi ke dosen & mahasiswa terkait |
| 2 | **SendRoomChangeNotification** | ScheduleUpdated (room changed) | Kirim notifikasi perubahan ruangan |
| 3 | **LogScheduleActivity** | ScheduleCreated, ScheduleUpdated, ScheduleDeleted | Tulis audit log |
| 4 | **DetectScheduleConflict** | ScheduleCreated, ScheduleUpdated | Cek dan catat bentrok |
| 5 | **UpdateRoomStatus** | ScheduleCreated, ScheduleUpdated, ScheduleDeleted | Update status ruangan |
| 6 | **SendAnnouncementNotification** | AnnouncementPublished | Kirim notifikasi ke target audiens |
| 7 | **LogUserActivity** | UserLoggedIn | Tulis log login |
| 8 | **SendExamReminderNotification** | ExamReminder | Kirim pengingat ujian |
| 9 | **ClearScheduleCache** | ScheduleCreated, ScheduleUpdated, ScheduleDeleted | Bersihkan cache jadwal |
| 10 | **ClearDashboardCache** | ScheduleCreated, RoomStatusChanged | Bersihkan cache dashboard |
| 11 | **LogSecurityEvent** | UserLoggedIn (failed attempts) | Tulis log keamanan |
| 12 | **UpdateStatistics** | ScheduleCreated, CourseCreated | Update statistik dashboard |

## 13.3 Event-Listener Mapping

```
ScheduleCreated
  ├── SendScheduleNotification
  ├── LogScheduleActivity
  ├── DetectScheduleConflict
  ├── UpdateRoomStatus
  ├── ClearScheduleCache
  └── UpdateStatistics

ScheduleUpdated
  ├── SendScheduleNotification
  ├── SendRoomChangeNotification
  ├── LogScheduleActivity
  ├── DetectScheduleConflict
  ├── UpdateRoomStatus
  └── ClearScheduleCache

ScheduleDeleted
  ├── SendScheduleNotification
  ├── LogScheduleActivity
  ├── UpdateRoomStatus
  └── ClearScheduleCache

AnnouncementPublished
  └── SendAnnouncementNotification

UserLoggedIn
  ├── LogUserActivity
  └── LogSecurityEvent

ExamReminder
  └── SendExamReminderNotification
```

---

# 14. Queue Planning

## 14.1 Queue Jobs

| No | Job | Deskripsi | Queue | Priority |
|---|---|---|---|---|
| 1 | **SendScheduleNotificationJob** | Kirim notifikasi jadwal | notifications | High |
| 2 | **SendRoomChangeNotificationJob** | Kirim notifikasi ruangan | notifications | High |
| 3 | **SendAnnouncementNotificationJob** | Kirim notifikasi pengumuman | notifications | Medium |
| 4 | **SendExamReminderJob** | Kirim pengingat ujian | notifications | Medium |
| 5 | **ExportSchedulePdfJob** | Generate PDF jadwal | exports | Low |
| 6 | **ExportExamPdfJob** | Generate PDF ujian | exports | Low |
| 7 | **ExportStudentIcsJob** | Generate ICS mahasiswa | exports | Low |
| 8 | **ExportCourseExcelJob** | Generate Excel mata kuliah | exports | Low |
| 9 | **ImportCourseExcelJob** | Import mata kuliah dari Excel | imports | Medium |
| 10 | **BackupDatabaseJob** | Backup database | default | Low |
| 11 | **RestoreDatabaseJob** | Restore database | default | High |
| 12 | **ClearOldNotificationsJob** | Bersihkan notifikasi lama | default | Low |
| 13 | **ClearOldAuditLogsJob** | Bersihkan log lama | default | Low |
| 14 | **GenerateReportJob** | Generate laporan | exports | Medium |

## 14.2 Queue Configuration

| Queue | Connection | Concurrency | Keterangan |
|---|---|---|---|
| **default** | database | 3 | Default queue |
| **notifications** | database | 5 | High throughput |
| **exports** | database | 2 | Heavy processing |
| **imports** | database | 2 | Heavy processing |
| **emails** | database | 3 | Email sending |

## 14.3 Job Dispatch Strategy

| Strategi | Kapan Digunakan |
|---|---|
| **dispatch()** | Async jobs yang tidak perlu hasil langsung |
| **dispatchSync()** | Jobs yang harus selesai sebelum response |
| **dispatchAfterResponse()** | Jobs yang dijalankan setelah response terkirim |
| **dispatchNow()** | Jobs yang harus dijalankan segera |

---

# 15. Cache Strategy

## 15.1 Data yang Layak di-Cache

| Data | TTL | Strategy | Invalidated By |
|---|---|---|---|
| **Roles** | 24 jam | Cache::remember() | Role updated |
| **Faculties** | 24 jam | Cache::remember() | Faculty updated |
| **Study Programs** | 24 jam | Cache::remember() | StudyProgram updated |
| **Buildings** | 24 jam | Cache::remember() | Building updated |
| **Rooms** | 1 jam | Cache::remember() | Room updated |
| **Active Semester** | 1 jam | Cache::remember() | Semester activated |
| **System Settings** | 1 jam | Cache::remember() | Setting updated |
| **Dashboard Statistics** | 5 menit | Cache::remember() | Data changed |
| **Room Status Summary** | 1 menit | Cache::remember() | Room status changed |
| **Today Schedule** | 5 menit | Cache::remember() | Schedule changed |
| **Latest Announcements** | 5 menit | Cache::remember() | Announcement published |

## 15.2 Cache Invalidation Strategy

| Event | Cache yang Dihapus |
|---|---|
| Schedule Created/Updated/Deleted | dashboard:*, schedules:* |
| Room Updated | rooms:*, room-status:* |
| Room Status Changed | room-status:*, dashboard:room-status |
| Academic Calendar Updated | calendar:* |
| Announcement Published | announcements:*, dashboard:announcements |
| Settings Updated | settings:*, config cache |

## 15.3 Cache Tags

| Tag | Digunakan Untuk |
|---|---|
| **roles** | Role data |
| **faculties** | Faculty data |
| **courses** | Course data |
| **rooms** | Room data |
| **schedules** | Schedule data |
| **dashboard** | Dashboard widgets |
| **settings** | System settings |

---

# 16. Logging Strategy

## 16.1 Log Channels

| Channel | Driver | Deskripsi | Penggunaan |
|---|---|---|---|
| **stack** | stack | Log gabungan | Default application log |
| **daily** | daily | Log harian | Application log |
| **audit** | database | Log audit trail | User activities |
| **security** | daily | Log keamanan | Login attempts, permission denied |
| **sql** | daily | Log query database | Debug query |
| **error** | daily | Log error | Error handling |

## 16.2 Log Types

### Audit Log

| Event | Level | Data yang Dicatat |
|---|---|---|
| Create | INFO | user_id, entity, entity_id, new_values |
| Update | INFO | user_id, entity, entity_id, old_values, new_values |
| Delete | WARNING | user_id, entity, entity_id, old_values |
| Login | INFO | user_id, ip_address, user_agent |
| Logout | INFO | user_id |

### Application Log

| Event | Level | Data yang Dicatat |
|---|---|---|
| Request | DEBUG | method, url, status, duration |
| Query | DEBUG | query, bindings, duration |
| Cache Hit | DEBUG | key, value |
| Cache Miss | DEBUG | key |
| Queue Job Started | INFO | job, data |
| Queue Job Completed | INFO | job, duration |
| Queue Job Failed | ERROR | job, error, stack trace |

### Security Log

| Event | Level | Data yang Dicatat |
|---|---|---|
| Login Success | INFO | user_id, ip, user_agent |
| Login Failed | WARNING | email, ip, user_agent, reason |
| Permission Denied | WARNING | user_id, action, resource, ip |
| Rate Limited | WARNING | ip, endpoint, attempts |
| CSRF Token Mismatch | WARNING | user_id, ip, url |

## 16.3 Log Retention

| Channel | Retention | Cleanup |
|---|---|---|
| daily | 30 hari | Automatic |
| audit | 90 hari | Scheduled command |
| security | 90 hari | Scheduled command |
| sql | 7 hari | Scheduled command |
| error | 30 hari | Automatic |

---

# 17. Configuration Strategy

## 17.1 Laravel Configuration Files

| File | Konfigurasi |
|---|---|
| **config/app.php** | Application name, timezone, locale |
| **config/database.php** | MySQL connection, cache, session |
| **config/cache.php** | Cache driver, prefix |
| **config/session.php** | Session driver, lifetime, encryption |
| **config/queue.php** | Queue connections, failed job |
| **config/mail.php** | Mail driver, SMTP settings |
| **config/logging.php** | Log channels, levels |
| **config/auth.php** | Authentication guards, providers |
| **config/hashing.php** | Bcrypt cost, algorithm |
| **config/cors.php** | CORS settings |
| **config/broadcasting.php** | Broadcasting connections |

## 17.2 Custom Configuration

| File | Konfigurasi |
|---|---|
| **config/academic.php** | Academic settings (semester, year) |
| **config/scheduling.php** | Scheduling rules (time slots, conflicts) |
| **config/notification.php** | Notification preferences |
| **config/audit.php** | Audit log settings |

## 17.3 Environment Variables

| Variable | Deskripsi | Default |
|---|---|---|
| APP_NAME | Nama aplikasi | Smart Academic |
| APP_ENV | Environment | local |
| APP_KEY | Encryption key | - |
| APP_DEBUG | Debug mode | false |
| APP_URL | Application URL | http://localhost |
| DB_CONNECTION | Database driver | mysql |
| DB_HOST | Database host | 127.0.0.1 |
| DB_PORT | Database port | 3306 |
| DB_DATABASE | Database name | smart_academic |
| DB_USERNAME | Database user | root |
| DB_PASSWORD | Database password | - |
| CACHE_DRIVER | Cache driver | database |
| QUEUE_CONNECTION | Queue driver | database |
| SESSION_DRIVER | Session driver | database |
| MAIL_MAILER | Mail driver | smtp |

---

# 18. Error Handling Strategy

## 18.1 Exception Types

| Exception | HTTP Status | Penanganan |
|---|---|---|
| **ModelNotFoundException** | 404 | Tampilkan halaman 404 |
| **AuthorizationException** | 403 | Tampilkan halaman 403 |
| **ValidationException** | 422 | Kembali ke form dengan error |
| **AuthenticationException** | 401 | Redirect ke login |
| **NotFoundHttpException** | 404 | Tampilkan halaman 404 |
| **MethodNotAllowedHttpException** | 405 | Tampilkan error 405 |
| **QueryException** | 500 | Log error, tampilkan error page |
| **Exception** | 500 | Log error, tampilkan error page |

## 18.2 Validation Error Handling

```
ValidationException
     ↓
FormRequest::failedValidation()
     ↓
Kembali ke form dengan:
- Error messages
- Old input
- Error state
```

## 18.3 Business Rule Error Handling

```
BusinessRuleException
     ↓
Service::throwIfConflict()
     ↓
Return error response:
- Error message
- Error code
- Suggestion (jika ada)
```

## 18.4 Error Response Format

| Tipe | Format |
|---|---|
| **Web** | Redirect back dengan flash message |
| **API** | JSON response dengan error detail |
| **JSON** | { status: "error", message: "...", errors: {} } |

---

# 19. Architecture Decision Record

## ADR-001: Clean Architecture

| Aspek | Keputusan |
|---|---|
| **Keputusan** | Menggunakan Clean Architecture dengan pemisahan layer |
| **Alternatif** | MVC biasa (Laravel default) |
| **Alasan** | - Pemisahan concern yang jelas<br>- Testability lebih tinggi<br>- Maintainability lebih baik<br>- Scalability lebih mudah |
| **Konsekuensi** | - Lebih banyak boilerplate code<br>- Learning curve lebih tinggi<br>- File structure lebih kompleks |
| **Dampak** | Tim harus memahami konsep dependency injection dan interface |

## ADR-002: Repository Pattern

| Aspek | Keputusan |
|---|---|
| **Keputusan** | Menggunakan Repository Pattern untuk data access |
| **Alternatif** | Eloquent langsung di Controller/Service |
| **Alasan** | - Abstraksi data access layer<br>- Memudahkan testing (mock repository)<br>- Ganti ORM tanpa ubah business logic<br>- Konsistensi akses data |
| **Konsekuensi** | - Lebih banyak interface dan class<br>- Overhead untuk operasi sederhana |
| **Dampak** | Struktur folder lebih kompleks |

## ADR-003: Service Layer

| Aspek | Keputusan |
|---|---|
| **Keputusan** | Menggunakan Service Layer untuk business logic |
| **Alternatif** | Business logic di Controller |
| **Alasan** | - Pemisahan business logic dari HTTP concern<br>- Reusable di berbagai context (web, API, queue)<br>- Lebih mudah di-test<br>- Single Responsibility |
| **Konsekuensi** | - Layer tambahan<br>- Lebih banyak class |
| **Dampak** | Struktur lebih terorganisir |

## ADR-004: Blade Components

| Aspek | Keputusan |
|---|---|
| **Keputusan** | Menggunakan Blade Components untuk UI |
| **Alternatif** | Blade partials atau Livewire |
| **Alasan** | - Reusable components<br>- Clean HTML<br>- Scoped data<br>- Performance lebih baik dari Livewire untuk UI statis |
| **Konsekuensi** | - Learning curve untuk Blade syntax<br>- Komponen harus didesain dengan baik |
| **Dampak** | Konsistensi UI lebih mudah dijaga |

## ADR-005: Queue for Async Jobs

| Aspek | Keputusan |
|---|---|
| **Keputusan** | Menggunakan Queue untuk proses async |
| **Alternatif** | Synchronous processing |
| **Alasan** | - User experience lebih baik<br>- Tidak memblokir response<br>- Scalability lebih baik<br>- Error handling lebih terkontrol |
| **Konsekuensi** | - Membutuhkan queue worker<br>- Error handling lebih kompleks<br>- Monitoring queue diperlukan |
| **Dampak** | Infrastructure requirement meningkat |

## ADR-006: Cache Strategy

| Aspek | Keputusan |
|---|---|
| **Keputusan** | Menggunakan cache untuk data master dan statistik |
| **Alternatif** | Tidak menggunakan cache |
| **Alasan** | - Performa lebih baik<br>- Load database berkurang<br>- User experience lebih cepat |
| **Konsekuensi** | - Cache invalidation strategy diperlukan<br>- Data bisa stale jika tidak di-invalidate dengan benar |
| **Dampak** | Kompleksitas invalidation cache |

## ADR-007: Event-Driven Architecture

| Aspek | Keputusan |
|---|---|
| **Keputusan** | Menggunakan Event-Driven untuk decoupling |
| **Alternatif** | Direct function call |
| **Alasan** | - Loose coupling<br>- Extensible<br>- Testable<br>- Multiple listeners untuk satu event |
| **Konsekuensi** | - Lebih banyak class (event + listener)<> - Flow lebih sulit di-trace |
| **Dampak** | Debugging lebih kompleks |

## ADR-008: Policy Authorization

| Aspek | Keputusan |
|---|---|
| **Keputusan** | Menggunakan Policy untuk authorization |
| **Alternatif** | Gate-based atau inline check |
| **Alasan** | - Organized authorization logic<br>- Reusable di berbagai context<br>- Testable<br>- Clean separation dari controller |
| **Konsekuensi** | - Policy class untuk setiap entity<br>- Method naming convention |
| **Dampak** | Struktur lebih terorganisir |

---

# 20. Traceability Matrix

## 20.1 Module - FR Traceability

| Module | FR Terkait |
|---|---|
| Dashboard | FR-001 s.d. FR-011 |
| Authentication | FR-118, FR-119 |
| Academic Scheduling | FR-012 s.d. FR-025 |
| Academic Calendar | FR-026 s.d. FR-034 |
| Exam Scheduling | FR-035 s.d. FR-042 |
| Lecturer Schedule | FR-043 s.d. FR-050 |
| Student Schedule | FR-051 s.d. FR-057 |
| Course Management | FR-058 s.d. FR-065 |
| Room Management | FR-066 s.d. FR-075 |
| Room Status | FR-076 s.d. FR-081 |
| Announcement | FR-082 s.d. FR-089 |
| Notification | FR-090 s.d. FR-094 |
| Reporting | FR-095 s.d. FR-103 |
| Settings | FR-110 s.d. FR-117 |

## 20.2 Module - User Story Traceability

| Module | US Terkait |
|---|---|
| Dashboard | US-001 s.d. US-010 |
| Academic Scheduling | US-011 s.d. US-024 |
| Academic Calendar | US-025 s.d. US-031 |
| Exam Scheduling | US-032 s.d. US-036 |
| Lecturer Schedule | US-037 s.d. US-042 |
| Student Schedule | US-043 s.d. US-048 |
| Course Management | US-049 s.d. US-054 |
| Room Management | US-055 s.d. US-060 |
| Room Status | US-061 s.d. US-066 |
| Announcement | US-067 s.d. US-073 |
| Notification | US-074 s.d. US-078 |
| Reporting | US-079 s.d. US-083 |
| Profile | US-084 s.d. US-088 |
| Settings | US-090 s.d. US-096 |

## 20.3 Module - Entity Traceability

| Module | Entity |
|---|---|
| Dashboard | Aggregate dari semua entity (read-only) |
| Authentication | User, Role |
| Academic Scheduling | Schedule, Course, Lecturer, Room, Semester |
| Academic Calendar | AcademicCalendar, AcademicYear |
| Exam Scheduling | ExamSchedule, Course, Lecturer, Room, Semester |
| Lecturer Schedule | Lecturer, Schedule |
| Student Schedule | Student, Schedule |
| Course Management | Course, StudyProgram |
| Room Management | Room, Building |
| Room Status | Room, Schedule |
| Announcement | Announcement, User |
| Notification | Notification, User |
| Reporting | Aggregate dari semua entity |
| Settings | SystemSetting |

---

# 21. Ringkasan

## 21.1 Statistik Arsitektur

| Aspek | Jumlah |
|---|---|
| **Total Module** | 14 |
| **Total Controller** | 15 |
| **Total Service** | 18 |
| **Total Repository** | 18 |
| **Total Model** | 18 |
| **Total Policy** | 12 |
| **Total Event** | 8 |
| **Total Listener** | 12 |
| **Total Job** | 14 |
| **Total Middleware** | 10 |
| **Total FormRequest** | ~20 |

## 21.2 Component Summary

| Layer | Komponen | Jumlah |
|---|---|---|
| **Presentation** | Blade Templates, Components | ~50 views |
| **Application** | Controllers, FormRequests, Middleware | 15 + 20 + 10 |
| **Domain** | Services, Policies, Events, Listeners | 18 + 12 + 8 + 12 |
| **Infrastructure** | Jobs, Mails, Notifications | 14 + 3 + 3 |
| **Persistence** | Repositories, Models, Migrations | 18 + 18 + 19 |

## 21.3 Technology Stack

| Komponen | Teknologi |
|---|---|
| **Framework** | Laravel 13 |
| **PHP** | 8.3+ |
| **Database** | MySQL 8.x |
| **Cache** | Redis / Database |
| **Queue** | Database / Redis |
| **Session** | Database |
| **Mail** | SMTP / Mailgun |
| **Frontend** | Blade + Tailwind CSS |

---

# 22. Referensi Dokumen

| No | Dokumen | Versi | Tanggal |
|---|---|---|---|
| 1 | PRD_Smart_Academic_Scheduling.md | 1.0 | 22 Juli 2026 |
| 2 | SRS_Smart_Academic_Scheduling.md | 1.0 | 22 Juli 2026 |
| 3 | user-stories.md | 1.0 | 22 Juli 2026 |
| 4 | use-case-specification.md | 1.0 | 22 Juli 2026 |
| 5 | activity-flow-specification.md | 1.0 | 22 Juli 2026 |
| 6 | sequence-diagram-specification.md | 1.0 | 22 Juli 2026 |
| 7 | domain-model-class-specification.md | 1.0 | 22 Juli 2026 |
| 8 | database-requirement-analysis.md | 1.0 | 23 Juli 2026 |
| 9 | entity-relationship-diagram-specification.md | 1.0 | 23 Juli 2026 |
| 10 | physical-database-schema.md | 1.0 | 23 Juli 2026 |

---

# 23. Change Log

| Tanggal | Versi | Deskripsi | Kategori | Impact |
|---|---|---|---|---|
| 23 Juli 2026 | 1.0 | Initial Architecture Blueprint | Pembuatan | - |

---

# 24. Version History

| Tanggal | Versi | Penulis | Deskripsi | Status |
|---|---|---|---|---|
| 23 Juli 2026 | 1.0 | Tim Arsitek | Initial Laravel Software Architecture Blueprint | Final |

---

*Dokumen ini disusun berdasarkan seluruh Project Knowledge Base sebagai sumber kebenaran utama.*

*Dokumen ini menggunakan prinsip Clean Architecture, SOLID, Repository Pattern, dan Laravel Best Practice.*