# Entity Relationship Diagram (ERD) Specification

## Smart Academic Scheduling & Classroom Management System

| **Dokumen** | Entity Relationship Diagram (ERD) Specification |
|---|---|
| **Project** | Smart Academic Scheduling & Classroom Management System |
| **Versi** | 1.0 |
| **Status** | Final |
| **Tanggal** | 23 Juli 2026 |
| **Penulis** | Tim Analis Sistem |
| **Referensi** | PRD v1.0, SRS v1.0, User Stories v1.0, Use Case v1.0, Activity Flow v1.0, Sequence Diagram v1.0, Domain Model v1.0, Database Analysis v1.0 |

---

# Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Daftar Entity](#2-daftar-entity)
3. [Entity Blueprint](#3-entity-blueprint)
4. [Relationship Blueprint](#4-relationship-blueprint)
5. [Pivot Table Analysis](#5-pivot-table-analysis)
6. [Cardinality Matrix](#6-cardinality-matrix)
7. [Referential Integrity](#7-referential-integrity)
8. [Constraint Matrix](#8-constraint-matrix)
9. [Index Strategy](#9-index-strategy)
10. [Laravel Relationship Mapping](#10-laravel-relationship-mapping)
11. [Naming Convention](#11-naming-convention)
11. [Database Blueprint](#12-database-blueprint)
12. [ERD Planning](#13-erd-planning)
13. [Traceability Matrix](#14-traceability-matrix)
14. [Ringkasan](#15-ringkasan)
15. [Referensi Dokumen](#16-referensi-dokumen)
16. [Change Log](#17-change-log)
17. [Version History](#18-version-history)

---

# 1. Pendahuluan

## 1.1 Tujuan Dokumen

Dokumen Entity Relationship Diagram (ERD) Specification ini bertujuan untuk mendefinisikan secara detail rancangan database sistem **Smart Academic Scheduling & Classroom Management System**. Dokumen ini menjadi dasar untuk:

- Pembuatan MySQL Database Schema
- Pembuatan Laravel Migration
- Pembuatan Laravel Model & Eloquent Relationship
- Pembuatan Seeder & Factory
- Pembuatan Resource (API Transformation)
- Pembuatan Repository Pattern

## 1.2 Referensi Dokumen

| No | Dokumen | Versi | Deskripsi |
|---|---|---|---|
| 1 | PRD_Smart_Academic_Scheduling.md | 1.0 | Product Requirement Document |
| 2 | SRS_Smart_Academic_Scheduling.md | 1.0 | Software Requirement Specification |
| 3 | user-stories.md | 1.0 | User Stories & Acceptance Criteria |
| 4 | use-case-specification.md | 1.0 | Use Case Specification |
| 5 | activity-flow-specification.md | 1.0 | Activity Flow Specification |
| 6 | sequence-diagram-specification.md | 1.0 | Sequence Diagram Specification |
| 7 | domain-model-class-specification.md | 1.0 | Domain Model & Class Diagram Specification |
| 8 | database-requirement-analysis.md | 1.0 | Database Requirement Analysis |

## 1.3 Ringkasan

| Aspek | Detail |
|---|---|
| **Total Entity** | 18 |
| **Total Tabel** | 18 |
| **Total Relationship** | 24 |
| **Total Pivot Table** | 1 |
| **Total Primary Key** | 18 |
| **Total Foreign Key** | 23 |
| **Total Index** | 48 |

---

# 2. Daftar Entity

## 2.1 User Management Entities

| No | Entity | Deskripsi | Jenis Entity | Kategori |
|---|---|---|---|---|
| 1 | **User** | Data pengguna sistem (Super Admin, Admin, Dosen, Mahasiswa) | Strong Entity | Master |
| 2 | **Role** | Peran pengguna (Super Admin, Admin Akademik, Dosen, Mahasiswa) | Strong Entity | Configuration |

## 2.2 Academic Structure Entities

| No | Entity | Deskripsi | Jenis Entity | Kategori |
|---|---|---|---|---|
| 3 | **Faculty** | Data fakultas dalam perguruan tinggi | Strong Entity | Master |
| 4 | **StudyProgram** | Data program studi dalam fakultas | Strong Entity | Master |
| 5 | **AcademicYear** | Data tahun ajaran (contoh: 2025/2026) | Strong Entity | Master |
| 6 | **Semester** | Data semester (Ganjil/Genap) dalam tahun ajaran | Strong Entity | Master |

## 2.3 Academic Entities

| No | Entity | Deskripsi | Jenis Entity | Kategori |
|---|---|---|---|---|
| 7 | **Course** | Data master mata kuliah | Strong Entity | Master |
| 8 | **Lecturer** | Data dosen pengajar | Strong Entity | Master |
| 9 | **Student** | Data mahasiswa | Strong Entity | Master |

## 2.4 Scheduling Entities

| No | Entity | Deskripsi | Jenis Entity | Kategori |
|---|---|---|---|---|
| 10 | **Building** | Data gedung kampus | Strong Entity | Master |
| 11 | **Room** | Data ruangan perkuliahan | Strong Entity | Master |
| 12 | **Schedule** | Jadwal perkuliahan (transaksional) | Strong Entity | Transaction |

## 2.5 Calendar Entities

| No | Entity | Deskripsi | Jenis Entity | Kategori |
|---|---|---|---|---|
| 13 | **AcademicCalendar** | Event kalender akademik | Strong Entity | Transaction |

## 2.6 Examination Entities

| No | Entity | Deskripsi | Jenis Entity | Kategori |
|---|---|---|---|---|
| 14 | **ExamSchedule** | Jadwal ujian UTS/UAS | Strong Entity | Transaction |

## 2.7 Communication Entities

| No | Entity | Deskripsi | Jenis Entity | Kategori |
|---|---|---|---|---|
| 15 | **Announcement** | Pengumuman akademik | Strong Entity | Transaction |
| 16 | **Notification** | Notifikasi sistem | Strong Entity | Transaction |

## 2.8 Configuration & Audit Entities

| No | Entity | Deskripsi | Jenis Entity | Kategori |
|---|---|---|---|---|
| 17 | **SystemSetting** | Pengaturan sistem global | Strong Entity | Configuration |
| 18 | **AuditLog** | Log aktivitas pengguna | Strong Entity | Log |

---

# 3. Entity Blueprint

## 3.1 User Management

### users

| Attribute | Data Type | PK | FK | Nullable | Unique | Default | Validation | Keterangan |
|---|---|---|---|---|---|---|---|---|
| id | BIGINT | ✅ | - | No | Yes | AUTO | - | Primary key |
| name | VARCHAR(255) | - | - | No | No | - | required, max:255 | Nama lengkap |
| email | VARCHAR(255) | - | - | No | Yes | - | required, email, unique | Email |
| password | VARCHAR(255) | - | - | No | No | - | required, min:8 | Bcrypt hash |
| role_id | BIGINT | - | ✅ | No | No | - | required, exists:roles | FK ke roles |
| avatar | VARCHAR(255) | - | - | Yes | No | NULL | - | Foto profil |
| phone | VARCHAR(20) | - | - | Yes | No | NULL | - | Nomor telepon |
| nidn | VARCHAR(20) | - | - | Yes | Yes | NULL | unique_if_lecturer | NIDN (dosen) |
| nim | VARCHAR(20) | - | - | Yes | Yes | NULL | unique_if_student | NIM (mahasiswa) |
| is_active | BOOLEAN | - | - | No | No | TRUE | - | Status aktif |
| last_login_at | TIMESTAMP | - | - | Yes | No | NULL | - | Login terakhir |
| created_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu buat |
| updated_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu update |
| deleted_at | TIMESTAMP | - | - | Yes | No | NULL | - | Soft delete |

### roles

| Attribute | Data Type | PK | FK | Nullable | Unique | Default | Validation | Keterangan |
|---|---|---|---|---|---|---|---|---|
| id | BIGINT | ✅ | - | No | Yes | AUTO | - | Primary key |
| name | VARCHAR(50) | - | - | No | Yes | - | required, unique | Nama role |
| slug | VARCHAR(50) | - | - | No | Yes | - | required, unique | Slug role |
| description | TEXT | - | - | Yes | No | NULL | - | Deskripsi |
| created_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu buat |
| updated_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu update |

## 3.2 Academic Structure

### faculties

| Attribute | Data Type | PK | FK | Nullable | Unique | Default | Validation | Keterangan |
|---|---|---|---|---|---|---|---|---|
| id | BIGINT | ✅ | - | No | Yes | AUTO | - | Primary key |
| code | VARCHAR(10) | - | - | No | Yes | - | required, unique | Kode fakultas |
| name | VARCHAR(255) | - | - | No | No | - | required, max:255 | Nama fakultas |
| description | TEXT | - | - | Yes | No | NULL | - | Deskripsi |
| is_active | BOOLEAN | - | - | No | No | TRUE | - | Status aktif |
| created_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu buat |
| updated_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu update |
| deleted_at | TIMESTAMP | - | - | Yes | No | NULL | - | Soft delete |

### study_programs

| Attribute | Data Type | PK | FK | Nullable | Unique | Default | Validation | Keterangan |
|---|---|---|---|---|---|---|---|---|
| id | BIGINT | ✅ | - | No | Yes | AUTO | - | Primary key |
| faculty_id | BIGINT | - | ✅ | No | No | - | required, exists:faculties | FK ke faculties |
| code | VARCHAR(10) | - | - | No | Yes | - | required, unique | Kode prodi |
| name | VARCHAR(255) | - | - | No | No | - | required, max:255 | Nama prodi |
| degree | ENUM | - | - | No | No | 'S1' | required, in:S1,S2,S3 | Jenjang |
| description | TEXT | - | - | Yes | No | NULL | - | Deskripsi |
| is_active | BOOLEAN | - | - | No | No | TRUE | - | Status aktif |
| created_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu buat |
| updated_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu update |
| deleted_at | TIMESTAMP | - | - | Yes | No | NULL | - | Soft delete |

### academic_years

| Attribute | Data Type | PK | FK | Nullable | Unique | Default | Validation | Keterangan |
|---|---|---|---|---|---|---|---|---|
| id | BIGINT | ✅ | - | No | Yes | AUTO | - | Primary key |
| name | VARCHAR(20) | - | - | No | Yes | - | required, unique | Contoh: 2025/2026 |
| start_date | DATE | - | - | No | No | - | required | Tanggal mulai |
| end_date | DATE | - | - | No | No | - | required, after:start_date | Tanggal akhir |
| is_active | BOOLEAN | - | - | No | No | FALSE | - | Status aktif |
| created_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu buat |
| updated_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu update |

### semesters

| Attribute | Data Type | PK | FK | Nullable | Unique | Default | Validation | Keterangan |
|---|---|---|---|---|---|---|---|---|
| id | BIGINT | ✅ | - | No | Yes | AUTO | - | Primary key |
| academic_year_id | BIGINT | - | ✅ | No | No | - | required, exists:academic_years | FK ke academic_years |
| name | VARCHAR(50) | - | - | No | No | - | required, in:Ganjil,Genap | Ganjil/Genap |
| number | INTEGER | - | - | No | No | - | required, in:1,2 | Nomor semester (1,2) |
| start_date | DATE | - | - | No | No | - | required | Tanggal mulai |
| end_date | DATE | - | - | No | No | - | required, after:start_date | Tanggal akhir |
| is_active | BOOLEAN | - | - | No | No | FALSE | - | Status aktif |
| created_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu buat |
| updated_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu update |

## 3.3 Academic Entities

### courses

| Attribute | Data Type | PK | FK | Nullable | Unique | Default | Validation | Keterangan |
|---|---|---|---|---|---|---|---|---|
| id | BIGINT | ✅ | - | No | Yes | AUTO | - | Primary key |
| code | VARCHAR(10) | - | - | No | Yes | - | required, unique | Kode MK |
| name | VARCHAR(255) | - | - | No | No | - | required, max:255 | Nama MK |
| study_program_id | BIGINT | - | ✅ | No | No | - | required, exists:study_programs | FK ke study_programs |
| semester_number | INTEGER | - | - | No | No | - | required, in:1-8 | Semester ke- |
| credit | INTEGER | - | - | No | No | - | required, in:1-6 | Jumlah SKS |
| description | TEXT | - | - | Yes | No | NULL | - | Deskripsi |
| status | ENUM | - | - | No | No | 'Aktif' | required, in:Aktif,Nonaktif | Status |
| created_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu buat |
| updated_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu update |
| deleted_at | TIMESTAMP | - | - | Yes | No | NULL | - | Soft delete |

### lecturers

| Attribute | Data Type | PK | FK | Nullable | Unique | Default | Validation | Keterangan |
|---|---|---|---|---|---|---|---|---|
| id | BIGINT | ✅ | - | No | Yes | AUTO | - | Primary key |
| user_id | BIGINT | - | ✅ | No | Yes | - | required, unique, exists:users | FK ke users (One-to-One) |
| nidn | VARCHAR(20) | - | - | No | Yes | - | required, unique | NIDN |
| name | VARCHAR(255) | - | - | No | No | - | required, max:255 | Nama lengkap |
| faculty_id | BIGINT | - | ✅ | No | No | - | required, exists:faculties | FK ke faculties |
| study_program_id | BIGINT | - | ✅ | No | No | - | required, exists:study_programs | FK ke study_programs |
| position | VARCHAR(100) | - | - | Yes | No | NULL | - | Jabatan fungsional |
| education | VARCHAR(50) | - | - | Yes | No | NULL | - | Pendidikan tertinggi |
| email | VARCHAR(255) | - | - | No | Yes | - | required, email, unique | Email |
| phone | VARCHAR(20) | - | - | Yes | No | NULL | - | Telepon |
| address | TEXT | - | - | Yes | No | NULL | - | Alamat |
| is_active | BOOLEAN | - | - | No | No | TRUE | - | Status aktif |
| created_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu buat |
| updated_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu update |
| deleted_at | TIMESTAMP | - | - | Yes | No | NULL | - | Soft delete |

### students

| Attribute | Data Type | PK | FK | Nullable | Unique | Default | Validation | Keterangan |
|---|---|---|---|---|---|---|---|---|
| id | BIGINT | ✅ | - | No | Yes | AUTO | - | Primary key |
| user_id | BIGINT | - | ✅ | No | Yes | - | required, unique, exists:users | FK ke users (One-to-One) |
| nim | VARCHAR(20) | - | - | No | Yes | - | required, unique | NIM |
| name | VARCHAR(255) | - | - | No | No | - | required, max:255 | Nama lengkap |
| faculty_id | BIGINT | - | ✅ | No | No | - | required, exists:faculties | FK ke faculties |
| study_program_id | BIGINT | - | ✅ | No | No | - | required, exists:study_programs | FK ke study_programs |
| semester | INTEGER | - | - | No | No | 1 | required, min:1 | Semester saat ini |
| email | VARCHAR(255) | - | - | No | Yes | - | required, email, unique | Email |
| phone | VARCHAR(20) | - | - | Yes | No | NULL | - | Telepon |
| address | TEXT | - | - | Yes | No | NULL | - | Alamat |
| is_active | BOOLEAN | - | - | No | No | TRUE | - | Status aktif |
| created_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu buat |
| updated_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu update |
| deleted_at | TIMESTAMP | - | - | Yes | No | NULL | - | Soft delete |

## 3.4 Scheduling Entities

### buildings

| Attribute | Data Type | PK | FK | Nullable | Unique | Default | Validation | Keterangan |
|---|---|---|---|---|---|---|---|---|
| id | BIGINT | ✅ | - | No | Yes | AUTO | - | Primary key |
| name | VARCHAR(100) | - | - | No | Yes | - | required, unique | Nama gedung |
| code | VARCHAR(10) | - | - | No | Yes | - | required, unique | Kode gedung |
| address | TEXT | - | - | Yes | No | NULL | - | Alamat |
| floors | INTEGER | - | - | No | No | 1 | required, min:1 | Jumlah lantai |
| is_active | BOOLEAN | - | - | No | No | TRUE | - | Status aktif |
| created_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu buat |
| updated_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu update |
| deleted_at | TIMESTAMP | - | - | Yes | No | NULL | - | Soft delete |

### rooms

| Attribute | Data Type | PK | FK | Nullable | Unique | Default | Validation | Keterangan |
|---|---|---|---|---|---|---|---|---|
| id | BIGINT | ✅ | - | No | Yes | AUTO | - | Primary key |
| building_id | BIGINT | - | ✅ | No | No | - | required, exists:buildings | FK ke buildings |
| name | VARCHAR(50) | - | - | No | No | - | required | Nama ruangan |
| code | VARCHAR(20) | - | - | No | Yes | - | required, unique | Kode ruangan |
| floor | INTEGER | - | - | No | No | 1 | required, min:1 | Lantai |
| capacity | INTEGER | - | - | No | No | - | required, min:1 | Kapasitas |
| type | ENUM | - | - | No | No | 'Kelas' | required, in:Kelas,Laboratorium,Auditorium | Tipe ruangan |
| facilities | JSON | - | - | Yes | No | NULL | - | Fasilitas (AC, Proyektor, dll) |
| status | ENUM | - | - | No | No | 'Tersedia' | required, in:Tersedia,Dipakai,Maintenance | Status |
| is_active | BOOLEAN | - | - | No | No | TRUE | - | Status aktif |
| created_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu buat |
| updated_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu update |
| deleted_at | TIMESTAMP | - | - | Yes | No | NULL | - | Soft delete |

### schedules

| Attribute | Data Type | PK | FK | Nullable | Unique | Default | Validation | Keterangan |
|---|---|---|---|---|---|---|---|---|
| id | BIGINT | ✅ | - | No | Yes | AUTO | - | Primary key |
| course_id | BIGINT | - | ✅ | No | No | - | required, exists:courses | FK ke courses |
| lecturer_id | BIGINT | - | ✅ | No | No | - | required, exists:lecturers | FK ke lecturers |
| room_id | BIGINT | - | ✅ | No | No | - | required, exists:rooms | FK ke rooms |
| semester_id | BIGINT | - | ✅ | No | No | - | required, exists:semesters | FK ke semesters |
| day | ENUM | - | - | No | No | - | required, in:Senin-Sabtu | Hari |
| start_time | TIME | - | - | No | No | - | required | Jam mulai |
| end_time | TIME | - | - | No | No | - | required, after:start_time | Jam selesai |
| class_name | VARCHAR(10) | - | - | No | No | - | required | Nama kelas |
| status | ENUM | - | - | No | No | 'Aktif' | required, in:Aktif,Dipesan | Status |
| notes | TEXT | - | - | Yes | No | NULL | - | Keterangan |
| created_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu buat |
| updated_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu update |
| deleted_at | TIMESTAMP | - | - | Yes | No | NULL | - | Soft delete |

## 3.5 Calendar & Examination

### academic_calendars

| Attribute | Data Type | PK | FK | Nullable | Unique | Default | Validation | Keterangan |
|---|---|---|---|---|---|---|---|---|
| id | BIGINT | ✅ | - | No | Yes | AUTO | - | Primary key |
| academic_year_id | BIGINT | - | ✅ | No | No | - | required, exists:academic_years | FK ke academic_years |
| name | VARCHAR(255) | - | - | No | No | - | required, max:255 | Nama event |
| type | ENUM | - | - | No | No | - | required, in:... | Tipe event |
| start_date | DATE | - | - | No | No | - | required | Tanggal mulai |
| end_date | DATE | - | - | Yes | No | NULL | after_or_equal:start_date | Tanggal akhir |
| description | TEXT | - | - | Yes | No | NULL | - | Deskripsi |
| created_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu buat |
| updated_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu update |
| deleted_at | TIMESTAMP | - | - | Yes | No | NULL | - | Soft delete |

### exam_schedules

| Attribute | Data Type | PK | FK | Nullable | Unique | Default | Validation | Keterangan |
|---|---|---|---|---|---|---|---|---|
| id | BIGINT | ✅ | - | No | Yes | AUTO | - | Primary key |
| course_id | BIGINT | - | ✅ | No | No | - | required, exists:courses | FK ke courses |
| lecturer_id | BIGINT | - | ✅ | No | No | - | required, exists:lecturers | FK ke lecturers |
| room_id | BIGINT | - | ✅ | No | No | - | required, exists:rooms | FK ke rooms |
| semester_id | BIGINT | - | ✅ | No | No | - | required, exists:semesters | FK ke semesters |
| exam_type | ENUM | - | - | No | No | - | required, in:UTS,UAS | UTS/UAS |
| period | ENUM | - | - | No | No | - | required, in:Ganjil,Genap | Periode |
| date | DATE | - | - | No | No | - | required | Tanggal ujian |
| start_time | TIME | - | - | No | No | - | required | Jam mulai |
| end_time | TIME | - | - | No | No | - | required, after:start_time | Jam selesai |
| class_name | VARCHAR(10) | - | - | No | No | - | required | Nama kelas |
| participants | INTEGER | - | - | No | No | 0 | required, min:0 | Jumlah peserta |
| status | ENUM | - | - | No | No | 'Terjadwal' | required, in:Terjadwal,Selesai | Status |
| created_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu buat |
| updated_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu update |
| deleted_at | TIMESTAMP | - | - | Yes | No | NULL | - | Soft delete |

## 3.6 Communication Entities

### announcements

| Attribute | Data Type | PK | FK | Nullable | Unique | Default | Validation | Keterangan |
|---|---|---|---|---|---|---|---|---|
| id | BIGINT | ✅ | - | No | Yes | AUTO | - | Primary key |
| title | VARCHAR(255) | - | - | No | No | - | required, max:255 | Judul |
| content | TEXT | - | - | No | No | - | required | Isi pengumuman |
| category | ENUM | - | - | No | No | - | required, in:... | Kategori |
| priority | ENUM | - | - | No | No | 'Normal' | required, in:Normal,Penting,Mendesak | Prioritas |
| target_audience | JSON | - | - | No | No | - | required, array | Target audiens |
| status | ENUM | - | - | No | No | 'Draft' | required, in:Draft,Published | Status |
| published_at | TIMESTAMP | - | - | Yes | No | NULL | - | Waktu publikasi |
| created_by | BIGINT | - | ✅ | No | No | - | required, exists:users | FK ke users |
| created_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu buat |
| updated_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu update |
| deleted_at | TIMESTAMP | - | - | Yes | No | NULL | - | Soft delete |

### notifications

| Attribute | Data Type | PK | FK | Nullable | Unique | Default | Validation | Keterangan |
|---|---|---|---|---|---|---|---|---|
| id | BIGINT | ✅ | - | No | Yes | AUTO | - | Primary key |
| user_id | BIGINT | - | ✅ | No | No | - | required, exists:users | FK ke users |
| title | VARCHAR(255) | - | - | No | No | - | required | Judul notifikasi |
| message | TEXT | - | - | No | No | - | required | Pesan |
| type | ENUM | - | - | No | No | - | required, in:... | Tipe notifikasi |
| data | JSON | - | - | Yes | No | NULL | - | Data tambahan |
| read_at | TIMESTAMP | - | - | Yes | No | NULL | - | Waktu dibaca |
| created_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu buat |
| updated_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu update |

## 3.7 Configuration & Audit

### system_settings

| Attribute | Data Type | PK | FK | Nullable | Unique | Default | Validation | Keterangan |
|---|---|---|---|---|---|---|---|---|
| id | BIGINT | ✅ | - | No | Yes | AUTO | - | Primary key |
| key | VARCHAR(100) | - | - | No | Yes | - | required, unique | Key pengaturan |
| value | TEXT | - | - | Yes | No | NULL | - | Nilai |
| type | ENUM | - | - | No | No | 'string' | required | Tipe data |
| group | VARCHAR(50) | - | - | No | No | 'general' | required | Group pengaturan |
| description | TEXT | - | - | Yes | No | NULL | - | Deskripsi |
| created_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu buat |
| updated_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu update |

### audit_logs

| Attribute | Data Type | PK | FK | Nullable | Unique | Default | Validation | Keterangan |
|---|---|---|---|---|---|---|---|---|
| id | BIGINT | ✅ | - | No | Yes | AUTO | - | Primary key |
| user_id | BIGINT | - | ✅ | Yes | No | NULL | exists:users | FK ke users |
| action | VARCHAR(50) | - | - | No | No | - | required | Aksi (CREATE/UPDATE/DELETE) |
| entity_type | VARCHAR(100) | - | - | No | No | - | required | Tipe entity |
| entity_id | BIGINT | - | - | Yes | No | NULL | - | ID entity |
| old_values | JSON | - | - | Yes | No | NULL | - | Nilai lama |
| new_values | JSON | - | - | Yes | No | NULL | - | Nilai baru |
| ip_address | VARCHAR(45) | - | - | Yes | No | NULL | - | IP address |
| user_agent | TEXT | - | - | Yes | No | NULL | - | User agent |
| created_at | TIMESTAMP | - | - | No | No | NOW | - | Waktu buat |

---

# 4. Relationship Blueprint

## 4.1 Relationship Specification

| No | Entity A | Relationship | Entity B | Cardinality | Mandatory/Optional | Business Rule | Cascade Rule | Restrict Rule |
|---|---|---|---|---|---|---|---|---|
| 1 | roles | hasMany | users | 1:N | Mandatory | Setiap user wajib punya role | RESTRICT | Delete user jika role dihapus |
| 2 | users | belongsTo | roles | N:1 | Mandatory | - | - | - |
| 3 | faculties | hasMany | study_programs | 1:N | Mandatory | Setiap prodi wajib punya fakultas | RESTRICT | Delete prodi jika fakultas dihapus |
| 4 | study_programs | belongsTo | faculties | N:1 | Mandatory | - | - | - |
| 5 | study_programs | hasMany | courses | 1:N | Optional | Prodi bisa tanpa MK | RESTRICT | Delete MK jika prodi dihapus |
| 6 | courses | belongsTo | study_programs | N:1 | Mandatory | MK wajib punya prodi | - | - |
| 7 | study_programs | hasMany | lecturers | 1:N | Optional | Prodi bisa tanpa dosen | RESTRICT | Delete dosen jika prodi dihapus |
| 8 | lecturers | belongsTo | study_programs | N:1 | Mandatory | Dosen wajib punya prodi | - | - |
| 9 | study_programs | hasMany | students | 1:N | Optional | Prodi bisa tanpa mhs | RESTRICT | Delete mhs jika prodi dihapus |
| 10 | students | belongsTo | study_programs | N:1 | Mandatory | Mhs wajib punya prodi | - | - |
| 11 | faculties | hasMany | lecturers | 1:N | Optional | Fakultas bisa tanpa dosen | RESTRICT | Delete dosen jika fakultas dihapus |
| 12 | lecturers | belongsTo | faculties | N:1 | Mandatory | Dosen wajib punya fakultas | - | - |
| 13 | faculties | hasMany | students | 1:N | Optional | Fakultas bisa tanpa mhs | RESTRICT | Delete mhs jika fakultas dihapus |
| 14 | students | belongsTo | faculties | N:1 | Mandatory | Mhs wajib punya fakultas | - | - |
| 15 | academic_years | hasMany | semesters | 1:N | Mandatory | Tahun ajaran wajib punya semester | CASCADE | Delete semester jika tahun dihapus |
| 16 | semesters | belongsTo | academic_years | N:1 | Mandatory | - | - | - |
| 17 | courses | hasMany | schedules | 1:N | Optional | MK bisa tanpa jadwal | RESTRICT | Delete jadwal jika MK dihapus |
| 18 | schedules | belongsTo | courses | N:1 | Mandatory | Jadwal wajib punya MK | - | - |
| 19 | lecturers | hasMany | schedules | 1:N | Optional | Dosen bisa tanpa jadwal | RESTRICT | Delete jadwal jika dosen dihapus |
| 20 | schedules | belongsTo | lecturers | N:1 | Mandatory | Jadwal wajib punya dosen | - | - |
| 21 | rooms | hasMany | schedules | 1:N | Optional | Ruangan bisa tanpa jadwal | RESTRICT | Delete jadwal jika ruangan dihapus |
| 22 | schedules | belongsTo | rooms | N:1 | Mandatory | Jadwal wajib punya ruangan | - | - |
| 23 | semesters | hasMany | schedules | 1:N | Mandatory | Semester wajib punya jadwal | RESTRICT | Delete jadwal jika semester dihapus |
| 24 | schedules | belongsTo | semesters | N:1 | Mandatory | Jadwal wajib punya semester | - | - |
| 25 | academic_years | hasMany | academic_calendars | 1:N | Optional | Tahun ajaran bisa tanpa event | CASCADE | Delete event jika tahun dihapus |
| 26 | academic_calendars | belongsTo | academic_years | N:1 | Mandatory | Event wajib punya tahun ajaran | - | - |
| 27 | courses | hasMany | exam_schedules | 1:N | Optional | MK bisa tanpa ujian | RESTRICT | Delete ujian jika MK dihapus |
| 28 | exam_schedules | belongsTo | courses | N:1 | Mandatory | Ujian wajib punya MK | - | - |
| 29 | lecturers | hasMany | exam_schedules | 1:N | Optional | Dosen bisa tanpa ujian | RESTRICT | Delete ujian jika dosen dihapus |
| 30 | exam_schedules | belongsTo | lecturers | N:1 | Mandatory | Ujian wajib punya dosen | - | - |
| 31 | rooms | hasMany | exam_schedules | 1:N | Optional | Ruangan bisa tanpa ujian | RESTRICT | Delete ujian jika ruangan dihapus |
| 32 | exam_schedules | belongsTo | rooms | N:1 | Mandatory | Ujian wajib punya ruangan | - | - |
| 33 | semesters | hasMany | exam_schedules | 1:N | Optional | Semester bisa tanpa ujian | RESTRICT | Delete ujian jika semester dihapus |
| 34 | exam_schedules | belongsTo | semesters | N:1 | Mandatory | Ujian wajib punya semester | - | - |
| 35 | buildings | hasMany | rooms | 1:N | Mandatory | Gedung wajib punya ruangan | RESTRICT | Delete ruangan jika gedung dihapus |
| 36 | rooms | belongsTo | buildings | N:1 | Mandatory | Ruangan wajib punya gedung | - | - |
| 37 | users | hasMany | notifications | 1:N | Optional | User bisa tanpa notifikasi | CASCADE | Delete notif jika user dihapus |
| 38 | notifications | belongsTo | users | N:1 | Mandatory | Notifikasi wajib punya user | - | - |
| 39 | users | hasMany | announcements | 1:N | Optional | User bisa tanpa pengumuman | SET NULL | Set null jika user dihapus |
| 40 | announcements | belongsTo | users | N:1 | Mandatory | Pengumuman wajib punya pembuat | - | - |
| 41 | users | hasMany | audit_logs | 1:N | Optional | User bisa tanpa log | SET NULL | Set null jika user dihapus |
| 42 | audit_logs | belongsTo | users | N:1 | Optional | Log bisa tanpa user | - | - |
| 43 | users | hasOne | lecturers | 1:1 | Optional | User bisa jadi dosen | RESTRICT | Delete dosen jika user dihapus |
| 44 | lecturers | belongsTo | users | 1:1 | Mandatory | Dosen wajib punya user | - | - |
| 45 | users | hasOne | students | 1:1 | Optional | User bisa jadi mahasiswa | RESTRICT | Delete mhs jika user dihapus |
| 46 | students | belongsTo | users | 1:1 | Mandatory | Mahasiswa wajib punya user | - | - |

---

# 5. Pivot Table Analysis

## 5.1 schedule_student (Many-to-Many)

| Atribut | Deskripsi |
|---|---|
| **Nama Pivot** | schedule_student |
| **Foreign Key** | schedule_id (FK ke schedules), student_id (FK ke students) |
| **Additional Attribute** | - |
| **Business Rule** | Satu jadwal bisa diikuti banyak mahasiswa, satu mahasiswa bisa ikut banyak jadwal |
| **Primary Key** | Composite (schedule_id, student_id) |
| **Index** | Primary, FK schedules, FK students |
| **Cascade** | CASCADE pada kedua FK (hapus relasi jika parent dihapus) |

---

# 6. Cardinality Matrix

| Entity | One (Parent) | Many (Child) | Many-to-Many | One-to-One |
|---|---|---|---|---|
| users | roles | schedules (via lecturers/students), notifications, announcements, audit_logs | - | lecturers, students |
| roles | - | users | - | - |
| faculties | - | study_programs, lecturers, students | - | - |
| study_programs | faculties | courses, lecturers, students | - | - |
| academic_years | - | semesters, academic_calendars | - | - |
| semesters | academic_years | schedules, exam_schedules | - | - |
| courses | study_programs | schedules, exam_schedules | - | - |
| buildings | - | rooms | - | - |
| rooms | buildings | schedules, exam_schedules | - | - |
| lecturers | users, faculties, study_programs | schedules, exam_schedules | - | - |
| students | users, faculties, study_programs | schedules (via pivot) | schedules (via pivot) | users |
| courses | study_programs | schedules, exam_schedules | - | - |
| schedules | courses, lecturers, rooms, semesters | - | students (via pivot) | - |
| academic_calendars | academic_years | - | - | - |
| exam_schedules | courses, lecturers, rooms, semesters | - | - | - |
| announcements | users | - | - | - |
| notifications | users | - | - | - |
| system_settings | - | - | - | - |
| audit_logs | users | - | - | - |

---

# 7. Referential Integrity

## 7.1 ON DELETE Rules

| Parent Table | Child Table | FK Column | ON DELETE | Alasan |
|---|---|---|---|---|
| roles | users | role_id | RESTRICT | Mencegah hapus role jika masih dipakai |
| academic_years | semesters | academic_year_id | CASCADE | Semester ikut terhapus |
| academic_years | academic_calendars | academic_year_id | CASCADE | Event ikut terhapus |
| users | notifications | user_id | CASCADE | Notifikasi ikut terhapus |
| users | announcements | created_by | SET NULL | Pengumuman tetap ada |
| users | audit_logs | user_id | SET NULL | Log tetap ada |
| users | lecturers | user_id | RESTRICT | Mencegah hapus user jika jadi dosen |
| users | students | user_id | RESTRICT | Mencegah hapus user jika jadi mahasiswa |
| faculties | study_programs | faculty_id | RESTRICT | Mencegah hapus fakultas |
| faculties | lecturers | faculty_id | RESTRICT | Mencegah hapus fakultas |
| faculties | students | faculty_id | RESTRICT | Mencegah hapus fakultas |
| study_programs | courses | study_program_id | RESTRICT | Mencegah hapus prodi |
| study_programs | lecturers | study_program_id | RESTRICT | Mencegah hapus prodi |
| study_programs | students | study_program_id | RESTRICT | Mencegah hapus prodi |
| courses | schedules | course_id | RESTRICT | Mencegah hapus MK |
| courses | exam_schedules | course_id | RESTRICT | Mencegah hapus MK |
| lecturers | schedules | lecturer_id | RESTRICT | Mencegah hapus dosen |
| lecturers | exam_schedules | lecturer_id | RESTRICT | Mencegah hapus dosen |
| rooms | schedules | room_id | RESTRICT | Mencegah hapus ruangan |
| rooms | exam_schedules | room_id | RESTRICT | Mencegah hapus ruangan |
| semesters | schedules | semester_id | RESTRICT | Mencegah hapus semester |
| semesters | exam_schedules | semester_id | RESTRICT | Mencegah hapus semester |
| buildings | rooms | building_id | RESTRICT | Mencegah hapus gedung |

## 7.2 ON UPDATE Rules

| Parent Table | Child Table | FK Column | ON UPDATE | Alasan |
|---|---|---|---|---|
| Semua | Semua | Semua FK | CASCADE | ID berubah mengikuti parent |

---

# 8. Constraint Matrix

## 8.1 Primary Key Constraints

| Table | Constraint Name | Column |
|---|---|---|
| users | users_pkey | id |
| roles | roles_pkey | id |
| faculties | faculties_pkey | id |
| study_programs | study_programs_pkey | id |
| academic_years | academic_years_pkey | id |
| semesters | semesters_pkey | id |
| courses | courses_pkey | id |
| buildings | buildings_pkey | id |
| rooms | rooms_pkey | id |
| lecturers | lecturers_pkey | id |
| students | students_pkey | id |
| schedules | schedules_pkey | id |
| academic_calendars | academic_calendars_pkey | id |
| exam_schedules | exam_schedules_pkey | id |
| announcements | announcements_pkey | id |
| notifications | notifications_pkey | id |
| system_settings | system_settings_pkey | id |
| audit_logs | audit_logs_pkey | id |

## 8.2 Foreign Key Constraints

| Table | Constraint Name | Column | References |
|---|---|---|---|
| users | users_role_id_foreign | role_id | roles.id |
| study_programs | study_programs_faculty_id_foreign | faculty_id | faculties.id |
| courses | courses_study_program_id_foreign | study_program_id | study_programs.id |
| lecturers | lecturers_user_id_foreign | user_id | users.id |
| lecturers | lecturers_faculty_id_foreign | faculty_id | faculties.id |
| lecturers | lecturers_study_program_id_foreign | study_program_id | study_programs.id |
| students | students_user_id_foreign | user_id | users.id |
| students | students_faculty_id_foreign | faculty_id | faculties.id |
| students | students_study_program_id_foreign | study_program_id | study_programs.id |
| semesters | semesters_academic_year_id_foreign | academic_year_id | academic_years.id |
| schedules | schedules_course_id_foreign | course_id | courses.id |
| schedules | schedules_lecturer_id_foreign | lecturer_id | lecturers.id |
| schedules | schedules_room_id_foreign | room_id | rooms.id |
| schedules | schedules_semester_id_foreign | semester_id | semesters.id |
| rooms | rooms_building_id_foreign | building_id | buildings.id |
| academic_calendars | academic_calendars_academic_year_id_foreign | academic_year_id | academic_years.id |
| exam_schedules | exam_schedules_course_id_foreign | course_id | courses.id |
| exam_schedules | exam_schedules_lecturer_id_foreign | lecturer_id | lecturers.id |
| exam_schedules | exam_schedules_room_id_foreign | room_id | rooms.id |
| exam_schedules | exam_schedules_semester_id_foreign | semester_id | semesters.id |
| notifications | notifications_user_id_foreign | user_id | users.id |
| announcements | announcements_created_by_foreign | created_by | users.id |
| audit_logs | audit_logs_user_id_foreign | user_id | users.id |

## 8.3 Unique Constraints

| Table | Constraint Name | Column(s) | Kondisi |
|---|---|---|---|
| users | users_email_unique | email | - |
| users | users_nidn_unique | nidn | WHERE nidn IS NOT NULL |
| users | users_nim_unique | nim | WHERE nim IS NOT NULL |
| roles | roles_name_unique | name | - |
| roles | roles_slug_unique | slug | - |
| faculties | faculties_code_unique | code | - |
| study_programs | study_programs_code_unique | code | - |
| academic_years | academic_years_name_unique | name | - |
| courses | courses_code_unique | code | - |
| buildings | buildings_name_unique | name | - |
| buildings | buildings_code_unique | code | - |
| rooms | rooms_code_unique | code | - |
| lecturers | lecturers_nidn_unique | nidn | - |
| lecturers | lecturers_email_unique | email | - |
| students | students_nim_unique | nim | - |
| students | students_email_unique | email | - |
| system_settings | system_settings_key_unique | key | - |

## 8.4 Check Constraints

| Table | Constraint Name | Column | Condition |
|---|---|---|---|
| users | users_email_check | email | LIKE '%@%' |
| users | users_password_check | password | LENGTH >= 8 |
| study_programs | study_programs_degree_check | degree | IN ('S1','S2','S3') |
| academic_years | academic_years_dates_check | end_date | > start_date |
| semesters | semesters_dates_check | end_date | > start_date |
| semesters | semesters_number_check | number | IN (1,2) |
| courses | courses_semester_check | semester_number | BETWEEN 1 AND 8 |
| courses | courses_credit_check | credit | BETWEEN 1 AND 6 |
| rooms | rooms_capacity_check | capacity | > 0 |
| rooms | rooms_floor_check | floor | > 0 |
| schedules | schedules_time_check | end_time | > start_time |
| exam_schedules | exam_schedules_time_check | end_time | > start_time |

## 8.5 Composite Indexes

| Table | Index Name | Columns |
|---|---|---|
| schedules | schedules_semester_day_start_index | (semester_id, day, start_time) |
| schedules | schedules_room_day_start_index | (room_id, day, start_time) |
| schedules | schedules_lecturer_day_start_index | (lecturer_id, day, start_time) |
| schedules | schedules_semester_course_index | (semester_id, course_id) |
| exam_schedules | exam_schedules_semester_type_period_index | (semester_id, exam_type, period) |
| exam_schedules | exam_schedules_room_date_start_index | (room_id, date, start_time) |
| courses | courses_program_semester_index | (study_program_id, semester_number) |
| study_programs | study_programs_faculty_code_index | (faculty_id, code) |
| notifications | notifications_user_read_index | (user_id, read_at) |
| audit_logs | audit_logs_user_created_index | (user_id, created_at) |
| audit_logs | audit_logs_entity_index | (entity_type, entity_id) |

---

# 9. Index Strategy

## 9.1 Index per Table

| Table | Primary Index | Unique Index | Composite Index | FK Index | Search Index |
|---|---|---|---|---|---|
| users | id | email, nidn, nim | - | role_id | - |
| roles | id | name, slug | - | - | - |
| faculties | id | code | - | - | - |
| study_programs | id | code | (faculty_id, code) | faculty_id | - |
| academic_years | id | name | - | - | - |
| semesters | id | - | - | academic_year_id | - |
| courses | id | code | (study_program_id, semester_number) | study_program_id | status |
| buildings | id | name, code | - | - | - |
| rooms | id | code | - | building_id | type, status |
| lecturers | id | nidn, email | - | user_id, faculty_id, study_program_id | - |
| students | id | nim, email | - | user_id, faculty_id, study_program_id | - |
| schedules | id | - | (semester_id, day, start_time), (room_id, day, start_time), (lecturer_id, day, start_time), (semester_id, course_id) | course_id, lecturer_id, room_id, semester_id | day, status |
| academic_calendars | id | - | - | academic_year_id | type, status |
| exam_schedules | id | - | (semester_id, exam_type, period), (room_id, date, start_time) | course_id, lecturer_id, room_id, semester_id | exam_type, period, status |
| announcements | id | - | - | created_by | category, priority, status |
| notifications | id | - | (user_id, read_at) | user_id | type |
| system_settings | id | key | - | - | group |
| audit_logs | id | - | (user_id, created_at), (entity_type, entity_id) | user_id | - |

---

# 10. Laravel Relationship Mapping

## 10.1 Model Relationships

### User Model

```php
// User.php
public function role(): BelongsTo { return $this->belongsTo(Role::class); }
public function lecturer(): HasOne { return $this->hasOne(Lecturer::class); }
public function student(): HasOne { return $this->hasOne(Student::class); }
public function notifications(): HasMany { return $this->hasMany(Notification::class); }
public function announcements(): HasMany { return $this->hasMany(Announcement::class, 'created_by'); }
public function auditLogs(): HasMany { return $this->hasMany(AuditLog::class); }
```

### Role Model

```php
// Role.php
public function users(): HasMany { return $this->hasMany(User::class); }
```

### Faculty Model

```php
// Faculty.php
public function studyPrograms(): HasMany { return $this->hasMany(StudyProgram::class); }
public function lecturers(): HasMany { return $this->hasMany(Lecturer::class); }
public function students(): HasMany { return $this->hasMany(Student::class); }
```

### StudyProgram Model

```php
// StudyProgram.php
public function faculty(): BelongsTo { return $this->belongsTo(Faculty::class); }
public function courses(): HasMany { return $this->hasMany(Course::class); }
public function lecturers(): HasMany { return $this->hasMany(Lecturer::class); }
public function students(): HasMany { return $this->hasMany(Student::class); }
```

### AcademicYear Model

```php
// AcademicYear.php
public function semesters(): HasMany { return $this->hasMany(Semester::class); }
public function academicCalendars(): HasMany { return $this->hasMany(AcademicCalendar::class); }
```

### Semester Model

```php
// Semester.php
public function academicYear(): BelongsTo { return $this->belongsTo(AcademicYear::class); }
public function schedules(): HasMany { return $this->hasMany(Schedule::class); }
public function examSchedules(): HasMany { return $this->hasMany(ExamSchedule::class); }
```

### Course Model

```php
// Course.php
public function studyProgram(): BelongsTo { return $this->belongsTo(StudyProgram::class); }
public function schedules(): HasMany { return $this->hasMany(Schedule::class); }
public function examSchedules(): HasMany { return $this->hasMany(ExamSchedule::class); }
```

### Building Model

```php
// Building.php
public function rooms(): HasMany { return $this->hasMany(Room::class); }
```

### Room Model

```php
// Room.php
public function building(): BelongsTo { return $this->belongsTo(Building::class); }
public function schedules(): HasMany { return $this->hasMany(Schedule::class); }
public function examSchedules(): HasMany { return $this->hasMany(ExamSchedule::class); }
```

### Lecturer Model

```php
// Lecturer.php
public function user(): BelongsTo { return $this->belongsTo(User::class); }
public function faculty(): BelongsTo { return $this->belongsTo(Faculty::class); }
public function studyProgram(): BelongsTo { return $this->belongsTo(StudyProgram::class); }
public function schedules(): HasMany { return $this->hasMany(Schedule::class); }
public function examSchedules(): HasMany { return $this->hasMany(ExamSchedule::class); }
```

### Student Model

```php
// Student.php
public function user(): BelongsTo { return $this->belongsTo(User::class); }
public function faculty(): BelongsTo { return $this->belongsTo(Faculty::class); }
public function studyProgram(): BelongsTo { return $this->belongsTo(StudyProgram::class); }
public function schedules(): BelongsToMany { 
    return $this->belongsToMany(Schedule::class, 'schedule_student')
        ->withTimestamps();
}
```

### Schedule Model

```php
// Schedule.php
public function course(): BelongsTo { return $this->belongsTo(Course::class); }
public function lecturer(): BelongsTo { return $this->belongsTo(Lecturer::class); }
public function room(): BelongsTo { return $this->belongsTo(Room::class); }
public function semester(): BelongsTo { return $this->belongsTo(Semester::class); }
public function students(): BelongsToMany { 
    return $this->belongsToMany(Student::class, 'schedule_student')
        ->withTimestamps();
}
```

### AcademicCalendar Model

```php
// AcademicCalendar.php
public function academicYear(): BelongsTo { return $this->belongsTo(AcademicYear::class); }
```

### ExamSchedule Model

```php
// ExamSchedule.php
public function course(): BelongsTo { return $this->belongsTo(Course::class); }
public function lecturer(): BelongsTo { return $this->belongsTo(Lecturer::class); }
public function room(): BelongsTo { return $this->belongsTo(Room::class); }
public function semester(): BelongsTo { return $this->belongsTo(Semester::class); }
```

### Announcement Model

```php
// Announcement.php
public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
```

### Notification Model

```php
// Notification.php
public function user(): BelongsTo { return $this->belongsTo(User::class); }
```

### SystemSetting Model

```php
// SystemSetting.php
// Tidak ada relationship
```

### AuditLog Model

```php
// AuditLog.php
public function user(): BelongsTo { return $this->belongsTo(User::class); }
```

---

## 10.2 Relationship Summary

| Model | BelongsTo | HasOne | HasMany | BelongsToMany |
|---|---|---|---|---|
| User | role | lecturer, student | notifications, announcements, auditLogs | - |
| Role | - | - | users | - |
| Faculty | - | - | studyPrograms, lecturers, students | - |
| StudyProgram | faculty | - | courses, lecturers, students | - |
| AcademicYear | - | - | semesters, academicCalendars | - |
| Semester | academicYear | - | schedules, examSchedules | - |
| Course | studyProgram | - | schedules, examSchedules | - |
| Building | - | - | rooms | - |
| Room | building | - | schedules, examSchedules | - |
| Lecturer | user, faculty, studyProgram | - | schedules, examSchedules | - |
| Student | user, faculty, studyProgram | - | - | schedules |
| Schedule | course, lecturer, room, semester | - | - | students |
| AcademicCalendar | academicYear | - | - | - |
| ExamSchedule | course, lecturer, room, semester | - | - | - |
| Announcement | creator (User) | - | - | - |
| Notification | user | - | - | - |
| SystemSetting | - | - | - | - |
| AuditLog | user | - | - | - |

---

# 11. Naming Convention

## 11.1 Table Naming

| Aturan | Contoh | Keterangan |
|---|---|---|
| **Snake Case** | study_programs | Huruf kecil dengan underscore |
| **Plural** | users, schedules | Nama tabel jamak |
| **Pivot Table** | schedule_student | alphabetically ordered |

## 11.2 Column Naming

| Aturan | Contoh | Keterangan |
|---|---|---|
| **Snake Case** | study_program_id | Huruf kecil dengan underscore |
| **Foreign Key** | {table}_id | Contoh: role_id, faculty_id |
| **Boolean** | is_active, is_default | Awalan is_ |
| **Timestamp** | created_at, updated_at | Akhiran _at |
| **Soft Delete** | deleted_at | Kolom soft delete |
| **JSON** | facilities, target_audience | Lowercase |

## 11.3 Index Naming

| Tipe | Contoh | Keterangan |
|---|---|---|
| **Primary** | users_id_primary | {table}_{column}_primary |
| **Unique** | users_email_unique | {table}_{column}_unique |
| **Index** | schedules_semester_id_index | {table}_{column}_index |
| **Foreign Key** | schedules_course_id_foreign | {table}_{column}_foreign |
| **Composite** | schedules_semester_day_start_index | {table}_{columns}_index |

## 11.4 Constraint Naming

| Tipe | Contoh | Keterangan |
|---|---|---|
| **Primary Key** | users_pkey | {table}_pkey |
| **Foreign Key** | users_role_id_fkey | {table}_{column}_fkey |
| **Unique** | users_email_unique | {table}_{column}_unique |
| **Check** | courses_credit_check | {table}_{column}_check |

## 11.5 Model Naming

| Tipe | Contoh | Keterangan |
|---|---|---|
| **Model** | StudyProgram | Singular, PascalCase |
| **Migration** | create_study_programs_table | create_{table}_table |
| **Factory** | StudyProgramFactory | {Model}Factory |
| **Seeder** | StudyProgramSeeder | {Model}Seeder |
| **Policy** | StudyProgramPolicy | {Model}Policy |
| **Form Request** | StoreStudyProgramRequest, UpdateStudyProgramRequest | {Action}{Model}Request |
| **Resource** | StudyProgramResource | {Model}Resource |
| **Controller** | StudyProgramController | {Model}Controller |
| **Service** | StudyProgramService | {Model}Service |
| **Repository** | StudyProgramRepository | {Model}Repository |

---

# 12. Database Blueprint

## 12.1 Statistik Database

| Aspek | Jumlah |
|---|---|
| **Total Entity** | 18 |
| **Total Tabel** | 18 |
| **Total Pivot Table** | 1 |
| **Total Relationship** | 24 |
| **Total Primary Key** | 18 |
| **Total Foreign Key** | 23 |
| **Total Unique Constraint** | 17 |
| **Total Check Constraint** | 12 |
| **Total Composite Index** | 11 |
| **Total Index (Estimasi)** | 48 |

## 12.2 Tabel per Domain

| Domain | Tabel | Jumlah |
|---|---|---|
| **User Management** | users, roles | 2 |
| **Academic Structure** | faculties, study_programs, academic_years, semesters | 4 |
| **Academic** | courses, lecturers, students | 3 |
| **Scheduling** | buildings, rooms, schedules | 3 |
| **Calendar** | academic_calendars | 1 |
| **Examination** | exam_schedules | 1 |
| **Communication** | announcements, notifications | 2 |
| **Configuration** | system_settings | 1 |
| **Audit** | audit_logs | 1 |
| **Pivot** | schedule_student | 1 |
| **Total** | | **20** |

## 12.3 Estimasi Ukuran Database

| Aspek | Estimasi |
|---|---|
| **Total Record (Year 1)** | ~15.000 |
| **Total Record (Year 5)** | ~35.000 |
| **Ukuran Data (Year 1)** | ~50 MB |
| **Ukuran Data (Year 5)** | ~500 MB |
| **Ukuran Index** | ~20% dari data |
| **Total Storage (Year 5)** | ~600 MB |

---

# 13. ERD Planning

## 13.1 ERD Layout Groups

### Group 1: Master Data (Center)
```
┌─────────────┐       ┌──────────────────┐
│   faculties │───────│  study_programs  │
└─────────────┘       └────────┬─────────┘
                               │
              ┌────────────────┼────────────────┐
              ▼                ▼                ▼
        ┌──────────┐    ┌────────────┐    ┌─────────┐
        │ courses  │    │ lecturers  │    │ students│
        └──────────┘    └────────────┘    └─────────┘
```

### Group 2: Academic Timeline (Top)
```
┌──────────────────┐       ┌──────────┐
│  academic_years  │───────│ semesters│
└──────────────────┘       └────┬─────┘
                               │
              ┌────────────────┼────────────────┐
              ▼                ▼                ▼
        ┌──────────┐    ┌──────────────┐ ┌────────────┐
        │ schedules│    │exam_schedules│ │academic_   │
        │          │    │              │ │calendars   │
        └──────────┘    └──────────────┘ └────────────┘
```

### Group 3: Room Management (Left)
```
┌──────────┐       ┌───────┐
│ buildings│───────│ rooms │
└──────────┘       └───────┘
                         │
                         ▼
                  ┌──────────┐
                  │ schedules│
                  └──────────┘
```

### Group 4: User Management (Right)
```
┌──────┐       ┌──────────┐
│ roles│───────│  users   │
└──────┘       └────┬─────┘
                    │
         ┌──────────┼──────────┐
         ▼          ▼          ▼
    ┌────────┐ ┌─────────┐ ┌──────────┐
    │lecturer│ │ student │ │notifications│
    └────────┘ └─────────┘ └──────────┘
```

### Group 4b: User Extensions
```
┌────────┐       ┌────────┐
│  users │───────│lecturer│
└────────┘       └────────┘
    │
    ▼
┌────────┐
│ student│
└────────┘
```

### Group 5: Communication (Bottom)
```
┌──────────┐       ┌──────────────┐
│  users   │───────│announcements │
└──────────┘       └──────────────┘
    │
    ▼
┌──────────────┐
│notifications │
└──────────────┘
```

### Group 6: Audit (Standalone)
```
┌──────────────┐
│  audit_logs  │
└──────────────┘
```

## 13.2 ERD Visualization Notes

| Aturan Visual | Implementasi |
|---|---|
| **PK** | 🔑 (Key icon) |
| **FK** | 🔗 (Link icon) |
| **One-to-Many** | Crow's foot notation |
| **One-to-One** | Single line |
| **Many-to-Many** | Pivot table dengan double crow's foot |
| **Mandatory** | Solid line |
| **Optional** | Dashed line |
| **Identifying Relationship** | Thick line |
| **Non-identifying** | Thin line |

---

# 14. Traceability Matrix

## 14.1 Entity - FR Traceability

| Entity / Table | FR Terkait |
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

## 14.2 Entity - User Story Traceability

| Entity / Table | US Terkait |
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

## 14.3 Entity - Use Case Traceability

| Entity / Table | UC Terkait |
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

## 14.4 Entity - Activity Flow Traceability

| Entity / Table | AF Terkait |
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

## 14.5 Entity - Sequence Traceability

| Entity / Table | SEQ Terkait |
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

## 14.6 Entity - Domain Entity Traceability

| Entity / Table | Domain Entity |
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

---

# 15. Ringkasan

## 15.1 Statistik Keseluruhan

| Aspek | Jumlah |
|---|---|
| **Total Entity** | 18 |
| **Total Tabel** | 18 |
| **Total Pivot Table** | 1 |
| **Total Relationship** | 24 |
| **Total Primary Key** | 18 |
| **Total Foreign Key** | 23 |
| **Total Unique Constraint** | 17 |
| **Total Check Constraint** | 12 |
| **Total Composite Index** | 11 |
| **Total Index (Estimasi)** | 48 |

## 15.2 Distribusi Tabel per Domain

| Domain | Tabel | Jumlah |
|---|---|---|
| User Management | users, roles | 2 |
| Academic Structure | faculties, study_programs, academic_years, semesters | 4 |
| Academic | courses, lecturers, students | 3 |
| Scheduling | buildings, rooms, schedules | 3 |
| Calendar | academic_calendars | 1 |
| Examination | exam_schedules | 1 |
| Communication | announcements, notifications | 2 |
| Configuration | system_settings | 1 |
| Audit | audit_logs | 1 |
| Pivot | schedule_student | 1 |
| **Total** | | **20** |

## 15.3 Normalisasi Status

| Tabel | 1NF | 2NF | 3NF | BCNF | Catatan |
|---|---|---|---|---|---|
| users | ✅ | ✅ | ✅ | ✅ | - |
| roles | ✅ | ✅ | ✅ | ✅ | - |
| faculties | ✅ | ✅ | ✅ | ✅ | - |
| study_programs | ✅ | ✅ | ✅ | ✅ | - |
| academic_years | ✅ | ✅ | ✅ | ✅ | - |
| semesters | ✅ | ✅ | ✅ | ✅ | - |
| courses | ✅ | ✅ | ✅ | ✅ | - |
| buildings | ✅ | ✅ | ✅ | ✅ | - |
| rooms | ✅ | ✅ | ✅ | ✅ | facilities (JSON) |
| lecturers | ✅ | ✅ | ✅ | ✅ | - |
| students | ✅ | ✅ | ✅ | ✅ | - |
| schedules | ✅ | ✅ | ✅ | ✅ | - |
| academic_calendars | ✅ | ✅ | ✅ | ✅ | - |
| exam_schedules | ✅ | ✅ | ✅ | ✅ | - |
| announcements | ✅ | ✅ | ✅ | ✅ | target_audience (JSON) |
| notifications | ✅ | ✅ | ✅ | ✅ | data (JSON) |
| system_settings | ✅ | ✅ | ✅ | ✅ | - |
| audit_logs | ✅ | ✅ | ✅ | ✅ | - |

---

# 16. Referensi Dokumen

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

---

# 17. Change Log

| Tanggal | Versi | Deskripsi Perubahan | Kategori | Impact Analysis |
|---|---|---|---|---|
| 23 Juli 2026 | 1.0 | Initial Document Creation - 18 Entity, 1 Pivot, 24 Relationship | Pembuatan | - |

---

# 18. Version History

| Tanggal | Versi | Penulis | Deskripsi | Status |
|---|---|---|---|---|
| 23 Juli 2026 | 1.0 | Tim Analis Sistem | Initial ERD Specification | Final |

---

*Dokumen ini disusun berdasarkan seluruh Project Knowledge Base sebagai sumber kebenaran utama.*

*Dokumen ini menggunakan prinsip Third Normal Form (3NF), Clean Database Design, Laravel Convention, dan Database Best Practice.*