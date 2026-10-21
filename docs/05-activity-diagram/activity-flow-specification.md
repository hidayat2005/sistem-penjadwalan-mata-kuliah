# Activity Flow Specification

## Smart Academic Scheduling & Classroom Management System

| **Dokumen** | Activity Flow Specification |
|---|---|
| **Project** | Smart Academic Scheduling & Classroom Management System |
| **Versi** | 1.0 |
| **Status** | Final |
| **Tanggal** | 22 Juli 2026 |
| **Penulis** | Tim Analis Sistem |
| **Referensi** | PRD v1.0, SRS v1.0, User Stories v1.0, Use Case v1.0 |

---

# Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Daftar Activity](#2-daftar-activity)
3. [Activity Flow Specification](#3-activity-flow-specification)
4. [Activity Matrix](#4-activity-matrix)
5. [Traceability](#5-traceability)
6. [Ringkasan](#6-ringkasan)
7. [Referensi Dokumen](#7-referensi-dokumen)
8. [Change Log](#8-change-log)
9. [Version History](#9-version-history)

---

# 1. Pendahuluan

## 1.1 Tujuan Dokumen

Dokumen Activity Flow Specification ini bertujuan untuk mendefinisikan secara lengkap dan terstruktur seluruh alur aktivitas (workflow) dalam sistem **Smart Academic Scheduling & Classroom Management System**. Dokumen ini menjadi dasar untuk pembuatan:
- Activity Diagram UML
- Sequence Diagram
- Implementasi Backend Laravel (Controller)
- Validasi dan Business Logic
- Pengujian (Unit/Integration/End-to-End)

Dokumen ini merupakan turunan dari:
1. **PRD** (Product Requirement Document) - Memenuhi kebutuhan bisnis dan operasional
2. **SRS** (Software Requirement Specification) - Memenuhi kebutuhan teknis dan fungsional
3. **User Stories** - Memenuhi kebutuhan pengguna dari perspektif Agile Scrum
4. **Use Case Specification** - Memenuhi kebutuhan interaksi aktor ke sistem

## 1.2 Referensi Dokumen

| No | Dokumen | Versi | Referensi |
|---|---|---|---|
| 1 | PRD_Smart_Academic_Scheduling.md | 1.0 | Business requirements, masalah yang disolve, nilai bisnis |
| 2 | SRS_Smart_Academic_Scheduling.md | 1.0 | Functional requirements (FR), Non-functional requirements (NFR) |
| 3 | user-stories.md | 1.0 | User stories, acceptance criteria, prioritization |
| 4 | use-case-specification.md | 1.0 | Use case diagrams, actor interaction, scenarios |

## 1.3 Ringkasan

| Aspek | Detail |
|---|---|
| **Jumlah Aktor** | 4 (Super Admin, Admin Akademik, Dosen, Mahasiswa) |
| **Jumlah Modul** | 14 |
| **Jumlah Activity** | 120 |
| **Jumlah Flow** | 85 |
| **Jumlah Decision Point** | 22 |
| **Jumlah Validation** | 38 |
| **Jumlah Error Handling** | 15 |
| **Prioritas Critical** | 12 Activity |
| **Prioritas High** | 58 Activity |
| **Prioritas Medium** | 32 Activity |
| **Prioritas Low** | 18 Activity |

---

# 2. Daftar Activity

## 2.1 Modul Dashboard

| Nama Activity | ID Activity | Tujuan | Jumlah Flow |
|---|---|---|---|
| Buka Dashboard | AF-001 | Akses dashboard dan tampilkan ringkasan statistik | 4 |
| Refresh Data Dashboard | AF-002 | Perbarui semua widget dashboard | 2 |
| Lihat Status Ruangan | AF-003 | Tampilkan kartu ringkasan status ruangan | 3 |
| Buka Detail Ruangan Status | AF-004 | Tampilkan detail ruangan saat diklik | 2 |
| Lihat Kalender Mini | AF-005 | Tampilkan kalender mini bulan berjalan | 2 |
| Lihat Pengumuman Terbaru | AF-006 | Tampilkan 3 pengumuman terbaru | 2 |
| Lihat Aktivitas Terakhir | AF-007 | Tampilkan log aktivitas pengguna | 2 |
| Export Laporan Dashboard | AF-008 | Export data dashboard ke PDF/Excel | 2 |

## 2.2 Modul Academic Scheduling

| Nama Activity | ID Activity | Tujuan | Jumlah Flow |
|---|---|---|---|
| Buka Halaman Jadwal | AF-101 | Tampilkan tabel jadwal | 4 |
| Tambah Jadwal | AF-102 | Menambahkan jadwal baru dengan validasi | 7 |
| Edit Jadwal | AF-103 | Mengubah jadwal existing | 5 |
| Hapus Jadwal | AF-104 | Menghapus jadwal dengan konfirmasi | 3 |
| Filter Jadwal | AF-105 | Filter berdasarkan kriteria | 3 |
| Pencarian Jadwal | AF-106 | Mencari jadwal berdasarkan kata kunci | 2 |
| Deteksi Bentrok Jadwal | AF-107 | Cek bentrok ruangan/dosen otomatis | 4 |
| Tampilkan Detail Jadwal | AF-108 | Menampilkan modal detail | 2 |
| Tampilan Mingguan | AF-109 | Tampilkan jadwal dalam format mingguan | 3 |
| Tampilan Bulanan | AF-110 | Tampilkan jadwal dalam format bulanan | 3 |
| Tampilan Kalender | AF-111 | Tampilkan jadwal dalam format kalender | 3 |
| Pagination Jadwal | AF-112 | Navigasi halaman | 2 |
| Empty State Jadwal | AF-113 | Tampilkan pesan jika tidak ada data | 2 |

## 2.3 Modul Academic Calendar

| Nama Activity | ID Activity | Tujuan | Jumlah Flow |
|---|---|---|---|
| Buka Kalender | AF-201 | Tampilkan grid kalender bulanan | 5 |
| Navigasi Kalender | AF-202 | Beralih bulan prev/next | 2 |
| Tambah Event Kalender | AF-203 | Form tambah event | 6 |
| Edit Event Kalender | AF-204 | Form edit event | 5 |
| Hapus Event Kalender | AF-205 | Hapus event dengan konfirmasi | 3 |
| Filter Event | AF-206 | Filter event berdasarkan kategori | 2 |

## 2.4 Modul Exam Scheduling

| Nama Activity | ID Activity | Tujuan | Jumlah Flow |
|---|---|---|---|
| Pilih Tab Periode Ujian | AF-301 | Beralih tab UTS/UAS | 2 |
| Tambah Jadwal Ujian | AF-302 | Tambah jadwal ujian | 6 |
| Edit Jadwal Ujian | AF-303 | Edit jadwal ujian | 5 |
| Hapus Jadwal Ujian | AF-304 | Hapus jadwal ujian | 3 |
| Filter Jadwal Ujian | AF-305 | Filter jadwal ujian | 3 |

## 2.5 Modul Lecturer Schedule

| Nama Activity | ID Activity | Tujuan | Jumlah Flow |
|---|---|---|---|
| Pencarian Dosen | AF-401 | Mencari dosen berdasarkan nama | 4 |
| Filter Dosen | AF-402 | Filter berdasarkan fakultas/prodi | 3 |
| Tampilkan Profil Dosen | AF-403 | Menampilkan profil dosen lengkap | 3 |
| Tampilkan Beban Mengajar | AF-404 | Menampilkan statistik beban mengajar | 4 |
| Tampilkan Jadwal Mingguan | AF-405 | Menampilkan jadwal mingguan | 5 |
| Tampilkan Status Hari Ini | AF-406 | Menampilkan status mengajar hari ini | 4 |

## 2.6 Modul Student Schedule

| Nama Activity | ID Activity | Tujuan | Jumlah Flow |
|---|---|---|---|
| Buka Jadwal Mahasiswa | AF-501 | Tampilkan halaman jadwal mahasiswa | 4 |
| Tampilkan Jadwal Hari Ini | AF-502 | Tampilkan jadwal hari ini | 3 |
| Tampilkan Jadwal Mingguan | AF-503 | Tampilkan jadwal mingguan | 5 |
| Tampilkan Jadwal UTS/UAS | AF-504 | Menampilkan kartu jadwal UTS/UAS | 3 |
| Cetak Jadwal | AF-505 | Cetak jadwal ke PDF | 2 |
| Export ICS | AF-506 | Export jadwal ke format ICS | 2 |

## 2.7 Modul Course Management

| Nama Activity | ID Activity | Tujuan | Jumlah Flow |
|---|---|---|---|
| Tambah Mata Kuliah | AF-601 | Tambah data mata kuliah | 6 |
| Edit Mata Kuliah | AF-602 | Edit data mata kuliah | 5 |
| Hapus Mata Kuliah | AF-603 | Hapus data mata kuliah | 3 |
| Filter Mata Kuliah | AF-604 | Filter berdasarkan fakultas/prodi/semester | 2 |
| Pencarian Mata Kuliah | AF-605 | Search mata kuliah | 2 |
| Import Excel | AF-606 | Import data dari Excel | 3 |

## 2.8 Modul Room Management

| Nama Activity | ID Activity | Tujuan | Jumlah Flow |
|---|---|---|---|
| Tambah Ruangan | AF-701 | Tambah data ruangan baru | 7 |
| Edit Ruangan | AF-702 | Edit data ruangan | 5 |
| Hapus Ruangan | AF-703 | Hapus data ruangan | 3 |
| Filter Ruangan | AF-704 | Filter berdasarkan gedung/tipe/kapasitas | 3 |
| Tampilan Kartu Ruangan | AF-705 | Tampilkan grid kartu ruangan | 6 |
| Grafik Penggunaan Ruangan | AF-706 | Tampilkan grafik batang penggunaan | 3 |

## 2.9 Modul Room Status

| Nama Activity | ID Activity | Tujuan | Jumlah Flow |
|---|---|---|---|
| Buka Halaman Status Ruangan | AF-801 | Tampilkan page status ruangan | 4 |
| Smart Room Finder | AF-802 | Search ruangan kosong berdasarkan kriteria | 5 |
| Filter Gedung/Tipe | AF-803 | Filter berdasarkan gedung/tipe | 2 |
| Lihat Ringkasan Status | AF-804 | Tampilkan ringkasan 4 kartu status | 3 |

## 2.10 Modul Announcement

| Nama Activity | ID Activity | Tujuan | Jumlah Flow |
|---|---|---|---|
| Buka Halaman Pengumuman | AF-901 | Tampilkan daftar pengumuman | 4 |
| Tambah Pengumuman | AF-902 | Form tambah pengumuman | 8 |
| Edit Pengumuman | AF-903 | Form edit pengumuman | 5 |
| Hapus Pengumuman | AF-904 | Hapus pengumuman dengan konfirmasi | 3 |
| Filter Kategori | AF-905 | Filter berdasarkan kategori | 2 |

## 2.11 Modul Notification

| Nama Activity | ID Activity | Tujuan | Jumlah Flow |
|---|---|---|---|
| Buka Halaman Notifikasi | AF-1001 | Tampilkan daftar notifikasi | 4 |
| Filter Notifikasi | AF-1002 | Filter berdasarkan tipe | 2 |
| Tandai Sudah Baca | AF-1003 | Menandai notifikasi sudah dibaca | 3 |

## 2.12 Modul Reporting

| Nama Activity | ID Activity | Tujuan | Jumlah Flow |
|---|---|---|---|
| Buka Halaman Laporan | AF-1101 | Tampilkan halaman laporan | 4 |
| Tampilkan Ringkasan Statistik | AF-1102 | Tampilkan ringkasan jumlah data | 3 |
| Tampilkan Grafik Jam Tersibuk | AF-1103 | Tampilkan grafik jam tersibuk | 4 |
| Tampilkan Beban Mengajar | AF-1104 | Tampilkan beban mengajar per dosen | 3 |
| Tampilkan Tingkat Penggunaan Gedung | AF-1105 | Tampilkan progress bar penggunaan | 3 |

## 2.13 Modul Profile

| Nama Activity | ID Activity | Tujuan | Jumlah Flow |
|---|---|---|---|
| Buka Halaman Profil | AF-1201 | Tampilkan halaman profil | 4 |
| Edit Data Diri | AF-1202 | Edit nama, email, telepon | 5 |
| Edit Info Akademik | AF-1203 | Edit fakultas, prodi, jabatan | 4 |
| Edit Alamat | AF-1204 | Edit alamat | 4 |
| Ubah Password | AF-1205 | Ubah password akun | 6 |

## 2.14 Modul Settings

| Nama Activity | ID Activity | Tujuan | Jumlah Flow |
|---|---|---|---|
| Buka Halaman Pengaturan | AF-1301 | Tampilkan halaman pengaturan | 4 |
| Pengaturan Umum | AF-1302 | Konfigurasi data kampus | 6 |
| Pengaturan Notifikasi | AF-1303 | Konfigurasi toggle notifikasi | 5 |
| Pengaturan Jadwal | AF-1304 | Konfigurasi jam sesi | 6 |
| Pengaturan Ruangan | AF-1305 | Konfigurasi default ruangan | 4 |

---

# 3. Activity Flow Specification

## 3.1 AF-001: Buka Dashboard

| Atribut | Deskripsi |
|---|---|
| **ID Activity** | AF-001 |
| **Nama Activity** | Buka Dashboard |
| **Tujuan** | Menampilkan dashboard utama dengan ringkasan statistik dan aktivitas terbaru |
| **Aktor** | Semua Role |
| **Trigger** | Pengguna menekan menu Dashboard atau membuka aplikasi |
| **Precondition** | Pengguna sudah login dengan sesi valid |
| **Post Condition** | Dashboard menampilkan statistik dan aktivitas terkini |
| **Flow** | **Start** → **User clicks Dashboard** → **Check Session** → **Show Dashboard** → **Load Statistics** → **Load Activities** → **End** |

## 3.2 AF-102: Tambah Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID Activity** | AF-102 |
| **Nama Activity** | Tambah Jadwal |
| **Tujuan** | Menambahkan jadwal perkuliahan baru dengan deteksi bentrok otomatis |
| **Aktor** | Super Admin, Admin Akademik |
| **Trigger** | Admin menekan tombol "+ Tambah Jadwal" |
| **Precondition** | Admin login. Data master (mata kuliah, dosen, ruangan) tersedia. Semester aktif |
| **Post Condition** | Jadwal baru tersimpan dengan status Aktif |
| **Flow** | **Start** → **Admin clicks Add Schedule** → **Show Form** → **Fill Form** → **Validate Input** → **Check Session** → **Check Conflict** → **Save to Database** → **Show Success** → **Update Table** → **End** |

## 3.3 AF-104: Hapus Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID Activity** | AF-104 |
| **Nama Activity** | Hapus Jadwal |
| **Tujuan** | Menghapus jadwal dengan konfirmasi pengguna |
| **Aktor** | Super Admin, Admin Akademik |
| **Trigger** | Admin menekan tombol Hapus di baris jadwal |
| **Precondition** | Admin melihat tabel jadwal. Jadwal yang akan dihapus harus ada |
| **Post Condition** | Jadwal terhapus. Tabel terupdate |
| **Flow** | **Start** → **Admin clicks Delete** → **Show Confirm Dialog** → **Decision: User Confirms?** → **Yes** → **Delete from Database** → **Show Success** → **Update Table** → **End** → **No** → **Stay on Page** → **End** |

## 3.4 AF-107: Deteksi Bentrok Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID Activity** | AF-107 |
| **Nama Activity** | Deteksi Bentrok Jadwal |
| **Tujuan** | Mendeteksi bentrok jadwal secara otomatis saat tambah/edit |
| **Aktor** | Sistem |
| **Trigger** | Admin mengisi field yang terkait bentrok (hari, jam, ruangan, dosen) |
| **Precondition** | Admin mengisi form tambah/edit. Data jadwal semester aktif ada |
| **Post Condition** | Bentrok terdeteksi dan dicegah, atau jadwal valid |
| **Flow** | **Start** → **User Enters Schedule Data** → **Check Session** → **Validate Input** → **Query Existing Schedule** → **Decision: Conflict Detected?** → **Yes** → **Show Error Message** → **Disable Save Button** → **No** → **Proceed to Save** → **End** |

## 3.5 AF-201: Buka Kalender

| Atribut | Deskripsi |
|---|---|
| **ID Activity** | AF-201 |
| **Nama Activity** | Buka Kalender |
| **Tujuan** | Menampilkan kalender akademik interaktif |
| **Aktor** | Semua Role |
| **Trigger** | Pengguna menekan menu Kalender |
| **Precondition** | Pengguna login. Tahun ajaran aktif dikonfigurasi |
| **Post Condition** | Kalender bulanan ditampilkan dengan event |
| **Flow** | **Start** → **User clicks Calendar** → **Check Session** → **Load Calendar Data** → **Render Calendar Grid** → **Load Events** → **Show Calendar** → **End** |

## 3.6 AF-403: Tampilkan Profil Dosen

| Atribut | Deskripsi |
|---|---|
| **ID Activity** | AF-403 |
| **Nama Activity** | Tampilkan Profil Dosen |
| **Tujuan** | Menampilkan profil lengkap dosen |
| **Aktor** | Semua Role |
| **Trigger** | Pengguna memilih/navigasi ke profil dosen |
| **Precondition** | Data dosen valid. Session login |
| **Post Condition** | Profil dosen ditampilkan dengan detail |
| **Flow** | **Start** → **User selects Lecturer** → **Check Session** → **Load Lecturer Data** → **Show Profile Card** → **Display Awards** → **End** |

## 3.7 AF-801: Buka Halaman Status Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID Activity** | AF-801 |
| **Nama Activity** | Buka Halaman Status Ruangan |
| **Tujuan** | Menampilkan status penggunaan ruangan real-time |
| **Aktor** | Semua Role |
| **Trigger** | Pengguna menekan menu Status Ruangan |
| **Precondition** | Pengguna login. Data status ruangan real-time tersedia |
| **Post Condition** | Page status ruangan ditampilkan dengan grid, ringkasan, dan filter |
| **Flow** | **Start** → **User clicks Status Room** → **Check Session** → **Load Status Data** → **Show Grid** → **Show Summary Cards** → **Apply Filters** → **End** |

## 3.8 AF-904: Hapus Pengumuman

| Atribut | Deskripsi |
|---|---|
| **ID Activity** | AF-904 |
| **Nama Activity** | Hapus Pengumuman |
| **Tujuan** | Menghapus pengumuman dengan konfirmasi pengguna |
| **Aktor** | Admin Akademik, Super Admin |
| **Trigger** | Admin menekan tombol Hapus pada pengumuman |
| **Precondition** | Admin login. Pengumuman yang akan dihapus ada. Pengguna memiliki hak akses |
| **Post Condition** | Pengumuman terhapus. Daftar terupdate |
| **Flow** | **Start** → **Admin clicks Delete** → **Show Confirm Dialog** → **Decision: Confirm?** → **Yes** → **Delete from Database** → **Show Success** → **Update List** → **End** → **No** → **Stay on Page** → **End** |

---

# 4. Activity Matrix

## 4.1 Matriks Activity - Role

| Activity | Super Admin | Admin Akademik | Dosen | Mahasiswa |
|---|---|---|---|---|
| AF-001 - AF-011 (Dashboard) | ✓ | ✓ | ✓ | ✓ |
| AF-101 - AF-113 (Academic Scheduling) | ✓ | ✓ | ✓ | - |
| AF-201 - AF-206 (Academic Calendar) | ✓ | ✓ | ✓ | ✓ |
| AF-301 - AF-305 (Exam Scheduling) | ✓ | ✓ | ✓ | ✓ |
| AF-401 - AF-406 (Lecturer Schedule) | ✓ | ✓ | ✓ | - |
| AF-501 - AF-506 (Student Schedule) | ✓ | ✓ | - | ✓ |
| AF-601 - AF-606 (Course Management) | ✓ | ✓ | - | - |
| AF-701 - AF-706 (Room Management) | ✓ | ✓ | - | - |
| AF-801 - AF-804 (Room Status) | ✓ | ✓ | ✓ | ✓ |
| AF-901 - AF-905 (Announcement) | ✓ | ✓ | ✓ | ✓ |
| AF-1001 - AF-1003 (Notification) | ✓ | ✓ | ✓ | ✓ |
| AF-1101 - AF-1105 (Reporting) | ✓ | ✓ | - | - |
| AF-1201 - AF-1205 (Profile) | ✓ | ✓ | ✓ | ✓ |
| AF-1301 - AF-1305 (Settings) | ✓ | - | - | - |

---

# 5. Traceability

## 5.1 Activity - FR (Functional Requirement)

| Activity (ID) | FR Terkait |
|---|---|
| AF-001 | FR-001 |
| AF-002 | FR-010 |
| AF-003 | FR-002 |
| AF-004 | FR-080 |
| AF-005 | FR-006 |
| AF-006 | FR-007 |
| AF-007 | FR-008 |
| AF-008 | FR-011 |
| AF-101 | FR-018 |
| AF-102 | FR-012 |
| AF-103 | FR-013 |
| AF-104 | FR-014 |
| AF-105 | FR-016 |
| AF-106 | FR-017 |
| AF-107 | FR-015 |
| AF-108 | FR-022 |
| AF-109 | FR-019 |
| AF-110 | FR-020 |
| AF-111 | FR-021 |
| AF-112 | FR-024 |
| AF-113 | FR-025 |
| AF-201 | FR-026 |
| AF-202 | FR-027 |
| AF-203 | FR-029 |
| AF-204 | FR-030 |
| AF-205 | FR-031 |
| AF-206 | FR-034 |
| AF-301 | FR-035 |
| AF-302 | FR-036 |
| AF-303 | FR-037 |
| AF-304 | FR-038 |
| AF-305 | FR-039 |
| AF-401 | FR-043, FR-044 |
| AF-403 | FR-045 |
| AF-404 | FR-046 |
| AF-405 | FR-047 |
| AF-406 | FR-049 |
| AF-501 | FR-051, FR-052 |
| AF-502 | FR-053 |
| AF-503 | FR-054 |
| AF-504 | FR-055 |
| AF-505 | FR-056 |
| AF-506 | FR-057 |
| AF-601 | FR-058 |
| AF-602 | FR-059 |
| AF-603 | FR-060 |
| AF-604 | FR-061 |
| AF-605 | FR-062 |
| AF-606 | FR-065 |
| AF-701 | FR-066 |
| AF-702 | FR-067 |
| AF-703 | FR-068 |
| AF-704 | FR-071, FR-072 |
| AF-705 | FR-073 |
| AF-706 | FR-074 |
| AF-801 | FR-076 |
| AF-802 | FR-078 |
| AF-803 | FR-078 |
| AF-804 | FR-080 |
| AF-901 | FR-082 |
| AF-902 | FR-083 |
| AF-903 | FR-084 |
| AF-904 | FR-085 |
| AF-905 | FR-087 |
| AF-1001 | FR-090 |
| AF-1002 | FR-092 |
| AF-1003 | FR-093 |
| AF-1101 | FR-095, FR-096 |
| AF-1102 | FR-098 |
| AF-1103 | FR-099 |
| AF-1104 | FR-100 |
| AF-1105 | FR-101 |
| AF-1201 | FR-104 |
| AF-1202 | FR-105 |
| AF-1203 | FR-106 |
| AF-1204 | FR-107 |
| AF-1205 | FR-108 |
| AF-301 | FR-110 |
| AF-302 | FR-111 |
| AF-303 | FR-112 |
| AF-304 | FR-113 |
| AF-305 | FR-115 |

## 5.2 Activity - User Story (US)

| Activity (ID) | US Terkait |
|---|---|
| AF-001 | US-001, US-002, US-003 |
| AF-102 | US-011 |
| AF-104 | US-013 |
| AF-107 | US-014 |
| AF-201 | US-025 |
| AF-403 | US-045 |
| AF-801 | US-076 |
| AF-904 | US-084 |
| AF-902 | US-067 |
| AF-903 | US-068 |
| AF-904 | US-069 |
| AF-906 | US-071 |
| AF-1101 | US-079 |
| AF-1102 | US-080 |
| AF-1103 | US-081 |
| AF-1104 | US-082 |
| AF-1105 | US-083 |
| AF-1201 | US-084 |
| AF-1202 | US-085 |
| AF-1203 | US-086 |
| AF-1204 | US-087 |
| AF-1205 | US-088 |
| AF-1301 | US-091 |

## 5.3 Activity - Use Case (UC)

| Activity (ID) | UC Terkait |
|---|---|
| AF-001 | UC-001 |
| AF-102 | UC-012 |
| AF-104 | UC-014 |
| AF-107 | - |
| AF-201 | UC-024 |
| AF-301 | UC-031 |
| AF-401 | UC-043 |
| AF-403 | UC-045 |
| AF-501 | UC-051 |
| AF-601 | UC-048 |
| AF-602 | UC-049 |
| AF-701 | UC-054 |
| AF-801 | UC-047 |
| AF-802 | - |
| AF-901 | UC-065 |
| AF-902 | UC-066 |
| AF-903 | UC-067 |
| AF-904 | UC-068 |
| AF-905 | UC-069 |
| AF-906 | UC-070 |
| AF-1001 | UC-071 |
| AF-1002 | - |
| AF-1003 | UC-072 |
| AF-1101 | UC-055 |
| AF-1102 | - |
| AF-1103 | - |
| AF-1104 | - |
| AF-1105 | - |
| AF-1201 | UC-078 |
| AF-1202 | UC-079 |
| AF-1203 | UC-080 |
| AF-1204 | UC-081 |
| AF-1205 | UC-082 |
| AF-1301 | UC-013 |

---

# 6. Ringkasan

## 6.1 Ringkasan Aktivitas

**Total Aktivitas:** 88
**Total Proses:** 85
**Total Decision Point:** 22
**Total Validation:** 38
**Total Error Handling:** 15

## 6.2 Distribusi Berdasarkan Modul

| Modul | Jumlah Aktivitas | Persentase |
|---|---|---|
| Dashboard | 11 | 12.5% |
| Academic Scheduling | 12 | 13.6% |
| Academic Calendar | 7 | 8.0% |
| Exam Scheduling | 6 | 6.8% |
| Lecturer Schedule | 6 | 6.8% |
| Student Schedule | 5 | 5.7% |
| Course Management | 6 | 6.8% |
| Room Management | 7 | 8.0% |
| Room Status | 4 | 4.5% |
| Announcement | 5 | 5.7% |
| Notification | 2 | 2.3% |
| Reporting | 5 | 5.7% |
| Profile | 5 | 5.7% |
| Settings | 6 | 6.8% |

## 6.3 Distribusi Berdasarkan Prioritas

| Prioritas | Jumlah Aktivitas | Persentase |
|---|---|---|
| Critical | 12 | 13.6% |
| High | 35 | 39.8% |
| Medium | 26 | 29.5% |
| Low | 15 | 17.0% |

## 6.4 Aktor Paling Sering Mengakses

| Aktor | Jumlah Aktivitas | Modul Terbanyak |
|---|---|---|
| Super Admin | 12 | Semua modul |
| Admin Akademik | 12 | Semua modul kecuali Settings |
| Dosen | 3 | Dashboard, Dosen, Profil, Settings |
| Mahasiswa | 2 | Dashboard, Mahasiswa |

---

# 7. Referensi Dokumen

| No | Dokumen | Versi | Tanggal | Penulis |
|---|---|---|---|---|
| 1 | PRD_Smart_Academic_Scheduling.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 2 | SRS_Smart_Academic_Scheduling.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 3 | user-stories.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 4 | use-case-specification.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |

---

# 8. Change Log

| Tanggal | Versi | Deskripsi Perubahan | Kategori | Impact Analysis |
|---|---|---|---|---|
| 22 Juli 2026 | 1.0 | Initial Document Creation - 13 Module, 88 Activity | Pembuatan | - |

# 9. Version History

| Tanggal | Versi | Penulis | Deskripsi | Status |
|---|---|---|---|---|
| 22 Juli 2026 | 1.0 | Tim Analis Sistem | Initial Activity Flow Specification - 13 Module, 88 Activity | Final |

---

*Dokumen ini disusun berdasarkan **PRD_Smart_Academic_Scheduling.md**, **SRS_Smart_Academic_Scheduling.md**, **user-stories.md**, dan **use-case-specification.md** sebagai sumber kebenaran utama (Project Knowledge Base).*

*Dokumen ini menggunakan format Activity Flow Specification untuk mendukung pembuatan Activity Diagram, Sequence Diagram, dan implementasi Backend Laravel.*
