# Physical Database Schema & Migration Blueprint

## Smart Academic Scheduling & Classroom Management System

| **Dokumen** | Physical Database Schema & Migration Blueprint |
|---|---|
| **Project** | Smart Academic Scheduling & Classroom Management System |
| **Versi** | 1.0 |
| **Status** | Final |
| **Tanggal** | 23 Juli 2026 |
| **Penulis** | Tim Analis Sistem |
| **Referensi** | PRD v1.0, SRS v1.0, User Stories v1.0, Use Case v1.0, Activity Flow v1.0, Sequence Diagram v1.0, Domain Model v1.0, Database Analysis v1.0, ERD v1.0 |

---

# Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Physical Database Overview](#2-physical-database-overview)
3. [Table Blueprint](#3-table-blueprint)
4. [Column Specification](#4-column-specification)
5. [Primary Key Strategy](#5-primary-key-strategy)
6. [Foreign Key Strategy](#6-foreign-key-strategy)
7. [Index Blueprint](#7-index-blueprint)
8. [Constraint Blueprint](#8-constraint-blueprint)
9. [Soft Delete Strategy](#9-soft-delete-strategy)
10. [Audit Column Strategy](#10-audit-column-strategy)
11. [Migration Blueprint](#11-migration-blueprint)
12. [Seeder Dependency](#12-seeder-dependency)
13. [Factory Planning](#13-factory-planning)
14. [Performance Planning](#14-performance-planning)
15. [Security Planning](#15-security-planning)
16. [Traceability Matrix](#16-traceability-matrix)
17. [Ringkasan](#17-ringkasan)
18. [Referensi Dokumen](#18-referensi-dokumen)
19. [Change Log](#19-change-log)
20. [Version History](#20-version-history)

---

# 1. Pendahuluan

## 1.1 Tujuan Dokumen

Dokumen Physical Database Schema & Migration Blueprint ini bertujuan untuk mendefinisikan secara detail rancangan database fisik sistem **Smart Academic Scheduling & Classroom Management System**. Dokumen ini menjadi acuan langsung untuk:

- Pembuatan Laravel Migration
- Pembuatan Laravel Model & Eloquent Relationship
- Pembuatan Factory & Seeder
- Pembuatan Repository & Service
- Konfigurasi Database MySQL 8.x

## 1.2 Ruang Lingkup

Dokumen ini mencakup:

- Physical Database Overview (DBMS, Character Set, Storage Engine)
- Table Blueprint (semua tabel dengan deskripsi)
- Column Specification (spesifikasi detail setiap kolom)
- Primary Key & Foreign Key Strategy
- Index Blueprint
- Constraint Blueprint
- Soft Delete & Audit Column Strategy
- Migration Blueprint (urutan dan dependency)
- Seeder Dependency
- Factory Planning
- Performance & Security Planning

## 1.3 Referensi Dokumen

| No | Dokumen | Versi | Deskripsi |
|---|---|---|---|
| 1 | PRD_Smart_Academic_Scheduling.md | 1.0 | Product Requirement Document |
| 2 | SRS_Smart_Academic_Scheduling.md | 1.0 | Software Requirement Specification |
| 3 | user-stories.md | 1.0 | User Stories & Acceptance Criteria |
| 4 | use-case-specification.md | 1.0 | Use Case Specification |
| 5 | activity-flow-specification.md | 1.0 | Activity Flow Specification |
| 6 | sequence-diagram-specification.md | 1.0 | Sequence Diagram Specification |
| 7 | domain-model-class-specification.md | 1.0 | Domain Model & Class Diagram |
| 8 | database-requirement-analysis.md | 1.0 | Database Requirement Analysis |
| 9 | entity-relationship-diagram-specification.md | 1.0 | ERD Specification |

## 1.4 Ringkasan

| Aspek | Detail |
|---|---|
| **Total Tabel** | 18 + 1 pivot = 19 |
| **Total Kolom** | ~180 |
| **Total Primary Key** | 19 |
| **Total Foreign Key** | 23 |
| **Total Unique Index** | 17 |
| **Total Composite Index** | 11 |
| **Total Check Constraint** | 12 |
| **Total Migration** | 19 |

---

# 2. Physical Database Overview

## 2.1 DBMS

| Aspek | Spesifikasi |
|---|---|
| **DBMS** | MySQL |
| **Versi Minimum** | 8.0 |
| **Versi Direkomendasikan** | 8.0.x (latest stable) |
| **License** | GPL v2 |

## 2.2 Character Set & Collation

| Aspek | Spesifikasi | Alasan |
|---|---|---|
| **Character Set** | utf8mb4 | Mendukung Unicode penuh (emoji, karakter CJK) |
| **Collation** | utf8mb4_unicode_ci | Case-insensitive, sorting sesuai Unicode |
| **Server Level** | utf8mb4 | Default server |
| **Database Level** | utf8mb4 | Default database |
| **Table Level** | utf8mb4 | Default table |

## 2.3 Storage Engine

| Aspek | Spesifikasi | Alasan |
|---|---|---|
| **Storage Engine** | InnoDB | - ACID compliance<br>- Foreign key support<br>- Row-level locking<br>- Crash recovery<br>- Full-text index support |

## 2.4 Time Zone

| Aspek | Spesifikasi | Alasan |
|---|---|---|
| **Time Zone** | Asia/Jakarta (WIB, UTC+7) | Lokasi perguruan tinggi di Indonesia |
| **Timestamp Storage** | UTC | Konsistensi antar zona waktu |
| **Application Layer** | Konversi ke WIB | Untuk tampilan ke user |

## 2.5 Naming Convention

| Tipe | Aturan | Contoh |
|---|---|---|
| **Database** | snake_case | smart_academic |
| **Table** | snake_case, plural | users, study_programs, schedules |
| **Column** | snake_case | study_program_id, created_at |
| **Primary Key** | id | id |
| **Foreign Key** | {table}_id | faculty_id, role_id |
| **Index** | {table}_{columns}_{type} | users_email_unique |
| **Unique Constraint** | {table}_{column}_unique | users_email_unique |
| **Check Constraint** | {table}_{column}_check | courses_credit_check |
| **Pivot Table** | {table1}_{table2} (alphabetical) | schedule_student |

---

# 3. Table Blueprint

## 3.1 User Management Tables

| No | Table | Deskripsi | Jenis | Estimasi Record |
|---|---|---|---|---|
| 1 | **users** | Data pengguna sistem | Master | 1.000-5.000 |
| 2 | **roles** | Peran pengguna | Configuration | 4-10 |

## 3.2 Academic Structure Tables

| No | Table | Deskripsi | Jenis | Estimasi Record |
|---|---|---|---|---|
| 3 | **faculties** | Data fakultas | Master | 5-15 |
| 4 | **study_programs** | Data program studi | Master | 20-50 |
| 5 | **academic_years** | Data tahun ajaran | Master | 5-10 |
| 6 | **semesters** | Data semester | Master | 10-20 |

## 3.3 Academic Tables

| No | Table | Deskripsi | Jenis | Estimasi Record |
|---|---|---|---|---|
| 7 | **courses** | Data mata kuliah | Master | 100-500 |
| 8 | **buildings** | Data gedung | Master | 5-20 |
| 9 | **rooms** | Data ruangan | Master | 20-100 |
| 10 | **lecturers** | Data dosen | Master | 50-200 |
| 11 | **students** | Data mahasiswa | Master | 1.000-5.000 |

## 3.4 Transaction Tables

| No | Table | Deskripsi | Jenis | Estimasi Record |
|---|---|---|---|---|
| 12 | **schedules** | Jadwal perkuliahan | Transaction | 500-2.000 |
| 13 | **academic_calendars** | Event kalender akademik | Transaction | 50-200 |
| 14 | **exam_schedules** | Jadwal ujian UTS/UAS | Transaction | 200-800 |
| 15 | **announcements** | Pengumuman akademik | Transaction | 100-500 |
| 16 | **notifications** | Notifikasi sistem | Transaction | 1.000-10.000 |

## 3.5 Configuration & Log Tables

| No | Table | Deskripsi | Jenis | Estimasi Record |
|---|---|---|---|---|
| 17 | **system_settings** | Pengaturan sistem | Configuration | 20-50 |
| 18 | **audit_logs** | Log aktivitas | Log | 10.000-100.000 |

## 3.6 Pivot Tables

| No | Table | Deskripsi | Jenis | Estimasi Record |
|---|---|---|---|---|
| 19 | **schedule_student** | Relasi jadwal-mahasiswa | Pivot | 5.000-50.000 |

---

# 4. Column Specification

## 4.1 roles

| Kolom | MySQL Type | Length | Unsigned | Nullable | Default | Unique | Index | AI | Comment | Validation |
|---|---|---|---|---|---|---|---|---|---|---|
| id | BIGINT | - | ✅ | No | - | - | PK | ✅ | Primary key | - |
| name | VARCHAR | 50 | - | No | - | ✅ | UNIQUE | - | Nama role | required, unique |
| slug | VARCHAR | 50 | - | No | - | ✅ | UNIQUE | - | Slug role | required, unique |
| description | TEXT | - | - | Yes | NULL | - | - | - | Deskripsi | - |
| created_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP | - | - | - | Waktu buat | - |
| updated_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP ON UPDATE | - | - | - | Waktu update | - |

## 4.2 users

| Kolom | MySQL Type | Length | Unsigned | Nullable | Default | Unique | Index | AI | Comment | Validation |
|---|---|---|---|---|---|---|---|---|---|---|
| id | BIGINT | - | ✅ | No | - | - | PK | ✅ | Primary key | - |
| name | VARCHAR | 255 | - | No | - | - | - | - | Nama lengkap | required, max:255 |
| email | VARCHAR | 255 | - | No | - | ✅ | UNIQUE | - | Email | required, email, unique |
| password | VARCHAR | 255 | - | No | - | - | - | - | Bcrypt hash | required, min:8 |
| role_id | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke roles | required, exists |
| avatar | VARCHAR | 255 | - | Yes | NULL | - | - | - | Foto profil | - |
| phone | VARCHAR | 20 | - | Yes | NULL | - | - | - | Nomor telepon | - |
| nidn | VARCHAR | 20 | - | Yes | NULL | ✅ | UNIQUE | - | NIDN (dosen) | unique_if_lecturer |
| nim | VARCHAR | 20 | - | Yes | NULL | ✅ | UNIQUE | - | NIM (mahasiswa) | unique_if_student |
| is_active | TINYINT | 1 | - | No | 1 | - | INDEX | - | Status aktif | boolean |
| last_login_at | TIMESTAMP | - | - | Yes | NULL | - | - | - | Login terakhir | - |
| created_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP | - | - | - | Waktu buat | - |
| updated_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP ON UPDATE | - | - | - | Waktu update | - |
| deleted_at | TIMESTAMP | - | - | Yes | NULL | - | INDEX | - | Soft delete | - |

## 4.3 faculties

| Kolom | MySQL Type | Length | Unsigned | Nullable | Default | Unique | Index | AI | Comment | Validation |
|---|---|---|---|---|---|---|---|---|---|---|
| id | BIGINT | - | ✅ | No | - | - | PK | ✅ | Primary key | - |
| code | VARCHAR | 10 | - | No | - | ✅ | UNIQUE | - | Kode fakultas | required, unique |
| name | VARCHAR | 255 | - | No | - | - | - | - | Nama fakultas | required, max:255 |
| description | TEXT | - | - | Yes | NULL | - | - | - | Deskripsi | - |
| is_active | TINYINT | 1 | - | No | 1 | - | INDEX | - | Status aktif | boolean |
| created_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP | - | - | - | Waktu buat | - |
| updated_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP ON UPDATE | - | - | - | Waktu update | - |
| deleted_at | TIMESTAMP | - | - | Yes | NULL | - | INDEX | - | Soft delete | - |

## 4.4 study_programs

| Kolom | MySQL Type | Length | Unsigned | Nullable | Default | Unique | Index | AI | Comment | Validation |
|---|---|---|---|---|---|---|---|---|---|---|
| id | BIGINT | - | ✅ | No | - | - | PK | ✅ | Primary key | - |
| faculty_id | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke faculties | required, exists |
| code | VARCHAR | 10 | - | No | - | ✅ | UNIQUE | - | Kode prodi | required, unique |
| name | VARCHAR | 255 | - | No | - | - | - | - | Nama prodi | required, max:255 |
| degree | ENUM | - | - | No | 'S1' | - | - | - | Jenjang | required, in:S1,S2,S3 |
| description | TEXT | - | - | Yes | NULL | - | - | - | Deskripsi | - |
| is_active | TINYINT | 1 | - | No | 1 | - | INDEX | - | Status aktif | boolean |
| created_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP | - | - | - | Waktu buat | - |
| updated_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP ON UPDATE | - | - | - | Waktu update | - |
| deleted_at | TIMESTAMP | - | - | Yes | NULL | - | INDEX | - | Soft delete | - |

## 4.5 academic_years

| Kolom | MySQL Type | Length | Unsigned | Nullable | Default | Unique | Index | AI | Comment | Validation |
|---|---|---|---|---|---|---|---|---|---|---|
| id | BIGINT | - | ✅ | No | - | - | PK | ✅ | Primary key | - |
| name | VARCHAR | 20 | - | No | - | ✅ | UNIQUE | - | Contoh: 2025/2026 | required, unique |
| start_date | DATE | - | - | No | - | - | - | - | Tanggal mulai | required |
| end_date | DATE | - | - | No | - | - | - | - | Tanggal akhir | required, after:start_date |
| is_active | TINYINT | 1 | - | No | 0 | - | INDEX | - | Status aktif | boolean |
| created_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP | - | - | - | Waktu buat | - |
| updated_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP ON UPDATE | - | - | - | Waktu update | - |

## 4.6 semesters

| Kolom | MySQL Type | Length | Unsigned | Nullable | Default | Unique | Index | AI | Comment | Validation |
|---|---|---|---|---|---|---|---|---|---|---|
| id | BIGINT | - | ✅ | No | - | - | PK | ✅ | Primary key | - |
| academic_year_id | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke academic_years | required, exists |
| name | VARCHAR | 50 | - | No | - | - | - | - | Ganjil/Genap | required, in:Ganjil,Genap |
| number | TINYINT | - | - | No | - | - | - | - | Nomor semester (1,2) | required, in:1,2 |
| start_date | DATE | - | - | No | - | - | - | - | Tanggal mulai | required |
| end_date | DATE | - | - | No | - | - | - | - | Tanggal akhir | required, after:start_date |
| is_active | TINYINT | 1 | - | No | 0 | - | INDEX | - | Status aktif | boolean |
| created_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP | - | - | - | Waktu buat | - |
| updated_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP ON UPDATE | - | - | - | Waktu update | - |

## 4.7 courses

| Kolom | MySQL Type | Length | Unsigned | Nullable | Default | Unique | Index | AI | Comment | Validation |
|---|---|---|---|---|---|---|---|---|---|---|
| id | BIGINT | - | ✅ | No | - | - | PK | ✅ | Primary key | - |
| code | VARCHAR | 10 | - | No | - | ✅ | UNIQUE | - | Kode MK | required, unique |
| name | VARCHAR | 255 | - | No | - | - | - | - | Nama MK | required, max:255 |
| study_program_id | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke study_programs | required, exists |
| semester_number | TINYINT | - | - | No | - | - | INDEX | - | Semester ke- | required, in:1-8 |
| credit | TINYINT | - | - | No | - | - | - | - | Jumlah SKS | required, in:1-6 |
| description | TEXT | - | - | Yes | NULL | - | - | - | Deskripsi | - |
| status | ENUM | - | - | No | 'Aktif' | - | INDEX | - | Status | required, in:Aktif,Nonaktif |
| created_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP | - | - | - | Waktu buat | - |
| updated_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP ON UPDATE | - | - | - | Waktu update | - |
| deleted_at | TIMESTAMP | - | - | Yes | NULL | - | INDEX | - | Soft delete | - |

## 4.8 buildings

| Kolom | MySQL Type | Length | Unsigned | Nullable | Default | Unique | Index | AI | Comment | Validation |
|---|---|---|---|---|---|---|---|---|---|---|
| id | BIGINT | - | ✅ | No | - | - | PK | ✅ | Primary key | - |
| name | VARCHAR | 100 | - | No | - | ✅ | UNIQUE | - | Nama gedung | required, unique |
| code | VARCHAR | 10 | - | No | - | ✅ | UNIQUE | - | Kode gedung | required, unique |
| address | TEXT | - | - | Yes | NULL | - | - | - | Alamat | - |
| floors | INT | - | - | No | 1 | - | - | - | Jumlah lantai | required, min:1 |
| is_active | TINYINT | 1 | - | No | 1 | - | INDEX | - | Status aktif | boolean |
| created_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP | - | - | - | Waktu buat | - |
| updated_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP ON UPDATE | - | - | - | Waktu update | - |
| deleted_at | TIMESTAMP | - | - | Yes | NULL | - | INDEX | - | Soft delete | - |

## 4.9 rooms

| Kolom | MySQL Type | Length | Unsigned | Nullable | Default | Unique | Index | AI | Comment | Validation |
|---|---|---|---|---|---|---|---|---|---|---|
| id | BIGINT | - | ✅ | No | - | - | PK | ✅ | Primary key | - |
| building_id | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke buildings | required, exists |
| name | VARCHAR | 50 | - | No | - | - | - | - | Nama ruangan | required |
| code | VARCHAR | 20 | - | No | - | ✅ | UNIQUE | - | Kode ruangan | required, unique |
| floor | TINYINT | - | - | No | 1 | - | - | - | Lantai | required, min:1 |
| capacity | INT | - | - | No | - | - | - | - | Kapasitas | required, min:1 |
| type | ENUM | - | - | No | 'Kelas' | - | INDEX | - | Tipe ruangan | required, in:Kelas,Laboratorium,Auditorium |
| facilities | JSON | - | - | Yes | NULL | - | - | - | Fasilitas | - |
| status | ENUM | - | - | No | 'Tersedia' | - | INDEX | - | Status | required, in:Tersedia,Dipakai,Maintenance |
| is_active | TINYINT | 1 | - | No | 1 | - | INDEX | - | Status aktif | boolean |
| created_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP | - | - | - | Waktu buat | - |
| updated_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP ON UPDATE | - | - | - | Waktu update | - |
| deleted_at | TIMESTAMP | - | - | Yes | NULL | - | INDEX | - | Soft delete | - |

## 4.10 lecturers

| Kolom | MySQL Type | Length | Unsigned | Nullable | Default | Unique | Index | AI | Comment | Validation |
|---|---|---|---|---|---|---|---|---|---|---|
| id | BIGINT | - | ✅ | No | - | - | PK | ✅ | Primary key | - |
| user_id | BIGINT | - | ✅ | No | - | ✅ | FK, UNIQUE | - | FK ke users (One-to-One) | required, unique |
| nidn | VARCHAR | 20 | - | No | - | ✅ | UNIQUE | - | NIDN | required, unique |
| name | VARCHAR | 255 | - | No | - | - | - | - | Nama lengkap | required, max:255 |
| faculty_id | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke faculties | required, exists |
| study_program_id | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke study_programs | required, exists |
| position | VARCHAR | 100 | - | Yes | NULL | - | - | - | Jabatan fungsional | - |
| education | VARCHAR | 50 | - | Yes | NULL | - | - | - | Pendidikan tertinggi | - |
| email | VARCHAR | 255 | - | No | - | ✅ | UNIQUE | - | Email | required, email, unique |
| phone | VARCHAR | 20 | - | Yes | NULL | - | - | - | Telepon | - |
| address | TEXT | - | - | Yes | NULL | - | - | - | Alamat | - |
| is_active | TINYINT | 1 | - | No | 1 | - | INDEX | - | Status aktif | boolean |
| created_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP | - | - | - | Waktu buat | - |
| updated_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP ON UPDATE | - | - | - | Waktu update | - |
| deleted_at | TIMESTAMP | - | - | Yes | NULL | - | INDEX | - | Soft delete | - |

## 4.11 students

| Kolom | MySQL Type | Length | Unsigned | Nullable | Default | Unique | Index | AI | Comment | Validation |
|---|---|---|---|---|---|---|---|---|---|---|
| id | BIGINT | - | ✅ | No | - | - | PK | ✅ | Primary key | - |
| user_id | BIGINT | - | ✅ | No | - | ✅ | FK, UNIQUE | - | FK ke users (One-to-One) | required, unique |
| nim | VARCHAR | 20 | - | No | - | ✅ | UNIQUE | - | NIM | required, unique |
| name | VARCHAR | 255 | - | No | - | - | - | - | Nama lengkap | required, max:255 |
| faculty_id | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke faculties | required, exists |
| study_program_id | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke study_programs | required, exists |
| semester | TINYINT | - | - | No | 1 | - | - | - | Semester saat ini | required, min:1 |
| email | VARCHAR | 255 | - | No | - | ✅ | UNIQUE | - | Email | required, email, unique |
| phone | VARCHAR | 20 | - | Yes | NULL | - | - | - | Telepon | - |
| address | TEXT | - | - | Yes | NULL | - | - | - | Alamat | - |
| is_active | TINYINT | 1 | - | No | 1 | - | INDEX | - | Status aktif | boolean |
| created_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP | - | - | - | Waktu buat | - |
| updated_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP ON UPDATE | - | - | - | Waktu update | - |
| deleted_at | TIMESTAMP | - | - | Yes | NULL | - | INDEX | - | Soft delete | - |

## 4.12 schedules

| Kolom | MySQL Type | Length | Unsigned | Nullable | Default | Unique | Index | AI | Comment | Validation |
|---|---|---|---|---|---|---|---|---|---|---|
| id | BIGINT | - | ✅ | No | - | - | PK | ✅ | Primary key | - |
| course_id | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke courses | required, exists |
| lecturer_id | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke lecturers | required, exists |
| room_id | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke rooms | required, exists |
| semester_id | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke semesters | required, exists |
| day | ENUM | - | - | No | - | - | INDEX | - | Hari | required, in:Senin-Sabtu |
| start_time | TIME | - | - | No | - | - | INDEX | - | Jam mulai | required |
| end_time | TIME | - | - | No | - | - | - | - | Jam selesai | required, after:start_time |
| class_name | VARCHAR | 10 | - | No | - | - | - | - | Nama kelas | required |
| status | ENUM | - | - | No | 'Aktif' | - | INDEX | - | Status | required, in:Aktif,Dipesan |
| notes | TEXT | - | - | Yes | NULL | - | - | - | Keterangan | - |
| created_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP | - | - | - | Waktu buat | - |
| updated_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP ON UPDATE | - | - | - | Waktu update | - |
| deleted_at | TIMESTAMP | - | - | Yes | NULL | - | INDEX | - | Soft delete | - |

## 4.13 academic_calendars

| Kolom | MySQL Type | Length | Unsigned | Nullable | Default | Unique | Index | AI | Comment | Validation |
|---|---|---|---|---|---|---|---|---|---|---|
| id | BIGINT | - | ✅ | No | - | - | PK | ✅ | Primary key | - |
| academic_year_id | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke academic_years | required, exists |
| name | VARCHAR | 255 | - | No | - | - | - | - | Nama event | required, max:255 |
| type | ENUM | - | - | No | - | - | INDEX | - | Tipe event | required |
| start_date | DATE | - | - | No | - | - | INDEX | - | Tanggal mulai | required |
| end_date | DATE | - | - | Yes | NULL | - | - | - | Tanggal akhir | after_or_equal:start_date |
| description | TEXT | - | - | Yes | NULL | - | - | - | Deskripsi | - |
| created_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP | - | - | - | Waktu buat | - |
| updated_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP ON UPDATE | - | - | - | Waktu update | - |
| deleted_at | TIMESTAMP | - | - | Yes | NULL | - | INDEX | - | Soft delete | - |

## 4.14 exam_schedules

| Kolom | MySQL Type | Length | Unsigned | Nullable | Default | Unique | Index | AI | Comment | Validation |
|---|---|---|---|---|---|---|---|---|---|---|
| id | BIGINT | - | ✅ | No | - | - | PK | ✅ | Primary key | - |
| course_id | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke courses | required, exists |
| lecturer_id | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke lecturers | required, exists |
| room_id | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke rooms | required, exists |
| semester_id | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke semesters | required, exists |
| exam_type | ENUM | - | - | No | - | - | INDEX | - | UTS/UAS | required, in:UTS,UAS |
| period | ENUM | - | - | No | - | - | INDEX | - | Ganjil/Genap | required, in:Ganjil,Genap |
| date | DATE | - | - | No | - | - | INDEX | - | Tanggal ujian | required |
| start_time | TIME | - | - | No | - | - | - | - | Jam mulai | required |
| end_time | TIME | - | - | No | - | - | - | - | Jam selesai | required, after:start_time |
| class_name | VARCHAR | 10 | - | No | - | - | - | - | Nama kelas | required |
| participants | INT | - | - | No | 0 | - | - | - | Jumlah peserta | required, min:0 |
| status | ENUM | - | - | No | 'Terjadwal' | - | INDEX | - | Status | required, in:Terjadwal,Selesai |
| created_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP | - | - | - | Waktu buat | - |
| updated_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP ON UPDATE | - | - | - | Waktu update | - |
| deleted_at | TIMESTAMP | - | - | Yes | NULL | - | INDEX | - | Soft delete | - |

## 4.15 announcements

| Kolom | MySQL Type | Length | Unsigned | Nullable | Default | Unique | Index | AI | Comment | Validation |
|---|---|---|---|---|---|---|---|---|---|---|
| id | BIGINT | - | ✅ | No | - | - | PK | ✅ | Primary key | - |
| title | VARCHAR | 255 | - | No | - | - | - | - | Judul | required, max:255 |
| content | TEXT | - | - | No | - | - | - | - | Isi pengumuman | required |
| category | ENUM | - | - | No | - | - | INDEX | - | Kategori | required |
| priority | ENUM | - | - | No | 'Normal' | - | INDEX | - | Prioritas | required, in:Normal,Penting,Mendesak |
| target_audience | JSON | - | - | No | - | - | - | - | Target audiens | required, array |
| status | ENUM | - | - | No | 'Draft' | - | INDEX | - | Status | required, in:Draft,Published |
| published_at | TIMESTAMP | - | - | Yes | NULL | - | INDEX | - | Waktu publikasi | - |
| created_by | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke users | required, exists |
| created_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP | - | - | - | Waktu buat | - |
| updated_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP ON UPDATE | - | - | - | Waktu update | - |
| deleted_at | TIMESTAMP | - | - | Yes | NULL | - | INDEX | - | Soft delete | - |

## 4.16 notifications

| Kolom | MySQL Type | Length | Unsigned | Nullable | Default | Unique | Index | AI | Comment | Validation |
|---|---|---|---|---|---|---|---|---|---|---|
| id | BIGINT | - | ✅ | No | - | - | PK | ✅ | Primary key | - |
| user_id | BIGINT | - | ✅ | No | - | - | FK, INDEX | - | FK ke users | required, exists |
| title | VARCHAR | 255 | - | No | - | - | - | - | Judul notifikasi | required |
| message | TEXT | - | - | No | - | - | - | - | Pesan | required |
| type | ENUM | - | - | No | - | - | INDEX | - | Tipe notifikasi | required |
| data | JSON | - | - | Yes | NULL | - | - | - | Data tambahan | - |
| read_at | TIMESTAMP | - | - | Yes | NULL | - | INDEX | - | Waktu dibaca | - |
| created_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP | - | - | - | Waktu buat | - |
| updated_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP ON UPDATE | - | - | - | Waktu update | - |

## 4.17 system_settings

| Kolom | MySQL Type | Length | Unsigned | Nullable | Default | Unique | Index | AI | Comment | Validation |
|---|---|---|---|---|---|---|---|---|---|---|
| id | BIGINT | - | ✅ | No | - | - | PK | ✅ | Primary key | - |
| key | VARCHAR | 100 | - | No | - | ✅ | UNIQUE | - | Key pengaturan | required, unique |
| value | TEXT | - | - | Yes | NULL | - | - | - | Nilai | - |
| type | ENUM | - | - | No | 'string' | - | - | - | Tipe data | required |
| group | VARCHAR | 50 | - | No | 'general' | - | INDEX | - | Group pengaturan | required |
| description | TEXT | - | - | Yes | NULL | - | - | - | Deskripsi | - |
| created_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP | - | - | - | Waktu buat | - |
| updated_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP ON UPDATE | - | - | - | Waktu update | - |

## 4.18 audit_logs

| Kolom | MySQL Type | Length | Unsigned | Nullable | Default | Unique | Index | AI | Comment | Validation |
|---|---|---|---|---|---|---|---|---|---|---|
| id | BIGINT | - | ✅ | No | - | - | PK | ✅ | Primary key | - |
| user_id | BIGINT | - | ✅ | Yes | NULL | - | FK, INDEX | - | FK ke users | exists |
| action | VARCHAR | 50 | - | No | - | - | INDEX | - | Aksi (CREATE/UPDATE/DELETE) | required |
| entity_type | VARCHAR | 100 | - | No | - | - | INDEX | - | Tipe entity | required |
| entity_id | BIGINT | - | - | Yes | NULL | - | INDEX | - | ID entity | - |
| old_values | JSON | - | - | Yes | NULL | - | - | - | Nilai lama | - |
| new_values | JSON | - | - | Yes | NULL | - | - | - | Nilai baru | - |
| ip_address | VARCHAR | 45 | - | Yes | NULL | - | - | - | IP address | - |
| user_agent | TEXT | - | - | Yes | NULL | - | - | - | User agent | - |
| created_at | TIMESTAMP | - | - | No | CURRENT_TIMESTAMP | - | - | - | Waktu buat | - |

## 4.19 schedule_student (Pivot)

| Kolom | MySQL Type | Length | Unsigned | Nullable | Default | Unique | Index | AI | Comment | Validation |
|---|---|---|---|---|---|---|---|---|---|---|
| schedule_id | BIGINT | - | ✅ | No | - | - | PK, FK, INDEX | - | FK ke schedules | required, exists |
| student_id | BIGINT | - | ✅ | No | - | - | PK, FK, INDEX | - | FK ke students | required, exists |
| created_at | TIMESTAMP | - | - | Yes | NULL | - | - | - | Waktu buat | - |
| updated_at | TIMESTAMP | - | - | Yes | NULL | - | - | - | Waktu update | - |

---

# 5. Primary Key Strategy

## 5.1 Strategy

| Aspek | Keputusan | Alasan |
|---|---|---|
| **Tipe** | BIGINT UNSIGNED | - Kompatibel Laravel<br>- Performa index<br>- Storage efisien |
| **Auto Increment** | Ya | - Standard convention<br>- Performance |
| **UUID** | Tidak digunakan | - Tidak diperlukan untuk sistem ini<br>- Storage lebih besar |

## 5.2 Primary Key Specification

| Table | Column | Tipe | Auto Increment |
|---|---|---|---|
| roles | id | BIGINT UNSIGNED | Ya |
| users | id | BIGINT UNSIGNED | Ya |
| faculties | id | BIGINT UNSIGNED | Ya |
| study_programs | id | BIGINT UNSIGNED | Ya |
| academic_years | id | BIGINT UNSIGNED | Ya |
| semesters | id | BIGINT UNSIGNED | Ya |
| courses | id | BIGINT UNSIGNED | Ya |
| buildings | id | BIGINT UNSIGNED | Ya |
| rooms | id | BIGINT UNSIGNED | Ya |
| lecturers | id | BIGINT UNSIGNED | Ya |
| students | id | BIGINT UNSIGNED | Ya |
| schedules | id | BIGINT UNSIGNED | Ya |
| academic_calendars | id | BIGINT UNSIGNED | Ya |
| exam_schedules | id | BIGINT UNSIGNED | Ya |
| announcements | id | BIGINT UNSIGNED | Ya |
| notifications | id | BIGINT UNSIGNED | Ya |
| system_settings | id | BIGINT UNSIGNED | Ya |
| audit_logs | id | BIGINT UNSIGNED | Ya |

## 5.3 Composite Key (Pivot)

| Table | Columns | Tipe |
|---|---|---|
| schedule_student | (schedule_id, student_id) | BIGINT UNSIGNED |

---

# 6. Foreign Key Strategy

## 6.1 Foreign Key Specification

| No | Parent Table | Child Table | Column | ON UPDATE | ON DELETE |
|---|---|---|---|---|---|
| 1 | roles | users | role_id | CASCADE | RESTRICT |
| 2 | faculties | study_programs | faculty_id | CASCADE | RESTRICT |
| 3 | study_programs | courses | study_program_id | CASCADE | RESTRICT |
| 4 | users | lecturers | user_id | CASCADE | RESTRICT |
| 5 | faculties | lecturers | faculty_id | CASCADE | RESTRICT |
| 6 | study_programs | lecturers | study_program_id | CASCADE | RESTRICT |
| 7 | users | students | user_id | CASCADE | RESTRICT |
| 8 | faculties | students | faculty_id | CASCADE | RESTRICT |
| 9 | study_programs | students | study_program_id | CASCADE | RESTRICT |
| 10 | academic_years | semesters | academic_year_id | CASCADE | CASCADE |
| 11 | courses | schedules | course_id | CASCADE | RESTRICT |
| 12 | lecturers | schedules | lecturer_id | CASCADE | RESTRICT |
| 13 | rooms | schedules | room_id | CASCADE | RESTRICT |
| 14 | semesters | schedules | semester_id | CASCADE | RESTRICT |
| 15 | buildings | rooms | building_id | CASCADE | RESTRICT |
| 16 | academic_years | academic_calendars | academic_year_id | CASCADE | CASCADE |
| 17 | courses | exam_schedules | course_id | CASCADE | RESTRICT |
| 18 | lecturers | exam_schedules | lecturer_id | CASCADE | RESTRICT |
| 19 | rooms | exam_schedules | room_id | CASCADE | RESTRICT |
| 20 | semesters | exam_schedules | semester_id | CASCADE | RESTRICT |
| 21 | users | notifications | user_id | CASCADE | CASCADE |
| 22 | users | announcements | created_by | CASCADE | SET NULL |
| 23 | users | audit_logs | user_id | CASCADE | SET NULL |
| 24 | schedules | schedule_student | schedule_id | CASCADE | CASCADE |
| 25 | students | schedule_student | student_id | CASCADE | CASCADE |

---

# 7. Index Blueprint

## 7.1 Index per Table

### users

| Tipe | Kolom | Nama Index |
|---|---|---|
| Primary | id | users_pkey |
| Unique | email | users_email_unique |
| Unique | nidn | users_nidn_unique |
| Unique | nim | users_nim_unique |
| FK | role_id | users_role_id_foreign |
| Search | is_active | users_is_active_index |
| Search | deleted_at | users_deleted_at_index |

### roles

| Tipe | Kolom | Nama Index |
|---|---|---|
| Primary | id | roles_pkey |
| Unique | name | roles_name_unique |
| Unique | slug | roles_slug_unique |

### faculties

| Tipe | Kolom | Nama Index |
|---|---|---|
| Primary | id | faculties_pkey |
| Unique | code | faculties_code_unique |
| Search | is_active | faculties_is_active_index |
| Search | deleted_at | faculties_deleted_at_index |

### study_programs

| Tipe | Kolom | Nama Index |
|---|---|---|
| Primary | id | study_programs_pkey |
| Unique | code | study_programs_code_unique |
| Composite | (faculty_id, code) | study_programs_faculty_id_code_index |
| FK | faculty_id | study_programs_faculty_id_foreign |
| Search | is_active | study_programs_is_active_index |
| Search | deleted_at | study_programs_deleted_at_index |

### academic_years

| Tipe | Kolom | Nama Index |
|---|---|---|
| Primary | id | academic_years_pkey |
| Unique | name | academic_years_name_unique |
| Search | is_active | academic_years_is_active_index |

### semesters

| Tipe | Kolom | Nama Index |
|---|---|---|
| Primary | id | semesters_pkey |
| FK | academic_year_id | semesters_academic_year_id_foreign |
| Search | is_active | semesters_is_active_index |

### courses

| Tipe | Kolom | Nama Index |
|---|---|---|
| Primary | id | courses_pkey |
| Unique | code | courses_code_unique |
| Composite | (study_program_id, semester_number) | courses_program_semester_index |
| FK | study_program_id | courses_study_program_id_foreign |
| Search | status | courses_status_index |
| Search | deleted_at | courses_deleted_at_index |

### buildings

| Tipe | Kolom | Nama Index |
|---|---|---|
| Primary | id | buildings_pkey |
| Unique | name | buildings_name_unique |
| Unique | code | buildings_code_unique |
| Search | is_active | buildings_is_active_index |
| Search | deleted_at | buildings_deleted_at_index |

### rooms

| Tipe | Kolom | Nama Index |
|---|---|---|
| Primary | id | rooms_pkey |
| Unique | code | rooms_code_unique |
| FK | building_id | rooms_building_id_foreign |
| Search | type | rooms_type_index |
| Search | status | rooms_status_index |
| Search | is_active | rooms_is_active_index |
| Search | deleted_at | rooms_deleted_at_index |

### lecturers

| Tipe | Kolom | Nama Index |
|---|---|---|
| Primary | id | lecturers_pkey |
| Unique | user_id | lecturers_user_id_unique |
| Unique | nidn | lecturers_nidn_unique |
| Unique | email | lecturers_email_unique |
| FK | user_id | lecturers_user_id_foreign |
| FK | faculty_id | lecturers_faculty_id_foreign |
| FK | study_program_id | lecturers_study_program_id_foreign |
| Search | is_active | lecturers_is_active_index |
| Search | deleted_at | lecturers_deleted_at_index |

### students

| Tipe | Kolom | Nama Index |
|---|---|---|
| Primary | id | students_pkey |
| Unique | user_id | students_user_id_unique |
| Unique | nim | students_nim_unique |
| Unique | email | students_email_unique |
| FK | user_id | students_user_id_foreign |
| FK | faculty_id | students_faculty_id_foreign |
| FK | study_program_id | students_study_program_id_foreign |
| Search | is_active | students_is_active_index |
| Search | deleted_at | students_deleted_at_index |

### schedules

| Tipe | Kolom | Nama Index |
|---|---|---|
| Primary | id | schedules_pkey |
| FK | course_id | schedules_course_id_foreign |
| FK | lecturer_id | schedules_lecturer_id_foreign |
| FK | room_id | schedules_room_id_foreign |
| FK | semester_id | schedules_semester_id_foreign |
| Composite | (semester_id, day, start_time) | schedules_semester_day_start_index |
| Composite | (room_id, day, start_time) | schedules_room_day_start_index |
| Composite | (lecturer_id, day, start_time) | schedules_lecturer_day_start_index |
| Composite | (semester_id, course_id) | schedules_semester_course_index |
| Search | day | schedules_day_index |
| Search | status | schedules_status_index |
| Search | deleted_at | schedules_deleted_at_index |

### academic_calendars

| Tipe | Kolom | Nama Index |
|---|---|---|
| Primary | id | academic_calendars_pkey |
| FK | academic_year_id | academic_calendars_academic_year_id_foreign |
| Search | type | academic_calendars_type_index |
| Search | start_date | academic_calendars_start_date_index |
| Search | deleted_at | academic_calendars_deleted_at_index |

### exam_schedules

| Tipe | Kolom | Nama Index |
|---|---|---|
| Primary | id | exam_schedules_pkey |
| FK | course_id | exam_schedules_course_id_foreign |
| FK | lecturer_id | exam_schedules_lecturer_id_foreign |
| FK | room_id | exam_schedules_room_id_foreign |
| FK | semester_id | exam_schedules_semester_id_foreign |
| Composite | (semester_id, exam_type, period) | exam_schedules_semester_type_period_index |
| Composite | (room_id, date, start_time) | exam_schedules_room_date_start_index |
| Search | exam_type | exam_schedules_exam_type_index |
| Search | period | exam_schedules_period_index |
| Search | status | exam_schedules_status_index |
| Search | deleted_at | exam_schedules_deleted_at_index |

### announcements

| Tipe | Kolom | Nama Index |
|---|---|---|
| Primary | id | announcements_pkey |
| FK | created_by | announcements_created_by_foreign |
| Search | category | announcements_category_index |
| Search | priority | announcements_priority_index |
| Search | status | announcements_status_index |
| Search | published_at | announcements_published_at_index |
| Search | deleted_at | announcements_deleted_at_index |

### notifications

| Tipe | Kolom | Nama Index |
|---|---|---|
| Primary | id | notifications_pkey |
| FK | user_id | notifications_user_id_foreign |
| Composite | (user_id, read_at) | notifications_user_read_index |
| Search | type | notifications_type_index |

### system_settings

| Tipe | Kolom | Nama Index |
|---|---|---|
| Primary | id | system_settings_pkey |
| Unique | key | system_settings_key_unique |
| Search | group | system_settings_group_index |

### audit_logs

| Tipe | Kolom | Nama Index |
|---|---|---|
| Primary | id | audit_logs_pkey |
| FK | user_id | audit_logs_user_id_foreign |
| Composite | (user_id, created_at) | audit_logs_user_created_index |
| Composite | (entity_type, entity_id) | audit_logs_entity_index |
| Search | action | audit_logs_action_index |
| Search | created_at | audit_logs_created_at_index |

### schedule_student (Pivot)

| Tipe | Kolom | Nama Index |
|---|---|---|
| Composite PK | (schedule_id, student_id) | schedule_student_pkey |
| FK | schedule_id | schedule_student_schedule_id_foreign |
| FK | student_id | schedule_student_student_id_foreign |

---

# 8. Constraint Blueprint

## 8.1 NOT NULL Constraints

| Table | Columns |
|---|---|
| users | name, email, password, role_id, is_active |
| roles | name, slug |
| faculties | code, name, is_active |
| study_programs | faculty_id, code, name, degree, is_active |
| academic_years | name, start_date, end_date, is_active |
| semesters | academic_year_id, name, number, start_date, end_date, is_active |
| courses | code, name, study_program_id, semester_number, credit, status |
| buildings | name, code, floors, is_active |
| rooms | building_id, name, code, floor, capacity, type, status, is_active |
| lecturers | user_id, nidn, name, faculty_id, study_program_id, email, is_active |
| students | user_id, nim, name, faculty_id, study_program_id, semester, email, is_active |
| schedules | course_id, lecturer_id, room_id, semester_id, day, start_time, end_time, class_name, status |
| academic_calendars | academic_year_id, name, type, start_date |
| exam_schedules | course_id, lecturer_id, room_id, semester_id, exam_type, period, date, start_time, end_time, class_name, participants, status |
| announcements | title, content, category, priority, target_audience, status, created_by |
| notifications | user_id, title, message, type |
| system_settings | key, type, group |
| audit_logs | action, entity_type |

## 8.2 UNIQUE Constraints

| Table | Column | Condition |
|---|---|---|
| users | email | - |
| users | nidn | WHERE nidn IS NOT NULL |
| users | nim | WHERE nim IS NOT NULL |
| roles | name | - |
| roles | slug | - |
| faculties | code | - |
| study_programs | code | - |
| academic_years | name | - |
| courses | code | - |
| buildings | name | - |
| buildings | code | - |
| rooms | code | - |
| lecturers | user_id | - |
| lecturers | nidn | - |
| lecturers | email | - |
| students | user_id | - |
| students | nim | - |
| students | email | - |
| system_settings | key | - |

## 8.3 DEFAULT Values

| Table | Column | Default |
|---|---|---|
| users | is_active | 1 (true) |
| users | avatar | NULL |
| users | phone | NULL |
| users | nidn | NULL |
| users | nim | NULL |
| users | last_login_at | NULL |
| study_programs | degree | 'S1' |
| study_programs | is_active | 1 |
| academic_years | is_active | 0 |
| semesters | is_active | 0 |
| courses | status | 'Aktif' |
| buildings | floors | 1 |
| buildings | is_active | 1 |
| rooms | floor | 1 |
| rooms | type | 'Kelas' |
| rooms | status | 'Tersedia' |
| rooms | facilities | NULL |
| rooms | is_active | 1 |
| lecturers | position | NULL |
| lecturers | education | NULL |
| lecturers | phone | NULL |
| lecturers | address | NULL |
| lecturers | is_active | 1 |
| students | semester | 1 |
| students | phone | NULL |
| students | address | NULL |
| students | is_active | 1 |
| schedules | status | 'Aktif' |
| schedules | notes | NULL |
| exam_schedules | participants | 0 |
| exam_schedules | status | 'Terjadwal' |
| announcements | priority | 'Normal' |
| announcements | status | 'Draft' |
| announcements | published_at | NULL |
| system_settings | group | 'general' |
| system_settings | value | NULL |

## 8.4 CHECK Constraints

| Table | Column | Condition |
|---|---|---|
| users | email | LIKE '%@%' |
| users | password | LENGTH >= 8 |
| study_programs | degree | IN ('S1','S2','S3') |
| academic_years | end_date | > start_date |
| semesters | end_date | > start_date |
| semesters | number | IN (1,2) |
| courses | semester_number | BETWEEN 1 AND 8 |
| courses | credit | BETWEEN 1 AND 6 |
| rooms | capacity | > 0 |
| rooms | floor | > 0 |
| schedules | end_time | > start_time |
| exam_schedules | end_time | > start_time |

## 8.5 ENUM Constraints

| Table | Column | Values |
|---|---|---|
| study_programs | degree | 'S1', 'S2', 'S3' |
| courses | status | 'Aktif', 'Nonaktif' |
| rooms | type | 'Kelas', 'Laboratorium', 'Auditorium' |
| rooms | status | 'Tersedia', 'Dipakai', 'Maintenance' |
| schedules | day | 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu' |
| schedules | status | 'Aktif', 'Dipesan' |
| exam_schedules | exam_type | 'UTS', 'UAS' |
| exam_schedules | period | 'Ganjil', 'Genap' |
| exam_schedules | status | 'Terjadwal', 'Selesai' |
| announcements | category | 'Perubahan Jadwal', 'Perubahan Ruangan', 'Libur', 'Agenda', 'Akademik' |
| announcements | priority | 'Normal', 'Penting', 'Mendesak' |
| announcements | status | 'Draft', 'Published' |
| system_settings | type | 'string', 'integer', 'boolean', 'json' |

## 8.6 BOOLEAN Columns

| Table | Column |
|---|---|
| users | is_active |
| faculties | is_active |
| study_programs | is_active |
| academic_years | is_active |
| semesters | is_active |
| buildings | is_active |
| rooms | is_active |
| lecturers | is_active |
| students | is_active |

---

# 9. Soft Delete Strategy

## 9.1 Tabel dengan Soft Delete

| Table | Kolom | Alasan |
|---|---|---|
| users | deleted_at | User tidak boleh dihapus permanen |
| faculties | deleted_at | Data referensi historis |
| study_programs | deleted_at | Data referensi historis |
| courses | deleted_at | Data referensi jadwal historis |
| buildings | deleted_at | Data referensi ruangan historis |
| rooms | deleted_at | Data referensi jadwal historis |
| lecturers | deleted_at | Data referensi jadwal historis |
| students | deleted_at | Data referensi jadwal historis |
| schedules | deleted_at | Data historis jadwal |
| academic_calendars | deleted_at | Data historis event |
| exam_schedules | deleted_at | Data historis ujian |
| announcements | deleted_at | Data historis pengumuman |

## 9.2 Tabel Tanpa Soft Delete

| Table | Alasan |
|---|---|
| roles | Data konfigurasi statis |
| academic_years | Data historis (tidak dihapus) |
| semesters | Data historis (tidak dihapus) |
| notifications | Data ephemeral (bisa dihapus permanen) |
| system_settings | Data konfigurasi |
| audit_logs | Data log (append-only) |
| schedule_student | Data relasi (cascade delete) |

---

# 10. Audit Column Strategy

## 10.1 Timestamp Columns

| Table | created_at | updated_at | deleted_at |
|---|---|---|---|
| users | ✅ | ✅ | ✅ |
| roles | ✅ | ✅ | ❌ |
| faculties | ✅ | ✅ | ✅ |
| study_programs | ✅ | ✅ | ✅ |
| academic_years | ✅ | ✅ | ❌ |
| semesters | ✅ | ✅ | ❌ |
| courses | ✅ | ✅ | ✅ |
| buildings | ✅ | ✅ | ✅ |
| rooms | ✅ | ✅ | ✅ |
| lecturers | ✅ | ✅ | ✅ |
| students | ✅ | ✅ | ✅ |
| schedules | ✅ | ✅ | ✅ |
| academic_calendars | ✅ | ✅ | ✅ |
| exam_schedules | ✅ | ✅ | ✅ |
| announcements | ✅ | ✅ | ✅ |
| notifications | ✅ | ✅ | ❌ |
| system_settings | ✅ | ✅ | ❌ |
| audit_logs | ✅ | ❌ | ❌ |
| schedule_student | ✅ | ✅ | ❌ |

## 10.2 User Reference Columns

| Table | created_by | updated_by | deleted_by |
|---|---|---|---|
| announcements | ✅ (created_by) | ❌ | ❌ |
| users | ✅ (dari request) | ✅ | ✅ |
| schedules | ✅ | ✅ | ✅ |

---

# 11. Migration Blueprint

## 11.1 Migration Order

| Urutan | Table | File Migration | Dependency | Catatan |
|---|---|---|---|---|
| 1 | roles | 001_create_roles_table | - | Tabel pertama |
| 2 | users | 002_create_users_table | roles | FK ke roles |
| 3 | faculties | 003_create_faculties_table | - | Tabel independen |
| 4 | study_programs | 004_create_study_programs_table | faculties | FK ke faculties |
| 5 | academic_years | 005_create_academic_years_table | - | Tabel independen |
| 6 | semesters | 006_create_semesters_table | academic_years | FK ke academic_years |
| 7 | courses | 007_create_courses_table | study_programs | FK ke study_programs |
| 8 | buildings | 008_create_buildings_table | - | Tabel independen |
| 9 | rooms | 009_create_rooms_table | buildings | FK ke buildings |
| 10 | lecturers | 010_create_lecturers_table | users, faculties, study_programs | FK ke users, faculties, study_programs |
| 11 | students | 011_create_students_table | users, faculties, study_programs | FK ke users, faculties, study_programs |
| 12 | schedules | 012_create_schedules_table | courses, lecturers, rooms, semesters | FK ke 4 tabel |
| 13 | schedule_student | 013_create_schedule_student_table | schedules, students | Pivot table |
| 14 | academic_calendars | 014_create_academic_calendars_table | academic_years | FK ke academic_years |
| 15 | exam_schedules | 015_create_exam_schedules_table | courses, lecturers, rooms, semesters | FK ke 4 tabel |
| 16 | announcements | 016_create_announcements_table | users | FK ke users |
| 17 | notifications | 017_create_notifications_table | users | FK ke users |
| 18 | system_settings | 018_create_system_settings_table | - | Tabel independen |
| 19 | audit_logs | 019_create_audit_logs_table | users | FK ke users |

## 11.2 Migration Dependency Graph

```
roles
  └── users
        ├── lecturers
        │     ├── schedules
        │     └── exam_schedules
        ├── students
        │     ├── schedules
        │     └── schedule_student
        ├── announcements
        ├── notifications
        └── audit_logs

faculties
  └── study_programs
        ├── courses
        │     ├── schedules
        │     └── exam_schedules
        ├── lecturers
        └── students

academic_years
  └── semesters
        ├── schedules
        └── exam_schedules

buildings
  └── rooms
        ├── schedules
        └── exam_schedules

academic_years
  └── academic_calendars
```

## 11.3 Rollback Order

| Urutan | Table | Rollback Dependency |
|---|---|---|
| 1 | audit_logs | - |
| 2 | system_settings | - |
| 3 | notifications | - |
| 4 | announcements | - |
| 5 | schedule_student | schedules, students |
| 6 | schedules | courses, lecturers, rooms, semesters |
| 7 | exam_schedules | courses, lecturers, rooms, semesters |
| 8 | academic_calendars | academic_years |
| 9 | students | users, faculties, study_programs |
| 10 | lecturers | users, faculties, study_programs |
| 11 | rooms | buildings |
| 12 | buildings | - |
| 13 | courses | study_programs |
| 14 | semesters | academic_years |
| 15 | academic_years | - |
| 16 | study_programs | faculties |
| 17 | faculties | - |
| 18 | users | roles |
| 19 | roles | - |

---

# 12. Seeder Dependency

## 12.1 Seeder Order

```
1. RoleSeeder
   ↓
2. AcademicYearSeeder
   ↓
3. SemesterSeeder
   ↓
4. FacultySeeder
   ↓
5. StudyProgramSeeder
   ↓
6. BuildingSeeder
   ↓
7. RoomSeeder
   ↓
8. CourseSeeder
   ↓
9. UserSeeder (Admin)
   ↓
10. LecturerSeeder
   ↓
11. StudentSeeder
   ↓
12. ScheduleSeeder
   ↓
13. ExamScheduleSeeder
   ↓
14. AcademicCalendarSeeder
   ↓
15. AnnouncementSeeder
   ↓
16. NotificationSeeder
   ↓
17. SystemSettingSeeder
```

## 12.2 Seeder Data

| Seeder | Jumlah Data | Keterangan |
|---|---|---|
| RoleSeeder | 4 | Super Admin, Admin Akademik, Dosen, Mahasiswa |
| AcademicYearSeeder | 2 | 2024/2025, 2025/2026 |
| SemesterSeeder | 4 | Ganjil & Genap untuk 2 tahun |
| FacultySeeder | 5 | Fakultas contoh |
| StudyProgramSeeder | 15 | Prodi per fakultas |
| BuildingSeeder | 4 | Gedung contoh |
| RoomSeeder | 20 | Ruangan per gedung |
| CourseSeeder | 50 | Mata kuliah contoh |
| UserSeeder | 10 | Admin, Dosen, Mahasiswa |
| LecturerSeeder | 10 | Dosen sesuai user |
| StudentSeeder | 30 | Mahasiswa sesuai user |
| ScheduleSeeder | 50 | Jadwal perkuliahan |
| ExamScheduleSeeder | 20 | Jadwal ujian |
| AcademicCalendarSeeder | 10 | Event kalender |
| AnnouncementSeeder | 5 | Pengumuman contoh |
| NotificationSeeder | 20 | Notifikasi contoh |
| SystemSettingSeeder | 15 | Pengaturan default |

---

# 13. Factory Planning

## 13.1 Tabel yang Membutuhkan Factory

| Table | Factory | Keterangan |
|---|---|---|
| roles | RoleFactory | Data role |
| users | UserFactory | Data user dengan relasi |
| faculties | FacultyFactory | Data fakultas |
| study_programs | StudyProgramFactory | Data prodi dengan relasi |
| academic_years | AcademicYearFactory | Data tahun ajaran |
| semesters | SemesterFactory | Data semester dengan relasi |
| courses | CourseFactory | Data mata kuliah dengan relasi |
| buildings | BuildingFactory | Data gedung |
| rooms | RoomFactory | Data ruangan dengan relasi |
| lecturers | LecturerFactory | Data dosen dengan relasi |
| students | StudentFactory | Data mahasiswa dengan relasi |
| schedules | ScheduleFactory | Data jadwal dengan relasi |
| academic_calendars | AcademicCalendarFactory | Data event dengan relasi |
| exam_schedules | ExamScheduleFactory | Data ujian dengan relasi |
| announcements | AnnouncementFactory | Data pengumuman dengan relasi |
| notifications | NotificationFactory | Data notifikasi dengan relasi |
| system_settings | SystemSettingFactory | Data pengaturan |
| audit_logs | AuditLogFactory | Data log dengan relasi |

---

# 14. Performance Planning

## 14.1 Expected Rows

| Table | Year 1 | Year 3 | Year 5 |
|---|---|---|---|
| users | 500 | 2.000 | 5.000 |
| roles | 4 | 4 | 4 |
| faculties | 8 | 12 | 15 |
| study_programs | 20 | 40 | 50 |
| academic_years | 3 | 6 | 10 |
| semesters | 6 | 12 | 20 |
| courses | 200 | 400 | 500 |
| buildings | 8 | 12 | 20 |
| rooms | 40 | 70 | 100 |
| lecturers | 100 | 150 | 200 |
| students | 1.500 | 3.000 | 5.000 |
| schedules | 1.000 | 1.500 | 2.000 |
| exam_schedules | 500 | 700 | 800 |
| announcements | 200 | 400 | 500 |
| notifications | 5.000 | 10.000 | 10.000 |
| system_settings | 20 | 30 | 50 |
| audit_logs | 10.000 | 50.000 | 100.000 |
| schedule_student | 5.000 | 15.000 | 50.000 |

## 14.2 Growth Rate

| Table | Growth Rate | Keterangan |
|---|---|---|
| users | 50%/tahun | Pertumbuhan user baru |
| students | 20%/tahun | Mahasiswa baru per tahun |
| schedules | 100%/semester | Jadwal baru per semester |
| exam_schedules | 100%/semester | Ujian baru per semester |
| notifications | 200%/semester | Notifikasi terakumulasi |
| audit_logs | 500%/tahun | Log terakumulasi |

## 14.3 Optimization

| Strategi | Penerapan |
|---|---|
| **Query Optimization** | Gunakan eager loading untuk relasi |
| **Index** | Index pada kolom yang sering di-query |
| **Pagination** | Pagination untuk dataset besar |
| **Caching** | Cache data master (roles, faculties) |
| **Partition** | Audit logs bisa dipartisi per bulan |
| **Archiving** | Data > 3 tahun bisa diarsipkan |

---

# 15. Security Planning

## 15.1 Sensitive Data

| Table | Column | Strategi |
|---|---|---|
| users | password | Bcrypt hash (cost=12) |
| users | email | Tidak di-encrypt |
| users | phone | Tidak di-encrypt |
| users | nidn | Tidak di-encrypt |
| users | nim | Tidak di-encrypt |

## 15.2 Password Hashing

| Aspek | Spesifikasi |
|---|---|
| **Algorithm** | Bcrypt |
| **Cost Factor** | 12 |
| **Storage** | VARCHAR(255) |
| **Laravel** | Hash::make(), Hash::check() |

## 15.3 PII (Personally Identifiable Information)

| Data | Columns | Kebijakan |
|---|---|---|
| **Nama** | name (users, lecturers, students) | Bukan PII sensitif |
| **Email** | email | Bukan PII sensitif |
| **Telepon** | phone | Bukan PII sensitif |
| **NIDN/NIM** | nidn, nim | Identifikasi akademik |
| **Alamat** | address | Bukan PII sensitif |

## 15.4 Encryption

| Aspek | Strategi |
|---|---|
| **Data at Rest** | MySQL TDE (jika tersedia) |
| **Data in Transit** | SSL/TLS Connection |
| **Application** | Laravel Encryption untuk data sensitif |

---

# 16. Traceability Matrix

## 16.1 Table - FR Traceability

| Table | FR Terkait |
|---|---|
| users | FR-118, FR-119 |
| roles | FR-118 |
| faculties | FR-001 |
| study_programs | FR-001 |
| academic_years | FR-110 |
| semesters | FR-110 |
| courses | FR-058 s.d. FR-065 |
| buildings | FR-066 |
| rooms | FR-066 s.d. FR-075 |
| lecturers | FR-043 s.d. FR-050 |
| students | FR-051 s.d. FR-057 |
| schedules | FR-012 s.d. FR-025 |
| academic_calendars | FR-026 s.d. FR-034 |
| exam_schedules | FR-035 s.d. FR-042 |
| announcements | FR-082 s.d. FR-089 |
| notifications | FR-090 s.d. FR-094 |
| system_settings | FR-110 s.d. FR-117 |
| audit_logs | NFR-008 |
| schedule_student | FR-053 |

## 16.2 Table - User Story Traceability

| Table | US Terkait |
|---|---|
| users | US-118 s.d. US-119 |
| courses | US-049 s.d. US-053 |
| rooms | US-055 s.d. US-060 |
| schedules | US-011 s.d. US-024 |
| academic_calendars | US-025 s.d. US-031 |
| exam_schedules | US-032 s.d. US-036 |
| announcements | US-067 s.d. US-073 |
| notifications | US-074 s.d. US-078 |
| profiles | US-084 s.d. US-088 |
| system_settings | US-090 s.d. US-096 |

## 16.3 Table - Use Case Traceability

| Table | UC Terkait |
|---|---|
| users | UC-118, UC-119 |
| courses | UC-048 s.d. UC-053 |
| rooms | UC-054 s.d. UC-060 |
| schedules | UC-012 s.d. UC-023 |
| academic_calendars | UC-024 s.d. UC-030 |
| exam_schedules | UC-031 s.d. UC-036 |
| announcements | UC-065 s.d. UC-069 |
| notifications | UC-070 s.d. UC-071 |
| profiles | UC-078 s.d. UC-082 |
| system_settings | UC-083 s.d. UC-088 |

## 16.4 Table - Activity Flow Traceability

| Table | AF Terkait |
|---|---|
| schedules | AF-102 s.d. AF-113 |
| courses | AF-601 s.d. AF-606 |
| rooms | AF-701 s.d. AF-706 |
| academic_calendars | AF-201 s.d. AF-206 |
| exam_schedules | AF-301 s.d. AF-305 |
| announcements | AF-901 s.d. AF-905 |
| notifications | AF-1001 s.d. AF-1003 |
| profiles | AF-1201 s.d. AF-1205 |
| system_settings | AF-1301 s.d. AF-1305 |

## 16.5 Table - Sequence Traceability

| Table | SEQ Terkait |
|---|---|
| schedules | SEQ-101 s.d. SEQ-108 |
| courses | SEQ-601 s.d. SEQ-605 |
| rooms | SEQ-701 s.d. SEQ-705 |
| academic_calendars | SEQ-201 s.d. SEQ-204 |
| exam_schedules | SEQ-301 s.d. SEQ-306 |
| announcements | SEQ-901 s.d. SEQ-904 |
| notifications | SEQ-1001 s.d. SEQ-1002 |
| profiles | SEQ-1201 s.d. SEQ-1203 |
| system_settings | SEQ-1301 s.d. SEQ-1304 |

## 16.6 Table - Domain Entity Traceability

| Table | Domain Entity |
|---|---|
| users | User |
| roles | Role |
| faculties | Faculty |
| study_programs | StudyProgram |
| academic_years | AcademicYear |
| semesters | Semester |
| courses | Course |
| buildings | Building |
| rooms | Room |
| lecturers | Lecturer |
| students | Student |
| schedules | Schedule |
| academic_calendars | AcademicCalendar |
| exam_schedules | ExamSchedule |
| announcements | Announcement |
| notifications | Notification |
| system_settings | SystemSetting |
| audit_logs | AuditLog |
| schedule_student | ScheduleStudent |

---

# 17. Ringkasan

## 17.1 Statistik Database

| Aspek | Jumlah |
|---|---|
| **Total Tabel** | 19 (18 + 1 pivot) |
| **Total Kolom** | ~180 |
| **Total Primary Key** | 19 |
| **Total Foreign Key** | 25 |
| **Total Unique Constraint** | 19 |
| **Total Check Constraint** | 12 |
| **Total Default Values** | 35 |
| **Total Index** | ~50 |

## 17.2 Tabel per Domain

| Domain | Tabel | Jumlah |
|---|---|---|
| User Management | roles, users | 2 |
| Academic Structure | faculties, study_programs, academic_years, semesters | 4 |
| Academic | courses, lecturers, students | 3 |
| Scheduling | buildings, rooms, schedules | 3 |
| Calendar | academic_calendars | 1 |
| Examination | exam_schedules | 1 |
| Communication | announcements, notifications | 2 |
| Configuration | system_settings | 1 |
| Audit | audit_logs | 1 |
| Pivot | schedule_student | 1 |
| **Total** | | **19** |

## 17.3 Migration Summary

| Aspek | Jumlah |
|---|---|
| **Total Migration** | 19 |
| **Tabel Independen** | 7 (roles, faculties, academic_years, buildings, system_settings, audit_logs, schedule_student) |
| **Tabel dengan FK** | 12 |
| **Migration dengan Soft Delete** | 12 |
| **Migration dengan Timestamps** | 19 |

---

# 18. Referensi Dokumen

| No | Dokumen | Versi | Tanggal | Penulis |
|---|---|---|---|---|
| 1 | PRD_Smart_Academic_Scheduling.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 2 | SRS_Smart_Academic_Scheduling.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 3 | user-stories.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 4 | use-case-specification.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 5 | activity-flow-specification.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 6 | sequence-diagram-specification.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 7 | domain-model-class-specification.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 8 | database-requirement-analysis.md | 1.0 | 23 Juli 2026 | Tim Analis Sistem |
| 9 | entity-relationship-diagram-specification.md | 1.0 | 23 Juli 2026 | Tim Analis Sistem |

---

# 19. Change Log

| Tanggal | Versi | Deskripsi Perubahan | Kategori | Impact Analysis |
|---|---|---|---|---|
| 23 Juli 2026 | 1.0 | Initial Document Creation - 19 Tabel, 180+ Kolom | Pembuatan | - |

---

# 20. Version History

| Tanggal | Versi | Penulis | Deskripsi | Status |
|---|---|---|---|---|
| 23 Juli 2026 | 1.0 | Tim Analis Sistem | Initial Physical Database Schema | Final |

---

*Dokumen ini disusun berdasarkan seluruh Project Knowledge Base sebagai sumber kebenaran utama.*

*Dokumen ini menggunakan standar Laravel 13, MySQL 8.x, Clean Architecture, dan Database Best Practice.*