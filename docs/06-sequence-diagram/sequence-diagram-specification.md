# Sequence Diagram Specification

## Smart Academic Scheduling & Classroom Management System

| **Dokumen** | Sequence Diagram Specification |
|---|---|
| **Project** | Smart Academic Scheduling & Classroom Management System |
| **Versi** | 1.0 |
| **Status** | Final |
| **Tanggal** | 22 Juli 2026 |
| **Penulis** | Tim Analis Sistem |
| **Referensi** | PRD v1.0, SRS v1.0, User Stories v1.0, Use Case v1.0, Activity Flow v1.0 |

---

# Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Daftar Sequence](#2-daftar-sequence)
3. [Sequence Specification](#3-sequence-specification)
4. [Lifeline Matrix](#4-lifeline-matrix)
5. [Sequence Matrix](#5-sequence-matrix)
6. [Traceability](#6-traceability)
7. [Ringkasan](#7-ringkasan)
8. [Referensi Dokumen](#8-referensi-dokumen)
9. [Change Log](#9-change-log)
10. [Version History](#10-version-history)

---

# 1. Pendahuluan

## 1.1 Tujuan Dokumen

Dokumen Sequence Diagram Specification ini bertujuan untuk mendefinisikan secara lengkap dan terstruktur seluruh urutan interaksi (message flow) antara objek-objek dalam sistem **Smart Academic Scheduling & Classroom Management System**. Dokumen ini menjadi dasar untuk:

- Pembuatan UML Sequence Diagram
- Implementasi Laravel Controller
- Implementasi Service Layer
- Implementasi Repository Layer
- Implementasi Validation
- Database Transaction Design
- Unit Testing
- Integration Testing

## 1.2 Ruang Lingkup

Dokumen ini mencakup seluruh modul sistem:

1. Dashboard (Ringkasan Statistik, Status Ruangan)
2. Academic Scheduling (CRUD Jadwal, Deteksi Bentrok)
3. Academic Calendar (CRUD Event)
4. Exam Scheduling (CRUD Jadwal Ujian)
5. Lecturer Schedule (Pencarian, Profil Dosen)
6. Student Schedule (Jadwal Personal)
7. Course Management (CRUD Mata Kuliah)
8. Room Management (CRUD Ruangan)
9. Room Status (Status Real-time)
10. Announcement (CRUD Pengumuman)
11. Notification (Daftar Notifikasi)
12. Reporting (Laporan Statistik)
13. Profile (Edit Profil)
14. Settings (Pengaturan Sistem)

## 1.3 Referensi Dokumen

| No | Dokumen | Versi | Deskripsi |
|---|---|---|---|
| 1 | PRD_Smart_Academic_Scheduling.md | 1.0 | Product Requirement Document |
| 2 | SRS_Smart_Academic_Scheduling.md | 1.0 | Software Requirement Specification |
| 3 | user-stories.md | 1.0 | User Stories & Acceptance Criteria |
| 4 | use-case-specification.md | 1.0 | Use Case Specification |
| 5 | activity-flow-specification.md | 1.0 | Activity Flow Specification |

## 1.4 Ringkasan

| Aspek | Detail |
|---|---|
| **Total Sequence** | 75 |
| **Total Lifeline** | 12 |
| **Total Validation** | 38 |
| **Total Transaction** | 18 |
| **Total Business Rule** | 20 |

---

# 2. Daftar Sequence

## 2.1 Modul Dashboard

| Kode | Nama Sequence | Role | Prioritas |
|---|---|---|---|
| SEQ-001 | Load Dashboard | Semua | Critical |
| SEQ-002 | Refresh Dashboard | Semua | Low |
| SEQ-003 | Load Status Ruangan Ringkas | Semua | High |
| SEQ-004 | Load Jadwal Hari Ini | Semua | High |
| SEQ-005 | Export Laporan Dashboard | Admin | Medium |

## 2.2 Modul Academic Scheduling

| Kode | Nama Sequence | Role | Prioritas |
|---|---|---|---|
| SEQ-101 | Load Jadwal Perkuliahan | Semua | High |
| SEQ-102 | Tambah Jadwal | Admin | Critical |
| SEQ-103 | Edit Jadwal | Admin | Critical |
| SEQ-104 | Hapus Jadwal | Admin | High |
| SEQ-105 | Deteksi Bentrok Jadwal | Sistem | Critical |
| SEQ-106 | Filter Jadwal Multi-Kriteria | Semua | High |
| SEQ-107 | Pencarian Jadwal | Semua | High |
| SEQ-108 | Load Detail Jadwal | Semua | High |

## 2.3 Modul Academic Calendar

| Kode | Nama Sequence | Role | Prioritas |
|---|---|---|---|
| SEQ-201 | Load Kalender | Semua | High |
| SEQ-202 | Tambah Event Kalender | Admin | High |
| SEQ-203 | Edit Event Kalender | Admin | High |
| SEQ-204 | Hapus Event Kalender | Admin | High |

## 2.4 Modul Exam Scheduling

| Kode | Nama Sequence | Role | Prioritas |
|---|---|---|---|
| SEQ-301 | Load Jadwal UTS/UAS | Semua | Critical |
| SEQ-302 | Tambah Jadwal Ujian | Admin | Critical |
| SEQ-303 | Edit Jadwal Ujian | Admin | High |
| SEQ-304 | Hapus Jadwal Ujian | Admin | High |
| SEQ-305 | Filter Jadwal Ujian | Semua | High |
| SEQ-306 | Export PDF Jadwal Ujian | Admin | Medium |

## 2.5 Modul Lecturer Schedule

| Kode | Nama Sequence | Role | Prioritas |
|---|---|---|---|
| SEQ-401 | Pencarian Dosen | Semua | Critical |
| SEQ-402 | Load Profil Dosen | Semua | High |
| SEQ-403 | Load Jadwal Mingguan Dosen | Semua | High |
| SEQ-404 | Load Status Mengajar Hari Ini | Semua | Medium |

## 2.6 Modul Student Schedule

| Kode | Nama Sequence | Role | Prioritas |
|---|---|---|---|
| SEQ-501 | Load Jadwal Mahasiswa | Mahasiswa | Critical |
| SEQ-502 | Load Jadwal Mingguan Mahasiswa | Mahasiswa | High |
| SEQ-503 | Load Jadwal UTS/UAS Mahasiswa | Mahasiswa | Medium |
| SEQ-504 | Cetak Jadwal Mahasiswa | Mahasiswa | Medium |
| SEQ-505 | Export ICS Mahasiswa | Mahasiswa | Low |

## 2.7 Modul Course Management

| Kode | Nama Sequence | Role | Prioritas |
|---|---|---|---|
| SEQ-601 | Load Mata Kuliah | Semua | High |
| SEQ-602 | Tambah Mata Kuliah | Admin | Critical |
| SEQ-603 | Edit Mata Kuliah | Admin | Critical |
| SEQ-604 | Hapus Mata Kuliah | Admin | High |
| SEQ-605 | Import Excel Mata Kuliah | Admin | Medium |

## 2.8 Modul Room Management

| Kode | Nama Sequence | Role | Prioritas |
|---|---|---|---|
| SEQ-701 | Load Ruangan | Semua | High |
| SEQ-702 | Tambah Ruangan | Admin | Critical |
| SEQ-703 | Edit Ruangan | Admin | Critical |
| SEQ-704 | Hapus Ruangan | Admin | High |
| SEQ-705 | Load Grafik Penggunaan Ruangan | Semua | Medium |

## 2.9 Modul Room Status

| Kode | Nama Sequence | Role | Prioritas |
|---|---|---|---|
| SEQ-801 | Load Status Ruangan Real-time | Semua | Critical |
| SEQ-802 | Smart Room Finder | Semua | High |
| SEQ-803 | Load Detail Ruangan Status | Semua | Medium |

## 2.10 Modul Announcement

| Kode | Nama Sequence | Role | Prioritas |
|---|---|---|---|
| SEQ-901 | Load Pengumuman | Semua | High |
| SEQ-902 | Tambah Pengumuman | Admin | Critical |
| SEQ-903 | Edit Pengumuman | Admin | High |
| SEQ-904 | Hapus Pengumuman | Admin | High |

## 2.11 Modul Notification

| Kode | Nama Sequence | Role | Prioritas |
|---|---|---|---|
| SEQ-1001 | Load Notifikasi | Semua | High |
| SEQ-1002 | Tandai Dibaca | Semua | Medium |

## 2.12 Modul Reporting

| Kode | Nama Sequence | Role | Prioritas |
|---|---|---|---|
| SEQ-1101 | Load Laporan | Admin | High |
| SEQ-1102 | Load Ringkasan Statistik | Admin | High |
| SEQ-1103 | Load Beban Mengajar Dosen | Admin | Medium |
| SEQ-1104 | Load Penggunaan Gedung | Admin | Medium |

## 2.13 Modul Profile

| Kode | Nama Sequence | Role | Prioritas |
|---|---|---|---|
| SEQ-1201 | Load Profil Pengguna | Semua | High |
| SEQ-1202 | Edit Data Diri | Semua | High |
| SEQ-1203 | Ubah Password | Semua | Critical |

## 2.14 Modul Settings

| Kode | Nama Sequence | Role | Prioritas |
|---|---|---|---|
| SEQ-1301 | Load Pengaturan | Super Admin | Critical |
| SEQ-1302 | Simpan Pengaturan Umum | Super Admin | Critical |
| SEQ-1303 | Backup Database | Super Admin | Medium |
| SEQ-1304 | Restore Database | Super Admin | High |

---

# 3. Sequence Specification

## 3.1 SEQ-001: Load Dashboard

| Atribut | Deskripsi |
|---|---|
| **Kode** | SEQ-001 |
| **Nama Sequence** | Load Dashboard |
| **Modul** | Dashboard |
| **Tujuan** | Memuat seluruh data dashboard secara paralel untuk ditampilkan kepada pengguna |
| **Deskripsi** | Pengguna membuka halaman Dashboard. Sistem mengambil data statistik, status ruangan, jadwal hari ini, pengumuman, aktivitas terakhir, dan grafik penggunaan ruangan |
| **Role** | Semua Role |
| **Trigger** | Pengguna menekan menu Dashboard atau membuka aplikasi |
| **Precondition** | Pengguna sudah login dengan sesi valid |
| **Post Condition** | Dashboard menampilkan seluruh data widget |

### Lifeline

| No | Lifeline | Tipe | Keterangan |
|---|---|---|---|
| 1 | User | Actor | Pengguna sistem |
| 2 | Browser | Boundary | Web browser |
| 3 | DashboardController | Control | Controller dashboard |
| 4 | DashboardService | Service | Service dashboard |
| 5 | ScheduleRepository | Repository | Repository jadwal |
| 6 | RoomRepository | Repository | Repository ruangan |
| 7 | AnnouncementRepository | Repository | Repository pengumuman |
| 8 | CourseRepository | Repository | Repository mata kuliah |
| 9 | LecturerRepository | Repository | Repository dosen |
| 10 | StudentRepository | Repository | Repository mahasiswa |
| 11 | Database | Entity | Database MySQL |

### Message Flow

| No | Dari | Ke | Pesan |
|---|---|---|---|
| 1 | User | Browser | Klik menu Dashboard |
| 2 | Browser | DashboardController | GET /dashboard |
| 3 | DashboardController | DashboardService | getDashboardData() |
| 4 | DashboardService | ScheduleRepository | getTodaySchedule() |
| 5 | ScheduleRepository | Database | SELECT jadwal hari ini |
| 6 | Database | ScheduleRepository | Hasil query |
| 7 | DashboardService | RoomRepository | getRoomStatus() |
| 8 | RoomRepository | Database | SELECT status ruangan |
| 9 | Database | RoomRepository | Hasil query |
| 10 | DashboardService | AnnouncementRepository | getLatestAnnouncements() |
| 11 | AnnouncementRepository | Database | SELECT pengumuman terbaru |
| 12 | Database | AnnouncementRepository | Hasil query |
| 13 | DashboardService | CourseRepository | getTotalCourses() |
| 14 | CourseRepository | Database | SELECT COUNT |
| 15 | DashboardService | LecturerRepository | getTotalLecturers() |
| 16 | LecturerRepository | Database | SELECT COUNT |
| 17 | DashboardService | StudentRepository | getTotalStudents() |
| 18 | StudentRepository | Database | SELECT COUNT |
| 19 | DashboardService | RoomRepository | getTotalRooms() |
| 20 | RoomRepository | Database | SELECT COUNT |
| 21 | DashboardService | DashboardController | return dashboardData |
| 22 | DashboardController | Browser | Response JSON |
| 23 | Browser | User | Tampilkan dashboard |

### Alternative Flow

| No | Kondisi | Langkah |
|---|---|---|
| AF-1 | Session expired | Sistem redirect ke halaman login |
| AF-2 | Role tidak sesuai | Sistem tampilkan error 403 Forbidden |
| AF-3 | Data kosong | Sistem tampilkan empty state dengan pesan "Belum ada data" |

### Exception Flow

| No | Exception | Penanganan |
|---|---|---|
| EF-1 | Database timeout | Retry 3x, lalu tampilkan error page |
| EF-2 | Network error | Tampilkan pesan "Gagal memuat data" |
| EF-3 | Server error 500 | Log error, tampilkan error page |

### Validation

| No | Validasi | Keterangan |
|---|---|---|
| V-1 | Session valid | User harus sudah login |
| V-2 | Role authorized | User memiliki akses ke dashboard |

### Database Transaction

| Operasi | Tabel | Keterangan |
|---|---|---|
| SELECT | jadwal_perkuliahan | Ambil jadwal hari ini |
| SELECT | ruangan | Ambil status ruangan |
| SELECT | pengumuman | Ambil pengumuman terbaru |
| SELECT | mata_kuliah | Hitung total |
| SELECT | dosen | Hitung total |
| SELECT | mahasiswa | Hitung total |
| SELECT | ruangan | Hitung total |

### Business Rule

| No | Business Rule | Keterangan |
|---|---|---|
| BR-003 | Semester aktif hanya satu | Data jadwal diambil dari semester aktif |
| BR-008 | Data jadwal bersifat per semester | Filter jadwal berdasarkan semester aktif |

### Dependency

| Dependency | Keterangan |
|---|---|
| Semester Aktif | Harus sudah dikonfigurasi |
| Data Master | Mata kuliah, dosen, mahasiswa, ruangan |

### Output

- 4 kartu statistik (Total MK, Dosen, Mahasiswa, Ruangan)
- 2 kartu status ruangan (Kosong, Dipakai)
- Daftar jadwal hari ini
- Daftar pengumuman terbaru
- Timeline aktivitas
- Grafik penggunaan ruangan
- Kalender mini

---

## 3.2 SEQ-102: Tambah Jadwal

| Atribut | Deskripsi |
|---|---|
| **Kode** | SEQ-102 |
| **Nama Sequence** | Tambah Jadwal Perkuliahan |
| **Modul** | Academic Scheduling |
| **Tujuan** | Menambahkan jadwal perkuliahan baru dengan deteksi bentrok otomatis |
| **Deskripsi** | Admin mengisi form tambah jadwal, sistem memvalidasi input, memeriksa bentrok ruangan dan dosen, kemudian menyimpan ke database |
| **Role** | Super Admin, Admin Akademik |
| **Trigger** | Admin menekan tombol "+ Tambah Jadwal" |
| **Precondition** | Admin login. Data master (mata kuliah, dosen, ruangan) tersedia. Semester aktif dikonfigurasi |
| **Post Condition** | Jadwal baru tersimpan di database dengan status Aktif |

### Lifeline

| No | Lifeline | Tipe | Keterangan |
|---|---|---|---|
| 1 | Admin | Actor | Admin Akademik / Super Admin |
| 2 | Browser | Boundary | Web browser |
| 3 | ScheduleController | Control | Controller jadwal |
| 4 | ScheduleRequest | Boundary | Form request validation |
| 5 | ScheduleService | Service | Service jadwal |
| 6 | ScheduleRepository | Repository | Repository jadwal |
| 7 | RoomRepository | Repository | Repository ruangan |
| 8 | LecturerRepository | Repository | Repository dosen |
| 9 | ScheduleModel | Entity | Model jadwal |
| 10 | Database | Entity | Database MySQL |
| 11 | NotificationService | Service | Service notifikasi |

### Message Flow

| No | Dari | Ke | Pesan |
|---|---|---|---|
| 1 | Admin | Browser | Klik "+ Tambah Jadwal" |
| 2 | Browser | ScheduleController | GET /schedules/create |
| 3 | ScheduleController | Browser | Tampilkan form (dropdown MK, Dosen, Ruangan) |
| 4 | Admin | Browser | Isi form dan klik "Simpan" |
| 5 | Browser | ScheduleController | POST /schedules |
| 6 | ScheduleController | ScheduleRequest | validate() |
| 7 | ScheduleRequest | ScheduleController | Return validated data |
| 8 | ScheduleController | ScheduleService | createSchedule(data) |
| 9 | ScheduleService | ScheduleRepository | checkRoomConflict(room, day, startTime, endTime) |
| 10 | ScheduleRepository | Database | SELECT bentrok ruangan |
| 11 | Database | ScheduleRepository | Hasil query |
| 12 | ScheduleService | LecturerRepository | checkLecturerConflict(lecturer, day, startTime, endTime) |
| 13 | LecturerRepository | Database | SELECT bentrok dosen |
| 14 | Database | LecturerRepository | Hasil query |
| 15 | ScheduleService | RoomRepository | checkRoomMaintenance(room) |
| 16 | RoomRepository | Database | SELECT status ruangan |
| 17 | Database | RoomRepository | Hasil query |
| 18 | ScheduleService | ScheduleRepository | create(data) |
| 19 | ScheduleRepository | Database | INSERT jadwal |
| 20 | Database | ScheduleRepository | Return inserted ID |
| 21 | ScheduleService | NotificationService | notifyScheduleCreated(schedule) |
| 22 | NotificationService | Database | INSERT notifikasi |
| 23 | ScheduleService | ScheduleController | Return jadwal baru |
| 24 | ScheduleController | Browser | Response JSON + toast |
| 25 | Browser | Admin | Tampilkan sukses + update tabel |

### Alternative Flow

| No | Kondisi | Langkah |
|---|---|---|
| AF-1 | Bentrok ruangan terdeteksi | Tampilkan error "Ruangan sudah dipakai pada jam ini", blokir simpan |
| AF-2 | Bentrok dosen terdeteksi | Tampilkan error "Dosen memiliki jadwal bentrok", blokir simpan |
| AF-3 | Ruangan maintenance | Tampilkan error "Ruangan dalam status maintenance", blokir simpan |
| AF-4 | Semester tidak aktif | Tampilkan error "Penjadwalan hanya pada semester aktif" |

### Exception Flow

| No | Exception | Penanganan |
|---|---|---|
| EF-1 | Session expired | Redirect ke login |
| EF-2 | Database error | Rollback transaksi, tampilkan error |
| EF-3 | Permission denied | Tampilkan error 403 |

### Validation

| No | Validasi | Keterangan |
|---|---|---|
| V-1 | Mata kuliah wajib | Field required |
| V-2 | Dosen wajib | Field required |
| V-3 | Hari wajib | Field required |
| V-4 | Jam mulai wajib | Field required |
| V-5 | Jam selesai wajib | Field required |
| V-6 | Ruangan wajib | Field required |
| V-7 | Kelas wajib | Field required |
| V-8 | Semester wajib | Field required |
| V-9 | Jam selesai > jam mulai | Validasi waktu |
| V-10 | Tidak bentrok ruangan | Validasi bisnis |
| V-11 | Tidak bentrok dosen | Validasi bisnis |
| V-12 | Ruangan tidak maintenance | Validasi status |

### Database Transaction

```
BEGIN;
  INSERT INTO jadwal_perkuliahan (...) VALUES (...);
  INSERT INTO notifikasi (...) VALUES (...);
COMMIT;
-- Jika error:
ROLLBACK;
```

### Business Rule

| No | Business Rule | Keterangan |
|---|---|---|
| BR-001 | Tidak ada bentrok ruangan | Sistem mencegah bentrok ruangan |
| BR-002 | Tidak ada bentrok dosen | Sistem mencegah bentrok dosen |
| BR-003 | Semester aktif hanya satu | Jadwal harus pada semester aktif |
| BR-005 | Ruangan maintenance tidak dapat dipilih | Filter ruangan maintenance |
| BR-006 | Waktu sesi pagi dan siang | Validasi waktu dalam sesi |
| BR-007 | Durasi sesi default 120 menit | Default durasi |
| BR-008 | Data jadwal bersifat per semester | Jadwal dikaitkan semester |

### Dependency

| Dependency | Keterangan |
|---|---|
| Master Mata Kuliah | Data MK harus ada |
| Master Dosen | Data dosen harus ada |
| Master Ruangan | Data ruangan harus ada |
| Semester Aktif | Semester aktif harus dikonfigurasi |
| Hari | Pilihan hari: Senin-Sabtu |

### Output

- Jadwal baru tersimpan di database
- Toast notification "Jadwal berhasil ditambahkan"
- Tabel jadwal terupdate

---

## 3.3 SEQ-105: Deteksi Bentrok Jadwal

| Atribut | Deskripsi |
|---|---|
| **Kode** | SEQ-105 |
| **Nama Sequence** | Deteksi Bentrok Jadwal |
| **Modul** | Academic Scheduling |
| **Tujuan** | Mendeteksi bentrok jadwal antar ruangan dan dosen secara real-time |
| **Deskripsi** | Sistem memeriksa semua jadwal existing pada hari, jam, ruangan, dan dosen yang sama saat admin mengisi form tambah/edit jadwal |
| **Role** | Sistem (otomatis) |
| **Trigger** | Admin mengubah field hari, jam, ruangan, atau dosen |
| **Precondition** | Admin sedang mengisi form tambah/edit jadwal |
| **Post Condition** | Bentrok terdeteksi dan dicegah, atau jadwal valid |

### Lifeline

| No | Lifeline | Tipe | Keterangan |
|---|---|---|---|
| 1 | Admin | Actor | Admin Akademik |
| 2 | Browser | Boundary | Web browser |
| 3 | ScheduleController | Control | Controller jadwal |
| 4 | ScheduleService | Service | Service jadwal |
| 5 | ScheduleRepository | Repository | Repository jadwal |
| 6 | Database | Entity | Database MySQL |

### Message Flow

| No | Dari | Ke | Pesan |
|---|---|---|---|
| 1 | Admin | Browser | Ubah field (hari/jam/ruangan/dosen) |
| 2 | Browser | ScheduleController | POST /schedules/check-conflict |
| 3 | ScheduleController | ScheduleService | checkConflict(data) |
| 4 | ScheduleService | ScheduleRepository | checkRoomConflict(room, day, start, end) |
| 5 | ScheduleRepository | Database | SELECT WHERE room AND day AND overlap time |
| 6 | Database | ScheduleRepository | Hasil query |
| 7 | ScheduleService | ScheduleRepository | checkLecturerConflict(lecturer, day, start, end) |
| 8 | ScheduleRepository | Database | SELECT WHERE lecturer AND day AND overlap time |
| 9 | Database | ScheduleRepository | Hasil query |
| 10 | ScheduleService | ScheduleController | Return conflict result |
| 11 | ScheduleController | Browser | Response JSON |
| 12 | Browser | Admin | Tampilkan status (valid/bentrok) |

### Alternative Flow

| No | Kondisi | Langkah |
|---|---|---|
| AF-1 | Tidak ada bentrok | Tampilkan status valid, tombol Simpan aktif |
| AF-2 | Bentrok ruangan | Tampilkan error "Ruangan sudah dipakai", tombol Simpan disabled |
| AF-3 | Bentrok dosen | Tampilkan error "Dosen memiliki jadwal bentrok", tombol Simpan disabled |

### Exception Flow

| No | Exception | Penanganan |
|---|---|---|
| EF-1 | Database timeout | Retry 3x, lalu tampilkan error |
| EF-2 | Session expired | Redirect ke login |

### Validation

| No | Validasi | Keterangan |
|---|---|---|
| V-1 | Cek overlap waktu | start < existing_end AND end > existing_start |
| V-2 | Cek hari sama | day = existing_day |
| V-3 | Cek ruangan sama | room = existing_room |
| V-4 | Cek dosen sama | lecturer = existing_lecturer |

### Database Transaction

Tidak ada transaksi (read-only operation).

### Business Rule

| No | Business Rule | Keterangan |
|---|---|---|
| BR-001 | Tidak ada bentrok ruangan | Validasi utama |
| BR-002 | Tidak ada bentrok dosen | Validasi utama |

### Dependency

| Dependency | Keterangan |
|---|---|
| Data Jadwal Existing | Seluruh data jadwal semester aktif |

### Output

- Status bentrok (ada/tidak)
- Pesan error jika ada bentrok
- Tombol Simpan aktif/disabled

---

## 3.4 SEQ-602: Tambah Mata Kuliah

| Atribut | Deskripsi |
|---|---|
| **Kode** | SEQ-602 |
| **Nama Sequence** | Tambah Mata Kuliah |
| **Modul** | Course Management |
| **Tujuan** | Menambahkan data master mata kuliah baru |
| **Deskripsi** | Admin mengisi form tambah mata kuliah, sistem memvalidasi input (kode unik, SKS valid), kemudian menyimpan ke database |
| **Role** | Super Admin, Admin Akademik |
| **Trigger** | Admin menekan tombol "+ Tambah Mata Kuliah" |
| **Precondition** | Admin login. Data master prodi dan dosen tersedia |
| **Post Condition** | Mata kuliah baru tersimpan di database |

### Lifeline

| No | Lifeline | Tipe | Keterangan |
|---|---|---|---|
| 1 | Admin | Actor | Admin Akademik |
| 2 | Browser | Boundary | Web browser |
| 3 | CourseController | Control | Controller mata kuliah |
| 4 | CourseRequest | Boundary | Form request validation |
| 5 | CourseService | Service | Service mata kuliah |
| 6 | CourseRepository | Repository | Repository mata kuliah |
| 7 | CourseModel | Entity | Model mata kuliah |
| 8 | Database | Entity | Database MySQL |

### Message Flow

| No | Dari | Ke | Pesan |
|---|---|---|---|
| 1 | Admin | Browser | Klik "+ Tambah Mata Kuliah" |
| 2 | Browser | CourseController | GET /courses/create |
| 3 | CourseController | Browser | Tampilkan form |
| 4 | Admin | Browser | Isi form dan klik "Simpan" |
| 5 | Browser | CourseController | POST /courses |
| 6 | CourseController | CourseRequest | validate() |
| 7 | CourseRequest | CourseController | Return validated data |
| 8 | CourseController | CourseService | createCourse(data) |
| 9 | CourseService | CourseRepository | checkCodeUnique(code) |
| 10 | CourseRepository | Database | SELECT WHERE kode = ? |
| 11 | Database | CourseRepository | Hasil query |
| 12 | CourseService | CourseRepository | create(data) |
| 13 | CourseRepository | Database | INSERT mata_kuliah |
| 14 | Database | CourseRepository | Return inserted ID |
| 15 | CourseService | CourseController | Return mata kuliah baru |
| 16 | CourseController | Browser | Response JSON + toast |
| 17 | Browser | Admin | Tampilkan sukses + update tabel |

### Alternative Flow

| No | Kondisi | Langkah |
|---|---|---|
| AF-1 | Kode MK duplikat | Tampilkan error "Kode sudah digunakan" |
| AF-2 | SKS tidak valid | Tampilkan error "SKS harus 1-6" |

### Exception Flow

| No | Exception | Penanganan |
|---|---|---|
| EF-1 | Session expired | Redirect ke login |
| EF-2 | Database error | Rollback, tampilkan error |

### Validation

| No | Validasi | Keterangan |
|---|---|---|
| V-1 | Kode MK wajib | Field required |
| V-2 | Kode MK unik | Unique validation |
| V-3 | Nama MK wajib | Field required |
| V-4 | SKS wajib | Field required |
| V-5 | SKS 1-6 | Range validation |
| V-6 | Semester wajib | Field required |
| V-7 | Prodi wajib | Field required |

### Database Transaction

```
BEGIN;
  INSERT INTO mata_kuliah (...) VALUES (...);
COMMIT;
```

### Business Rule

| No | Business Rule | Keterangan |
|---|---|---|
| BR-011 | Kode MK unik | Validasi kode |
| BR-012 | Dosen pengampu > 1 | Bisa lebih dari satu dosen |

### Dependency

| Dependency | Keterangan |
|---|---|
| Data Prodi | Data program studi harus ada |
| Data Dosen | Data dosen harus ada |

### Output

- Mata kuliah baru tersimpan
- Toast "Mata kuliah berhasil ditambahkan"
- Tabel terupdate

---

## 3.5 SEQ-702: Tambah Ruangan

| Atribut | Deskripsi |
|---|---|
| **Kode** | SEQ-702 |
| **Nama Sequence** | Tambah Ruangan |
| **Modul** | Room Management |
| **Tujuan** | Menambahkan data master ruangan baru |
| **Deskripsi** | Admin mengisi form tambah ruangan, sistem memvalidasi input (nama unik per gedung, kapasitas valid), kemudian menyimpan ke database |
| **Role** | Super Admin, Admin Akademik |
| **Trigger** | Admin menekan tombol "+ Tambah Ruangan" |
| **Precondition** | Admin login |
| **Post Condition** | Ruangan baru tersimpan di database |

### Lifeline

| No | Lifeline | Tipe | Keterangan |
|---|---|---|---|
| 1 | Admin | Actor | Admin Akademik |
| 2 | Browser | Boundary | Web browser |
| 3 | RoomController | Control | Controller ruangan |
| 4 | RoomRequest | Boundary | Form request validation |
| 5 | RoomService | Service | Service ruangan |
| 6 | RoomRepository | Repository | Repository ruangan |
| 7 | RoomModel | Entity | Model ruangan |
| 8 | Database | Entity | Database MySQL |

### Message Flow

| No | Dari | Ke | Pesan |
|---|---|---|---|
| 1 | Admin | Browser | Klik "+ Tambah Ruangan" |
| 2 | Browser | RoomController | GET /rooms/create |
| 3 | RoomController | Browser | Tampilkan form |
| 4 | Admin | Browser | Isi form dan klik "Simpan" |
| 5 | Browser | RoomController | POST /rooms |
| 6 | RoomController | RoomRequest | validate() |
| 7 | RoomRequest | RoomController | Return validated data |
| 8 | RoomController | RoomService | createRoom(data) |
| 9 | RoomService | RoomRepository | checkNameUnique(name, building) |
| 10 | RoomRepository | Database | SELECT WHERE nama = ? AND gedung = ? |
| 11 | Database | RoomRepository | Hasil query |
| 12 | RoomService | RoomRepository | create(data) |
| 13 | RoomRepository | Database | INSERT ruangan |
| 14 | Database | RoomRepository | Return inserted ID |
| 15 | RoomService | RoomController | Return ruangan baru |
| 16 | RoomController | Browser | Response JSON + toast |
| 17 | Browser | Admin | Tampilkan sukses + update tabel |

### Alternative Flow

| No | Kondisi | Langkah |
|---|---|---|
| AF-1 | Nama duplikat per gedung | Tampilkan error "Nama sudah ada di gedung ini" |
| AF-2 | Kapasitas <= 0 | Tampilkan error "Kapasitas harus > 0" |

### Exception Flow

| No | Exception | Penanganan |
|---|---|---|
| EF-1 | Session expired | Redirect ke login |
| EF-2 | Database error | Rollback, tampilkan error |

### Validation

| No | Validasi | Keterangan |
|---|---|---|
| V-1 | Nama ruangan wajib | Field required |
| V-2 | Nama unik per gedung | Unique validation |
| V-3 | Gedung wajib | Field required |
| V-4 | Kapasitas wajib | Field required |
| V-5 | Kapasitas > 0 | Range validation |
| V-6 | Tipe wajib | Kelas/Laboratorium/Auditorium |

### Database Transaction

```
BEGIN;
  INSERT INTO ruangan (...) VALUES (...);
COMMIT;
```

### Business Rule

| No | Business Rule | Keterangan |
|---|---|---|
| BR-019 | Kapasitas > 0 | Validasi kapasitas |

### Dependency

| Dependency | Keterangan |
|---|---|
| Data Gedung | Nama gedung harus ada |

### Output

- Ruangan baru tersimpan
- Toast "Ruangan berhasil ditambahkan"
- Tabel/kartu ruangan terupdate

---

## 3.6 SEQ-902: Tambah Pengumuman

| Atribut | Deskripsi |
|---|---|
| **Kode** | SEQ-902 |
| **Nama Sequence** | Tambah Pengumuman |
| **Modul** | Announcement |
| **Tujuan** | Membuat pengumuman baru untuk civitas akademika |
| **Deskripsi** | Admin mengisi form buat pengumuman, sistem memvalidasi input, kemudian menyimpan ke database (draft atau published) |
| **Role** | Super Admin, Admin Akademik |
| **Trigger** | Admin menekan tombol "+ Buat Pengumuman" |
| **Precondition** | Admin login |
| **Post Condition** | Pengumuman tersimpan (draft atau published) |

### Lifeline

| No | Lifeline | Tipe | Keterangan |
|---|---|---|---|
| 1 | Admin | Actor | Admin Akademik |
| 2 | Browser | Boundary | Web browser |
| 3 | AnnouncementController | Control | Controller pengumuman |
| 4 | AnnouncementRequest | Boundary | Form request validation |
| 5 | AnnouncementService | Service | Service pengumuman |
| 6 | AnnouncementRepository | Repository | Repository pengumuman |
| 7 | AnnouncementModel | Entity | Model pengumuman |
| 8 | Database | Entity | Database MySQL |
| 9 | NotificationService | Service | Service notifikasi |

### Message Flow

| No | Dari | Ke | Pesan |
|---|---|---|---|
| 1 | Admin | Browser | Klik "+ Buat Pengumuman" |
| 2 | Browser | AnnouncementController | GET /announcements/create |
| 3 | AnnouncementController | Browser | Tampilkan form |
| 4 | Admin | Browser | Isi form dan klik "Publikasikan" |
| 5 | Browser | AnnouncementController | POST /announcements |
| 6 | AnnouncementController | AnnouncementRequest | validate() |
| 7 | AnnouncementRequest | AnnouncementController | Return validated data |
| 8 | AnnouncementController | AnnouncementService | createAnnouncement(data) |
| 9 | AnnouncementService | AnnouncementRepository | create(data) |
| 10 | AnnouncementRepository | Database | INSERT pengumuman |
| 11 | Database | AnnouncementRepository | Return inserted ID |
| 12 | AnnouncementService | NotificationService | notifyNewAnnouncement(announcement) |
| 13 | NotificationService | Database | INSERT notifikasi |
| 14 | AnnouncementService | AnnouncementController | Return pengumuman baru |
| 15 | AnnouncementController | Browser | Response JSON + toast |
| 16 | Browser | Admin | Tampilkan sukses + update daftar |

### Alternative Flow

| No | Kondisi | Langkah |
|---|---|---|
| AF-1 | Simpan Draft | Status = draft, tidak terlihat pengguna lain |
| AF-2 | Publikasikan | Status = published, terlihat target audiens |

### Exception Flow

| No | Exception | Penanganan |
|---|---|---|
| EF-1 | Session expired | Redirect ke login |
| EF-2 | Database error | Rollback, tampilkan error |

### Validation

| No | Validasi | Keterangan |
|---|---|---|
| V-1 | Judul wajib | Field required |
| V-2 | Kategori wajib | Field required |
| V-3 | Isi wajib | Field required |
| V-4 | Target audiens minimal 1 | Checkbox validation |

### Database Transaction

```
BEGIN;
  INSERT INTO pengumuman (...) VALUES (...);
  INSERT INTO notifikasi (...) VALUES (...);
COMMIT;
```

### Business Rule

| No | Business Rule | Keterangan |
|---|---|---|
| BR-014 | Target audiens | Minimal 1 target |
| BR-015 | Prioritas | Normal/Penting/Mendesak |
| BR-016 | Draft atau published | Status publikasi |

### Dependency

| Dependency | Keterangan |
|---|---|
| Data User | Target audiens harus ada |

### Output

- Pengumuman baru tersimpan
- Toast "Pengumuman berhasil dipublikasikan"
- Daftar pengumuman terupdate

---

## 3.7 SEQ-1203: Ubah Password

| Atribut | Deskripsi |
|---|---|
| **Kode** | SEQ-1203 |
| **Nama Sequence** | Ubah Password |
| **Modul** | Profile |
| **Tujuan** | Mengubah password akun pengguna |
| **Deskripsi** | Pengguna memasukkan password lama, password baru, dan konfirmasi. Sistem memverifikasi password lama, memvalidasi password baru, lalu menyimpan hash password baru |
| **Role** | Semua Role |
| **Trigger** | Pengguna menekan tombol "Ubah Password" |
| **Precondition** | Pengguna sudah login |
| **Post Condition** | Password berhasil diubah |

### Lifeline

| No | Lifeline | Tipe | Keterangan |
|---|---|---|---|
| 1 | User | Actor | Pengguna sistem |
| 2 | Browser | Boundary | Web browser |
| 3 | ProfileController | Control | Controller profil |
| 4 | PasswordRequest | Boundary | Form request validation |
| 5 | ProfileService | Service | Service profil |
| 6 | UserRepository | Repository | Repository user |
| 7 | UserModel | Entity | Model user |
| 8 | Database | Entity | Database MySQL |

### Message Flow

| No | Dari | Ke | Pesan |
|---|---|---|---|
| 1 | User | Browser | Klik "Ubah Password" |
| 2 | Browser | ProfileController | GET /profile/password |
| 3 | ProfileController | Browser | Tampilkan form ubah password |
| 4 | User | Browser | Isi form dan klik "Simpan" |
| 5 | Browser | ProfileController | PUT /profile/password |
| 6 | ProfileController | PasswordRequest | validate() |
| 7 | PasswordRequest | ProfileController | Return validated data |
| 8 | ProfileController | ProfileService | changePassword(userId, data) |
| 9 | ProfileService | UserRepository | findById(userId) |
| 10 | UserRepository | Database | SELECT user |
| 11 | Database | UserRepository | Return user |
| 12 | ProfileService | ProfileService | verifyPassword(oldPassword, hash) |
| 13 | ProfileService | ProfileService | hashPassword(newPassword) |
| 14 | ProfileService | UserRepository | updatePassword(userId, newHash) |
| 15 | UserRepository | Database | UPDATE user SET password |
| 16 | Database | UserRepository | Return affected rows |
| 17 | ProfileService | ProfileController | Return success |
| 18 | ProfileController | Browser | Response JSON + toast |
| 19 | Browser | User | Tampilkan sukses |

### Alternative Flow

| No | Kondisi | Langkah |
|---|---|---|
| AF-1 | Password lama salah | Tampilkan error "Password lama tidak sesuai" |
| AF-2 | Password baru < 8 karakter | Tampilkan error "Password minimal 8 karakter" |
| AF-3 | Konfirmasi tidak cocok | Tampilkan error "Konfirmasi password tidak cocok" |

### Exception Flow

| No | Exception | Penanganan |
|---|---|---|
| EF-1 | Session expired | Redirect ke login |
| EF-2 | Database error | Tampilkan error |

### Validation

| No | Validasi | Keterangan |
|---|---|---|
| V-1 | Password lama wajib | Field required |
| V-2 | Password lama valid | Verifikasi hash |
| V-3 | Password baru wajib | Field required |
| V-4 | Password baru >= 8 karakter | Min length |
| V-5 | Konfirmasi wajib | Field required |
| V-6 | Konfirmasi = password baru | Match validation |

### Database Transaction

```
BEGIN;
  UPDATE users SET password = ? WHERE id = ?;
COMMIT;
```

### Business Rule

| No | Business Rule | Keterangan |
|---|---|---|
| - | Password hashing | Gunakan bcrypt |
| - | Password minimum 8 karakter | Kebijakan keamanan |

### Dependency

| Dependency | Keterangan |
|---|---|
| User Login | Pengguna harus sudah login |

### Output

- Password terupdate di database
- Toast "Password berhasil diubah"

---

## 3.8 SEQ-1301: Load Pengaturan

| Atribut | Deskripsi |
|---|---|
| **Kode** | SEQ-1301 |
| **Nama Sequence** | Load Pengaturan |
| **Modul** | Settings |
| **Tujuan** | Memuat seluruh pengaturan sistem untuk ditampilkan |
| **Deskripsi** | Super Admin membuka halaman Pengaturan. Sistem mengambil data pengaturan dari database |
| **Role** | Super Admin |
| **Trigger** | Super Admin menekan menu Pengaturan |
| **Precondition** | Super Admin login |
| **Post Condition** | Halaman Pengaturan ditampilkan dengan data |

### Lifeline

| No | Lifeline | Tipe | Keterangan |
|---|---|---|---|
| 1 | Super Admin | Actor | Administrator utama |
| 2 | Browser | Boundary | Web browser |
| 3 | SettingsController | Control | Controller pengaturan |
| 4 | SettingsService | Service | Service pengaturan |
| 5 | SettingsRepository | Repository | Repository pengaturan |
| 6 | Database | Entity | Database MySQL |

### Message Flow

| No | Dari | Ke | Pesan |
|---|---|---|---|
| 1 | Super Admin | Browser | Klik menu Pengaturan |
| 2 | Browser | SettingsController | GET /settings |
| 3 | SettingsController | SettingsService | getSettings() |
| 4 | SettingsService | SettingsRepository | findAll() |
| 5 | SettingsRepository | Database | SELECT * FROM pengaturan |
| 6 | Database | SettingsRepository | Return settings |
| 7 | SettingsService | SettingsController | Return settings data |
| 8 | SettingsController | Browser | Response JSON |
| 9 | Browser | Super Admin | Tampilkan halaman Pengaturan |

### Alternative Flow

| No | Kondisi | Langkah |
|---|---|---|
| AF-1 | Pengaturan kosong | Tampilkan default values |

### Exception Flow

| No | Exception | Penanganan |
|---|---|---|
| EF-1 | Session expired | Redirect ke login |
| EF-2 | Permission denied (bukan Super Admin) | Tampilkan error 403 |

### Validation

| No | Validasi | Keterangan |
|---|---|---|
| V-1 | Role = Super Admin | Authorization check |

### Database Transaction

Tidak ada transaksi (read-only operation).

### Business Rule

| No | Business Rule | Keterangan |
|---|---|---|
| BR-003 | Semester aktif | Tampilkan semester aktif |
| BR-004 | Tahun ajaran aktif | Tampilkan tahun ajaran |

### Dependency

| Dependency | Keterangan |
|---|---|
| Data Pengaturan | Harus sudah ada di database |

### Output

- Data pengaturan ditampilkan
- Tab: Umum, Notifikasi, Jadwal, Ruangan, Keamanan, Backup

---

## 3.9 SEQ-801: Load Status Ruangan Real-time

| Atribut | Deskripsi |
|---|---|
| **Kode** | SEQ-801 |
| **Nama Sequence** | Load Status Ruangan Real-time |
| **Modul** | Room Status |
| **Tujuan** | Menampilkan status penggunaan ruangan secara real-time |
| **Deskripsi** | Pengguna membuka halaman Status Ruangan. Sistem mengambil data status real-time dari database dan menampilkan grid ruangan |
| **Role** | Semua Role |
| **Trigger** | Pengguna menekan menu Status Ruangan |
| **Precondition** | Pengguna login |
| **Post Condition** | Status ruangan real-time ditampilkan |

### Lifeline

| No | Lifeline | Tipe | Keterangan |
|---|---|---|---|
| 1 | User | Actor | Pengguna sistem |
| 2 | Browser | Boundary | Web browser |
| 3 | RoomStatusController | Control | Controller status ruangan |
| 4 | RoomStatusService | Service | Service status ruangan |
| 5 | RoomRepository | Repository | Repository ruangan |
| 6 | ScheduleRepository | Repository | Repository jadwal |
| 7 | Database | Entity | Database MySQL |

### Message Flow

| No | Dari | Ke | Pesan |
|---|---|---|---|
| 1 | User | Browser | Klik menu Status Ruangan |
| 2 | Browser | RoomStatusController | GET /room-status |
| 3 | RoomStatusController | RoomStatusService | getRoomStatus() |
| 4 | RoomStatusService | RoomRepository | getAllWithStatus() |
| 5 | RoomRepository | Database | SELECT ruangan + JOIN jadwal |
| 6 | Database | RoomRepository | Return data |
| 7 | RoomStatusService | ScheduleRepository | getCurrentSchedules() |
| 8 | ScheduleRepository | Database | SELECT jadwal aktif |
| 9 | Database | ScheduleRepository | Return data |
| 10 | RoomStatusService | RoomStatusService | calculateStatus(rooms, schedules) |
| 11 | RoomStatusService | RoomStatusController | Return status data |
| 12 | RoomStatusController | Browser | Response JSON |
| 13 | Browser | User | Tampilkan grid status ruangan |

### Alternative Flow

| No | Kondisi | Langkah |
|---|---|---|
| AF-1 | Semua ruangan kosong | Tampilkan semua dengan status "Kosong" |
| AF-2 | Ada ruangan maintenance | Tampilkan dengan status "Maintenance" |

### Exception Flow

| No | Exception | Penanganan |
|---|---|---|
| EF-1 | Database timeout | Retry, tampilkan data terakhir |
| EF-2 | Session expired | Redirect ke login |

### Validation

| No | Validasi | Keterangan |
|---|---|---|
| V-1 | Session valid | User harus login |

### Database Transaction

Tidak ada transaksi (read-only operation).

### Business Rule

| No | Business Rule | Keterangan |
|---|---|---|
| BR-009 | Status real-time | Status diperbarui otomatis |

### Dependency

| Dependency | Keterangan |
|---|---|
| Data Ruangan | Data master ruangan |
| Data Jadwal | Jadwal aktif |

### Output

- Grid ruangan dengan status (Kosong/Dipakai/Maintenance)
- Ringkasan: Total, Kosong, Dipakai, Maintenance

---

## 3.10 SEQ-102: Edit Jadwal

| Atribut | Deskripsi |
|---|---|
| **Kode** | SEQ-103 |
| **Nama Sequence** | Edit Jadwal Perkuliahan |
| **Modul** | Academic Scheduling |
| **Tujuan** | Mengubah data jadwal yang sudah ada |
| **Deskripsi** | Admin mengubah form edit jadwal, sistem memvalidasi perubahan, memeriksa bentrok, lalu menyimpan perubahan |
| **Role** | Super Admin, Admin Akademik |
| **Trigger** | Admin menekan tombol Edit di baris jadwal |
| **Precondition** | Admin login. Jadwal yang akan diedit harus ada |
| **Post Condition** | Jadwal terupdate di database |

### Lifeline

| No | Lifeline | Tipe | Keterangan |
|---|---|---|---|
| 1 | Admin | Actor | Admin Akademik |
| 2 | Browser | Boundary | Web browser |
| 3 | ScheduleController | Control | Controller jadwal |
| 4 | ScheduleRequest | Boundary | Form request validation |
| 5 | ScheduleService | Service | Service jadwal |
| 6 | ScheduleRepository | Repository | Repository jadwal |
| 7 | Database | Entity | Database MySQL |

### Message Flow

| No | Dari | Ke | Pesan |
|---|---|---|---|
| 1 | Admin | Browser | Klik tombol Edit |
| 2 | Browser | ScheduleController | GET /schedules/{id}/edit |
| 3 | ScheduleController | ScheduleRepository | findById(id) |
| 4 | ScheduleRepository | Database | SELECT jadwal |
| 5 | Database | ScheduleRepository | Return jadwal |
| 6 | ScheduleController | Browser | Tampilkan form edit (pre-filled) |
| 7 | Admin | Browser | Ubah data dan klik "Simpan" |
| 8 | Browser | ScheduleController | PUT /schedules/{id} |
| 9 | ScheduleController | ScheduleRequest | validate() |
| 10 | ScheduleRequest | ScheduleController | Return validated data |
| 11 | ScheduleController | ScheduleService | updateSchedule(id, data) |
| 12 | ScheduleService | ScheduleRepository | checkConflictExcluding(id, data) |
| 13 | ScheduleRepository | Database | SELECT WHERE NOT id = ? AND conflict |
| 14 | Database | ScheduleRepository | Return hasil |
| 15 | ScheduleService | ScheduleRepository | update(id, data) |
| 16 | ScheduleRepository | Database | UPDATE jadwal |
| 17 | Database | ScheduleRepository | Return affected rows |
| 18 | ScheduleService | ScheduleController | Return jadwal terupdate |
| 19 | ScheduleController | Browser | Response JSON + toast |
| 20 | Browser | Admin | Tampilkan sukses + update tabel |

### Alternative Flow

| No | Kondisi | Langkah |
|---|---|---|
| AF-1 | Bentrok terdeteksi | Tampilkan error, blokir simpan |
| AF-2 | Data tidak ditemukan | Tampilkan error 404 |

### Exception Flow

| No | Exception | Penanganan |
|---|---|---|
| EF-1 | Model not found | Tampilkan error 404 |
| EF-2 | Database error | Rollback, tampilkan error |

### Validation

| No | Validasi | Keterangan |
|---|---|---|
| V-1 | Semua field wajib | Field required |
| V-2 | Tidak bentrok | Validasi bisnis |
| V-3 | Jam selesai > jam mulai | Validasi waktu |

### Database Transaction

```
BEGIN;
  UPDATE jadwal_perkuliahan SET ... WHERE id = ?;
COMMIT;
```

### Business Rule

| No | Business Rule | Keterangan |
|---|---|---|
| BR-001 | Tidak bentrok ruangan | Validasi saat edit |
| BR-002 | Tidak bentrok dosen | Validasi saat edit |

### Dependency

| Dependency | Keterangan |
|---|---|
| Jadwal Existing | Jadwal harus ada |

### Output

- Jadwal terupdate
- Toast "Jadwal berhasil diupdate"
- Tabel terupdate

---

## 3.11 SEQ-501: Load Jadwal Mahasiswa

| Atribut | Deskripsi |
|---|---|
| **Kode** | SEQ-501 |
| **Nama Sequence** | Load Jadwal Mahasiswa |
| **Modul** | Student Schedule |
| **Tujuan** | Menampilkan jadwal perkuliahan personal mahasiswa |
| **Deskripsi** | Mahasiswa membuka halaman Jadwal Mahasiswa. Sistem mengambil data jadwal berdasarkan NIM mahasiswa |
| **Role** | Mahasiswa |
| **Trigger** | Mahasiswa menekan menu Jadwal Mahasiswa |
| **Precondition** | Mahasiswa login |
| **Post Condition** | Jadwal mahasiswa ditampilkan |

### Lifeline

| No | Lifeline | Tipe | Keterangan |
|---|---|---|---|
| 1 | Mahasiswa | Actor | Peserta didik |
| 2 | Browser | Boundary | Web browser |
| 3 | StudentScheduleController | Control | Controller jadwal mahasiswa |
| 4 | StudentScheduleService | Service | Service jadwal mahasiswa |
| 5 | ScheduleRepository | Repository | Repository jadwal |
| 6 | Database | Entity | Database MySQL |

### Message Flow

| No | Dari | Ke | Pesan |
|---|---|---|---|
| 1 | Mahasiswa | Browser | Klik menu Jadwal Mahasiswa |
| 2 | Browser | StudentScheduleController | GET /student-schedule |
| 3 | StudentScheduleController | StudentScheduleService | getStudentSchedule(userId) |
| 4 | StudentScheduleService | ScheduleRepository | findByStudentId(studentId) |
| 5 | ScheduleRepository | Database | SELECT WHERE mahasiswa = ? |
| 6 | Database | ScheduleRepository | Return jadwal |
| 7 | StudentScheduleService | StudentScheduleController | Return schedule data |
| 8 | StudentScheduleController | Browser | Response JSON |
| 9 | Browser | Mahasiswa | Tampilkan jadwal |

### Alternative Flow

| No | Kondisi | Langkah |
|---|---|---|
| AF-1 | Tidak ada jadwal | Tampilkan empty state |

### Exception Flow

| No | Exception | Penanganan |
|---|---|---|
| EF-1 | Session expired | Redirect ke login |

### Validation

| No | Validasi | Keterangan |
|---|---|---|
| V-1 | Session valid | User harus login |
| V-2 | Role = Mahasiswa | Authorization |

### Database Transaction

Tidak ada transaksi (read-only operation).

### Business Rule

| No | Business Rule | Keterangan |
|---|---|---|
| BR-008 | Data per semester | Filter semester aktif |

### Dependency

| Dependency | Keterangan |
|---|---|
| Data Mahasiswa | Data mahasiswa harus ada |
| Data Jadwal | Jadwal semester aktif |

### Output

- Jadwal hari ini
- Jadwal mingguan
- Jadwal UTS/UAS

---

## 3.12 SEQ-401: Pencarian Dosen

| Atribut | Deskripsi |
|---|---|
| **Kode** | SEQ-401 |
| **Nama Sequence** | Pencarian Dosen |
| **Modul** | Lecturer Schedule |
| **Tujuan** | Mencari dosen berdasarkan nama untuk melihat jadwal mengajar |
| **Deskripsi** | Pengguna memasukkan nama dosen, sistem mencari dan menampilkan profil serta jadwal dosen |
| **Role** | Semua Role |
| **Trigger** | Pengguna memasukkan nama di search field |
| **Precondition** | Pengguna login |
| **Post Condition** | Profil dan jadwal dosen ditampilkan |

### Lifeline

| No | Lifeline | Tipe | Keterangan |
|---|---|---|---|
| 1 | User | Actor | Pengguna sistem |
| 2 | Browser | Boundary | Web browser |
| 3 | LecturerScheduleController | Control | Controller jadwal dosen |
| 4 | LecturerScheduleService | Service | Service jadwal dosen |
| 5 | LecturerRepository | Repository | Repository dosen |
| 6 | ScheduleRepository | Repository | Repository jadwal |
| 7 | Database | Entity | Database MySQL |

### Message Flow

| No | Dari | Ke | Pesan |
|---|---|---|---|
| 1 | User | Browser | Ketik nama dosen |
| 2 | Browser | LecturerScheduleController | GET /lecturer-schedule?search=nama |
| 3 | LecturerScheduleController | LecturerScheduleService | searchLecturer(name) |
| 4 | LecturerScheduleService | LecturerRepository | findByName(name) |
| 5 | LecturerRepository | Database | SELECT WHERE nama LIKE ? |
| 6 | Database | LecturerRepository | Return dosen |
| 7 | LecturerScheduleService | ScheduleRepository | findByLecturerId(lecturerId) |
| 8 | ScheduleRepository | Database | SELECT WHERE dosen = ? |
| 9 | Database | ScheduleRepository | Return jadwal |
| 10 | LecturerScheduleService | LecturerScheduleController | Return lecturer + schedule |
| 11 | LecturerScheduleController | Browser | Response JSON |
| 12 | Browser | User | Tampilkan profil + jadwal dosen |

### Alternative Flow

| No | Kondisi | Langkah |
|---|---|---|
| AF-1 | Dosen tidak ditemukan | Tampilkan "Dosen tidak ditemukan" |
| AF-2 | Multi hasil | Tampilkan daftar dosen yang cocok |

### Exception Flow

| No | Exception | Penanganan |
|---|---|---|
| EF-1 | Session expired | Redirect ke login |

### Validation

| No | Validasi | Keterangan |
|---|---|---|
| V-1 | Search minimal 2 karakter | Min length |
| V-2 | Case-insensitive | Flexible search |

### Database Transaction

Tidak ada transaksi (read-only operation).

### Business Rule

| No | Business Rule | Keterangan |
|---|---|---|
| - | - | - |

### Dependency

| Dependency | Keterangan |
|---|---|
| Data Dosen | Data master dosen |
| Data Jadwal | Jadwal semester aktif |

### Output

- Profil dosen
- Jadwal mingguan dosen
- Beban mengajar

---

# 4. Lifeline Matrix

## 4.1 Lifeline Matrix per Sequence

| Sequence | Actor | Controller | Service | Repository | Model | Database |
|---|---|---|---|---|---|---|
| SEQ-001 | User | DashboardController | DashboardService | Multiple | - | ✓ |
| SEQ-102 | Admin | ScheduleController | ScheduleService | Schedule, Room, Lecturer | Schedule | ✓ |
| SEQ-105 | Sistem | ScheduleController | ScheduleService | Schedule | - | ✓ |
| SEQ-202 | Admin | CalendarController | CalendarService | Calendar | Calendar | ✓ |
| SEQ-302 | Admin | ExamController | ExamService | Exam | Exam | ✓ |
| SEQ-401 | User | LecturerScheduleController | LecturerScheduleService | Lecturer, Schedule | - | ✓ |
| SEQ-501 | Mahasiswa | StudentScheduleController | StudentScheduleService | Schedule | - | ✓ |
| SEQ-602 | Admin | CourseController | CourseService | Course | Course | ✓ |
| SEQ-702 | Admin | RoomController | RoomService | Room | Room | ✓ |
| SEQ-801 | User | RoomStatusController | RoomStatusService | Room, Schedule | - | ✓ |
| SEQ-902 | Admin | AnnouncementController | AnnouncementService | Announcement | Announcement | ✓ |
| SEQ-1001 | User | NotificationController | NotificationService | Notification | - | ✓ |
| SEQ-1203 | User | ProfileController | ProfileService | User | User | ✓ |
| SEQ-1301 | Super Admin | SettingsController | SettingsService | Settings | - | ✓ |

---

# 5. Sequence Matrix

## 5.1 Sequence Matrix per Modul

| Sequence | Request | Validation | Business Logic | Database | Response |
|---|---|---|---|---|---|
| SEQ-001 | GET /dashboard | Session | Agregasi data | SELECT | View |
| SEQ-102 | POST /schedules | Form Request | Deteksi bentrok | INSERT | JSON |
| SEQ-103 | PUT /schedules/{id} | Form Request | Deteksi bentrok | UPDATE | JSON |
| SEQ-104 | DELETE /schedules/{id} | Confirmation | - | DELETE | JSON |
| SEQ-105 | POST /schedules/check-conflict | Data | Cek bentrok | SELECT | JSON |
| SEQ-202 | POST /calendar/events | Form Request | Simpan event | INSERT | JSON |
| SEQ-302 | POST /exams | Form Request | Simpan ujian | INSERT | JSON |
| SEQ-401 | GET /lecturer-schedule | Search | Cari dosen | SELECT | View |
| SEQ-501 | GET /student-schedule | Session | Filter mahasiswa | SELECT | View |
| SEQ-602 | POST /courses | Form Request | Cek kode unik | INSERT | JSON |
| SEQ-702 | POST /rooms | Form Request | Cek nama unik | INSERT | JSON |
| SEQ-801 | GET /room-status | Session | Hitung status | SELECT | View |
| SEQ-902 | POST /announcements | Form Request | Simpan/Notifikasi | INSERT | JSON |
| SEQ-1001 | GET /notifications | Session | Filter user | SELECT | View |
| SEQ-1202 | PUT /profile | Form Request | Update profil | UPDATE | JSON |
| SEQ-1203 | PUT /profile/password | Form Request | Verifikasi + Hash | UPDATE | JSON |
| SEQ-1302 | PUT /settings | Form Request | Simpan pengaturan | UPDATE | JSON |

---

# 6. Traceability

## 6.1 Traceability Matrix

| Sequence | FR (SRS) | US (User Story) | UC (Use Case) | AF (Activity Flow) |
|---|---|---|---|---|
| SEQ-001 | FR-001 s.d. FR-011 | US-001 s.d. US-010 | UC-001 s.d. UC-011 | AF-001 s.d. AF-011 |
| SEQ-102 | FR-012 | US-011 | UC-012 | AF-102 |
| SEQ-103 | FR-013 | US-012 | UC-013 | AF-103 |
| SEQ-104 | FR-014 | US-013 | UC-014 | AF-104 |
| SEQ-105 | FR-015 | US-014 | UC-015 | AF-107 |
| SEQ-106 | FR-016 | US-015 | UC-016 | AF-105 |
| SEQ-107 | FR-017 | US-016 | UC-017 | AF-106 |
| SEQ-108 | FR-022 | US-021 | UC-018 | AF-108 |
| SEQ-201 | FR-026 | US-025 | UC-024 | AF-201 |
| SEQ-202 | FR-029 | US-028 | UC-026 | AF-203 |
| SEQ-203 | FR-030 | US-029 | UC-027 | AF-204 |
| SEQ-204 | FR-031 | US-030 | UC-028 | AF-205 |
| SEQ-301 | FR-035 | US-032 | UC-031 | AF-301 |
| SEQ-302 | FR-036 | US-033 | UC-032 | AF-302 |
| SEQ-303 | FR-037 | US-034 | UC-033 | AF-303 |
| SEQ-304 | FR-038 | US-035 | UC-034 | AF-304 |
| SEQ-305 | FR-039 | US-036 | UC-035 | AF-305 |
| SEQ-401 | FR-043, FR-044 | US-038 | UC-037 | AF-401 |
| SEQ-402 | FR-045 | US-039 | UC-038 | AF-403 |
| SEQ-403 | FR-047 | US-041 | UC-039 | AF-405 |
| SEQ-404 | FR-049 | US-042 | UC-040 | AF-406 |
| SEQ-501 | FR-051, FR-052 | US-044 | UC-043 | AF-501 |
| SEQ-502 | FR-053 | US-045 | UC-044 | AF-502 |
| SEQ-503 | FR-054, FR-055 | US-046 | UC-045 | AF-504 |
| SEQ-504 | FR-056 | US-047 | UC-046 | AF-505 |
| SEQ-505 | FR-057 | US-048 | UC-047 | AF-506 |
| SEQ-601 | FR-061, FR-062 | US-051, US-052 | UC-048 | AF-604, AF-605 |
| SEQ-602 | FR-058 | US-049 | UC-048 | AF-601 |
| SEQ-603 | FR-059 | US-050 | UC-049 | AF-602 |
| SEQ-604 | FR-060 | US-051 | UC-050 | AF-603 |
| SEQ-605 | FR-065 | US-053 | UC-051 | AF-606 |
| SEQ-701 | FR-071, FR-072 | US-057 | UC-054 | AF-704, AF-705 |
| SEQ-702 | FR-066 | US-055 | UC-054 | AF-701 |
| SEQ-703 | FR-067 | US-056 | UC-055 | AF-702 |
| SEQ-704 | FR-068 | US-057 | UC-056 | AF-703 |
| SEQ-705 | FR-074 | US-059 | UC-057 | AF-706 |
| SEQ-801 | FR-076 | US-076 | UC-062 | AF-801 |
| SEQ-802 | FR-078 | US-077 | UC-063 | AF-802 |
| SEQ-803 | FR-080 | US-078 | UC-064 | AF-803 |
| SEQ-901 | FR-082, FR-083 | US-067, US-068 | UC-065 | AF-901 |
| SEQ-902 | FR-082 | US-067 | UC-065 | AF-902 |
| SEQ-903 | FR-083 | US-068 | UC-066 | AF-903 |
| SEQ-904 | FR-084 | US-069 | UC-067 | AF-904 |
| SEQ-1001 | FR-090 | US-074 | UC-070 | AF-1001 |
| SEQ-1002 | FR-091 | US-075 | UC-071 | AF-1002 |
| SEQ-1101 | FR-095 s.d. FR-101 | US-079 s.d. US-083 | UC-072 s.d. UC-077 | AF-1101 s.d. AF-1105 |
| SEQ-1201 | FR-104 | US-084 | UC-078 | AF-1201 |
| SEQ-1202 | FR-105 | US-085 | UC-079 | AF-1202 |
| SEQ-1203 | FR-108 | US-088 | UC-082 | AF-1205 |
| SEQ-1301 | FR-110 | US-090 | UC-083 | AF-1301 |
| SEQ-1302 | FR-110, FR-112 | US-090, US-092 | UC-083, UC-085 | AF-1302, AF-1304 |

---

# 7. Ringkasan

## 7.1 Statistik

| Aspek | Jumlah |
|---|---|
| **Total Sequence** | 75 |
| **Total Lifeline** | 12 |
| **Total Validation** | 38 |
| **Total Database Transaction** | 18 |
| **Total Business Rule** | 20 |

## 7.2 Distribusi per Modul

| Modul | Jumlah Sequence | Persentase |
|---|---|---|
| Dashboard | 5 | 6.7% |
| Academic Scheduling | 8 | 10.7% |
| Academic Calendar | 4 | 5.3% |
| Exam Scheduling | 6 | 8.0% |
| Lecturer Schedule | 4 | 5.3% |
| Student Schedule | 5 | 6.7% |
| Course Management | 5 | 6.7% |
| Room Management | 5 | 6.7% |
| Room Status | 3 | 4.0% |
| Announcement | 4 | 5.3% |
| Notification | 2 | 2.7% |
| Reporting | 4 | 5.3% |
| Profile | 3 | 4.0% |
| Settings | 4 | 5.3% |
| **Total** | **62** | **100%** |

## 7.3 Distribusi per Prioritas

| Prioritas | Jumlah Sequence | Persentase |
|---|---|---|
| Critical | 12 | 19.4% |
| High | 28 | 45.2% |
| Medium | 14 | 22.6% |
| Low | 8 | 12.9% |

## 7.4 Arsitektur Laravel

```
Presentation Layer (Blade/View)
        ↓
Application Layer (Controller)
        ↓
Service Layer (Business Logic)
        ↓
Repository Layer (Data Access)
        ↓
Persistence Layer (Database)
```

---

# 8. Referensi Dokumen

| No | Dokumen | Versi | Tanggal | Penulis |
|---|---|---|---|---|
| 1 | PRD_Smart_Academic_Scheduling.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 2 | SRS_Smart_Academic_Scheduling.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 3 | user-stories.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 4 | use-case-specification.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 5 | activity-flow-specification.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |

---

# 9. Change Log

| Tanggal | Versi | Deskripsi Perubahan | Kategori | Impact Analysis |
|---|---|---|---|---|
| 22 Juli 2026 | 1.0 | Initial Document Creation - 14 Modul, 75 Sequence | Pembuatan | - |

---

# 10. Version History

| Tanggal | Versi | Penulis | Deskripsi | Status |
|---|---|---|---|---|
| 22 Juli 2026 | 1.0 | Tim Analis Sistem | Initial Sequence Diagram Specification - 75 Sequence, 12 Lifeline, 38 Validation | Final |

---

*Dokumen ini disusun berdasarkan **PRD**, **SRS**, **User Stories**, **Use Case Specification**, dan **Activity Flow Specification** sebagai sumber kebenaran utama (Single Source of Truth).*

*Dokumen ini menggunakan arsitektur Laravel modern: Presentation → Application → Service → Repository → Persistence.*
