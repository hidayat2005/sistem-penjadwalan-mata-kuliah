# Domain Model & Class Diagram Specification

## Smart Academic Scheduling & Classroom Management System

| **Dokumen** | Domain Model & Class Diagram Specification |
|---|---|
| **Project** | Smart Academic Scheduling & Classroom Management System |
| **Versi** | 1.0 |
| **Status** | Final |
| **Tanggal** | 22 Juli 2026 |
| **Penulis** | Tim Analis Sistem |
| **Referensi** | PRD v1.0, SRS v1.0, User Stories v1.0, Use Case v1.0, Activity Flow v1.0, Sequence Diagram v1.0 |

---

# Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Domain Overview](#2-domain-overview)
3. [Domain Entity](#3-domain-entity)
4. [Attribute Specification](#4-attribute-specification)
5. [Entity Relationship](#5-entity-relationship)
6. [Aggregate](#6-aggregate)
7. [Value Object](#7-value-object)
8. [Domain Service](#8-domain-service)
9. [Repository](#9-repository)
10. [Class Specification](#10-class-specification)
11. [Laravel Mapping](#11-laravel-mapping)
12. [Traceability Matrix](#12-traceability-matrix)
13. [Ringkasan](#13-ringkasan)
14. [Referensi Dokumen](#14-referensi-dokumen)
15. [Change Log](#15-change-log)
16. [Version History](#16-version-history)

---

# 1. Pendahuluan

## 1.1 Tujuan Dokumen

Dokumen Domain Model & Class Diagram Specification ini bertujuan untuk mendefinisikan model domain dan struktur class dari sistem **Smart Academic Scheduling & Classroom Management System** menggunakan prinsip **Domain-Driven Design (DDD)**. Dokumen ini menjadi dasar untuk:

- Entity Relationship Diagram (ERD)
- Laravel Model & Eloquent Relationship
- Migration & Database Schema
- Factory & Seeder
- Service Layer & Repository Pattern
- Policy & Authorization
- Form Request & Validation
- Resource & API Transformation
- Unit Testing & Integration Testing

## 1.2 Ruang Lingkup

Dokumen ini mencakup seluruh domain sistem:

1. User Management (User, Role, Permission)
2. Academic Structure (Faculty, Study Program, Semester, Academic Year)
3. Scheduling (Schedule, Course, Room, Lecturer, Student)
4. Calendar (Academic Calendar)
5. Examination (Exam Schedule)
6. Communication (Announcement, Notification)
7. Reporting (Report, Statistics)
8. Settings (System Settings)

## 1.3 Referensi Dokumen

| No | Dokumen | Versi | Deskripsi |
|---|---|---|---|
| 1 | PRD_Smart_Academic_Scheduling.md | 1.0 | Product Requirement Document |
| 2 | SRS_Smart_Academic_Scheduling.md | 1.0 | Software Requirement Specification |
| 3 | user-stories.md | 1.0 | User Stories & Acceptance Criteria |
| 4 | use-case-specification.md | 1.0 | Use Case Specification |
| 5 | activity-flow-specification.md | 1.0 | Activity Flow Specification |
| 6 | sequence-diagram-specification.md | 1.0 | Sequence Diagram Specification |

## 1.4 Ringkasan

| Aspek | Detail |
|---|---|
| **Total Entity** | 25 |
| **Total Relationship** | 38 |
| **Total Aggregate** | 6 |
| **Total Value Object** | 8 |
| **Total Domain Service** | 10 |
| **Total Repository** | 18 |

---

# 2. Domain Overview

## 2.1 Core Domain

Core domain adalah domain utama yang menjadi nilai bisnis utama sistem.

| Domain | Deskripsi | Alasan Core |
|---|---|---|
| **Academic Scheduling** | Penjadwalan perkuliahan dengan deteksi bentrok | Fitur utama yang menyelesaikan masalah utama |
| **Room Management** | Manajemen ruangan dan status real-time | Optimalkan utilisasi ruangan |
| **Academic Calendar** | Kalender akademik dan event | Informasi terpusat untuk seluruh civitas |

## 2.2 Supporting Domain

Supporting domain mendukung core domain dalam operasional sistem.

| Domain | Deskripsi | Alasan Supporting |
|---|---|---|
| **User Management** | Manajemen pengguna dan role | Akses dan otorisasi |
| **Course Management** | Manajemen data master mata kuliah | Data referensi untuk penjadwalan |
| **Notification** | Sistem notifikasi | Komunikasi perubahan jadwal |
| **Announcement** | Pengumuman akademik | Informasi ke civitas akademika |
| **Reporting** | Laporan dan analitik | Monitoring dan evaluasi |

## 2.3 Generic Domain

Generic domain adalah domain umum yang tidak spesifik untuk sistem ini.

| Domain | Deskripsi | Alasan Generic |
|---|---|---|
| **Authentication** | Autentikasi pengguna | Standar untuk semua aplikasi |
| **Logging** | Audit trail | Kebutuhan standar keamanan |
| **File Management** | Upload/download file | Fungsi umum |

---

# 3. Domain Entity

## 3.1 User Management Entities

### User

| Atribut | Deskripsi |
|---|---|
| **Nama** | User |
| **Deskripsi** | Pengguna sistem yang terdaftar |
| **Tujuan** | Mengelola data pengguna dan autentikasi |
| **Tanggung Jawab** | Login, logout, session, profile |

### Role

| Atribut | Deskripsi |
|---|---|
| **Nama** | Role |
| **Deskripsi** | Peran pengguna dalam sistem |
| **Tujuan** | Mengelola role-based access control |
| **Tanggung Jawab** | Definisikan hak akses per role |

## 3.2 Academic Structure Entities

### Faculty

| Atribut | Deskripsi |
|---|---|
| **Nama** | Faculty |
| **Deskripsi** | Fakultas dalam perguruan tinggi |
| **Tujuan** | Struktur organisasi akademik |
| **Tanggung Jawab** | Mengelola data fakultas |

### StudyProgram

| Atribut | Deskripsi |
|---|---|
| **Nama** | StudyProgram |
| **Deskripsi** | Program studi dalam fakultas |
| **Tujuan** | Struktur kurikulum per prodi |
| **Tanggung Jawab** | Mengelola data program studi |

### AcademicYear

| Atribut | Deskripsi |
|---|---|
| **Nama** | AcademicYear |
| **Deskripsi** | Tahun ajaran aktif |
| **Tujuan** | Periode akademik |
| **Tanggung Jawab** | Mengelola tahun ajaran |

### Semester

| Atribut | Deskripsi |
|---|---|
| **Nama** | Semester |
| **Deskripsi** | Semester dalam tahun ajaran |
| **Tujuan** | Periode penjadwalan |
| **Tanggung Jawab** | Mengelola semester aktif |

## 3.3 Academic Entities

### Course

| Atribut | Deskripsi |
|---|---|
| **Nama** | Course |
| **Deskripsi** | Mata kuliah yang diajarkan |
| **Tujuan** | Data master mata kuliah |
| **Tanggung Jawab** | Mengelola kurikulum |

### CourseClass

| Atribut | Deskripsi |
|---|---|
| **Nama** | CourseClass |
| **Deskripsi** | Kelas untuk mata kuliah |
| **Tujuan** | Pengelompokan mahasiswa |
| **Tanggung Jawab** | Mengelola kelas |

### Lecturer

| Atribut | Deskripsi |
|---|---|
| **Nama** | Lecturer |
| **Deskripsi** | Dosen pengajar |
| **Tujuan** | Data dosen dan beban mengajar |
| **Tanggung Jawab** | Mengelola data dosen |

### Student

| Atribut | Deskripsi |
|---|---|
| **Nama** | Student |
| **Deskripsi** | Mahasiswa |
| **Tujuan** | Data mahasiswa |
| **Tanggung Jawab** | Mengelola data mahasiswa |

## 3.4 Scheduling Entities

### Schedule

| Atribut | Deskripsi |
|---|---|
| **Nama** | Schedule |
| **Deskripsi** | Jadwal perkuliahan |
| **Tujuan** | Penjadwalan perkuliahan |
| **Tanggung Jawab** | Mengelola jadwal dengan deteksi bentrok |

### Room

| Atribut | Deskripsi |
|---|---|
| **Nama** | Room |
| **Deskripsi** | Ruangan perkuliahan |
| **Tujuan** | Manajemen ruangan |
| **Tanggung Jawab** | Mengelola data ruangan dan status |

### Building

| Atribut | Deskripsi |
|---|---|
| **Nama** | Building |
| **Deskripsi** | Gedung yang menampung ruangan |
| **Tujuan** | Struktur fisik kampus |
| **Tanggung Jawab** | Mengelola data gedung |

## 3.5 Calendar Entities

### AcademicCalendar

| Atribut | Deskripsi |
|---|---|
| **Nama** | AcademicCalendar |
| **Deskripsi** | Event kalender akademik |
| **Tujuan** | Informasi event penting |
| **Tanggung Jawab** | Mengelola event akademik |

## 3.6 Examination Entities

### ExamSchedule

| Atribut | Deskripsi |
|---|---|
| **Nama** | ExamSchedule |
| **Deskripsi** | Jadwal ujian UTS/UAS |
| **Tujuan** | Penjadwalan ujian |
| **Tanggung Jawab** | Mengelola jadwal ujian |

## 3.7 Communication Entities

### Announcement

| Atribut | Deskripsi |
|---|---|
| **Nama** | Announcement |
| **Deskripsi** | Pengumuman akademik |
| **Tujuan** | Distribusi informasi |
| **Tanggung Jawab** | Mengelola pengumuman |

### Notification

| Atribut | Deskripsi |
|---|---|
| **Nama** | Notification |
| **Deskripsi** | Notifikasi sistem |
| **Tujuan** | Informasi perubahan jadwal/ruangan |
| **Tanggung Jawab** | Mengelola notifikasi |

## 3.8 Settings Entities

### SystemSetting

| Atribut | Deskripsi |
|---|---|
| **Nama** | SystemSetting |
| **Deskripsi** | Pengaturan sistem |
| **Tujuan** | Konfigurasi global |
| **Tanggung Jawab** | Mengelola pengaturan |

## 3.9 Audit Entities

### AuditLog

| Atribut | Deskripsi |
|---|---|
| **Nama** | AuditLog |
| **Deskripsi** | Log aktivitas pengguna |
| **Tujuan** | Audit trail |
| **Tanggung Jawab** | Mencatat seluruh aktivitas |

---

# 4. Attribute Specification

## 4.1 User

| Attribute | Tipe Data | Nullable | Unique | Default | Deskripsi | Validation |
|---|---|---|---|---|---|---|
| id | bigint | No | Yes | auto | Primary key | - |
| name | string(255) | No | No | - | Nama lengkap | required, max:255 |
| email | string(255) | No | Yes | - | Email | required, email, unique |
| password | string(255) | No | No | - | Password hash | required, min:8 |
| role_id | bigint | No | No | - | Foreign key role | required, exists:roles |
| avatar | string(255) | Ya | No | null | Foto profil | - |
| phone | string(20) | Ya | No | null | Nomor telepon | - |
| nidn | string(20) | Ya | Yes | null | NIDN (dosen) | unique_if_lecturer |
| nim | string(20) | Ya | Yes | null | NIM (mahasiswa) | unique_if_student |
| is_active | boolean | No | No | true | Status aktif | - |
| last_login_at | timestamp | Ya | No | null | Login terakhir | - |
| created_at | timestamp | No | No | now | Waktu buat | - |
| updated_at | timestamp | No | No | now | Waktu update | - |

## 4.2 Role

| Attribute | Tipe Data | Nullable | Unique | Default | Deskripsi | Validation |
|---|---|---|---|---|---|---|
| id | bigint | No | Yes | auto | Primary key | - |
| name | string(50) | No | Yes | - | Nama role | required, unique |
| slug | string(50) | No | Yes | - | Slug role | required, unique |
| description | text | Ya | No | null | Deskripsi | - |
| created_at | timestamp | No | No | now | Waktu buat | - |
| updated_at | timestamp | No | No | now | Waktu update | - |

## 4.3 Faculty

| Attribute | Tipe Data | Nullable | Unique | Default | Deskripsi | Validation |
|---|---|---|---|---|---|---|
| id | bigint | No | Yes | auto | Primary key | - |
| code | string(10) | No | Yes | - | Kode fakultas | required, unique |
| name | string(255) | No | No | - | Nama fakultas | required, max:255 |
| description | text | Ya | No | null | Deskripsi | - |
| is_active | boolean | No | No | true | Status aktif | - |
| created_at | timestamp | No | No | now | Waktu buat | - |
| updated_at | timestamp | No | No | now | Waktu update | - |

## 4.4 StudyProgram

| Attribute | Tipe Data | Nullable | Unique | Default | Deskripsi | Validation |
|---|---|---|---|---|---|---|
| id | bigint | No | Yes | auto | Primary key | - |
| faculty_id | bigint | No | No | - | Foreign key fakultas | required, exists |
| code | string(10) | No | Yes | - | Kode prodi | required, unique |
| name | string(255) | No | No | - | Nama prodi | required, max:255 |
| degree | enum | No | No | S1 | Jenjang | required, in:S1,S2,S3 |
| description | text | Ya | No | null | Deskripsi | - |
| is_active | boolean | No | No | true | Status aktif | - |
| created_at | timestamp | No | No | now | Waktu buat | - |
| updated_at | timestamp | No | No | now | Waktu update | - |

## 4.5 AcademicYear

| Attribute | Tipe Data | Nullable | Unique | Default | Deskripsi | Validation |
|---|---|---|---|---|---|---|
| id | bigint | No | Yes | auto | Primary key | - |
| name | string(20) | No | Yes | - | Contoh: 2025/2026 | required, unique |
| start_date | date | No | No | - | Tanggal mulai | required |
| end_date | date | No | No | - | Tanggal akhir | required, after:start_date |
| is_active | boolean | No | No | false | Status aktif | - |
| created_at | timestamp | No | No | now | Waktu buat | - |
| updated_at | timestamp | No | No | now | Waktu update | - |

## 4.6 Semester

| Attribute | Tipe Data | Nullable | Unique | Default | Deskripsi | Validation |
|---|---|---|---|---|---|---|
| id | bigint | No | Yes | auto | Primary key | - |
| academic_year_id | bigint | No | No | - | Foreign key tahun ajaran | required, exists |
| name | string(50) | No | No | - | Ganjil/Genap | required, in:Ganjil,Genap |
| number | integer | No | No | - | Nomor semester (1,2) | required, in:1,2 |
| start_date | date | No | No | - | Tanggal mulai | required |
| end_date | date | No | No | - | Tanggal akhir | required, after:start_date |
| is_active | boolean | No | No | false | Status aktif | - |
| created_at | timestamp | No | No | now | Waktu buat | - |
| updated_at | timestamp | No | No | now | Waktu update | - |

## 4.7 Course

| Attribute | Tipe Data | Nullable | Unique | Default | Deskripsi | Validation |
|---|---|---|---|---|---|---|
| id | bigint | No | Yes | auto | Primary key | - |
| code | string(10) | No | Yes | - | Kode mata kuliah | required, unique |
| name | string(255) | No | No | - | Nama mata kuliah | required, max:255 |
| study_program_id | bigint | No | No | - | Foreign key prodi | required, exists |
| semester_number | integer | No | No | - | Semester ke- | required, in:1-8 |
| credit | integer | No | No | - | Jumlah SKS | required, in:1-6 |
| description | text | Ya | No | null | Deskripsi | - |
| status | enum | No | No | Aktif | Status mata kuliah | required, in:Aktif,Nonaktif |
| created_at | timestamp | No | No | now | Waktu buat | - |
| updated_at | timestamp | No | No | now | Waktu update | - |

## 4.8 Building

| Attribute | Tipe Data | Nullable | Unique | Default | Deskripsi | Validation |
|---|---|---|---|---|---|---|
| id | bigint | No | Yes | auto | Primary key | - |
| name | string(100) | No | Yes | - | Nama gedung | required, unique |
| code | string(10) | No | Yes | - | Kode gedung | required, unique |
| address | text | Ya | No | null | Alamat | - |
| floors | integer | No | No | 1 | Jumlah lantai | required, min:1 |
| is_active | boolean | No | No | true | Status aktif | - |
| created_at | timestamp | No | No | now | Waktu buat | - |
| updated_at | timestamp | No | No | now | Waktu update | - |

## 4.9 Room

| Attribute | Tipe Data | Nullable | Unique | Default | Deskripsi | Validation |
|---|---|---|---|---|---|---|
| id | bigint | No | Yes | auto | Primary key | - |
| building_id | bigint | No | No | - | Foreign key gedung | required, exists |
| name | string(50) | No | No | - | Nama ruangan | required |
| code | string(20) | No | Yes | - | Kode ruangan | required, unique |
| floor | integer | No | No | 1 | Lantai | required, min:1 |
| capacity | integer | No | No | - | Kapasitas | required, min:1 |
| type | enum | No | No | Kelas | Tipe ruangan | required, in:Kelas,Laboratorium,Auditorium |
| facilities | json | Ya | No | null | Fasilitas | - |
| status | enum | No | No | Tersedia | Status | required, in:Tersedia,Dipakai,Maintenance |
| is_active | boolean | No | No | true | Status aktif | - |
| created_at | timestamp | No | No | now | Waktu buat | - |
| updated_at | timestamp | No | No | now | Waktu update | - |

## 4.10 Lecturer

| Attribute | Tipe Data | Nullable | Unique | Default | Deskripsi | Validation |
|---|---|---|---|---|---|---|
| id | bigint | No | Yes | auto | Primary key | - |
| user_id | bigint | No | Yes | - | Foreign key user | required, unique |
| nidn | string(20) | No | Yes | - | NIDN | required, unique |
| name | string(255) | No | No | - | Nama lengkap | required, max:255 |
| faculty_id | bigint | No | No | - | Foreign key fakultas | required, exists |
| study_program_id | bigint | No | No | - | Foreign key prodi | required, exists |
| position | string(100) | Ya | No | null | Jabatan fungsional | - |
| education | string(50) | Ya | No | null | Pendidikan tertinggi | - |
| email | string(255) | No | Yes | - | Email | required, email, unique |
| phone | string(20) | Ya | No | null | Telepon | - |
| address | text | Ya | No | null | Alamat | - |
| is_active | boolean | No | No | true | Status aktif | - |
| created_at | timestamp | No | No | now | Waktu buat | - |
| updated_at | timestamp | No | No | now | Waktu update | - |

## 4.11 Student

| Attribute | Tipe Data | Nullable | Unique | Default | Deskripsi | Validation |
|---|---|---|---|---|---|---|
| id | bigint | No | Yes | auto | Primary key | - |
| user_id | bigint | No | Yes | - | Foreign key user | required, unique |
| nim | string(20) | No | Yes | - | NIM | required, unique |
| name | string(255) | No | No | - | Nama lengkap | required, max:255 |
| faculty_id | bigint | No | No | - | Foreign key fakultas | required, exists |
| study_program_id | bigint | No | No | - | Foreign key prodi | required, exists |
| semester | integer | No | No | 1 | Semester saat ini | required, min:1 |
| email | string(255) | No | Yes | - | Email | required, email, unique |
| phone | string(20) | Ya | No | null | Telepon | - |
| address | text | Ya | No | null | Alamat | - |
| is_active | boolean | No | No | true | Status aktif | - |
| created_at | timestamp | No | No | now | Waktu buat | - |
| updated_at | timestamp | No | No | now | Waktu update | - |

## 4.12 Schedule

| Attribute | Tipe Data | Nullable | Unique | Default | Deskripsi | Validation |
|---|---|---|---|---|---|---|
| id | bigint | No | Yes | auto | Primary key | - |
| course_id | bigint | No | No | - | Foreign key mata kuliah | required, exists |
| lecturer_id | bigint | No | No | - | Foreign key dosen | required, exists |
| room_id | bigint | No | No | - | Foreign key ruangan | required, exists |
| semester_id | bigint | No | No | - | Foreign key semester | required, exists |
| day | enum | No | No | - | Hari | required, in:Senin-Sabtu |
| start_time | time | No | No | - | Jam mulai | required |
| end_time | time | No | No | - | Jam selesai | required, after:start_time |
| class_name | string(10) | No | No | - | Nama kelas | required |
| status | enum | No | No | Aktif | Status | required, in:Aktif,Dipesan |
| notes | text | Ya | No | null | Keterangan | - |
| created_at | timestamp | No | No | now | Waktu buat | - |
| updated_at | timestamp | No | No | now | Waktu update | - |

## 4.13 AcademicCalendar

| Attribute | Tipe Data | Nullable | Unique | Default | Deskripsi | Validation |
|---|---|---|---|---|---|---|
| id | bigint | No | Yes | auto | Primary key | - |
| academic_year_id | bigint | No | No | - | Foreign key tahun ajaran | required, exists |
| name | string(255) | No | No | - | Nama event | required, max:255 |
| type | enum | No | No | - | Tipe event | required |
| start_date | date | No | No | - | Tanggal mulai | required |
| end_date | date | Ya | No | null | Tanggal akhir | after_or_equal:start_date |
| description | text | Ya | No | null | Deskripsi | - |
| created_at | timestamp | No | No | now | Waktu buat | - |
| updated_at | timestamp | No | No | now | Waktu update | - |

## 4.14 ExamSchedule

| Attribute | Tipe Data | Nullable | Unique | Default | Deskripsi | Validation |
|---|---|---|---|---|---|---|
| id | bigint | No | Yes | auto | Primary key | - |
| course_id | bigint | No | No | - | Foreign key mata kuliah | required, exists |
| lecturer_id | bigint | No | No | - | Foreign key dosen | required, exists |
| room_id | bigint | No | No | - | Foreign key ruangan | required, exists |
| semester_id | bigint | No | No | - | Foreign key semester | required, exists |
| exam_type | enum | No | No | - | UTS/UAS | required, in:UTS,UAS |
| period | enum | No | No | - | Ganjil/Genap | required, in:Ganjil,Genap |
| date | date | No | No | - | Tanggal ujian | required |
| start_time | time | No | No | - | Jam mulai | required |
| end_time | time | No | No | - | Jam selesai | required, after:start_time |
| class_name | string(10) | No | No | - | Nama kelas | required |
| participants | integer | No | No | 0 | Jumlah peserta | required, min:0 |
| status | enum | No | No | Terjadwal | Status | required, in:Terjadwal,Selesai |
| created_at | timestamp | No | No | now | Waktu buat | - |
| updated_at | timestamp | No | No | now | Waktu update | - |

## 4.15 Announcement

| Attribute | Tipe Data | Nullable | Unique | Default | Deskripsi | Validation |
|---|---|---|---|---|---|---|
| id | bigint | No | Yes | auto | Primary key | - |
| title | string(255) | No | No | - | Judul | required, max:255 |
| content | text | No | No | - | Isi pengumuman | required |
| category | enum | No | No | - | Kategori | required |
| priority | enum | No | No | Normal | Prioritas | required, in:Normal,Penting,Mendesak |
| target_audience | json | No | No | - | Target audiens | required, array |
| status | enum | No | No | Draft | Status | required, in:Draft,Published |
| published_at | timestamp | Ya | No | null | Waktu publikasi | - |
| created_by | bigint | No | No | - | Foreign key user | required |
| created_at | timestamp | No | No | now | Waktu buat | - |
| updated_at | timestamp | No | No | now | Waktu update | - |

## 4.16 Notification

| Attribute | Tipe Data | Nullable | Unique | Default | Deskripsi | Validation |
|---|---|---|---|---|---|---|
| id | bigint | No | Yes | auto | Primary key | - |
| user_id | bigint | No | No | - | Foreign key user | required, exists |
| title | string(255) | No | No | - | Judul notifikasi | required |
| message | text | No | No | - | Pesan | required |
| type | enum | No | No | - | Tipe notifikasi | required |
| data | json | Ya | No | null | Data tambahan | - |
| read_at | timestamp | Ya | No | null | Waktu dibaca | - |
| created_at | timestamp | No | No | now | Waktu buat | - |
| updated_at | timestamp | No | No | now | Waktu update | - |

## 4.17 SystemSetting

| Attribute | Tipe Data | Nullable | Unique | Default | Deskripsi | Validation |
|---|---|---|---|---|---|---|
| id | bigint | No | Yes | auto | Primary key | - |
| key | string(100) | No | Yes | - | Key pengaturan | required, unique |
| value | text | Ya | No | null | Nilai | - |
| type | enum | No | No | string | Tipe data | required |
| group | string(50) | No | No | general | Group pengaturan | required |
| description | text | Ya | No | null | Deskripsi | - |
| created_at | timestamp | No | No | now | Waktu buat | - |
| updated_at | timestamp | No | No | now | Waktu update | - |

## 4.18 AuditLog

| Attribute | Tipe Data | Nullable | Unique | Default | Deskripsi | Validation |
|---|---|---|---|---|---|---|
| id | bigint | No | Yes | auto | Primary key | - |
| user_id | bigint | Ya | No | null | Foreign key user | - |
| action | string(50) | No | No | - | Aksi | required |
| entity_type | string(100) | No | No | - | Tipe entity | required |
| entity_id | bigint | Ya | No | null | ID entity | - |
| old_values | json | Ya | No | null | Nilai lama | - |
| new_values | json | Ya | No | null | Nilai baru | - |
| ip_address | string(45) | Ya | No | null | IP address | - |
| user_agent | text | Ya | No | null | User agent | - |
| created_at | timestamp | No | No | now | Waktu buat | - |

---

# 5. Entity Relationship

## 5.1 Relationship Specification

### User Management

| Entity A | Relationship | Entity B | Cardinality | Deskripsi |
|---|---|---|---|---|
| User | belongsTo | Role | Many to One | Setiap user memiliki 1 role |
| Role | hasMany | User | One to Many | Setiap role memiliki banyak user |

### Academic Structure

| Entity A | Relationship | Entity B | Cardinality | Deskripsi |
|---|---|---|---|---|
| Faculty | hasMany | StudyProgram | One to Many | Setiap fakultas memiliki banyak prodi |
| StudyProgram | belongsTo | Faculty | Many to One | Setiap prodi milik 1 fakultas |
| AcademicYear | hasMany | Semester | One to Many | Setiap tahun ajaran memiliki semester |
| Semester | belongsTo | AcademicYear | Many to One | Setiap semester milik 1 tahun ajaran |

### Academic Entities

| Entity A | Relationship | Entity B | Cardinality | Deskripsi |
|---|---|---|---|---|
| StudyProgram | hasMany | Course | One to Many | Setiap prodi memiliki banyak MK |
| Course | belongsTo | StudyProgram | Many to One | Setiap MK milik 1 prodi |
| Course | belongsTo | Semester | Many to One | MK dikaitkan semester |
| Faculty | hasMany | Lecturer | One to Many | Setiap fakultas memiliki dosen |
| Faculty | hasMany | Student | One to Many | Setiap fakultas memiliki mahasiswa |
| StudyProgram | hasMany | Lecturer | One to Many | Setiap prodi memiliki dosen |
| StudyProgram | hasMany | Student | One to Many | Setiap prodi memiliki mahasiswa |
| Lecturer | belongsTo | Faculty | Many to One | Dosen milik fakultas |
| Lecturer | belongsTo | StudyProgram | Many to One | Dosen milik prodi |
| Student | belongsTo | Faculty | Many to One | Mahasiswa milik fakultas |
| Student | belongsTo | StudyProgram | Many to One | Mahasiswa milik prodi |

### Scheduling

| Entity A | Relationship | Entity B | Cardinality | Deskripsi |
|---|---|---|---|---|
| Building | hasMany | Room | One to Many | Setiap gedung memiliki ruangan |
| Room | belongsTo | Building | Many to One | Ruangan milik gedung |
| Schedule | belongsTo | Course | Many to One | Jadwal untuk mata kuliah |
| Schedule | belongsTo | Lecturer | Many to One | Jadwal diajar dosen |
| Schedule | belongsTo | Room | Many to One | Jadwal di ruangan |
| Schedule | belongsTo | Semester | Many to One | Jadwal semester |
| Course | hasMany | Schedule | One to Many | MK punya banyak jadwal |
| Lecturer | hasMany | Schedule | One to Many | Dosen punya banyak jadwal |
| Room | hasMany | Schedule | One to Many | Ruangan punya banyak jadwal |

### Calendar

| Entity A | Relationship | Entity B | Cardinality | Deskripsi |
|---|---|---|---|---|
| AcademicCalendar | belongsTo | AcademicYear | Many to One | Event milik tahun ajaran |
| AcademicYear | hasMany | AcademicCalendar | One to Many | Tahun ajaran punya banyak event |

### Examination

| Entity A | Relationship | Entity B | Cardinality | Deskripsi |
|---|---|---|---|---|
| ExamSchedule | belongsTo | Course | Many to One | Ujian untuk MK |
| ExamSchedule | belongsTo | Lecturer | Many to One | Ujian oleh dosen |
| ExamSchedule | belongsTo | Room | Many to One | Ujian di ruangan |
| ExamSchedule | belongsTo | Semester | Many to One | Ujian semester |

### Communication

| Entity A | Relationship | Entity B | Cardinality | Deskripsi |
|---|---|---|---|---|
| Notification | belongsTo | User | Many to One | Notifikasi untuk user |
| Announcement | belongsTo | User | Many to One | Pengumuman dibuat user |

## 5.2 Relationship Diagram (Textual)

```
[User] --belongsTo--> [Role]
[StudyProgram] --belongsTo--> [Faculty]
[Course] --belongsTo--> [StudyProgram]
[Course] --belongsTo--> [Semester]
[Lecturer] --belongsTo--> [Faculty]
[Lecturer] --belongsTo--> [StudyProgram]
[Student] --belongsTo--> [Faculty]
[Student] --belongsTo--> [StudyProgram]
[Room] --belongsTo--> [Building]
[Schedule] --belongsTo--> [Course]
[Schedule] --belongsTo--> [Lecturer]
[Schedule] --belongsTo--> [Room]
[Schedule] --belongsTo--> [Semester]
[Semester] --belongsTo--> [AcademicYear]
[AcademicCalendar] --belongsTo--> [AcademicYear]
[ExamSchedule] --belongsTo--> [Course]
[ExamSchedule] --belongsTo--> [Lecturer]
[ExamSchedule] --belongsTo--> [Room]
[ExamSchedule] --belongsTo--> [Semester]
[Notification] --belongsTo--> [User]
[Announcement] --belongsTo--> [User]
```

---

# 6. Aggregate

## 6.1 Schedule Aggregate

| Entity | Keterangan |
|---|---|
| **Aggregate Root** | Schedule |
| **Entities** | Course, Lecturer, Room, Semester |
| **Tujuan** | Mengelola penjadwalan perkuliahan dengan validasi bentrok |
| **Business Rule** | BR-001 (tidak bentrok ruangan), BR-002 (tidak bentrok dosen) |
| **Invariants** | - Ruangan tidak boleh bentrok pada hari/jam yang sama<br>- Dosen tidak boleh bentrok pada hari/jam yang sama<br>- Ruangan tidak boleh dalam status maintenance<br>- Semester harus aktif |

## 6.2 Academic Calendar Aggregate

| Entity | Keterangan |
|---|---|
| **Aggregate Root** | AcademicCalendar |
| **Entities** | AcademicYear |
| **Tujuan** | Mengelola event kalender akademik |
| **Business Rule** | Event harus dalam tahun ajaran aktif |
| **Invariants** | - Tipe event harus valid<br>- Tanggal harus dalam range tahun ajaran |

## 6.3 Room Management Aggregate

| Entity | Keterangan |
|---|---|
| **Aggregate Root** | Room |
| **Entities** | Building |
| **Tujuan** | Mengelola data ruangan dan status |
| **Business Rule** | Kapasitas > 0, nama unik per gedung |
| **Invariants** | - Kapasitas harus > 0<br>- Nama unik per gedung<br>- Status harus valid |

## 6.4 User Management Aggregate

| Entity | Keterangan |
|---|---|
| **Aggregate Root** | User |
| **Entities** | Role, Lecturer, Student |
| **Tujuan** | Mengelola data pengguna dan autentikasi |
| **Business Rule** | Email unik, password di-hash |
| **Invariants** | - Email harus unik<br>- Role harus valid<br>- Password minimal 8 karakter |

## 6.5 Announcement Aggregate

| Entity | Keterangan |
|---|---|
| **Aggregate Root** | Announcement |
| **Entities** | User (created_by) |
| **Tujuan** | Mengelola pengumuman akademik |
| **Business Rule** | Target audiens minimal 1 |
| **Invariants** | - Judul wajib<br>- Target audiens minimal 1<br>- Status harus valid |

## 6.6 Exam Schedule Aggregate

| Entity | Keterangan |
|---|---|
| **Aggregate Root** | ExamSchedule |
| **Entities** | Course, Lecturer, Room, Semester |
| **Tujuan** | Mengelola jadwal ujian UTS/UAS |
| **Business Rule** | Periode ujian terpisah |
| **Invariants** | - Tanggal harus valid<br>- Jam selesai > jam mulai<br>- Ruangan tersedia |

---

# 7. Value Object

## 7.1 TimeRange

| Atribut | Tipe | Deskripsi |
|---|---|---|
| start_time | time | Jam mulai |
| end_time | time | Jam selesai |

| Method | Deskripsi |
|---|---|
| isValid() | Cek apakah end > start |
| overlaps(TimeRange) | Cek apakah overlap dengan time range lain |
| duration() | Hitung durasi dalam menit |

## 7.2 ScheduleSlot

| Atribut | Tipe | Deskripsi |
|---|---|---|
| day | enum | Hari (Senin-Sabtu) |
| time_range | TimeRange | Range waktu |

| Method | Deskripsi |
|---|---|
| isSameSlot(ScheduleSlot) | Cek apakah slot yang sama |
| overlaps(ScheduleSlot) | Cek apakah overlap |

## 7.3 SemesterPeriod

| Atribut | Tipe | Deskripsi |
|---|---|---|
| start_date | date | Tanggal mulai semester |
| end_date | date | Tanggal akhir semester |

| Method | Deskripsi |
|---|---|
| isActive() | Cek apakah semester aktif |
| containsDate(date) | Cek apakah tanggal dalam range |

## 7.4 RoomCapacity

| Atribut | Tipe | Deskripsi |
|---|---|---|
| value | integer | Kapasitas ruangan |

| Method | Deskripsi |
|---|---|
| isValid() | Cek apakah > 0 |
| isSufficient(int) | Cek apakah cukup untuk jumlah tertentu |

## 7.5 CourseCredit

| Atribut | Tipe | Deskripsi |
|---|---|---|
| value | integer | Jumlah SKS |

| Method | Deskripsi |
|---|---|
| isValid() | Cek apakah 1-6 |
| totalHours() | Konversi SKS ke jam |

## 7.6 AcademicStatus

| Atribut | Tipe | Deskripsi |
|---|---|---|
| status | enum | Aktif/Nonaktif |

| Method | Deskripsi |
|---|---|
| isActive() | Cek status aktif |

## 7. RoomStatus

| Atribut | Tipe | Deskripsi |
|---|---|---|
| status | enum | Tersedia/Dipakai/Maintenance |

| Method | Deskripsi |
|---|---|
| isAvailable() | Cek apakah tersedia |
| isUnderMaintenance() | Cek apakah maintenance |

## 7. NotificationType

| Atribut | Tipe | Deskripsi |
|---|---|---|
| type | enum | Jadwal/Ruangan/Pengingat |

| Method | Deskripsi |
|---|---|
| isScheduleChange() | Cek tipe perubahan jadwal |
| isRoomChange() | Cek tipe perubahan ruangan |

---

# 8. Domain Service

## 8.1 ScheduleConflictService

| Atribut | Deskripsi |
|---|---|
| **Nama** | ScheduleConflictService |
| **Tujuan** | Mendeteksi bentrok jadwal |
| **Responsibility** | Cek bentrok ruangan dan dosen |

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| checkRoomConflict() | room, day, start, end, excludeId | ConflictResult | Cek bentrok ruangan |
| checkLecturerConflict() | lecturer, day, start, end, excludeId | ConflictResult | Cek bentrok dosen |
| checkAllConflicts() | scheduleData | List\<ConflictResult\> | Cek semua bentrok |

## 8.2 RoomAvailabilityService

| Atribut | Deskripsi |
|---|---|
| **Nama** | RoomAvailabilityService |
| **Tujuan** | Mengecek ketersediaan ruangan |
| **Responsibility** | Cek status dan ketersediaan ruangan |

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| isAvailable() | roomId, day, start, end | boolean | Cek ketersediaan |
| getAvailableRooms() | day, start, end, capacity | Collection | Ambil ruangan tersedia |
| getStatus() | roomId | RoomStatus | Ambil status ruangan |

## 8.3 NotificationService

| Atribut | Deskripsi |
|---|---|
| **Nama** | NotificationService |
| **Tujuan** | Mengirim notifikasi |
| **Responsibility** | Buat dan kirim notifikasi |

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| notifyScheduleChange() | schedule, type | Notification | Notifikasi perubahan jadwal |
| notifyRoomChange() | schedule, oldRoom, newRoom | Notification | Notifikasi perubahan ruangan |
| notifyExamReminder() | exam | Notification | Notifikasi pengingat ujian |
| markAsRead() | notificationId | boolean | Tandai sudah dibaca |

## 8.4 CalendarService

| Atribut | Deskripsi |
|---|---|
| **Nama** | CalendarService |
| **Tujuan** | Mengelola kalender akademik |
| **Responsibility** | CRUD event kalender |

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| getEvents() | month, year | Collection | Ambil event |
| createEvent() | eventData | AcademicCalendar | Buat event |
| updateEvent() | id, eventData | AcademicCalendar | Update event |
| deleteEvent() | id | boolean | Hapus event |

## 8.5 ReportingService

| Atribut | Deskripsi |
|---|---|
| **Nama** | ReportingService |
| **Tujuan** | Menghasilkan laporan |
| **Responsibility** | Agregasi data untuk laporan |

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| getStatistics() | semesterId | StatisticsData | Ringkasan statistik |
| getTeachingLoad() | semesterId | Collection | Beban mengajar dosen |
| getRoomUsage() | period | Collection | Penggunaan ruangan |
| getBusiestHours() | semesterId | Collection | Jam tersibuk |
| getScheduleChanges() | period | Collection | Statistik perubahan |

## 8.6 DashboardService

| Atribut | Deskripsi |
|---|---|
| **Nama** | DashboardService |
| **Tujuan** | Menyediakan data dashboard |
| **Responsibility** | Agregasi data untuk widget |

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| getStatistics() | - | StatisticsData | Total MK, dosen, mahasiswa, ruangan |
| getRoomStatusSummary() | - | RoomSummary | Status ruangan ringkas |
| getTodaySchedule() | - | Collection | Jadwal hari ini |
| getLatestAnnouncements() | - | Collection | Pengumuman terbaru |

## 8.7 ExportService

| Atribut | Deskripsi |
|---|---|
| **Nama** | ExportService |
| **Tujuan** | Export data ke berbagai format |
| **Responsibility** | Generate file PDF, Excel, ICS |

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| exportSchedulePdf() | schedules | File | Export jadwal ke PDF |
| exportExamPdf() | exams | File | Export ujian ke PDF |
| exportStudentIcs() | studentId | File | Export jadwal ke ICS |
| exportCourseExcel() | courses | File | Export MK ke Excel |

## 8.8 ImportService

| Atribut | Deskripsi |
|---|---|
| **Nama** | ImportService |
| **Tujuan** | Import data dari file |
| **Responsibility** | Parse dan import dari Excel |

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| importCourses() | file | ImportResult | Import MK dari Excel |
| validateImport() | data | ValidationResult | Validasi data import |

## 8.9 BackupService

| Atribut | Deskripsi |
|---|---|
| **Nama** | BackupService |
| **Tujuan** | Backup dan restore data |
| **Responsibility** | Backup/restore database |

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| backup() | - | File | Backup database |
| restore() | file | boolean | Restore database |

## 8.10 AuthService

| Atribut | Deskripsi |
|---|---|
| **Nama** | AuthService |
| **Tujuan** | Mengelola autentikasi |
| **Responsibility** | Login, logout, session |

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| login() | credentials | User | Login |
| logout() | userId | boolean | Logout |
| verifySession() | token | boolean | Verifikasi session |

---

# 9. Repository

## 9.1 UserRepository

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| findById() | id | User | Cari user |
| findByEmail() | email | User | Cari by email |
| create() | data | User | Buat user |
| update() | id, data | User | Update user |
| delete() | id | boolean | Hapus user |
| getActiveUsers() | - | Collection | User aktif |

## 9.2 RoleRepository

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| findById() | id | Role | Cari role |
| findByName() | name | Role | Cari by nama |
| create() | data | Role | Buat role |
| getAllRoles() | - | Collection | Semua role |

## 9.3 FacultyRepository

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| findById() | id | Faculty | Cari fakultas |
| findByCode() | code | Faculty | Cari by kode |
| create() | data | Faculty | Buat fakultas |
| update() | id, data | Faculty | Update fakultas |
| delete() | id | boolean | Hapus fakultas |
| getActiveFaculties() | - | Collection | Fakultas aktif |

## 9.4 StudyProgramRepository

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| findById() | id | StudyProgram | Cari prodi |
| findByFaculty() | facultyId | Collection | Prodi per fakultas |
| create() | data | StudyProgram | Buat prodi |
| update() | id, data | StudyProgram | Update prodi |

## 9.5 CourseRepository

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| findById() | id | Course | Cari MK |
| findByCode() | code | Course | Cari by kode |
| findByStudyProgram() | programId | Collection | MK per prodi |
| findBySemester() | semesterId | Collection | MK per semester |
| create() | data | Course | Buat MK |
| update() | id, data | Course | Update MK |
| delete() | id | boolean | Hapus MK |
| getActiveCourses() | - | Collection | MK aktif |

## 9.6 BuildingRepository

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| findById() | id | Building | Cari gedung |
| findByName() | name | Building | Cari by nama |
| create() | data | Building | Buat gedung |
| update() | id, data | Building | Update gedung |
| getAllBuildings() | - | Collection | Semua gedung |

## 9.7 RoomRepository

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| findById() | id | Room | Cari ruangan |
| findByCode() | code | Room | Cari by kode |
| findByBuilding() | buildingId | Collection | Ruangan per gedung |
| findByType() | type | Collection | Ruangan per tipe |
| findByCapacity() | minCapacity | Collection | Ruangan per kapasitas |
| create() | data | Room | Buat ruangan |
| update() | id, data | Room | Update ruangan |
| delete() | id | boolean | Hapus ruangan |
| getAvailableRooms() | day, start, end | Collection | Ruangan tersedia |

## 9.8 LecturerRepository

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| findById() | id | Lecturer | Cari dosen |
| findByNidn() | nidn | Lecturer | Cari by NIDN |
| findByName() | name | Collection | Cari by nama |
| findByFaculty() | facultyId | Collection | Dosen per fakultas |
| create() | data | Lecturer | Buat dosen |
| update() | id, data | Lecturer | Update dosen |

## 9.9 StudentRepository

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| findById() | id | Student | Cari mahasiswa |
| findByNim() | nim | Student | Cari by NIM |
| findByFaculty() | facultyId | Collection | Mahasiswa per fakultas |
| create() | data | Student | Buat mahasiswa |
| update() | id, data | Student | Update mahasiswa |

## 9.10 ScheduleRepository

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| findById() | id | Schedule | Cari jadwal |
| findBySemester() | semesterId | Collection | Jadwal per semester |
| findByLecturer() | lecturerId | Collection | Jadwal per dosen |
| findByRoom() | roomId | Collection | Jadwal per ruangan |
| findByDay() | day | Collection | Jadwal per hari |
| findByStudent() | studentId | Collection | Jadwal mahasiswa |
| checkConflict() | data | ConflictResult | Cek bentrok |
| create() | data | Schedule | Buat jadwal |
| update() | id, data | Schedule | Update jadwal |
| delete() | id | boolean | Hapus jadwal |

## 9.11 AcademicCalendarRepository

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| findById() | id | AcademicCalendar | Cari event |
| findByYear() | yearId | Collection | Event per tahun |
| findByMonth() | month, year | Collection | Event per bulan |
| findByType() | type | Collection | Event per tipe |
| create() | data | AcademicCalendar | Buat event |
| update() | id, data | AcademicCalendar | Update event |
| delete() | id | boolean | Hapus event |

## 9.12 ExamScheduleRepository

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| findById() | id | ExamSchedule | Cari ujian |
| findBySemester() | semesterId | Collection | Ujian per semester |
| findByType() | type | Collection | Ujian per tipe |
| findByCourse() | courseId | Collection | Ujian per MK |
| create() | data | ExamSchedule | Buat ujian |
| update() | id, data | ExamSchedule | Update ujian |
| delete() | id | boolean | Hapus ujian |

## 9.13 AnnouncementRepository

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| findById() | id | Announcement | Cari pengumuman |
| getPublished() | - | Collection | Pengumuman terpublikasi |
| findByCategory() | category | Collection | Per kategori |
| findByAudience() | audience | Collection | Per target |
| create() | data | Announcement | Buat pengumuman |
| update() | id, data | Announcement | Update pengumuman |
| delete() | id | boolean | Hapus pengumuman |

## 9.14 NotificationRepository

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| findById() | id | Notification | Cari notifikasi |
| findByUser() | userId | Collection | Notifikasi per user |
| getUnread() | userId | Collection | Belum dibaca |
| markAsRead() | id | boolean | Tandai dibaca |
| markAllAsRead() | userId | boolean | Tandai semua dibaca |

## 9.15 SemesterRepository

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| findById() | id | Semester | Cari semester |
| getActiveSemester() | - | Semester | Semester aktif |
| findByYear() | yearId | Collection | Semester per tahun |
| create() | data | Semester | Buat semester |

## 9.16 AcademicYearRepository

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| findById() | id | AcademicYear | Cari tahun ajaran |
| getActiveYear() | - | AcademicYear | Tahun aktif |
| create() | data | AcademicYear | Buat tahun |

## 9.17 SystemSettingRepository

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| getByKey() | key | SystemSetting | Ambil by key |
| getGroup() | group | Collection | Ambil per group |
| set() | key, value | SystemSetting | Set nilai |
| getAll() | - | Collection | Semua pengaturan |

## 9.18 AuditLogRepository

| Method | Parameter | Return | Deskripsi |
|---|---|---|---|
| create() | data | AuditLog | Buat log |
| findByUser() | userId | Collection | Log per user |
| findByEntity() | type, id | Collection | Log per entity |
| getRecentLogs() | limit | Collection | Log terbaru |

---

# 10. Class Specification

## 10.1 Class: User

| Atribut | Deskripsi |
|---|---|
| **Nama** | User |
| **Responsibility** | Mengelola data pengguna dan autentikasi |
| **Visibility** | Public |

| Attribute | Visibility | Tipe |
|---|---|---|
| id | protected | int |
| name | protected | string |
| email | protected | string |
| password | protected | string |
| roleId | protected | int |
| isActive | protected | bool |

| Method | Visibility | Parameter | Return |
|---|---|---|---|
| __construct() | public | data | - |
| getId() | public | - | int |
| getName() | public | - | string |
| getEmail() | public | - | string |
| getRole() | public | - | Role |
| isActive() | public | - | bool |
| verifyPassword() | public | password | bool |
| changePassword() | public | newPassword | void |

## 10.2 Class: Schedule

| Atribut | Deskripsi |
|---|---|
| **Nama** | Schedule |
| **Responsibility** | Mengelola jadwal perkuliahan |
| **Visibility** | Public |

| Attribute | Visibility | Tipe |
|---|---|---|
| id | protected | int |
| courseId | protected | int |
| lecturerId | protected | int |
| roomId | protected | int |
| semesterId | protected | int |
| day | protected | string |
| startTime | protected | TimeRange |
| endTime | protected | TimeRange |
| className | protected | string |
| status | protected | string |

| Method | Visibility | Parameter | Return |
|---|---|---|---|
| __construct() | public | data | - |
| getSlot() | public | - | ScheduleSlot |
| getConflictCheckData() | public | - | array |
| isValid() | public | - | bool |
| isActive() | public | - | bool |

## 10.3 Class: Room

| Atribut | Deskripsi |
|---|---|
| **Nama** | Room |
| **Responsibility** | Mengelola data ruangan |
| **Visibility** | Public |

| Attribute | Visibility | Tipe |
|---|---|---|
| id | protected | int |
| buildingId | protected | int |
| name | protected | string |
| code | protected | string |
| capacity | protected | RoomCapacity |
| type | protected | string |
| facilities | protected | array |
| status | protected | RoomStatus |

| Method | Visibility | Parameter | Return |
|---|---|---|---|
| __construct() | public | data | - |
| isAvailable() | public | - | bool |
| isUnderMaintenance() | public | - | bool |
| getCapacity() | public | - | RoomCapacity |

## 10.4 Class: Course

| Atribut | Deskripsi |
|---|---|
| **Nama** | Course |
| **Responsibility** | Mengelola data mata kuliah |
| **Visibility** | Public |

| Attribute | Visibility | Tipe |
|---|---|---|
| id | protected | int |
| code | protected | string |
| name | protected | string |
| studyProgramId | protected | int |
| semesterNumber | protected | int |
| credit | protected | CourseCredit |

| Method | Visibility | Parameter | Return |
|---|---|---|---|
| __construct() | public | data | - |
| getCredit() | public | - | CourseCredit |
| getTotalHours() | public | - | int |

## 10.5 Class: Lecturer

| Atribut | Deskripsi |
|---|---|
| **Nama** | Lecturer |
| **Responsibility** | Mengelola data dosen |
| **Visibility** | Public |

| Attribute | Visibility | Tipe |
|---|---|---|
| id | protected | int |
| userId | protected | int |
| nidn | protected | string |
| name | protected | string |
| facultyId | protected | int |
| studyProgramId | protected | int |

| Method | Visibility | Parameter | Return |
|---|---|---|---|
| __construct() | public | data | - |
| getTeachingLoad() | public | semesterId | array |
| getWeeklySchedule() | public | weekStart | Collection |

---

# 11. Laravel Mapping

## 11.1 Model Mapping

| Entity | Model | Table | SoftDeletes |
|---|---|---|---|
| User | User | users | Ya |
| Role | Role | roles | Tidak |
| Faculty | Faculty | faculties | Ya |
| StudyProgram | StudyProgram | study_programs | Ya |
| AcademicYear | AcademicYear | academic_years | Tidak |
| Semester | Semester | semesters | Tidak |
| Course | Course | courses | Ya |
| Building | Building | buildings | Ya |
| Room | Room | rooms | Ya |
| Lecturer | Lecturer | lecturers | Ya |
| Student | Student | students | Ya |
| Schedule | Schedule | schedules | Ya |
| AcademicCalendar | AcademicCalendar | academic_calendars | Ya |
| ExamSchedule | ExamSchedule | exam_schedules | Ya |
| Announcement | Announcement | announcements | Ya |
| Notification | Notification | notifications | Ya |
| SystemSetting | SystemSetting | system_settings | Tidak |
| AuditLog | AuditLog | audit_logs | Tidak |

## 11.2 Migration Mapping

| Entity | Migration File | Tabel |
|---|---|---|
| User | create_users_table | users |
| Role | create_roles_table | roles |
| Faculty | create_faculties_table | faculties |
| StudyProgram | create_study_programs_table | study_programs |
| AcademicYear | create_academic_years_table | academic_years |
| Semester | create_semesters_table | semesters |
| Course | create_courses_table | courses |
| Building | create_buildings_table | buildings |
| Room | create_rooms_table | rooms |
| Lecturer | create_lecturers_table | lecturers |
| Student | create_students_table | students |
| Schedule | create_schedules_table | schedules |
| AcademicCalendar | create_academic_calendars_table | academic_calendars |
| ExamSchedule | create_exam_schedules_table | exam_schedules |
| Announcement | create_announcements_table | announcements |
| Notification | create_notifications_table | notifications |
| SystemSetting | create_system_settings_table | system_settings |
| AuditLog | create_audit_logs_table | audit_logs |

## 11.3 Factory Mapping

| Entity | Factory | Data Fake |
|---|---|---|
| User | UserFactory | name, email, password |
| Role | RoleFactory | name, slug |
| Faculty | FacultyFactory | code, name |
| StudyProgram | StudyProgramFactory | code, name, degree |
| Course | CourseFactory | code, name, credit |
| Room | RoomFactory | name, code, capacity, type |
| Lecturer | LecturerFactory | nidn, name |
| Student | StudentFactory | nim, name |
| Schedule | ScheduleFactory | day, start, end |
| Announcement | AnnouncementFactory | title, content |

## 11.4 Seeder Mapping

| Seeder | Entity | Data |
|---|---|---|
| RoleSeeder | Role | Super Admin, Admin Akademik, Dosen, Mahasiswa |
| FacultySeeder | Faculty | Daftar fakultas |
| StudyProgramSeeder | StudyProgram | Daftar prodi |
| BuildingSeeder | Building | Daftar gedung |
| SemesterSeeder | Semester | Semester aktif |
| AcademicYearSeeder | AcademicYear | Tahun ajaran aktif |
| AdminSeeder | User | Akun admin default |

## 11.5 Policy Mapping

| Entity | Policy | Permission |
|---|---|---|
| Schedule | SchedulePolicy | create, update, delete |
| Course | CoursePolicy | create, update, delete |
| Room | RoomPolicy | create, update, delete |
| Announcement | AnnouncementPolicy | create, update, delete |
| AcademicCalendar | AcademicCalendarPolicy | create, update, delete |
| ExamSchedule | ExamSchedulePolicy | create, update, delete |
| Profile | ProfilePolicy | update |

## 11.6 Form Request Mapping

| Entity | FormRequest | Validasi |
|---|---|---|
| Schedule | StoreScheduleRequest | mata kuliah, dosen, hari, jam, ruangan |
| Schedule | UpdateScheduleRequest | sama + cek bentrok |
| Course | StoreCourseRequest | kode unik, nama, SKS |
| Room | StoreRoomRequest | nama unik/gedung, kapasitas |
| Announcement | StoreAnnouncementRequest | judul, kategori, konten |
| Profile | UpdateProfileRequest | nama, email |
| Password | ChangePasswordRequest | password lama, baru, konfirmasi |

## 11.7 Resource Mapping

| Entity | Resource | Fields |
|---|---|---|
| Schedule | ScheduleResource | id, course, lecturer, room, day, time |
| Course | CourseResource | id, code, name, credit, status |
| Room | RoomResource | id, name, capacity, type, status |
| Lecturer | LecturerResource | id, nidn, name, faculty |
| Student | StudentResource | id, nim, name, faculty |
| Announcement | AnnouncementResource | id, title, category, status |
| Notification | NotificationResource | id, title, message, read |

## 11.8 Controller Mapping

| Controller | Entity | Routes |
|---|---|---|
| DashboardController | - | GET /dashboard |
| ScheduleController | Schedule | /schedules/* |
| CalendarController | AcademicCalendar | /calendar/* |
| ExamController | ExamSchedule | /exams/* |
| LecturerScheduleController | Lecturer | /lecturer-schedule/* |
| StudentScheduleController | Student | /student-schedule/* |
| CourseController | Course | /courses/* |
| RoomController | Room | /rooms/* |
| RoomStatusController | Room | /room-status/* |
| AnnouncementController | Announcement | /announcements/* |
| NotificationController | Notification | /notifications/* |
| ReportingController | - | /reports/* |
| ProfileController | User | /profile/* |
| SettingsController | SystemSetting | /settings/* |

## 11.9 Service Mapping

| Service | Entity | Dependency |
|---|---|---|
| ScheduleConflictService | Schedule | ScheduleRepository |
| RoomAvailabilityService | Room | RoomRepository, ScheduleRepository |
| NotificationService | Notification | NotificationRepository |
| CalendarService | AcademicCalendar | AcademicCalendarRepository |
| ReportingService | - | Multiple Repository |
| DashboardService | - | Multiple Repository |
| ExportService | - | Multiple Repository |
| ImportService | Course | CourseRepository |
| BackupService | - | Database |
| AuthService | User | UserRepository |

---

# 12. Traceability Matrix

## 12.1 Entity - FR Traceability

| Entity | FR Terkait |
|---|---|
| User | FR-118, FR-119 |
| Role | FR-118 |
| Faculty | FR-001 |
| StudyProgram | FR-001 |
| AcademicYear | FR-110 |
| Semester | FR-110 |
| Course | FR-058 s.d. FR-065 |
| Building | FR-066 |
| Room | FR-066 s.d. FR-075 |
| Lecturer | FR-043 s.d. FR-050 |
| Student | FR-051 s.d. FR-057 |
| Schedule | FR-012 s.d. FR-025 |
| AcademicCalendar | FR-026 s.d. FR-034 |
| ExamSchedule | FR-035 s.d. FR-042 |
| Announcement | FR-082 s.d. FR-089 |
| Notification | FR-090 s.d. FR-094 |
| SystemSetting | FR-110 s.d. FR-117 |
| AuditLog | NFR-008 |

## 12.2 Entity - User Story Traceability

| Entity | US Terkait |
|---|---|
| User | US-118 s.d. US-119 |
| Course | US-049 s.d. US-053 |
| Room | US-055 s.d. US-060 |
| Schedule | US-011 s.d. US-024 |
| AcademicCalendar | US-025 s.d. US-031 |
| ExamSchedule | US-032 s.d. US-036 |
| Announcement | US-067 s.d. US-073 |
| Notification | US-074 s.d. US-078 |
| Profile | US-084 s.d. US-088 |
| SystemSetting | US-090 s.d. US-096 |

## 12.3 Entity - Use Case Traceability

| Entity | UC Terkait |
|---|---|
| User | UC-118, UC-119 |
| Course | UC-048 s.d. UC-053 |
| Room | UC-054 s.d. UC-060 |
| Schedule | UC-012 s.d. UC-023 |
| AcademicCalendar | UC-024 s.d. UC-030 |
| ExamSchedule | UC-031 s.d. UC-036 |
| Announcement | UC-065 s.d. UC-069 |
| Notification | UC-070 s.d. UC-071 |
| Profile | UC-078 s.d. UC-082 |
| SystemSetting | UC-083 s.d. UC-088 |

## 12.4 Entity - Activity Flow Traceability

| Entity | AF Terkait |
|---|---|
| Schedule | AF-102 s.d. AF-113 |
| Course | AF-601 s.d. AF-606 |
| Room | AF-701 s.d. AF-706 |
| AcademicCalendar | AF-201 s.d. AF-206 |
| ExamSchedule | AF-301 s.d. AF-305 |
| Announcement | AF-901 s.d. AF-905 |
| Notification | AF-1001 s.d. AF-1003 |
| Profile | AF-1201 s.d. AF-1205 |
| SystemSetting | AF-1301 s.d. AF-1305 |

## 12.5 Entity - Sequence Traceability

| Entity | SEQ Terkait |
|---|---|
| Schedule | SEQ-101 s.d. SEQ-108 |
| Course | SEQ-601 s.d. SEQ-605 |
| Room | SEQ-701 s.d. SEQ-705 |
| AcademicCalendar | SEQ-201 s.d. SEQ-204 |
| ExamSchedule | SEQ-301 s.d. SEQ-306 |
| Announcement | SEQ-901 s.d. SEQ-904 |
| Notification | SEQ-1001 s.d. SEQ-1002 |
| Profile | SEQ-1201 s.d. SEQ-1203 |
| SystemSetting | SEQ-1301 s.d. SEQ-1304 |

---

# 13. Ringkasan

## 13.1 Statistik

| Aspek | Jumlah |
|---|---|
| **Total Entity** | 18 |
| **Total Relationship** | 38 |
| **Total Aggregate** | 6 |
| **Total Value Object** | 8 |
| **Total Domain Service** | 10 |
| **Total Repository** | 18 |
| **Total Model** | 18 |
| **Total Migration** | 18 |
| **Total Factory** | 10 |
| **Total Seeder** | 7 |
| **Total Policy** | 7 |
| **Total FormRequest** | 7 |
| **Total Resource** | 7 |
| **Total Controller** | 14 |

## 13.2 Distribusi Entity per Domain

| Domain | Entity | Jumlah |
|---|---|---|
| User Management | User, Role | 2 |
| Academic Structure | Faculty, StudyProgram, AcademicYear, Semester | 4 |
| Academic | Course, Lecturer, Student | 3 |
| Scheduling | Schedule, Room, Building | 3 |
| Calendar | AcademicCalendar | 1 |
| Examination | ExamSchedule | 1 |
| Communication | Announcement, Notification | 2 |
| Settings | SystemSetting | 1 |
| Audit | AuditLog | 1 |
| **Total** | | **18** |

## 13.3 Design Pattern yang Digunakan

| Pattern | Penerapan |
|---|---|
| **Repository Pattern** | Separasi akses data |
| **Service Layer** | Business logic terpisah |
| **Value Object** | Data immutable |
| **Aggregate** | Boundary domain |
| **Policy** | Authorization |
| **Form Request** | Validation |
| **Resource** | API transformation |

---

# 14. Referensi Dokumen

| No | Dokumen | Versi | Tanggal | Penulis |
|---|---|---|---|---|
| 1 | PRD_Smart_Academic_Scheduling.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 2 | SRS_Smart_Academic_Scheduling.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 3 | user-stories.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 4 | use-case-specification.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 5 | activity-flow-specification.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 6 | sequence-diagram-specification.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |

---

# 15. Change Log

| Tanggal | Versi | Deskripsi Perubahan | Kategori | Impact Analysis |
|---|---|---|---|---|
| 22 Juli 2026 | 1.0 | Initial Document Creation - 18 Entity, 38 Relationship | Pembuatan | - |

---

# 16. Version History

| Tanggal | Versi | Penulis | Deskripsi | Status |
|---|---|---|---|---|
| 22 Juli 2026 | 1.0 | Tim Analis Sistem | Initial Domain Model & Class Diagram Specification | Final |

---

*Dokumen ini disusun berdasarkan seluruh Project Knowledge Base (PRD, SRS, User Stories, Use Case, Activity Flow, Sequence Diagram) sebagai sumber kebenaran utama.*

*Dokumen ini menggunakan prinsip Domain-Driven Design (DDD), SOLID, Clean Architecture, dan Clean Code.*
