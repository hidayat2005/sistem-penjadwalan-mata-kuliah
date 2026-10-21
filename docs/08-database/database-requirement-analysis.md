# Database Requirement Analysis

## Smart Academic Scheduling & Classroom Management System

| **Dokumen** | Database Requirement Analysis |
|---|---|
| **Project** | Smart Academic Scheduling & Classroom Management System |
| **Versi** | 1.0 |
| **Status** | Final |
| **Tanggal** | 23 Juli 2026 |
| **Penulis** | Tim Analis Sistem |
| **Referensi** | PRD v1.0, SRS v1.0, User Stories v1.0, Use Case v1.0, Activity Flow v1.0, Sequence Diagram v1.0, Domain Model v1.0 |

---

# Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Database Overview](#2-database-overview)
3. [Candidate Entity](#3-candidate-entity)
4. [Candidate Table](#4-candidate-table)
5. [Primary Key Analysis](#5-primary-key-analysis)
6. [Foreign Key Analysis](#6-foreign-key-analysis)
7. [Relationship Analysis](#7-relationship-analysis)
8. [Normalization Analysis](#8-normalization-analysis)
9. [Index Planning](#9-index-planning)
10. [Constraint Planning](#10-constraint-planning)
11. [Audit Strategy](#11-audit-strategy)
12. [Soft Delete Strategy](#12-soft-delete-strategy)
13. [Data Retention](#13-data-retention)
14. [Backup Strategy](#14-backup-strategy)
15. [Database Security](#15-database-security)
16. [Database Performance](#16-database-performance)
17. [Database Naming Convention](#17-database-naming-convention)
18. [Traceability Matrix](#18-traceability-matrix)
19. [Ringkasan](#19-ringkasan)
20. [Referensi Dokumen](#20-referensi-dokumen)
21. [Change Log](#21-change-log)
22. [Version History](#22-version-history)

---

# 1. Pendahuluan

## 1.1 Tujuan Dokumen

Dokumen Database Requirement Analysis ini bertujuan untuk menganalisis secara komprehensif kebutuhan database sistem **Smart Academic Scheduling & Classroom Management System** sebelum pembuatan Entity Relationship Diagram (ERD). Analisis ini memastikan desain database yang benar, efisien, dan sesuai dengan kebutuhan bisnis.

## 1.2 Ruang Lingkup

Dokumen ini mencakup:

- Kandidat entitas dan tabel
- Primary key dan foreign key analysis
- Relationship antar tabel
- Normalisasi database
- Index planning
- Constraint planning
- Audit strategy
- Soft delete strategy
- Data retention
- Backup strategy
- Database security
- Database performance
- Naming convention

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

## 1.4 Ringkasan

| Aspek | Detail |
|---|---|
| **Total Candidate Entity** | 18 |
| **Total Candidate Table** | 20 |
| **Total Primary Key** | 20 |
| **Total Foreign Key** | 24 |
| **Total Unique Constraint** | 16 |
| **Total Index** | 48 |
| **Total Check Constraint** | 12 |

---

# 2. Database Overview

## 2.1 Tujuan Database

Database dirancang untuk:

1. Menyimpan seluruh data master (fakultas, prodi, mata kuliah, ruangan, dosen, mahasiswa)
2. Menyimpan data transaksional (jadwal perkuliahan, jadwal ujian, pengumuman)
3. Menyimpan data konfigurasi (pengaturan sistem, tahun ajaran, semester)
4. Menyimpan log aktivitas (audit trail, notifikasi)
5. Mendukung proses penjadwalan dengan deteksi bentrok
6. Mendukung pelaporan dan analitik

## 2.2 Jenis Database

| Aspek | Deskripsi |
|---|---|
| **Jenis** | Relational Database Management System (RDBMS) |
| **Paradigma** | Table-based with relational integrity |
| **Normalization** | Third Normal Form (3NF) |
| **ACID Compliance** | Ya |

## 2.3 DBMS yang Direkomendasikan

| DBMS | Versi | Alasan |
|---|---|---|
| **MySQL** | 8.x | - Kompatibel dengan Laravel<br>- Performa tinggi untuk read-heavy<br>- Mendukung JSON data type<br>- Free dan open-source<br>- Community support besar |
| **PostgreSQL** | 15+ | Alternatif jika membutuhkan fitur JSON lebih lanjut |

## 2.4 Alasan Pemilihan MySQL 8.x

1. **Laravel Native Support**: Laravel memiliki dukungan native yang sangat baik untuk MySQL
2. **Performance**: MySQL 8.x memiliki performa yang lebih baik untuk query kompleks
3. **JSON Support**: MySQL 8.x mendukung JSON data type untuk data fleksibel
4. **Window Functions**: Mendukung window functions untuk analitik
5. **CTE (Common Table Expressions)**: Mendukung query rekursif
6. **Cost**: Tidak membutuhkan lisensi komersial

## 2.5 Karakteristik Database

| Karakteristik | Deskripsi |
|---|---|
| **Volume Data** | Medium (10.000-100.000 records per tabel utama) |
| **Concurrency** | 500+ pengguna simultan |
| **Read/Write Ratio** | 80:20 (Read Heavy) |
| **Query Complexity** | Medium-High (join, aggregation, filtering) |
| **Backup Frequency** | Harian |
| **Availability** | 99% uptime |

---

# 3. Candidate Entity

## 3.1 User Management Entities

| No | Entity | Tujuan | Jenis | Prioritas | Estimasi Data |
|---|---|---|---|---|---|
| 1 | **User** | Data pengguna sistem | Master | Critical | 1.000-5.000 |
| 2 | **Role** | Peran pengguna | Configuration | High | 4-10 |

## 3.2 Academic Structure Entities

| No | Entity | Tujuan | Jenis | Prioritas | Estimasi Data |
|---|---|---|---|---|---|
| 3 | **Faculty** | Data fakultas | Master | Critical | 5-15 |
| 4 | **StudyProgram** | Data program studi | Master | Critical | 20-50 |
| 5 | **AcademicYear** | Tahun ajaran | Master | Critical | 5-10 |
| 6 | **Semester** | Semester aktif | Master | Critical | 10-20 |

## 3.3 Academic Entities

| No | Entity | Tujuan | Jenis | Prioritas | Estimasi Data |
|---|---|---|---|---|---|
| 7 | **Course** | Data mata kuliah | Master | Critical | 100-500 |
| 8 | **Lecturer** | Data dosen | Master | Critical | 50-200 |
| 9 | **Student** | Data mahasiswa | Master | Critical | 1.000-5.000 |

## 3.4 Scheduling Entities

| No | Entity | Tujuan | Jenis | Prioritas | Estimasi Data |
|---|---|---|---|---|---|
| 10 | **Building** | Data gedung | Master | High | 5-20 |
| 11 | **Room** | Data ruangan | Master | Critical | 20-100 |
| 12 | **Schedule** | Jadwal perkuliahan | Transaction | Critical | 500-2.000 |

## 3.5 Calendar & Examination Entities

| No | Entity | Tujuan | Jenis | Prioritas | Estimasi Data |
|---|---|---|---|---|---|
| 13 | **AcademicCalendar** | Event kalender | Transaction | High | 50-200 |
| 14 | **ExamSchedule** | Jadwal ujian | Transaction | Critical | 200-800 |

## 3.6 Communication Entities

| No | Entity | Tujuan | Jenis | Prioritas | Estimasi Data |
|---|---|---|---|---|---|
| 15 | **Announcement** | Pengumuman | Transaction | High | 100-500 |
| 16 | **Notification** | Notifikasi | Transaction | High | 1.000-10.000 |

## 3.7 System Entities

| No | Entity | Tujuan | Jenis | Prioritas | Estimasi Data |
|---|---|---|---|---|---|
| 17 | **SystemSetting** | Pengaturan sistem | Configuration | High | 20-50 |
| 18 | **AuditLog** | Log aktivitas | Log | Medium | 10.000-100.000 |

---

# 4. Candidate Table

## 4.1 Tabel User Management

| Table | Deskripsi | Estimasi Record | Growth Rate | Frekuensi Akses | Read/Write |
|---|---|---|---|---|---|
| **users** | Data pengguna | 1.000-5.000 | 10%/tahun | Tinggi | Read Heavy |
| **roles** | Peran pengguna | 4-10 | Statis | Tinggi | Read Only |

## 4.2 Tabel Academic Structure

| Table | Deskripsi | Estimasi Record | Growth Rate | Frekuensi Akses | Read/Write |
|---|---|---|---|---|---|
| **faculties** | Data fakultas | 5-15 | Statis | Sedang | Read Only |
| **study_programs** | Data program studi | 20-50 | 5%/tahun | Sedang | Read Only |
| **academic_years** | Tahun ajaran | 5-10 | 1/tahun | Sedang | Read Heavy |
| **semesters** | Semester | 10-20 | 2/tahun | Tinggi | Read Heavy |

## 4.3 Tabel Academic

| Table | Deskripsi | Estimasi Record | Growth Rate | Frekuensi Akses | Read/Write |
|---|---|---|---|---|---|
| **courses** | Mata kuliah | 100-500 | 5%/semester | Tinggi | Read Heavy |
| **lecturers** | Dosen | 50-200 | 5%/tahun | Tinggi | Read Heavy |
| **students** | Mahasiswa | 1.000-5.000 | 20%/tahun | Tinggi | Read Heavy |

## 4.4 Tabel Scheduling

| Table | Deskripsi | Estimasi Record | Growth Rate | Frekuensi Akses | Read/Write |
|---|---|---|---|---|---|
| **buildings** | Gedung | 5-20 | Statis | Sedang | Read Only |
| **rooms** | Ruangan | 20-100 | 5%/tahun | Tinggi | Read Heavy |
| **schedules** | Jadwal perkuliahan | 500-2.000 | 100%/semester | Sangat Tinggi | Read/Write Balanced |

## 4.5 Tabel Calendar & Examination

| Table | Deskripsi | Estimasi Record | Growth Rate | Frekuensi Akses | Read/Write |
|---|---|---|---|---|---|
| **academic_calendars** | Event kalender | 50-200 | 20/tahun | Sedang | Read Heavy |
| **exam_schedules** | Jadwal ujian | 200-800 | 100%/semester | Tinggi | Read Heavy |

## 4.6 Tabel Communication

| Table | Deskripsi | Estimasi Record | Growth Rate | Frekuensi Akses | Read/Write |
|---|---|---|---|---|---|
| **announcements** | Pengumuman | 100-500 | 50/tahun | Sedang | Read Heavy |
| **notifications** | Notifikasi | 1.000-10.000 | 200%/semester | Tinggi | Write Heavy |

## 4.7 Tabel System

| Table | Deskripsi | Estimasi Record | Growth Rate | Frekuensi Akses | Read/Write |
|---|---|---|---|---|---|
| **system_settings** | Pengaturan | 20-50 | Statis | Sedang | Read Heavy |
| **audit_logs** | Log aktivitas | 10.000-100.000 | 500%/tahun | Rendah | Write Heavy |

---

# 5. Primary Key Analysis

## 5.1 Primary Key Strategy

| Strategi | Pilihan | Alasan |
|---|---|---|
| **Tipe Key** | Big Integer (Auto Increment) | - Kompatibel dengan Laravel<br>- Performa index<br>- Storage efisien |
| **Alternatif** | UUID | - Jika membutuhkan distributed ID<br>- Tidak direkomendasikan untuk sistem ini |

## 5.2 Primary Key Specification

| Table | Primary Key | Tipe | Auto Increment | Alasan |
|---|---|---|---|---|
| users | id | BIGINT | Ya | Standard Laravel convention |
| roles | id | BIGINT | Ya | Standard Laravel convention |
| faculties | id | BIGINT | Ya | Standard Laravel convention |
| study_programs | id | BIGINT | Ya | Standard Laravel convention |
| academic_years | id | BIGINT | Ya | Standard Laravel convention |
| semesters | id | BIGINT | Ya | Standard Laravel convention |
| courses | id | BIGINT | Ya | Standard Laravel convention |
| buildings | id | BIGINT | Ya | Standard Laravel convention |
| rooms | id | BIGINT | Ya | Standard Laravel convention |
| lecturers | id | BIGINT | Ya | Standard Laravel convention |
| students | id | BIGINT | Ya | Standard Laravel convention |
| schedules | id | BIGINT | Ya | Standard Laravel convention |
| academic_calendars | id | BIGINT | Ya | Standard Laravel convention |
| exam_schedules | id | BIGINT | Ya | Standard Laravel convention |
| announcements | id | BIGINT | Ya | Standard Laravel convention |
| notifications | id | BIGINT | Ya | Standard Laravel convention |
| system_settings | id | BIGINT | Ya | Standard Laravel convention |
| audit_logs | id | BIGINT | Ya | Standard Laravel convention |

## 5.3 Alasan Penggunaan Big Integer Auto Increment

1. **Laravel Convention**: Laravel menggunakan BIGINT secara default
2. **Performa**: Integer index lebih cepat dari string/UUID
3. **Storage**: BIGINT (8 bytes) lebih efisien dari UUID (36 bytes)
4. **Kompatibilitas**: Kompatibel dengan semua database driver
5. **Simplicity**: Mudah di-debug dan troubleshoot

---

# 6. Foreign Key Analysis

## 6.1 Foreign Key Specification

| No | Parent Table | Child Table | FK Column | Cascade Rule | Restrict Rule |
|---|---|---|---|---|---|
| 1 | roles | users | role_id | RESTRICT | Delete user jika role dihapus |
| 2 | faculties | study_programs | faculty_id | RESTRICT | Delete prodi jika fakultas dihapus |
| 3 | study_programs | courses | study_program_id | RESTRICT | Delete MK jika prodi dihapus |
| 4 | study_programs | lecturers | study_program_id | RESTRICT | Delete dosen jika prodi dihapus |
| 5 | study_programs | students | study_program_id | RESTRICT | Delete mhs jika prodi dihapus |
| 6 | faculties | lecturers | faculty_id | RESTRICT | Delete dosen jika fakultas dihapus |
| 7 | faculties | students | faculty_id | RESTRICT | Delete mhs jika fakultas dihapus |
| 8 | academic_years | semesters | academic_year_id | CASCADE | Delete semester jika tahun dihapus |
| 9 | courses | schedules | course_id | RESTRICT | Delete jadwal jika MK dihapus |
| 10 | lecturers | schedules | lecturer_id | RESTRICT | Delete jadwal jika dosen dihapus |
| 11 | rooms | schedules | room_id | RESTRICT | Delete jadwal jika ruangan dihapus |
| 12 | semesters | schedules | semester_id | RESTRICT | Delete jadwal jika semester dihapus |
| 13 | academic_years | academic_calendars | academic_year_id | CASCADE | Delete event jika tahun dihapus |
| 14 | courses | exam_schedules | course_id | RESTRICT | Delete ujian jika MK dihapus |
| 15 | lecturers | exam_schedules | lecturer_id | RESTRICT | Delete ujian jika dosen dihapus |
| 16 | rooms | exam_schedules | room_id | RESTRICT | Delete ujian jika ruangan dihapus |
| 17 | semesters | exam_schedules | semester_id | RESTRICT | Delete ujian jika semester dihapus |
| 18 | buildings | rooms | building_id | RESTRICT | Delete ruangan jika gedung dihapus |
| 19 | users | notifications | user_id | CASCADE | Delete notifikasi jika user dihapus |
| 20 | users | announcements | created_by | SET NULL | Set null jika user dihapus |
| 21 | users | audit_logs | user_id | SET NULL | Set null jika user dihapus |
| 22 | users | lecturers | user_id | RESTRICT | Delete dosen jika user dihapus |
| 23 | users | students | user_id | RESTRICT | Delete mhs jika user dihapus |

## 6.2 Cascade Rule Analysis

| Rule | Penggunaan | Alasan |
|---|---|---|
| **CASCADE** | semesters → academic_years | Semester harus dihapus jika tahun ajaran dihapus |
| **CASCADE** | academic_calendars → academic_years | Event harus dihapus jika tahun ajaran dihapus |
| **CASCADE** | notifications → users | Notifikasi harus dihapus jika user dihapus |
| **RESTRICT** | Hampir semua FK lain | Mencegah penghapusan data yang masih direferensikan |
| **SET NULL** | announcements → users | Pengumuman tetap ada meskipun user dihapus |
| **SET NULL** | audit_logs → users | Log tetap ada meskipun user dihapus |

## 6.3 Foreign Key Index

| Table | FK Column | Index Type | Alasan |
|---|---|---|---|
| users | role_id | Foreign Key Index | Join dengan roles |
| study_programs | faculty_id | Foreign Key Index | Join dengan faculties |
| courses | study_program_id | Foreign Key Index | Join dengan study_programs |
| lecturers | faculty_id | Foreign Key Index | Join dengan faculties |
| lecturers | study_program_id | Foreign Key Index | Join dengan study_programs |
| students | faculty_id | Foreign Key Index | Join dengan faculties |
| students | study_program_id | Foreign Key Index | Join dengan study_programs |
| semesters | academic_year_id | Foreign Key Index | Join dengan academic_years |
| schedules | course_id | Foreign Key Index | Join dengan courses |
| schedules | lecturer_id | Foreign Key Index | Join dengan lecturers |
| schedules | room_id | Foreign Key Index | Join dengan rooms |
| schedules | semester_id | Foreign Key Index | Join dengan semesters |
| exam_schedules | course_id | Foreign Key Index | Join dengan courses |
| exam_schedules | lecturer_id | Foreign Key Index | Join dengan lecturers |
| exam_schedules | room_id | Foreign Key Index | Join dengan rooms |
| exam_schedules | semester_id | Foreign Key Index | Join dengan semesters |
| rooms | building_id | Foreign Key Index | Join dengan buildings |
| academic_calendars | academic_year_id | Foreign Key Index | Join dengan academic_years |
| notifications | user_id | Foreign Key Index | Join dengan users |
| announcements | created_by | Foreign Key Index | Join dengan users |
| audit_logs | user_id | Foreign Key Index | Join dengan users |
| lecturers | user_id | Foreign Key Index | Join dengan users |
| students | user_id | Foreign Key Index | Join dengan users |

---

# 7. Relationship Analysis

## 7.1 One To One Relationships

| No | Parent | Child | FK Column | Alasan |
|---|---|---|---|---|
| 1 | users | lecturers | user_id | Satu user bisa jadi satu dosen |
| 2 | users | students | user_id | Satu user bisa jadi satu mahasiswa |

**Catatan**: Relasi ini bersifat **conditional** karena tidak semua user adalah dosen atau mahasiswa.

## 7.2 One To Many Relationships

| No | Parent | Child | FK Column | Alasan |
|---|---|---|---|---|
| 1 | roles | users | role_id | Satu role memiliki banyak user |
| 2 | faculties | study_programs | faculty_id | Satu fakultas memiliki banyak prodi |
| 3 | faculties | lecturers | faculty_id | Satu fakultas memiliki banyak dosen |
| 4 | faculties | students | faculty_id | Satu fakultas memiliki banyak mahasiswa |
| 5 | study_programs | courses | study_program_id | Satu prodi memiliki banyak MK |
| 6 | study_programs | lecturers | study_program_id | Satu prodi memiliki banyak dosen |
| 7 | study_programs | students | study_program_id | Satu prodi memiliki banyak mahasiswa |
| 8 | academic_years | semesters | academic_year_id | Satu tahun memiliki banyak semester |
| 9 | academic_years | academic_calendars | academic_year_id | Satu tahun memiliki banyak event |
| 10 | courses | schedules | course_id | Satu MK memiliki banyak jadwal |
| 11 | lecturers | schedules | lecturer_id | Satu dosen memiliki banyak jadwal |
| 12 | rooms | schedules | room_id | Satu ruangan memiliki banyak jadwal |
| 13 | semesters | schedules | semester_id | Satu semester memiliki banyak jadwal |
| 14 | courses | exam_schedules | course_id | Satu MK memiliki banyak ujian |
| 15 | lecturers | exam_schedules | lecturer_id | Satu dosen memiliki banyak ujian |
| 16 | rooms | exam_schedules | room_id | Satu ruangan memiliki banyak ujian |
| 17 | semesters | exam_schedules | semester_id | Satu semester memiliki banyak ujian |
| 18 | buildings | rooms | building_id | Satu gedung memiliki banyak ruangan |
| 19 | users | notifications | user_id | Satu user memiliki banyak notifikasi |
| 20 | users | announcements | created_by | Satu user membuat banyak pengumuman |
| 21 | users | audit_logs | user_id | Satu user memiliki banyak log |

## 7.3 Many To Many Relationships

| No | Entity A | Entity B | Pivot Table | Alasan |
|---|---|---|---|---|
| 1 | schedules | students | schedule_student | Satu jadwal untuk banyak mahasiswa, satu mahasiswa banyak jadwal |

**Catatan**: Relasi many-to-many ini diperlukan karena jadwal perkuliahan diikuti oleh banyak mahasiswa.

## 7.4 Weak Entity Relationships

| No | Weak Entity | Strong Entity | Alasan |
|---|---|---|---|
| 1 | semesters | academic_years | Semester tidak bermakna tanpa tahun ajaran |
| 2 | study_programs | faculties | Prodi tidak bermakna tanpa fakultas |
| 3 | rooms | buildings | Ruangan tidak bermakna tanpa gedung |

## 7.5 Associative Entity Relationships

| No | Entity A | Entity B | Associative | Alasan |
|---|---|---|---|---|
| 1 | schedules | students | schedule_student | Menyimpan relasi jadwal-mahasiswa |

---

# 8. Normalization Analysis

## 8.1 Unnormalized Form (UNF)

**Status**: Semua tabel telah dinormalisasi dari UNF ke 1NF.

Contoh sebelum normalisasi:
```
schedules (id, course_code, course_name, lecturer_name, room_name, ...)
```

Setelah normalisasi:
```
schedules (id, course_id, lecturer_id, room_id, ...)
courses (id, code, name, ...)
lecturers (id, name, ...)
rooms (id, name, ...)
```

## 8.2 First Normal Form (1NF)

**Status**: ✅ Semua tabel memenuhi 1NF

| Kriteria | Status | Keterangan |
|---|---|---|
| Setiap kolom memiliki atomic value | ✅ | Tidak ada multi-value dalam satu kolom |
| Setiap record unik | ✅ | Menggunakan primary key |
| Urutan record tidak penting | ✅ | Menggunakan id sebagai PK |
| Tidak ada repeating groups | ✅ | Data terpisah dalam tabel terpisah |

**Pengecualian**: Tabel `rooms.facilities` menggunakan JSON type untuk menyimpan daftar fasilitas. Ini disengaja karena:
1. Fasilitas bersifat variatif dan dinamis
2. Tidak memerlukan query berdasarkan individual facility
3. MySQL 8.x mendukung JSON type dengan indexing

## 8.3 Second Normal Form (2NF)

**Status**: ✅ Semua tabel memenuhi 2NF

| Kriteria | Status | Keterangan |
|---|---|---|
| Memenuhi 1NF | ✅ | - |
| Tidak ada partial dependency | ✅ | Semua non-key attribute bergantung pada seluruh PK |

**Analisis per tabel**:
- **users**: Semua kolom bergantung pada id (PK)
- **schedules**: Semua kolom bergantung pada id (PK)
- **courses**: Semua kolom bergantung pada id (PK)
- **rooms**: Semua kolom bergantung pada id (PK)

## 8.4 Third Normal Form (3NF)

**Status**: ✅ Semua tabel memenuhi 3NF

| Kriteria | Status | Keterangan |
|---|---|---|
| Memenuhi 2NF | ✅ | - |
| Tidak ada transitive dependency | ✅ | Semua non-key attribute hanya bergantung pada PK |

**Analisis per tabel**:
- **users**: role_id → role_name (dihilangkan, di-reference via FK)
- **courses**: study_program_id → study_program_name (dihapus, di-reference via FK)
- **rooms**: building_id → building_name (dihapus, di-reference via FK)
- **schedules**: course_id → course_name (dihapus, di-reference via FK)

## 8.5 Boyce-Codd Normal Form (BCNF)

**Status**: ✅ Semua tabel memenuhi BCNF

| Kriteria | Status | Keterangan |
|---|---|---|
| Memenuhi 3NF | ✅ | - |
| Setiap determinant adalah candidate key | ✅ | Tidak ada non-trivial functional dependency |

## 8.6 Pengecualian Normalisasi

| Tabel | Kolom | Alasan Pengecualian |
|---|---|---|
| rooms | facilities | JSON type untuk data fleksibel (AC, Proyektor, dll) |
| announcements | target_audience | JSON array untuk multiple target |
| notification | data | JSON untuk data tambahan |

**Alasan**: Pengecualian ini disengaja karena:
1. Data bersifat read-only (tidak perlu query individual)
2. MySQL 8.x mendukung JSON type dengan baik
3. Mengurangi jumlah tabel pivot
4. Performa lebih baik untuk read operation

---

# 9. Index Planning

## 9.1 Primary Index

| Table | PK Column | Index Type | Alasan |
|---|---|---|---|
| users | id | Primary | Standard |
| roles | id | Primary | Standard |
| faculties | id | Primary | Standard |
| study_programs | id | Primary | Standard |
| academic_years | id | Primary | Standard |
| semesters | id | Primary | Standard |
| courses | id | Primary | Standard |
| buildings | id | Primary | Standard |
| rooms | id | Primary | Standard |
| lecturers | id | Primary | Standard |
| students | id | Primary | Standard |
| schedules | id | Primary | Standard |
| academic_calendars | id | Primary | Standard |
| exam_schedules | id | Primary | Standard |
| announcements | id | Primary | Standard |
| notifications | id | Primary | Standard |
| system_settings | id | Primary | Standard |
| audit_logs | id | Primary | Standard |

## 9.2 Unique Index

| Table | Column | Alasan |
|---|---|---|
| users | email | Email harus unik |
| users | nidn | NIDN harus unik (nullable) |
| users | nim | NIM harus unik (nullable) |
| roles | name | Nama role harus unik |
| roles | slug | Slug harus unik |
| faculties | code | Kode fakultas harus unik |
| study_programs | code | Kode prodi harus unik |
| academic_years | name | Nama tahun ajaran harus unik |
| courses | code | Kode MK harus unik |
| buildings | name | Nama gedung harus unik |
| buildings | code | Kode gedung harus unik |
| rooms | code | Kode ruangan harus unik |
| lecturers | nidn | NIDN harus unik |
| lecturers | email | Email harus unik |
| students | nim | NIM harus unik |
| students | email | Email harus unik |
| system_settings | key | Key pengaturan harus unik |

## 9.3 Composite Index

| Table | Columns | Alasan |
|---|---|---|
| schedules | (semester_id, day, start_time) | Query jadwal per hari |
| schedules | (room_id, day, start_time) | Cek bentrok ruangan |
| schedules | (lecturer_id, day, start_time) | Cek bentrok dosen |
| schedules | (semester_id, course_id) | Filter jadwal per MK |
| exam_schedules | (semester_id, exam_type, period) | Filter ujian per periode |
| exam_schedules | (room_id, date, start_time) | Cek bentrok ruangan ujian |
| courses | (study_program_id, semester_number) | Filter MK per prodi |
| study_programs | (faculty_id, code) | Filter prodi per fakultas |
| notifications | (user_id, read_at) | Notifikasi belum dibaca |
| audit_logs | (user_id, created_at) | Log per user |

## 9.4 Search Index

| Table | Columns | Alasan |
|---|---|---|
| schedules | day | Filter berdasarkan hari |
| schedules | status | Filter berdasarkan status |
| rooms | type | Filter berdasarkan tipe |
| rooms | status | Filter berdasarkan status |
| announcements | category | Filter berdasarkan kategori |
| announcements | priority | Filter berdasarkan prioritas |
| announcements | status | Filter berdasarkan status |
| courses | status | Filter berdasarkan status |
| exam_schedules | exam_type | Filter berdasarkan tipe ujian |
| exam_schedules | period | Filter berdasarkan periode |
| exam_schedules | status | Filter berdasarkan status |

## 9.5 Foreign Key Index

| Table | Column | Alasan |
|---|---|---|
| users | role_id | Join dengan roles |
| study_programs | faculty_id | Join dengan faculties |
| courses | study_program_id | Join dengan study_programs |
| lecturers | faculty_id | Join dengan faculties |
| lecturers | study_program_id | Join dengan study_programs |
| students | faculty_id | Join dengan faculties |
| students | study_program_id | Join dengan study_programs |
| semesters | academic_year_id | Join dengan academic_years |
| schedules | course_id | Join dengan courses |
| schedules | lecturer_id | Join dengan lecturers |
| schedules | room_id | Join dengan rooms |
| schedules | semester_id | Join dengan semesters |
| exam_schedules | course_id | Join dengan courses |
| exam_schedules | lecturer_id | Join dengan lecturers |
| exam_schedules | room_id | Join dengan rooms |
| exam_schedules | semester_id | Join dengan semesters |
| rooms | building_id | Join dengan buildings |
| academic_calendars | academic_year_id | Join dengan academic_years |
| notifications | user_id | Join dengan users |
| announcements | created_by | Join dengan users |
| audit_logs | user_id | Join dengan users |
| lecturers | user_id | Join dengan users |
| students | user_id | Join dengan users |

---

# 10. Constraint Planning

## 10.1 Primary Key Constraints

Semua tabel memiliki PRIMARY KEY constraint pada kolom `id`.

## 10.2 Foreign Key Constraints

| Table | Column | References | ON DELETE | ON UPDATE |
|---|---|---|---|---|
| users | role_id | roles.id | RESTRICT | CASCADE |
| study_programs | faculty_id | faculties.id | RESTRICT | CASCADE |
| courses | study_program_id | study_programs.id | RESTRICT | CASCADE |
| lecturers | faculty_id | faculties.id | RESTRICT | CASCADE |
| lecturers | study_program_id | study_programs.id | RESTRICT | CASCADE |
| students | faculty_id | faculties.id | RESTRICT | CASCADE |
| students | study_program_id | study_programs.id | RESTRICT | CASCADE |
| semesters | academic_year_id | academic_years.id | CASCADE | CASCADE |
| schedules | course_id | courses.id | RESTRICT | CASCADE |
| schedules | lecturer_id | lecturers.id | RESTRICT | CASCADE |
| schedules | room_id | rooms.id | RESTRICT | CASCADE |
| schedules | semester_id | semesters.id | RESTRICT | CASCADE |
| exam_schedules | course_id | courses.id | RESTRICT | CASCADE |
| exam_schedules | lecturer_id | lecturers.id | RESTRICT | CASCADE |
| exam_schedules | room_id | rooms.id | RESTRICT | CASCADE |
| exam_schedules | semester_id | semesters.id | RESTRICT | CASCADE |
| rooms | building_id | buildings.id | RESTRICT | CASCADE |
| academic_calendars | academic_year_id | academic_years.id | CASCADE | CASCADE |
| notifications | user_id | users.id | CASCADE | CASCADE |
| announcements | created_by | users.id | SET NULL | CASCADE |
| audit_logs | user_id | users.id | SET NULL | CASCADE |
| lecturers | user_id | users.id | RESTRICT | CASCADE |
| students | user_id | users.id | RESTRICT | CASCADE |

## 10.3 Unique Constraints

| Table | Columns | Alasan |
|---|---|---|
| users | email | Email harus unik |
| users | (nidn) WHERE nidn IS NOT NULL | NIDN unik untuk dosen |
| users | (nim) WHERE nim IS NOT NULL | NIM unik untuk mahasiswa |
| roles | name | Nama role unik |
| roles | slug | Slug unik |
| faculties | code | Kode fakultas unik |
| study_programs | code | Kode prodi unik |
| academic_years | name | Nama tahun unik |
| courses | code | Kode MK unik |
| buildings | name | Nama gedung unik |
| buildings | code | Kode gedung unik |
| rooms | code | Kode ruangan unik |
| lecturers | nidn | NIDN unik |
| lecturers | email | Email unik |
| students | nim | NIM unik |
| students | email | Email unik |
| system_settings | key | Key unik |

## 10.4 Check Constraints

| Table | Column | Check | Alasan |
|---|---|---|---|
| users | email | LIKE '%@%' | Format email |
| users | password | LENGTH >= 8 | Password minimal 8 karakter |
| study_programs | degree | IN ('S1','S2','S3') | Jenjang valid |
| academic_years | end_date | > start_date | Tanggal akhir > mulai |
| semesters | end_date | > start_date | Tanggal akhir > mulai |
| semesters | number | IN (1, 2) | Nomor semester valid |
| courses | semester_number | BETWEEN 1 AND 8 | Semester 1-8 |
| courses | credit | BETWEEN 1 AND 6 | SKS 1-6 |
| rooms | capacity | > 0 | Kapasitas > 0 |
| rooms | floor | > 0 | Lantai > 0 |
| schedules | end_time | > start_time | Jam selesai > mulai |
| exam_schedules | end_time | > start_time | Jam selesai > mulai |

## 10.5 Default Values

| Table | Column | Default | Alasan |
|---|---|---|---|
| users | is_active | true | User aktif secara default |
| users | avatar | NULL | Avatar opsional |
| users | phone | NULL | Telepon opsional |
| users | nidn | NULL | NIDN hanya untuk dosen |
| users | nim | NULL | NIM hanya untuk mahasiswa |
| users | last_login_at | NULL | Belum login |
| study_programs | degree | 'S1' | Default S1 |
| study_programs | is_active | true | Prodi aktif |
| academic_years | is_active | false | Non-aktif default |
| semesters | is_active | false | Non-aktif default |
| courses | status | 'Aktif' | MK aktif |
| buildings | is_active | true | Gedung aktif |
| rooms | floor | 1 | Lantai 1 default |
| rooms | type | 'Kelas' | Tipe kelas |
| rooms | status | 'Tersedia' | Tersedia default |
| rooms | is_active | true | Ruangan aktif |
| rooms | facilities | NULL | Fasilitas opsional |
| lecturers | is_active | true | Dosen aktif |
| students | semester | 1 | Semester 1 default |
| students | is_active | true | Mahasiswa aktif |
| schedules | status | 'Aktif' | Jadwal aktif |
| schedules | notes | NULL | Catatan opsional |
| exam_schedules | participants | 0 | Peserta 0 |
| exam_schedules | status | 'Terjadwal' | Status terjadwal |
| announcements | priority | 'Normal' | Prioritas normal |
| announcements | status | 'Draft' | Draft default |
| announcements | published_at | NULL | Belum dipublikasi |
| system_settings | group | 'general' | Group general |
| system_settings | value | NULL | Nilai opsional |

## 10.6 Not Null Constraints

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

---

# 11. Audit Strategy

## 11.1 Timestamp Columns

| Table | created_at | updated_at | deleted_at | Alasan |
|---|---|---|---|---|
| users | ✅ | ✅ | ✅ | Track user changes |
| roles | ✅ | ✅ | ❌ | Static data |
| faculties | ✅ | ✅ | ✅ | Track changes |
| study_programs | ✅ | ✅ | ✅ | Track changes |
| academic_years | ✅ | ✅ | ❌ | Tidak perlu soft delete |
| semesters | ✅ | ✅ | ❌ | Tidak perlu soft delete |
| courses | ✅ | ✅ | ✅ | Track changes |
| buildings | ✅ | ✅ | ✅ | Track changes |
| rooms | ✅ | ✅ | ✅ | Track changes |
| lecturers | ✅ | ✅ | ✅ | Track changes |
| students | ✅ | ✅ | ✅ | Track changes |
| schedules | ✅ | ✅ | ✅ | Track changes |
| academic_calendars | ✅ | ✅ | ✅ | Track changes |
| exam_schedules | ✅ | ✅ | ✅ | Track changes |
| announcements | ✅ | ✅ | ✅ | Track changes |
| notifications | ✅ | ✅ | ❌ | Tidak perlu soft delete |
| system_settings | ✅ | ✅ | ❌ | Tidak perlu soft delete |
| audit_logs | ✅ | ❌ | ❌ | Log append-only |

## 11.2 Created/Updated By

| Table | created_by | updated_by | deleted_by | Alasan |
|---|---|---|---|---|
| users | ✅ | ✅ | ✅ | Audit trail |
| schedules | ✅ | ✅ | ✅ | Audit trail |
| announcements | ✅ | ✅ | ✅ | Audit trail |
| system_settings | ✅ | ✅ | ❌ | Audit trail |

## 11.3 Audit Log Strategy

| Aspek | Strategi |
|---|---|
| **Tabel** | audit_logs |
| **Operasi** | CREATE, UPDATE, DELETE |
| **Data Tersimpan** | user_id, action, entity_type, entity_id, old_values, new_values, ip_address, user_agent |
| **Retention** | 90 hari |
| **Index** | (user_id, created_at), (entity_type, entity_id) |

---

# 12. Soft Delete Strategy

## 12.1 Tabel dengan Soft Delete

| Table | Alasan Soft Delete |
|---|---|
| users | User tidak boleh dihapus permanen karena terkait banyak data |
| faculties | Data referensi yang mungkin masih direferensikan |
| study_programs | Data referensi yang mungkin masih direferensikan |
| courses | Data referensi jadwal |
| buildings | Data referensi ruangan |
| rooms | Data referensi jadwal |
| lecturers | Data referensi jadwal |
| students | Data referensi jadwal |
| schedules | Data historis jadwal |
| academic_calendars | Data historis event |
| exam_schedules | Data historis ujian |
| announcements | Data historis pengumuman |

## 12.2 Tabel Tanpa Soft Delete

| Table | Alasan Tanpa Soft Delete |
|---|---|
| roles | Data konfigurasi statis |
| academic_years | Data tahun ajaran (historis) |
| semesters | Data semester (historis) |
| notifications | Data notifikasi (ephemeral) |
| system_settings | Data pengaturan |
| audit_logs | Data log (append-only) |

---

# 13. Data Retention

## 13.1 Data Permanen

| Table | Retention | Alasan |
|---|---|---|
| roles | Selamanya | Data konfigurasi |
| faculties | Selamanya | Data referensi |
| study_programs | Selamanya | Data referensi |
| academic_years | Selamanya | Data historis |
| semesters | Selamanya | Data historis |
| courses | Selamanya | Data referensi kurikulum |

## 13.2 Data Arsip

| Table | Retention | Alasan |
|---|---|---|
| schedules | Selamanya (soft deleted) | Data historis jadwal |
| exam_schedules | Selamanya (soft deleted) | Data historis ujian |
| announcements | Selamanya (soft deleted) | Data historis pengumuman |

## 13.3 Data Sementara

| Table | Retention | Alasan |
|---|---|---|
| notifications | 90 hari | Data notifikasi bersifat sementara |

## 13.4 Data Log

| Table | Retention | Alasan |
|---|---|---|
| audit_logs | 90 hari | Log aktivitas (rotasi) |

---

# 14. Backup Strategy

## 14.1 Backup Harian

| Aspek | Strategi |
|---|---|
| **Waktu** | 02:00 WIB |
| **Jenis** | Full Backup |
| **Retensi** | 7 hari |
| **Metode** | mysqldump / MySQL Enterprise Backup |
| **Penyimpanan** | Local + Cloud Storage |

## 14.2 Backup Mingguan

| Aspek | Strategi |
|---|---|
| **Waktu** | Minggu 03:00 WIB |
| **Jenis** | Full Backup |
| **Retensi** | 4 minggu |
| **Penyimpanan** | Cloud Storage |

## 14.3 Backup Bulanan

| Aspek | Strategi |
|---|---|
| **Waktu** | Tanggal 1 03:00 WIB |
| **Jenis** | Full Backup + Binary Log |
| **Retensi** | 12 bulan |
| **Penyimpanan** | Cloud Storage + Offline |

## 14.4 Restore Strategy

| Skenario | Strategi |
|---|---|
| **Database Corruption** | Restore dari backup terakhir + replay binary log |
| **Human Error** | Point-in-time recovery menggunakan binary log |
| **Hardware Failure** | Restore dari backup terbaru |
| **Disaster Recovery** | Restore dari off-site backup |

---

# 15. Database Security

## 15.1 Privilege Management

| User | Privilege | Database |
|---|---|---|
| **app_user** | SELECT, INSERT, UPDATE, DELETE | smart_academic |
| **app_readonly** | SELECT | smart_academic |
| **backup_user** | SELECT, LOCK TABLES, SHOW VIEW | smart_academic |
| **root** | ALL PRIVILEGES | * |

## 15.2 Encryption

| Aspek | Strategi |
|---|---|
| **Data at Rest** | MySQL Transparent Data Encryption (TDE) |
| **Data in Transit** | SSL/TLS Connection |
| **Sensitive Data** | password di-hash menggunakan bcrypt |

## 15.3 Sensitive Data Handling

| Column | Strategi |
|---|---|
| users.password | Bcrypt hash (cost=12) |
| users.email | Tidak di-encrypt (bukan PII sensitif) |
| users.phone | Tidak di-encrypt |

## 15.4 Password Policy

| Aspek | Kebijakan |
|---|---|
| **Minimum Length** | 8 karakter |
| **Complexity** | Huruf + Angka |
| **Storage** | Bcrypt hash |
| **Expiration** | Tidak diwajibkan |

## 15.5 Audit Trail

| Aspek | Strategi |
|---|---|
| **Tabel** | audit_logs |
| **Data** | user_id, action, entity, old/new values, IP, user_agent |
| **Retention** | 90 hari |
| **Index** | (user_id, created_at), (entity_type, entity_id) |

---

# 16. Database Performance

## 16.1 Expected Record Count

| Table | Initial | Year 1 | Year 3 | Year 5 |
|---|---|---|---|---|
| users | 100 | 500 | 2.000 | 5.000 |
| roles | 4 | 4 | 4 | 4 |
| faculties | 8 | 10 | 12 | 15 |
| study_programs | 20 | 30 | 40 | 50 |
| academic_years | 1 | 3 | 6 | 10 |
| semesters | 2 | 6 | 12 | 20 |
| courses | 100 | 200 | 400 | 500 |
| buildings | 5 | 8 | 12 | 20 |
| rooms | 20 | 40 | 70 | 100 |
| lecturers | 50 | 100 | 150 | 200 |
| students | 500 | 1.500 | 3.000 | 5.000 |
| schedules | 500 | 1.000 | 1.500 | 2.000 |
| exam_schedules | 200 | 500 | 700 | 800 |
| announcements | 50 | 200 | 400 | 500 |
| notifications | 1.000 | 5.000 | 10.000 | 10.000 |
| audit_logs | 1.000 | 10.000 | 50.000 | 100.000 |

## 16.2 Scalability Consideration

| Aspek | Strategi |
|---|---|
| **Vertical Scaling** | MySQL 8.x mendukung hingga 64 CPU, 512GB RAM |
| **Horizontal Scaling** | Read replica untuk query read-heavy |
| **Partitioning** | audit_logs bisa dipartisi per bulan |
| **Archiving** | Data > 3 tahun bisa diarsipkan |

## 16.3 Optimization Strategy

| Aspek | Strategi |
|---|---|
| **Query Cache** | MySQL Query Cache / Application Cache |
| **Connection Pooling** | Laravel Database Connection Pooling |
| **Eager Loading** | Gunakan eager loading untuk relasi |
| **Selective Fields** | Pilih hanya kolom yang dibutuhkan |
| **Pagination** | Gunakan pagination untuk dataset besar |

## 16.4 Performance Monitoring

| Metrik | Threshold | Action |
|---|---|---|
| **Query Time** | > 1 detik | Optimize query / add index |
| **Connections** | > 80% | Scale up / connection pooling |
| **Slow Queries** | > 10/jam | Analyze dan optimize |
| **Table Size** | > 1GB | Consider partitioning |

---

# 17. Database Naming Convention

## 17.1 Table Naming

| Aturan | Contoh | Keterangan |
|---|---|---|
| **Snake Case** | study_programs | Huruf kecil dengan underscore |
| **Plural** | users, schedules | Nama tabel jamak |
| **Pivot Table** | schedule_student | alphabetically ordered |

## 17.2 Column Naming

| Aturan | Contoh | Keterangan |
|---|---|---|
| **Snake Case** | study_program_id | Huruf kecil dengan underscore |
| **Foreign Key** | {table}_id | Contoh: role_id, faculty_id |
| **Boolean** | is_active, is_default | Awalan is_ |
| **Timestamp** | created_at, updated_at | Akhiran _at |
| **Soft Delete** | deleted_at | Kolom soft delete |

## 17.3 Index Naming

| Tipe | Contoh | Keterangan |
|---|---|---|
| **Primary** | users_id_primary | {table}_{column}_primary |
| **Unique** | users_email_unique | {table}_{column}_unique |
| **Index** | schedules_semester_id_index | {table}_{column}_index |
| **Foreign Key** | schedules_course_id_foreign | {table}_{column}_foreign |
| **Composite** | schedules_semester_day_start_index | {table}_{columns}_index |

## 17.4 Constraint Naming

| Tipe | Contoh | Keterangan |
|---|---|---|
| **Primary Key** | users_pkey | {table}_pkey |
| **Foreign Key** | users_role_id_fkey | {table}_{column}_fkey |
| **Unique** | users_email_unique | {table}_{column}_unique |
| **Check** | courses_credit_check | {table}_{column}_check |

---

# 18. Traceability Matrix

## 18.1 Table - FR Traceability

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

## 18.2 Table - User Story Traceability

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

## 18.3 Table - Use Case Traceability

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

## 18.4 Table - Activity Flow Traceability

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

## 18.5 Table - Sequence Traceability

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

## 18.6 Table - Domain Entity Traceability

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

---

# 19. Ringkasan

## 19.1 Statistik

| Aspek | Jumlah |
|---|---|
| **Total Candidate Entity** | 18 |
| **Total Candidate Table** | 18 |
| **Total Primary Key** | 18 |
| **Total Foreign Key** | 23 |
| **Total Unique Constraint** | 17 |
| **Total Check Constraint** | 12 |
| **Total Default Value** | 30 |
| **Total Index** | 48 |

## 19.2 Distribusi Tabel per Domain

| Domain | Tabel | Jumlah |
|---|---|---|
| User Management | users, roles | 2 |
| Academic Structure | faculties, study_programs, academic_years, semesters | 4 |
| Academic | courses, lecturers, students | 3 |
| Scheduling | buildings, rooms, schedules | 3 |
| Calendar | academic_calendars | 1 |
| Examination | exam_schedules | 1 |
| Communication | announcements, notifications | 2 |
| Settings | system_settings | 1 |
| Audit | audit_logs | 1 |
| **Total** | | **18** |

## 19.3 Estimasi Ukuran Database

| Aspek | Estimasi |
|---|---|
| **Total Record (Year 1)** | ~15.000 |
| **Total Record (Year 5)** | ~35.000 |
| **Ukuran Data (Year 1)** | ~50 MB |
| **Ukuran Data (Year 5)** | ~500 MB |
| **Ukuran Index** | ~20% dari data |

---

# 20. Referensi Dokumen

| No | Dokumen | Versi | Tanggal | Penulis |
|---|---|---|---|---|
| 1 | PRD_Smart_Academic_Scheduling.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 2 | SRS_Smart_Academic_Scheduling.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 3 | user-stories.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 4 | use-case-specification.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 5 | activity-flow-specification.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 6 | sequence-diagram-specification.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 7 | domain-model-class-specification.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |

---

# 21. Change Log

| Tanggal | Versi | Deskripsi Perubahan | Kategori | Impact Analysis |
|---|---|---|---|---|
| 23 Juli 2026 | 1.0 | Initial Document Creation - 18 Tabel, 23 FK | Pembuatan | - |

---

# 22. Version History

| Tanggal | Versi | Penulis | Deskripsi | Status |
|---|---|---|---|---|
| 23 Juli 2026 | 1.0 | Tim Analis Sistem | Initial Database Requirement Analysis | Final |

---

*Dokumen ini disusun berdasarkan seluruh Project Knowledge Base sebagai sumber kebenaran utama.*

*Dokumen ini menggunakan prinsip Normalization, Database Design Best Practice, dan Laravel Convention.*
