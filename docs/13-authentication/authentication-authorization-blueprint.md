# Authentication & Authorization Blueprint

## Smart Academic Scheduling & Classroom Management System

| **Dokumen** | Authentication & Authorization Blueprint |
|---|---|
| **Project** | Smart Academic Scheduling & Classroom Management System |
| **Framework** | Laravel 13 |
| **Package** | Laravel Breeze + Spatie Laravel Permission |
| **Versi** | 1.0 |
| **Status** | Final |
| **Tanggal** | 23 Juli 2026 |
| **Penulis** | Tim Arsitek Perangkat Lunak |
| **Referensi** | PRD, SRS, User Stories, Use Case, Domain Model, Architecture Blueprint |

---

# Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Authentication Overview](#2-authentication-overview)
3. [Role Analysis](#3-role-analysis)
4. [Permission Matrix](#4-permission-matrix)
5. [Role Permission Matrix](#5-role-permission-matrix)
6. [Policy Mapping](#6-policy-mapping)
7. [Middleware Mapping](#7-middleware-mapping)
8. [Menu Visibility](#8-menu-visibility)
9. [Dashboard Access](#9-dashboard-access)
10. [Authentication Flow](#10-authentication-flow)
11. [Authorization Flow](#11-authorization-flow)
12. [Security Strategy](#12-security-strategy)
13. [Audit Strategy](#13-audit-strategy)
14. [Seeder Planning](#14-seeder-planning)
15. [Package Configuration](#15-package-configuration)
16. [Testing Strategy](#16-testing-strategy)
17. [Security Checklist](#17-security-checklist)
18. [Traceability Matrix](#18-traceability-matrix)
19. [Ringkasan](#19-ringkasan)
20. [Referensi Dokumen](#20-referensi-dokumen)
21. [Change Log](#21-change-log)
22. [Version History](#22-version-history)

---

# 1. Pendahuluan

## 1.1 Tujuan Dokumen

Dokumen Authentication & Authorization Blueprint ini mendefinisikan desain lengkap sistem autentikasi dan otorisasi untuk **Smart Academic Scheduling & Classroom Management System**. Dokumen ini menjadi dasar implementasi:

- Login, Logout, Session Management
- Role-Based Access Control (RBAC)
- Permission Management
- Policy & Gate Authorization
- Menu Visibility
- Dashboard Access
- Security Measures
- Audit Trail

## 1.2 Referensi

| No | Dokumen | Versi |
|---|---|---|
| 1 | PRD_Smart_Academic_Scheduling.md | 1.0 |
| 2 | SRS_Smart_Academic_Scheduling.md | 1.0 |
| 3 | user-stories.md | 1.0 |
| 4 | use-case-specification.md | 1.0 |
| 5 | activity-flow-specification.md | 1.0 |
| 6 | sequence-diagram-specification.md | 1.0 |
| 7 | domain-model-class-specification.md | 1.0 |
| 8 | database-requirement-analysis.md | 1.0 |
| 9 | entity-relationship-diagram-specification.md | 1.0 |
| 10 | physical-database-schema.md | 1.0 |
| 11 | laravel-software-architecture-blueprint.md | 1.0 |
| 12 | laravel-project-structure-development-standards.md | 1.0 |

## 1.3 Ringkasan

| Aspek | Detail |
|---|---|
| **Total Role** | 5 (Super Admin, Admin Akademik, Dosen, Mahasiswa, Guest) |
| **Total Permission** | 89 |
| **Total Policy** | 14 |
| **Total Middleware** | 7 |
| **Authentication Method** | Session-based (Laravel Breeze) |
| **Authorization Method** | RBAC (Spatie Laravel Permission) |
| **Password Hashing** | Bcrypt (cost:12) |

---

# 2. Authentication Overview

## 2.1 Login Flow

```
User membuka halaman login
         ↓
User memasukkan email dan password
         ↓
Sistem memvalidasi credential
         ↓
   ┌─────────────────┐
   │ Credential Valid? │
   └────────┬────────┘
            ↓
     ┌──────┴──────┐
     │             │
    YA           TIDAK
     │             │
     ↓             ↓
Load Role &    Tampilkan
Permissions    Error Message
     │         & Log Attempt
     ↓             │
Buat Session      │
     │             │
     ↓             ↓
Redirect ke    Kembali ke
Dashboard      Login Form
```

## 2.2 Logout Flow

```
User mengklik Logout
         ↓
Hapus Session
         ↓
Hapus Remember Token (jika ada)
         ↓
Redirect ke Halaman Login
```

## 2.3 Session Management

| Aspek | Konfigurasi |
|---|---|
| **Driver** | database |
| **Lifetime** | 120 menit (2 jam) |
| **Encryption** | true |
| **Http Only** | true |
| **Same Site** | lax |
| **Secure** | true (production) |

## 2.4 Remember Me

| Aspek | Konfigurasi |
|---|---|
| **Enabled** | Ya |
| **Duration** | 30 hari (60 * 24 * 30) |
| **Token** | Random 60 characters |
| **Storage** | remember_token column di users table |

## 2.5 Password Reset

| Aspek | Konfigurasi |
|---|---|
| **Enabled** | Ya |
| **Token Expiry** | 60 menit |
| **Rate Limit** | 1 email per menit |
| **Email Template** | Laravel Breeze default |

## 2.6 Authentication Guard

| Guard | Provider | Driver |
|---|---|---|
| **web** | users | session |
| **api** | users | sanctum (opsional) |

## 2.7 Authentication Middleware

| Middleware | Alias | Fungsi |
|---|---|---|
| **auth** | auth | Cek apakah user sudah login |
| **guest** | guest | Cek apakah user belum login |
| **verified** | verified | Cek apakah email sudah terverifikasi |

---

# 3. Role Analysis

## 3.1 Daftar Role

### Super Admin

| Atribut | Deskripsi |
|---|---|
| **Nama Role** | Super Admin |
| **Slug** | super-admin |
| **Deskripsi** | Administrator utama sistem dengan hak akses penuh |
| **Hak Akses** | Full access ke seluruh fitur dan pengaturan sistem |
| **Tanggung Jawab** | Mengelola konfigurasi global, backup/restore, monitoring seluruh aktivitas |
| **Estimasi Jumlah** | 1-3 orang |

### Admin Akademik

| Atribut | Deskripsi |
|---|---|
| **Nama Role** | Admin Akademik |
| **Slug** | admin-akademik |
| **Deskripsi** | Staf administrasi akademik |
| **Hak Akses** | Akses ke modul penjadwalan, master data, pengumuman, laporan |
| **Tanggung Jawab** | Menyusun jadwal, mengelola data, membuat pengumuman |
| **Estimasi Jumlah** | 5-10 orang |

### Dosen

| Atribut | Deskripsi |
|---|---|
| **Nama Role** | Dosen |
| **Slug** | dosen |
| **Deskripsi** | Tenaga pengajar |
| **Hak Akses** | Akses terbatas ke jadwal pribadi, profil, notifikasi |
| **Tanggung Jawab** | Melihat jadwal, mengelola profil |
| **Estimasi Jumlah** | 50-200 orang |

### Mahasiswa

| Atribut | Deskripsi |
|---|---|
| **Nama Role** | Mahasiswa |
| **Slug** | mahasiswa |
| **Deskripsi** | Peserta didik |
| **Hak Akses** | Akses terbatas ke jadwal pribadi, profil, notifikasi |
| **Tanggung Jawab** | Melihat jadwal, mengelola profil |
| **Estimasi Jumlah** | 1.000-5.000 orang |

### Guest

| Atribut | Deskripsi |
|---|---|
| **Nama Role** | Guest |
| **Slug** | guest |
| **Deskripsi** | Pengunjung yang belum login |
| **Hak Akses** | Hanya halaman login |
| **Tanggung Jawab** | - |
| **Estimasi Jumlah** | Unlimited |

---

# 4. Permission Matrix

## 4.1 Dashboard Module

| Permission | Deskripsi |
|---|---|
| dashboard.view | Melihat halaman dashboard |
| dashboard.export | Export laporan dashboard |

## 4.2 Academic Scheduling Module

| Permission | Deskripsi |
|---|---|
| schedule.view-any | Melihat daftar jadwal |
| schedule.view | Melihat detail jadwal |
| schedule.create | Membuat jadwal baru |
| schedule.update | Mengubah jadwal |
| schedule.delete | Menghapus jadwal |
| schedule.export | Export jadwal |

## 4.3 Academic Calendar Module

| Permission | Deskripsi |
|---|---|
| calendar.view-any | Melihat daftar event |
| calendar.view | Melihat detail event |
| calendar.create | Membuat event baru |
| calendar.update | Mengubah event |
| calendar.delete | Menghapus event |

## 4.4 Exam Scheduling Module

| Permission | Deskripsi |
|---|---|
| exam.view-any | Melihat daftar jadwal ujian |
| exam.view | Melihat detail jadwal ujian |
| exam.create | Membuat jadwal ujian |
| exam.update | Mengubah jadwal ujian |
| exam.delete | Menghapus jadwal ujian |
| exam.export | Export jadwal ujian |

## 4.5 Lecturer Schedule Module

| Permission | Deskripsi |
|---|---|
| lecturer-schedule.view-any | Melihat daftar jadwal dosen |
| lecturer-schedule.view | Melihat detail jadwal dosen |

## 4.6 Student Schedule Module

| Permission | Deskripsi |
|---|---|
| student-schedule.view | Melihat jadwal mahasiswa |

## 4.7 Course Management Module

| Permission | Deskripsi |
|---|---|
| course.view-any | Melihat daftar mata kuliah |
| course.view | Melihat detail mata kuliah |
| course.create | Membuat mata kuliah baru |
| course.update | Mengubah mata kuliah |
| course.delete | Menghapus mata kuliah |
| course.import | Import data mata kuliah |
| course.export | Export data mata kuliah |

## 4.8 Room Management Module

| Permission | Deskripsi |
|---|---|
| room.view-any | Melihat daftar ruangan |
| room.view | Melihat detail ruangan |
| room.create | Membuat ruangan baru |
| room.update | Mengubah ruangan |
| room.delete | Menghapus ruangan |
| room.export | Export data ruangan |

## 4.9 Room Status Module

| Permission | Deskripsi |
|---|---|
| room-status.view | Melihat status ruangan |
| room-status.finder | Menggunakan Smart Room Finder |

## 4.10 Announcement Module

| Permission | Deskripsi |
|---|---|
| announcement.view-any | Melihat daftar pengumuman |
| announcement.view | Melihat detail pengumuman |
| announcement.create | Membuat pengumuman baru |
| announcement.update | Mengubah pengumuman |
| announcement.delete | Menghapus pengumuman |
| announcement.publish | Menerbitkan pengumuman |

## 4.11 Notification Module

| Permission | Deskripsi |
|---|---|
| notification.view | Melihat notifikasi |
| notification.read | Menandai notifikasi sudah dibaca |
| notification.delete | Menghapus notifikasi |

## 4.12 Reporting Module

| Permission | Deskripsi |
|---|---|
| report.view | Melihat laporan |
| report.export | Export laporan |

## 4.13 Profile Module

| Permission | Deskripsi |
|---|---|
| profile.view | Melihat profil |
| profile.update | Mengubah profil |
| profile.change-password | Mengubah password |

## 4.14 Settings Module

| Permission | Deskripsi |
|---|---|
| settings.view | Melihat pengaturan |
| settings.update | Mengubah pengaturan |
| settings.backup | Backup data |
| settings.restore | Restore data |

## 4.15 User Management Module

| Permission | Deskripsi |
|---|---|
| user.view-any | Melihat daftar pengguna |
| user.view | Melihat detail pengguna |
| user.create | Membuat pengguna baru |
| user.update | Mengubah pengguna |
| user.delete | Menghapus pengguna |
| user.assign-role | Menetapkan role ke pengguna |
| user.remove-role | Menghapus role dari pengguna |

## 4.16 Audit Log Module

| Permission | Deskripsi |
|---|---|
| audit-log.view | Melihat log audit |

---

# 5. Role Permission Matrix

## 5.1 Super Admin

| Module | Permission |
|---|---|
| **Dashboard** | dashboard.view, dashboard.export |
| **Academic Scheduling** | schedule.view-any, schedule.view, schedule.create, schedule.update, schedule.delete, schedule.export |
| **Academic Calendar** | calendar.view-any, calendar.view, calendar.create, calendar.update, calendar.delete |
| **Exam Scheduling** | exam.view-any, exam.view, exam.create, exam.update, exam.delete, exam.export |
| **Lecturer Schedule** | lecturer-schedule.view-any, lecturer-schedule.view |
| **Student Schedule** | student-schedule.view |
| **Course Management** | course.view-any, course.view, course.create, course.update, course.delete, course.import, course.export |
| **Room Management** | room.view-any, room.view, room.create, room.update, room.delete, room.export |
| **Room Status** | room-status.view, room-status.finder |
| **Announcement** | announcement.view-any, announcement.view, announcement.create, announcement.update, announcement.delete, announcement.publish |
| **Notification** | notification.view, notification.read, notification.delete |
| **Reporting** | report.view, report.export |
| **Profile** | profile.view, profile.update, profile.change-password |
| **Settings** | settings.view, settings.update, settings.backup, settings.restore |
| **User Management** | user.view-any, user.view, user.create, user.update, user.delete, user.assign-role, user.remove-role |
| **Audit Log** | audit-log.view |

## 5.2 Admin Akademik

| Module | Permission |
|---|---|
| **Dashboard** | dashboard.view, dashboard.export |
| **Academic Scheduling** | schedule.view-any, schedule.view, schedule.create, schedule.update, schedule.delete, schedule.export |
| **Academic Calendar** | calendar.view-any, calendar.view, calendar.create, calendar.update, calendar.delete |
| **Exam Scheduling** | exam.view-any, exam.view, exam.create, exam.update, exam.delete, exam.export |
| **Lecturer Schedule** | lecturer-schedule.view-any, lecturer-schedule.view |
| **Student Schedule** | student-schedule.view |
| **Course Management** | course.view-any, course.view, course.create, course.update, course.delete, course.import, course.export |
| **Room Management** | room.view-any, room.view, room.create, room.update, room.delete, room.export |
| **Room Status** | room-status.view, room-status.finder |
| **Announcement** | announcement.view-any, announcement.view, announcement.create, announcement.update, announcement.delete, announcement.publish |
| **Notification** | notification.view, notification.read, notification.delete |
| **Reporting** | report.view, report.export |
| **Profile** | profile.view, profile.update, profile.change-password |
| **Settings** | - |
| **User Management** | - |
| **Audit Log** | - |

## 5.3 Dosen

| Module | Permission |
|---|---|
| **Dashboard** | dashboard.view |
| **Academic Scheduling** | schedule.view-any, schedule.view |
| **Academic Calendar** | calendar.view-any, calendar.view |
| **Exam Scheduling** | exam.view-any, exam.view |
| **Lecturer Schedule** | lecturer-schedule.view-any, lecturer-schedule.view |
| **Student Schedule** | student-schedule.view |
| **Course Management** | course.view-any, course.view |
| **Room Management** | room.view-any, room.view |
| **Room Status** | room-status.view |
| **Announcement** | announcement.view-any, announcement.view |
| **Notification** | notification.view, notification.read |
| **Reporting** | - |
| **Profile** | profile.view, profile.update, profile.change-password |
| **Settings** | - |
| **User Management** | - |
| **Audit Log** | - |

## 5.4 Mahasiswa

| Module | Permission |
|---|---|
| **Dashboard** | dashboard.view |
| **Academic Scheduling** | - |
| **Academic Calendar** | calendar.view-any, calendar.view |
| **Exam Scheduling** | exam.view-any, exam.view |
| **Lecturer Schedule** | - |
| **Student Schedule** | student-schedule.view |
| **Course Management** | course.view-any, course.view |
| **Room Management** | - |
| **Room Status** | room-status.view |
| **Announcement** | announcement.view-any, announcement.view |
| **Notification** | notification.view, notification.read |
| **Reporting** | - |
| **Profile** | profile.view, profile.update, profile.change-password |
| **Settings** | - |
| **User Management** | - |
| **Audit Log** | - |

---

# 6. Policy Mapping

## 6.1 Policy Specification

| Policy | Entity | Methods | Roles |
|---|---|---|---|
| **SchedulePolicy** | Schedule | viewAny, view, create, update, delete | Super Admin, Admin |
| **CoursePolicy** | Course | viewAny, view, create, update, delete | Super Admin, Admin |
| **RoomPolicy** | Room | viewAny, view, create, update, delete | Super Admin, Admin |
| **BuildingPolicy** | Building | viewAny, view, create, update, delete | Super Admin, Admin |
| **AcademicCalendarPolicy** | AcademicCalendar | viewAny, view, create, update, delete | Super Admin, Admin |
| **ExamSchedulePolicy** | ExamSchedule | viewAny, view, create, update, delete | Super Admin, Admin |
| **AnnouncementPolicy** | Announcement | viewAny, view, create, update, delete | Super Admin, Admin |
| **NotificationPolicy** | Notification | viewAny, view, read, delete | Owner only |
| **ProfilePolicy** | User | view, update, changePassword | Owner only |
| **SettingsPolicy** | SystemSetting | viewAny, update, backup, restore | Super Admin only |
| **ReportPolicy** | Report | viewAny, export | Super Admin, Admin |
| **AuditLogPolicy** | AuditLog | viewAny | Super Admin only |
| **UserRolePolicy** | User | assignRole, removeRole | Super Admin only |

## 6.2 Policy Rules

### SchedulePolicy

| Method | Rule |
|---|---|
| viewAny() | true (all authenticated users) |
| view() | true (all authenticated users) |
| create() | user.hasPermissionTo('schedule.create') |
| update() | user.hasPermissionTo('schedule.update') |
| delete() | user.hasPermissionTo('schedule.delete') |

### CoursePolicy

| Method | Rule |
|---|---|
| viewAny() | true (all authenticated users) |
| view() | true (all authenticated users) |
| create() | user.hasPermissionTo('course.create') |
| update() | user.hasPermissionTo('course.update') |
| delete() | user.hasPermissionTo('course.delete') |

### RoomPolicy

| Method | Rule |
|---|---|
| viewAny() | true (all authenticated users) |
| view() | true (all authenticated users) |
| create() | user.hasPermissionTo('room.create') |
| update() | user.hasPermissionTo('room.update') |
| delete() | user.hasPermissionTo('room.delete') |

### NotificationPolicy

| Method | Rule |
|---|---|
| viewAny() | true (all authenticated users) |
| view() | $notification->user_id === $user->id |
| read() | $notification->user_id === $user->id |
| delete() | $notification->user_id === $user->id |

### ProfilePolicy

| Method | Rule |
|---|---|
| view() | true (all authenticated users) |
| update() | $profile->id === $user->id |
| changePassword() | $profile->id === $user->id |

### SettingsPolicy

| Method | Rule |
|---|---|
| viewAny() | $user->hasRole('super-admin') |
| update() | $user->hasRole('super-admin') |
| backup() | $user->hasRole('super-admin') |
| restore() | $user->hasRole('super-admin') |

---

# 7. Middleware Mapping

## 7.1 Middleware Definition

| Middleware | Alias | Lokasi | Fungsi |
|---|---|---|---|
| **Authenticate** | auth | Illuminate\Auth\Middleware\Authenticate | Cek apakah user sudah login |
| **RedirectIfAuthenticated** | guest | Illuminate\Auth\Middleware\RedirectIfAuthenticated | Cek apakah user belum login |
| **EnsureEmailIsVerified** | verified | Illuminate\Auth\Middleware\EnsureEmailIsVerified | Cek apakah email terverifikasi |
| **RoleMiddleware** | role | App\Http\Middleware\RoleMiddleware | Cek role user |
| **PermissionMiddleware** | permission | App\Http\Middleware\PermissionMiddleware | Cek permission user |
| **ActiveSemesterMiddleware** | active-semester | App\Http\Middleware\ActiveSemesterMiddleware | Cek semester aktif |
| **MaintenanceMiddleware** | maintenance | Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance | Cek mode maintenance |

## 7.2 Middleware Usage

| Route Group | Middlewares |
|---|---|
| **Guest Routes** | guest, throttle:6,1 |
| **Authenticated Routes** | auth |
| **Super Admin Routes** | auth, role:super-admin |
| **Admin Routes** | auth, role:admin-akademik |
| **Dosen Routes** | auth, role:dosen |
| **Mahasiswa Routes** | auth, role:mahasiswa |
| **Settings Routes** | auth, role:super-admin |
| **API Routes** | auth:sanctum, throttle:api |

## 7.3 Role Middleware Specification

```
RoleMiddleware receives role parameter
         ↓
Check if user is authenticated
         ↓
Check if user has the specified role
         ↓
If authorized → proceed
If not → abort 403
```

## 7.4 Permission Middleware Specification

```
PermissionMiddleware receives permission parameter
         ↓
Check if user is authenticated
         ↓
Check if user has the specified permission
         ↓
If authorized → proceed
If not → abort 403
```

---

# 8. Menu Visibility

## 8.1 Sidebar Menu

### Super Admin

| Section | Menu | Icon |
|---|---|---|
| **Main** | Dashboard | 📊 |
| | Jadwal Perkuliahan | 📅 |
| | Kalender Akademik | 🗓️ |
| | Jadwal UTS/UAS | 📝 |
| | Jadwal Dosen | 👨‍🏫 |
| | Jadwal Mahasiswa | 🎓 |
| **Master Data** | Manajemen Mata Kuliah | 📚 |
| | Manajemen Ruangan | 🏢 |
| | Status Ruangan | 🚦 |
| **Informasi** | Pengumuman | 📢 |
| | Notifikasi (badge) | 🔔 |
| | Laporan | 📈 |
| **Sistem** | Profil | 👤 |
| | Pengaturan | ⚙️ |
| | Logout | 🚪 |

### Admin Akademik

| Section | Menu | Icon |
|---|---|---|
| **Main** | Dashboard | 📊 |
| | Jadwal Perkuliahan | 📅 |
| | Kalender Akademik | 🗓️ |
| | Jadwal UTS/UAS | 📝 |
| | Jadwal Dosen | 👨‍🏫 |
| | Jadwal Mahasiswa | 🎓 |
| **Master Data** | Manajemen Mata Kuliah | 📚 |
| | Manajemen Ruangan | 🏢 |
| | Status Ruangan | 🚦 |
| **Informasi** | Pengumuman | 📢 |
| | Notifikasi (badge) | 🔔 |
| | Laporan | 📈 |
| **Sistem** | Profil | 👤 |
| | Logout | 🚪 |

### Dosen

| Section | Menu | Icon |
|---|---|---|
| **Main** | Dashboard | 📊 |
| | Jadwal Dosen | 👨‍🏫 |
| | Kalender Akademik | 🗓️ |
| | Status Ruangan | 🚦 |
| **Informasi** | Pengumuman | 📢 |
| | Notifikasi (badge) | 🔔 |
| **Sistem** | Profil | 👤 |
| | Logout | 🚪 |

### Mahasiswa

| Section | Menu | Icon |
|---|---|---|
| **Main** | Dashboard | 📊 |
| | Jadwal Mahasiswa | 🎓 |
| | Kalender Akademik | 🗓️ |
| | Status Ruangan | 🚦 |
| **Informasi** | Pengumuman | 📢 |
| | Notifikasi (badge) | 🔔 |
| **Sistem** | Profil | 👤 |
| | Logout | 🚪 |

## 8.2 Header Navigation

| Component | Super Admin | Admin | Dosen | Mahasiswa |
|---|---|---|---|---|
| **Logo** | ✅ | ✅ | ✅ | ✅ |
| **Search Bar** | ✅ | ✅ | ✅ | ✅ |
| **Semester Badge** | ✅ | ✅ | ✅ | ✅ |
| **Date Display** | ✅ | ✅ | ✅ | ✅ |
| **Notification Bell** | ✅ | ✅ | ✅ | ✅ |
| **User Avatar** | ✅ | ✅ | ✅ | ✅ |
| **Mobile Menu** | ✅ | ✅ | ✅ | ✅ |

---

# 9. Dashboard Access

## 9.1 Super Admin Dashboard

| Widget | Data |
|---|---|
| **Statistik** | Total MK, Dosen, Mahasiswa, Ruangan |
| **Status Ruangan** | Jumlah kosong, dipakai, maintenance |
| **Jadwal Hari Ini** | Daftar jadwal hari ini |
| **Timeline Aktivitas** | Aktivitas akademik hari ini |
| **Grafik Penggunaan** | Penggunaan ruangan mingguan |
| **Kalender Mini** | Kalender dengan event |
| **Pengumuman Terbaru** | 3 pengumuman terbaru |
| **Aktivitas Terakhir** | Log aktivitas terakhir |
| **Statistik Semester** | Distribusi SKS, beban mengajar, penggunaan gedung |
| **Export Laporan** | Tombol export PDF/Excel |

## 9.2 Admin Akademik Dashboard

| Widget | Data |
|---|---|
| **Statistik** | Total MK, Dosen, Mahasiswa, Ruangan |
| **Status Ruangan** | Jumlah kosong, dipakai |
| **Jadwal Hari Ini** | Daftar jadwal hari ini |
| **Timeline Aktivitas** | Aktivitas akademik hari ini |
| **Grafik Penggunaan** | Penggunaan ruangan mingguan |
| **Kalender Mini** | Kalender dengan event |
| **Pengumuman Terbaru** | 3 pengumuman terbaru |
| **Export Laporan** | Tombol export PDF/Excel |

## 9.3 Dosen Dashboard

| Widget | Data |
|---|---|
| **Jadwal Hari Ini** | Jadwal mengajar hari ini |
| **Jadwal Mingguan** | Tabel jadwal mingguan |
| **Status Mengajar** | Status mengajar hari ini |
| **Pengumuman Terbaru** | Pengumuman terkait |
| **Notifikasi** | Notifikasi belum dibaca |

## 9.4 Mahasiswa Dashboard

| Widget | Data |
|---|---|
| **Jadwal Hari Ini** | Jadwal kuliah hari ini |
| **Jadwal Mingguan** | Tabel jadwal mingguan |
| **Jadwal UTS** | Jadwal ujian tengah semester |
| **Jadwal UAS** | Jadwal ujian akhir semester |
| **Pengumuman Terbaru** | Pengumuman terkait |
| **Notifikasi** | Notifikasi belum dibaca |

---

# 10. Authentication Flow

## 10.1 Login Flow (Complete)

```
1. User membuka /login
         ↓
2. Tampilkan form login
         ↓
3. User memasukkan email dan password
         ↓
4. User mengklik "Login"
         ↓
5. FormRequest memvalidasi input
         ↓
   ┌─────────────────┐
   │ Input Valid?    │
   └────────┬────────┘
            ↓
     ┌──────┴──────┐
     │             │
    YA           TIDAK
     │             │
     ↓             ↓
6. Auth::attempt()   7. Return ke form
   memvalidasi         dengan error
   credential
         ↓
   ┌─────────────────┐
   │ Credential Valid?│
   └────────┬────────┘
            ↓
     ┌──────┴──────┐
     │             │
    YA           TIDAK
     │             │
     ↓             ↓
8. Load user      9. Log failed attempt
   roles &          Return ke form
   permissions      dengan error
         ↓
10. Buat session
         ↓
11. Regenerate session ID
         ↓
12. Log successful login
         ↓
13. Redirect ke Dashboard
```

## 10.2 Logout Flow (Complete)

```
1. User mengklik "Logout"
         ↓
2. Middleware auth memverifikasi
         ↓
3. Auth::logout()
         ↓
4. Session::invalidate()
         ↓
5. Session::regenerateToken()
         ↓
6. Log logout activity
         ↓
7. Redirect ke /login
```

## 10.3 Password Reset Flow

```
1. User mengklik "Lupa Password"
         ↓
2. Tampilkan form input email
         ↓
3. User memasukkan email
         ↓
4. Sistem memeriksa email di database
         ↓
   ┌─────────────────┐
   │ Email ditemukan? │
   └────────┬────────┘
            ↓
     ┌──────┴──────┐
     │             │
    YA           TIDAK
     │             │
     ↓             ↓
5. Kirim email   6. Return ke form
   reset token     dengan pesan
         ↓         sukses (sama)
7. User mengklik
   link di email
         ↓
8. Tampilkan form
   reset password
         ↓
9. User memasukkan
   password baru
         ↓
10. Validasi password
         ↓
11. Update password
    di database
         ↓
12. Invalidate semua session
         ↓
13. Redirect ke login
    dengan pesan sukses
```

## 10.4 Remember Me Flow

```
1. User centang "Remember Me"
         ↓
2. Login berhasil
         ↓
3. Auth::attempt($credentials, true)
         ↓
4. Buat remember token
         ↓
5. Simpan hash token ke database
         ↓
6. Set cookie remember token
   (30 hari expiry)
         ↓
7. Saat session expired:
   - Cek remember token cookie
   - Validasi token ke database
   - Buat session baru
   - Redirect ke dashboard
```

---

# 11. Authorization Flow

## 11.1 Authorization Flow (Complete)

```
1. User mengirim request
         ↓
2. Route memetakan ke Controller
         ↓
3. Middleware auth memverifikasi login
         ↓
   ┌─────────────────┐
   │ User Login?     │
   └────────┬────────┘
            ↓
     ┌──────┴──────┐
     │             │
    YA           TIDAK
     │             │
     ↓             ↓
4. Role Middleware  5. Redirect ke login
   memverifikasi role
         ↓
   ┌─────────────────┐
   │ Role Valid?     │
   └────────┬────────┘
            ↓
     ┌──────┴──────┐
     │             │
    YA           TIDAK
     │             │
     ↓             ↓
6. FormRequest      7. Abort 403
   memvalidasi        Forbidden
   data input
         ↓
8. Controller memanggil
   Policy untuk authorization
         ↓
   ┌─────────────────┐
   │ Policy allows?  │
   └────────┬────────┘
            ↓
     ┌──────┴──────┐
     │             │
    YA           TIDAK
     │             │
     ↓             ↓
9. Service          10. Abort 403
   memproses          Forbidden
   business logic
         ↓
11. Return response
    ke user
```

## 11.2 Policy Authorization

```php
// Di Controller
public function update(UpdateScheduleRequest $request, Schedule $schedule)
{
    // Policy otomatis dipanggil
    $this->authorize('update', $schedule);

    // atau
    if ($request->user()->cannot('update', $schedule)) {
        abort(403);
    }

    // Proses update
    $this->scheduleService->updateSchedule($schedule, $request->validated());
}
```

## 11.3 Gate Authorization

```php
// Di Blade atau Controller
if ($user->can('manage-settings')) {
    // Tampilkan menu pengaturan
}

if ($user->cannot('export-report')) {
    // Sembunyikan tombol export
}
```

---

# 12. Security Strategy

## 12.1 Password Hashing

| Aspek | Konfigurasi |
|---|---|
| **Algorithm** | Bcrypt |
| **Cost Factor** | 12 |
| **Storage** | VARCHAR(255) |
| **Laravel** | Hash::make(), Hash::check() |

## 12.2 CSRF Protection

| Aspek | Konfigurasi |
|---|---|
| **Middleware** | VerifyCsrfToken |
| **Token** | Auto-generated per session |
| **Storage** | Session |
| **Exclusion** | API routes (menggunakan Sanctum) |

## 12.3 XSS Protection

| Aspek | Konfigurasi |
|---|---|
| **Output Encoding** | Blade auto-escaping `{{ }}` |
| **Input Sanitization** | Str::stripTags() |
| **Content Security Policy** | CSP headers |
| **HttpOnly Cookies** | Session cookies |

## 12.4 SQL Injection Protection

| Aspek | Konfigurasi |
|---|---|
| **ORM** | Eloquent ORM (parameterized queries) |
| **Raw Query** | DB::select() dengan bindings |
| **Input Validation** | FormRequest validation |
| **Whitelist** | $fillable pada Model |

## 12.5 Rate Limiter

| Route | Limit | Decay |
|---|---|---|
| **Login** | 5 attempts | 1 minute |
| **Password Reset** | 1 email | 1 minute |
| **API** | 60 requests | 1 minute |
| **General** | 120 requests | 1 minute |

## 12.6 Brute Force Protection

| Mechanism | Implementasi |
|---|---|
| **Rate Limiting** | Max 5 login attempts per menit |
| **Account Lockout** | Lock 15 menit setelah 5 failed attempts |
| **Log Monitoring** | Log semua failed attempts |
| **IP Blocking** | Block IP setelah 10 failed attempts |

## 12.7 Session Security

| Aspek | Konfigurasi |
|---|---|
| **Timeout** | 120 menit |
| **Regeneration** | Setelah login |
| **Encryption** | Session encrypted |
| **HttpOnly** | true |
| **Secure** | true (production) |
| **SameSite** | lax |

---

# 13. Audit Strategy

## 13.1 Login Log

| Event | Level | Data |
|---|---|---|
| Login Success | INFO | user_id, ip_address, user_agent, timestamp |
| Login Failed | WARNING | email, ip_address, user_agent, reason, timestamp |
| Logout | INFO | user_id, ip_address, timestamp |

## 13.2 Permission Log

| Event | Level | Data |
|---|---|---|
| Permission Denied | WARNING | user_id, action, resource, ip_address |
| Role Changed | INFO | user_id, old_role, new_role, changed_by |
| Permission Granted | INFO | user_id, permission, granted_by |

## 13.3 Data Change Log

| Event | Level | Data |
|---|---|---|
| Create | INFO | user_id, entity, entity_id, values |
| Update | INFO | user_id, entity, entity_id, old_values, new_values |
| Delete | WARNING | user_id, entity, entity_id, values |

## 13.4 Log Storage

| Tipe | Storage | Retention |
|---|---|---|
| **Login Log** | audit_logs table | 90 hari |
| **Permission Log** | audit_logs table | 90 hari |
| **Data Change Log** | audit_logs table | 90 hari |
| **Application Log** | storage/logs/ | 30 hari |

---

# 14. Seeder Planning

## 14.1 Seeder Order

```
1. RoleSeeder
   - Create roles: super-admin, admin-akademik, dosen, mahasiswa
         ↓
2. PermissionSeeder
   - Create all permissions (89 permissions)
         ↓
3. RolePermissionSeeder
   - Assign permissions to each role
         ↓
4. AdminSeeder
   - Create default Super Admin user
         ↓
5. AcademicYearSeeder
   - Create academic years
         ↓
6. SemesterSeeder
   - Create semesters
         ↓
7. FacultySeeder
   - Create faculties
         ↓
8. StudyProgramSeeder
   - Create study programs
         ↓
9. BuildingSeeder
   - Create buildings
         ↓
10. RoomSeeder
    - Create rooms
         ↓
11. CourseSeeder
    - Create courses
         ↓
12. UserSeeder
    - Create sample users (dosen, mahasiswa)
         ↓
13. LecturerSeeder
    - Create lecturer data
         ↓
14. StudentSeeder
    - Create student data
         ↓
15. ScheduleSeeder
    - Create sample schedules
         ↓
16. AnnouncementSeeder
    - Create sample announcements
         ↓
17. SystemSettingSeeder
    - Create system settings
```

## 14.2 Seeder Data

### RoleSeeder

| Role | Slug | Description |
|---|---|---|
| Super Admin | super-admin | Administrator utama sistem |
| Admin Akademik | admin-akademik | Staf administrasi akademik |
| Dosen | dosen | Tenaga pengajar |
| Mahasiswa | mahasiswa | Peserta didik |

### AdminSeeder

| Field | Value |
|---|---|
| name | Super Admin |
| email | admin@smartacademic.id |
| password | password (hashed) |
| role | super-admin |

---

# 15. Package Configuration

## 15.1 Laravel Breeze

### Installation

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install
npm run build
```

### Configuration

| Config | Value |
|---|---|
| **Stack** | Blade + Alpine.js + Tailwind CSS |
| **Authentication** | Session-based |
| **Password Reset** | Enabled |
| **Email Verification** | Disabled (opsional) |
| **Registration** | Disabled (admin only) |

## 15.2 Spatie Laravel Permission

### Installation

```bash
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
```

### Configuration

| Config | Value |
|---|---|
| **Cache** | Enabled |
| **Cache Lifetime** | 24 hours |
| **Models** | User (HasRoles), Role, Permission |
| **Table** | roles, permissions, model_has_roles, model_has_permissions, role_has_permissions |

### Usage

```php
// Check role
$user->hasRole('super-admin');
$user->hasRole(['super-admin', 'admin-akademik']);

// Check permission
$user->hasPermissionTo('schedule.create');
$user->hasAnyPermission(['schedule.create', 'schedule.update']);

// Assign role
$user->assignRole('super-admin');

// Assign permission
$role->givePermissionTo('schedule.create');
```

## 15.3 Laravel Policies

### Registration

```php
// AuthServiceProvider.php
protected $policies = [
    Schedule::class => SchedulePolicy::class,
    Course::class => CoursePolicy::class,
    Room::class => RoomPolicy::class,
    // ...
];
```

### Usage

```php
// Di Controller
$this->authorize('update', $schedule);

// Di Blade
@can('update', $schedule)
    <button>Edit</button>
@endcan

// Di Service
if ($user->can('delete', $schedule)) {
    // Proceed
}
```

---

# 16. Testing Strategy

## 16.1 Authentication Tests

| Test | Deskripsi |
|---|---|
| test_user_can_view_login_form | User dapat melihat form login |
| test_user_can_login_with_valid_credentials | User dapat login dengan credential valid |
| test_user_cannot_login_with_invalid_credentials | User tidak dapat login dengan credential invalid |
| test_user_can_logout | User dapat logout |
| test_user_can_request_password_reset | User dapat request reset password |
| test_user_can_reset_password | User dapat reset password |
| test_session_timeout | Session expired setelah timeout |

## 16.2 Authorization Tests

| Test | Deskripsi |
|---|---|
| test_super_admin_can_access_all | Super Admin dapat akses semua |
| test_admin_can_manage_schedules | Admin dapat kelola jadwal |
| test_dosen_can_view_own_schedule | Dosen dapat lihat jadwal sendiri |
| test_mahasiswa_can_view_own_schedule | Mahasiswa dapat lihat jadwal sendiri |
| test_unauthorized_user_cannot_access | User tidak authorized tidak dapat akses |
| test_permission_denied_returns_403 | Permission denied return 403 |

## 16.3 Policy Tests

| Test | Deskripsi |
|---|---|
| test_schedule_policy_create | SchedulePolicy create rule |
| test_schedule_policy_update | SchedulePolicy update rule |
| test_schedule_policy_delete | SchedulePolicy delete rule |
| test_room_policy_create | RoomPolicy create rule |
| test_settings_policy_update | SettingsPolicy update rule (super admin only) |

## 16.4 Permission Tests

| Test | Deskripsi |
|---|---|
| test_role_has_permissions | Role memiliki permission yang benar |
| test_user_inherits_role_permissions | User mewarisi permission dari role |
| test_permission_check_works | Permission check berfungsi |
| test_role_check_works | Role check berfungsi |

---

# 17. Security Checklist

## 17.1 Pre-Deployment Checklist

| No | Checklist | Status |
|---|---|---|
| 1 | Password hashing menggunakan bcrypt | ☐ |
| 2 | CSRF protection aktif | ☐ |
| 3 | XSS protection aktif | ☐ |
| 4 | SQL injection protection aktif | ☐ |
| 5 | Rate limiting dikonfigurasi | ☐ |
| 6 | Session timeout dikonfigurasi | ☐ |
| 7 | HTTPS enabled di production | ☐ |
| 8 | APP_DEBUG=false di production | ☐ |
| 9 | APP_KEY sudah di-generate | ☐ |
| 10 | Environment variables aman | ☐ |
| 11 | Database credentials aman | ☐ |
| 12 | Backup strategy aktif | ☐ |
| 13 | Audit logging aktif | ☐ |
| 14 | Error pages dikustomisasi | ☐ |
| 15 | Security headers aktif | ☐ |

## 17.2 Runtime Security Checklist

| No | Checklist | Status |
|---|---|---|
| 1 | Login attempts logged | ☐ |
| 2 | Failed login attempts monitored | ☐ |
| 3 | Permission denied attempts logged | ☐ |
| 4 | Data changes audited | ☐ |
| 5 | Session management proper | ☐ |
| 6 | Password policy enforced | ☐ |
| 7 | Account lockout functioning | ☐ |
| 8 | Rate limiting active | ☐ |
| 9 | CSRF tokens valid | ☐ |
| 10 | XSS vulnerabilities checked | ☐ |

---

# 18. Permission Checklist

## 18.1 Complete Permission List

| No | Permission | Module | Super Admin | Admin | Dosen | Mahasiswa |
|---|---|---|---|---|---|---|
| 1 | dashboard.view | Dashboard | ✅ | ✅ | ✅ | ✅ |
| 2 | dashboard.export | Dashboard | ✅ | ✅ | ❌ | ❌ |
| 3 | schedule.view-any | Academic | ✅ | ✅ | ✅ | ❌ |
| 4 | schedule.view | Academic | ✅ | ✅ | ✅ | ❌ |
| 5 | schedule.create | Academic | ✅ | ✅ | ❌ | ❌ |
| 6 | schedule.update | Academic | ✅ | ✅ | ❌ | ❌ |
| 7 | schedule.delete | Academic | ✅ | ✅ | ❌ | ❌ |
| 8 | schedule.export | Academic | ✅ | ✅ | ❌ | ❌ |
| 9 | calendar.view-any | Calendar | ✅ | ✅ | ✅ | ✅ |
| 10 | calendar.view | Calendar | ✅ | ✅ | ✅ | ✅ |
| 11 | calendar.create | Calendar | ✅ | ✅ | ❌ | ❌ |
| 12 | calendar.update | Calendar | ✅ | ✅ | ❌ | ❌ |
| 13 | calendar.delete | Calendar | ✅ | ✅ | ❌ | ❌ |
| 14 | exam.view-any | Exam | ✅ | ✅ | ✅ | ✅ |
| 15 | exam.view | Exam | ✅ | ✅ | ✅ | ✅ |
| 16 | exam.create | Exam | ✅ | ✅ | ❌ | ❌ |
| 17 | exam.update | Exam | ✅ | ✅ | ❌ | ❌ |
| 18 | exam.delete | Exam | ✅ | ✅ | ❌ | ❌ |
| 19 | exam.export | Exam | ✅ | ✅ | ❌ | ❌ |
| 20 | lecturer-schedule.view-any | Lecturer | ✅ | ✅ | ✅ | ❌ |
| 21 | lecturer-schedule.view | Lecturer | ✅ | ✅ | ✅ | ❌ |
| 22 | student-schedule.view | Student | ✅ | ✅ | ✅ | ✅ |
| 23 | course.view-any | Course | ✅ | ✅ | ✅ | ✅ |
| 24 | course.view | Course | ✅ | ✅ | ✅ | ✅ |
| 25 | course.create | Course | ✅ | ✅ | ❌ | ❌ |
| 26 | course.update | Course | ✅ | ✅ | ❌ | ❌ |
| 27 | course.delete | Course | ✅ | ✅ | ❌ | ❌ |
| 28 | course.import | Course | ✅ | ✅ | ❌ | ❌ |
| 29 | course.export | Course | ✅ | ✅ | ❌ | ❌ |
| 30 | room.view-any | Room | ✅ | ✅ | ✅ | ❌ |
| 31 | room.view | Room | ✅ | ✅ | ✅ | ❌ |
| 32 | room.create | Room | ✅ | ✅ | ❌ | ❌ |
| 33 | room.update | Room | ✅ | ✅ | ❌ | ❌ |
| 34 | room.delete | Room | ✅ | ✅ | ❌ | ❌ |
| 35 | room.export | Room | ✅ | ✅ | ❌ | ❌ |
| 36 | room-status.view | Room Status | ✅ | ✅ | ✅ | ✅ |
| 37 | room-status.finder | Room Status | ✅ | ✅ | ✅ | ✅ |
| 38 | announcement.view-any | Announcement | ✅ | ✅ | ✅ | ✅ |
| 39 | announcement.view | Announcement | ✅ | ✅ | ✅ | ✅ |
| 40 | announcement.create | Announcement | ✅ | ✅ | ❌ | ❌ |
| 41 | announcement.update | Announcement | ✅ | ✅ | ❌ | ❌ |
| 42 | announcement.delete | Announcement | ✅ | ✅ | ❌ | ❌ |
| 43 | announcement.publish | Announcement | ✅ | ✅ | ❌ | ❌ |
| 44 | notification.view | Notification | ✅ | ✅ | ✅ | ✅ |
| 45 | notification.read | Notification | ✅ | ✅ | ✅ | ✅ |
| 46 | notification.delete | Notification | ✅ | ✅ | ✅ | ✅ |
| 47 | report.view | Reporting | ✅ | ✅ | ❌ | ❌ |
| 48 | report.export | Reporting | ✅ | ✅ | ❌ | ❌ |
| 49 | profile.view | Profile | ✅ | ✅ | ✅ | ✅ |
| 50 | profile.update | Profile | ✅ | ✅ | ✅ | ✅ |
| 51 | profile.change-password | Profile | ✅ | ✅ | ✅ | ✅ |
| 52 | settings.view | Settings | ✅ | ❌ | ❌ | ❌ |
| 53 | settings.update | Settings | ✅ | ❌ | ❌ | ❌ |
| 54 | settings.backup | Settings | ✅ | ❌ | ❌ | ❌ |
| 55 | settings.restore | Settings | ✅ | ❌ | ❌ | ❌ |
| 56 | user.view-any | User Mgmt | ✅ | ❌ | ❌ | ❌ |
| 57 | user.view | User Mgmt | ✅ | ❌ | ❌ | ❌ |
| 58 | user.create | User Mgmt | ✅ | ❌ | ❌ | ❌ |
| 59 | user.update | User Mgmt | ✅ | ❌ | ❌ | ❌ |
| 60 | user.delete | User Mgmt | ✅ | ❌ | ❌ | ❌ |
| 61 | user.assign-role | User Mgmt | ✅ | ❌ | ❌ | ❌ |
| 62 | user.remove-role | User Mgmt | ✅ | ❌ | ❌ | ❌ |
| 63 | audit-log.view | Audit Log | ✅ | ❌ | ❌ | ❌ |

---

# 19. Traceability Matrix

## 19.1 Role - FR Traceability

| Role | FR Terkait |
|---|---|
| Super Admin | FR-110 s.d. FR-117, Semua FR admin |
| Admin Akademik | FR-012 s.d. FR-089, FR-095 s.d. FR-103 |
| Dosen | FR-001 s.d. FR-011, FR-043 s.d. FR-050 |
| Mahasiswa | FR-001 s.d. FR-011, FR-051 s.d. FR-057 |

## 19.2 Role - User Story Traceability

| Role | US Terkait |
|---|---|
| Super Admin | US-090 s.d. US-096 (Settings) |
| Admin Akademik | US-011 s.d. US-060 (Semua CRUD) |
| Dosen | US-037 s.d. US-042 (Lecturer Schedule) |
| Mahasiswa | US-043 s.d. US-048 (Student Schedule) |

## 19.3 Policy - Entity Traceability

| Policy | Entity | Module |
|---|---|---|
| SchedulePolicy | Schedule | Academic Scheduling |
| CoursePolicy | Course | Course Management |
| RoomPolicy | Room | Room Management |
| BuildingPolicy | Building | Room Management |
| AcademicCalendarPolicy | AcademicCalendar | Academic Calendar |
| ExamSchedulePolicy | ExamSchedule | Exam Scheduling |
| AnnouncementPolicy | Announcement | Announcement |
| NotificationPolicy | Notification | Notification |
| ProfilePolicy | User | Profile |
| SettingsPolicy | SystemSetting | Settings |
| ReportPolicy | Report | Reporting |
| AuditLogPolicy | AuditLog | Audit Log |

## 19.4 Middleware - Module Traceability

| Middleware | Module |
|---|---|
| auth | Semua modul terotentikasi |
| role:super-admin | Settings |
| role:admin-akademik | Academic, Course, Room, Exam |
| role:dosen | Lecturer Schedule |
| role:mahasiswa | Student Schedule |
| active-semester | Academic, Exam |
| guest | Login, Register |

---

# 20. Ringkasan

## 20.1 Statistik Authentication & Authorization

| Aspek | Jumlah |
|---|---|
| **Total Role** | 5 |
| **Total Permission** | 63 |
| **Total Policy** | 13 |
| **Total Middleware** | 7 |
| **Total Gate** | 10 |
| **Total Auth Test** | 7 |
| **Total Authz Test** | 6 |
| **Total Policy Test** | 5 |
| **Total Permission Test** | 4 |

## 20.2 Role Distribution

| Role | Permission Count | Access Level |
|---|---|---|
| Super Admin | 63 | Full Access |
| Admin Akademik | 42 | CRUD Access |
| Dosen | 20 | Read Access |
| Mahasiswa | 16 | Limited Read |
| Guest | 0 | No Access |

## 20.3 Security Level

| Aspek | Level |
|---|---|
| **Password Hashing** | Bcrypt (cost:12) |
| **CSRF Protection** | Enabled |
| **XSS Protection** | Enabled |
| **SQL Injection** | Protected via Eloquent |
| **Rate Limiting** | 5 attempts/minute |
| **Session Timeout** | 120 minutes |
| **HTTPS** | Required |

---

# 21. Referensi Dokumen

| No | Dokumen | Versi |
|---|---|---|
| 1 | PRD_Smart_Academic_Scheduling.md | 1.0 |
| 2 | SRS_Smart_Academic_Scheduling.md | 1.0 |
| 3 | user-stories.md | 1.0 |
| 4 | use-case-specification.md | 1.0 |
| 5 | activity-flow-specification.md | 1.0 |
| 6 | sequence-diagram-specification.md | 1.0 |
| 7 | domain-model-class-specification.md | 1.0 |
| 8 | database-requirement-analysis.md | 1.0 |
| 9 | entity-relationship-diagram-specification.md | 1.0 |
| 10 | physical-database-schema.md | 1.0 |
| 11 | laravel-software-architecture-blueprint.md | 1.0 |
| 12 | laravel-project-structure-development-standards.md | 1.0 |

---

# 22. Change Log

| Tanggal | Versi | Deskripsi | Kategori | Impact |
|---|---|---|---|---|
| 23 Juli 2026 | 1.0 | Initial Authentication & Authorization Blueprint | Pembuatan | - |

---

# 23. Version History

| Tanggal | Versi | Penulis | Deskripsi | Status |
|---|---|---|---|---|
| 23 Juli 2026 | 1.0 | Tim Arsitek | Initial Authentication & Authorization Blueprint | Final |

---

*Dokumen ini merupakan acuan resmi implementasi authentication dan authorization.*

*Dokumen ini menggunakan Laravel 13, Laravel Breeze, Spatie Laravel Permission, dan Laravel Best Practice.*