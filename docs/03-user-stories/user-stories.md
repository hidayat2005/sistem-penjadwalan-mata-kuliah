# User Stories

## Smart Academic Scheduling & Classroom Management System

| **Dokumen** | User Stories |
|---|---|
| **Project** | Smart Academic Scheduling & Classroom Management System |
| **Versi** | 1.0 |
| **Status** | Draft |
| **Tanggal** | 22 Juli 2026 |
| **Penulis** | Tim Analis Sistem |
| **Referensi** | PRD v1.0, SRS v1.0, Wireframe v1.0 |

---

# Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Daftar Epic](#2-daftar-epic)
3. [Epic 1: Dashboard](#3-epic-1-dashboard)
4. [Epic 2: Academic Scheduling](#4-epic-2-academic-scheduling)
5. [Epic 3: Academic Calendar](#5-epic-3-academic-calendar)
6. [Epic 4: Exam Scheduling](#6-epic-4-exam-scheduling)
7. [Epic 5: Lecturer Schedule](#7-epic-5-lecturer-schedule)
8. [Epic 6: Student Schedule](#8-epic-6-student-schedule)
9. [Epic 7: Course Management](#9-epic-7-course-management)
10. [Epic 8: Room Management](#10-epic-8-room-management)
11. [Epic 9: Room Status](#11-epic-9-room-status)
12. [Epic 10: Announcement](#12-epic-10-announcement)
13. [Epic 11: Notification](#13-epic-11-notification)
14. [Epic 12: Reporting](#14-epic-12-reporting)
15. [Epic 13: Profile](#15-epic-13-profile)
16. [Epic 14: Settings](#16-epic-14-settings)
17. [Ringkasan Story Point](#17-ringkasan-story-point)
18. [Referensi Dokumen](#18-referensi-dokumen)
19. [Change Log](#19-change-log)
20. [Version History](#20-version-history)

---

# 1. Pendahuluan

## 1.1 Tujuan Dokumen

Dokumen User Stories ini bertujuan untuk mengidentifikasi, mendokumentasikan, dan mengelompokkan seluruh kebutuhan pengguna ke dalam format user story sesuai standar Agile Scrum. Dokumen ini menjadi acuan bagi tim pengembangan dalam memahami kebutuhan pengguna dari perspektif end-user dan menjadi dasar dalam perencanaan sprint dan estimasi pekerjaan.

## 1.2 Referensi Dokumen

| No | Referensi | Versi | Deskripsi |
|---|---|---|---|
| 1 | PRD_Smart_Academic_Scheduling.md | 1.0 | Product Requirement Document |
| 2 | SRS_Smart_Academic_Scheduling.md | 1.0 | Software Requirement Specification |
| 3 | smart_academic_wireframe.html | 1.0 | Wireframe Low-Fidelity |

## 1.3 Ringkasan

| Aspek | Detail |
|---|---|
| **Total Epic** | 14 |
| **Total User Stories** | 115 |
| **Total Story Points** | 301 |
| **Modul yang Dicakup** | Dashboard, Academic Scheduling, Academic Calendar, Exam Scheduling, Lecturer Schedule, Student Schedule, Course Management, Room Management, Room Status, Announcement, Notification, Reporting, Profile, Settings |
| **Role Pengguna** | Super Admin, Admin Akademik, Dosen, Mahasiswa |

---

# 2. Daftar Epic

| No | Kode Epic | Nama Epic | Modul | Total US | Total SP |
|---|---|---|---|---|---|
| 1 | EP-01 | Dashboard | Dashboard | 10 | 29 |
| 2 | EP-02 | Academic Scheduling | Jadwal Perkuliahan | 14 | 44 |
| 3 | EP-03 | Academic Calendar | Kalender Akademik | 7 | 19 |
| 4 | EP-04 | Exam Scheduling | Jadwal UTS/UAS | 6 | 17 |
| 5 | EP-05 | Lecturer Schedule | Jadwal Dosen | 6 | 16 |
| 6 | EP-06 | Student Schedule | Jadwal Mahasiswa | 7 | 19 |
| 7 | EP-07 | Course Management | Manajemen Mata Kuliah | 7 | 20 |
| 8 | EP-08 | Room Management | Manajemen Ruangan | 7 | 20 |
| 9 | EP-09 | Room Status | Status Ruangan | 6 | 17 |
| 10 | EP-10 | Announcement | Pengumuman | 7 | 19 |
| 11 | EP-11 | Notification | Notifikasi | 5 | 14 |
| 12 | EP-12 | Reporting | Laporan | 6 | 17 |
| 13 | EP-13 | Profile | Profil | 6 | 16 |
| 14 | EP-14 | Settings | Pengaturan | 7 | 18 |
| | | | **TOTAL** | **91** | **285** |

---

# 3. Epic 1: Dashboard

## 3.1 Nama Epic
**EP-01: Dashboard**

## 3.2 Tujuan Epic
Menyediakan tampilan ringkasan aktivitas akademik secara real-time yang memberikan gambaran cepat kepada seluruh pengguna tentang kondisi sistem secara keseluruhan.

## 3.3 Deskripsi Epic
Dashboard adalah halaman utama yang ditampilkan setelah pengguna login. Modul ini menampilkan statistik total, status ruangan, jadwal hari ini, timeline aktivitas, grafik penggunaan, kalender mini, pengumuman terbaru, dan statistik perkuliahan semester. Seluruh widget menampilkan data real-time dan dapat dikustomisasi berdasarkan role pengguna.

## 3.4 Daftar User Story

### US-001: Ringkasan Statistik Dashboard

| Atribut | Deskripsi |
|---|---|
| **ID** | US-001 |
| **Judul** | Ringkasan Statistik Dashboard |
| **Role** | Semua Role (Super Admin, Admin Akademik, Dosen, Mahasiswa) |
| **Deskripsi** | Sistem menampilkan 4 kartu statistik berisi total Mata Kuliah, Dosen, Mahasiswa, dan Ruangan dengan indikator tren (persentase perubahan dari periode sebelumnya) |
| **Prioritas** | Critical |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data master mata kuliah, dosen, mahasiswa, ruangan |
| **Acceptance Criteria** | **Given** pengguna sudah login dan membuka halaman Dashboard<br>**When** halaman Dashboard dimuat<br>**Then** tampilkan 4 kartu statistik dalam format grid<br>**And** setiap kartu menampilkan angka total dalam font besar<br>**And** setiap kartu menampilkan indikator tren ▲/▼ dengan persentase perubahan<br>**And** data diperbarui secara real-time dari database |
| **Business Rules** | Data dihitung dari semester aktif (BR-003, BR-008) |
| **Catatan** | Indikator hijau ▲ untuk kenaikan, merah ▼ untuk penurunan |

### US-002: Status Ruangan Ringkas

| Atribut | Deskripsi |
|---|---|
| **ID** | US-002 |
| **Judul** | Status Ruangan Ringkas |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan 2 kartu: Ruangan Kosong (indikator hijau) dan Sedang Dipakai (indikator merah), beserta jumlah masing-masing. Kartu dapat diklik untuk navigasi ke halaman Status Ruangan |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Data status ruangan real-time |
| **Acceptance Criteria** | **Given** pengguna membuka halaman Dashboard<br>**When** melihat kartu Status Ruangan<br>**Then** tampilkan kartu "Ruangan Kosong" dengan indikator hijau dan jumlah<br>**And** tampilkan kartu "Sedang Dipakai" dengan indikator merah dan jumlah<br>**When** mengklik salah satu kartu<br>**Then** navigasi ke halaman Status Ruangan |
| **Business Rules** | Status ruangan real-time (BR-009) |
| **Catatan** | Jumlah ruangan maintenance juga ditampilkan sebagai info tambahan |

### US-003: Jadwal Hari Ini Dashboard

| Atribut | Deskripsi |
|---|---|
| **ID** | US-003 |
| **Judul** | Jadwal Hari Ini Dashboard |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan daftar jadwal perkuliahan hari ini dengan informasi waktu, mata kuliah, dosen, ruangan, dan status (Berlangsung/Akan Datang). Dilengkapi tombol "Lihat Semua" untuk navigasi ke halaman Jadwal Perkuliahan |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data jadwal perkuliahan, filter tanggal hari ini |
| **Acceptance Criteria** | **Given** pengguna membuka halaman Dashboard<br>**When** melihat widget Jadwal Hari Ini<br>**Then** tampilkan daftar minimal 3 jadwal hari ini<br>**And** setiap item menampilkan jam (mulai-selesai), nama mata kuliah, dosen, ruangan<br>**And** status "Berlangsung" jika waktu saat ini dalam range jadwal<br>**And** status "Akan Datang" jika waktu belum tiba<br>**When** mengklik tombol "Lihat Semua"<br>**Then** navigasi ke halaman Jadwal Perkuliahan |
| **Business Rules** | Data berdasarkan hari dan tanggal sistem saat ini |
| **Catatan** | Jika tidak ada jadwal, tampilkan empty state |

### US-004: Timeline Aktivitas Akademik

| Atribut | Deskripsi |
|---|---|
| **ID** | US-004 |
| **Judul** | Timeline Aktivitas Akademik |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan timeline vertikal aktivitas akademik hari ini dengan timestamp, deskripsi, dan indikator visual berbeda untuk setiap tipe aktivitas |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Log aktivitas sistem / data jadwal hari ini |
| **Acceptance Criteria** | **Given** pengguna membuka halaman Dashboard<br>**When** melihat widget Timeline<br>**Then** tampilkan minimal 4 aktivitas dengan timestamp<br>**And** setiap aktivitas memiliki indikator visual (titik) berbeda berdasarkan tipe<br>**And** urutan dari waktu paling awal ke paling akhir |
| **Business Rules** | Hanya aktivitas hari ini |
| **Catatan** | Timeline menggunakan border kiri sebagai garis waktu |

### US-005: Grafik Penggunaan Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | US-005 |
| **Judul** | Grafik Penggunaan Ruangan |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan grafik batang penggunaan ruangan per hari dalam seminggu (Senin-Sabtu) dengan legenda warna |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 5 Story Points |
| **Dependency** | Data penggunaan ruangan 7 hari terakhir |
| **Acceptance Criteria** | **Given** pengguna membuka halaman Dashboard<br>**When** melihat widget Grafik Penggunaan<br>**Then** tampilkan grafik batang untuk hari Senin-Sabtu<br>**And** sumbu X menampilkan nama hari<br>**And** sumbu Y menampilkan persentase 0-100%<br>**And** legenda: Ruangan Terpakai (hitam), Ruangan Kosong (putih)<br>**When** mouse hover pada batang<br>**Then** tooltip menampilkan detail persentase |
| **Business Rules** | Data 7 hari terakhir |
| **Catatan** | Chart menggunakan chart library yang responsif |

### US-006: Kalender Mini

| Atribut | Deskripsi |
|---|---|
| **ID** | US-006 |
| **Judul** | Kalender Mini |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan kalender mini bulan berjalan dengan grid 7 kolom (Senin-Minggu), highlight tanggal hari ini, dan marker untuk tanggal yang memiliki event akademik |
| **Prioritas** | Low |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Event kalender akademik |
| **Acceptance Criteria** | **Given** pengguna membuka halaman Dashboard<br>**When** melihat widget Kalender Mini<br>**Then** tampilkan grid kalender 7 kolom<br>**And** highlight tanggal hari ini dengan background berbeda<br>**And** marker pada tanggal yang memiliki event<br>**And** label bulan dan tahun di header |
| **Business Rules** | Bulan dan tahun sesuai sistem |
| **Catatan** | Navigasi bulan tidak diperlukan di mini kalender |

### US-007: Pengumuman Terbaru Dashboard

| Atribut | Deskripsi |
|---|---|
| **ID** | US-007 |
| **Judul** | Pengumuman Terbaru Dashboard |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan 3 pengumuman terbaru dengan tanggal, kategori, judul, dan preview singkat. Dilengkapi tombol "Lihat Semua" untuk navigasi ke halaman Pengumuman |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Data pengumuman terpublikasi |
| **Acceptance Criteria** | **Given** pengguna membuka halaman Dashboard<br>**When** melihat widget Pengumuman Terbaru<br>**Then** tampilkan 3 pengumuman terbaru<br>**And** setiap item menampilkan tanggal, label kategori, judul, preview<br>**When** mengklik item atau "Lihat Semua"<br>**Then** navigasi ke halaman Pengumuman |
| **Business Rules** | Hanya pengumuman status published |
| **Catatan** | Prioritas pengumuman Mendesak ditampilkan paling atas |

### US-008: Aktivitas Terakhir

| Atribut | Deskripsi |
|---|---|
| **ID** | US-008 |
| **Judul** | Aktivitas Terakhir |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan log aktivitas terakhir pengguna dengan avatar, deskripsi aktivitas, dan timestamp relatif |
| **Prioritas** | Low |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Sistem logging aktivitas |
| **Acceptance Criteria** | **Given** pengguna membuka halaman Dashboard<br>**When** melihat widget Aktivitas Terakhir<br>**Then** tampilkan 3 aktivitas terbaru<br>**And** setiap item menampilkan avatar, nama user, deskripsi aksi, timestamp relatif<br>**And** format waktu: "X jam/menit yang lalu" |
| **Business Rules** | Hanya aktivitas user yang login |
| **Catatan** | Avatar dapat menggunakan placeholder |

### US-009: Statistik Perkuliahan Semester

| Atribut | Deskripsi |
|---|---|
| **ID** | US-009 |
| **Judul** | Statistik Perkuliahan Semester |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan 3 panel statistik: (1) Grafik distribusi SKS per hari, (2) Bar chart beban mengajar per fakultas, (3) Progress bar tingkat penggunaan gedung |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 5 Story Points |
| **Dependency** | Data jadwal semester aktif |
| **Acceptance Criteria** | **Given** pengguna membuka halaman Dashboard<br>**When** melihat widget Statistik Perkuliahan<br>**Then** tampilkan grafik distribusi SKS per hari (Senin-Jumat)<br>**And** tampilkan bar chart beban mengajar per fakultas<br>**And** tampilkan progress bar tingkat penggunaan per gedung<br>**And** data real-time semester aktif |
| **Business Rules** | Data hanya untuk semester aktif (BR-003) |
| **Catatan** | 3 panel dalam 1 card dengan grid 3 kolom |

### US-010: Refresh Data dan Export Dashboard

| Atribut | Deskripsi |
|---|---|
| **ID** | US-010 |
| **Judul** | Refresh Data dan Export Dashboard |
| **Role** | Semua Role (Refresh), Super Admin & Admin Akademik (Export) |
| **Deskripsi** | Tombol Refresh untuk memperbarui semua widget tanpa reload halaman. Tombol Export untuk mengekspor ringkasan dashboard ke format PDF/Excel (hanya untuk Admin) |
| **Prioritas** | Low |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Semua widget dashboard, export library |
| **Acceptance Criteria** | **Given** pengguna membuka halaman Dashboard<br>**When** mengklik tombol Refresh<br>**Then** tampilkan loading indicator<br>**And** semua widget terupdate<br>**And** tidak reload halaman penuh<br>**When** Admin mengklik tombol Export (visible untuk Admin)<br>**Then** generate dan download file PDF/Excel berisi ringkasan dashboard |
| **Business Rules** | - |
| **Catatan** | Tombol Export hanya visible untuk Super Admin dan Admin Akademik |

---

# 4. Epic 2: Academic Scheduling

## 4.1 Nama Epic
**EP-02: Academic Scheduling**

## 4.2 Tujuan Epic
Mengelola seluruh proses penjadwalan perkuliahan dengan deteksi bentrok otomatis, multi-kriteria filter, dan berbagai tampilan visual untuk memastikan penjadwalan yang efisien dan bebas konflik.

## 4.3 Deskripsi Epic
Modul ini menyediakan CRUD jadwal perkuliahan lengkap dengan deteksi bentrok otomatis untuk ruangan dan dosen, filter multi-kriteria, tampilan tabel/mingguan/bulanan/kalender, detail jadwal, status, pagination, dan empty state.

## 4.4 Daftar User Story

### US-011: Tambah Jadwal Perkuliahan

| Atribut | Deskripsi |
|---|---|
| **ID** | US-011 |
| **Judul** | Tambah Jadwal Perkuliahan |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Admin dapat menambahkan jadwal perkuliahan baru melalui modal form dengan field: Mata Kuliah, Dosen Pengampu, Hari, Jam Mulai, Jam Selesai, Ruangan, Kelas, Semester, dan Keterangan |
| **Prioritas** | Critical |
| **Estimasi Kompleksitas** | 5 Story Points |
| **Dependency** | Master Mata Kuliah, Master Dosen, Master Ruangan, Semester Aktif |
| **Acceptance Criteria** | **Given** Admin membuka halaman Jadwal Perkuliahan<br>**When** mengklik tombol "+ Tambah Jadwal"<br>**Then** modal form muncul dengan field-field wajib<br>**And** banner peringatan "Deteksi Bentrok Jadwal Aktif" di bagian atas<br>**When** mengisi semua field wajib dan mengklik "Simpan Jadwal"<br>**Then** sistem memvalidasi input<br>**And** sistem memeriksa bentrok ruangan dan dosen<br>**And** jika tidak ada bentrok, data tersimpan<br>**And** tampilkan toast notification "Jadwal berhasil ditambahkan"<br>**And** tabel jadwal terupdate |
| **Business Rules** | BR-001 (tidak bentrok ruangan), BR-002 (tidak bentrok dosen), BR-003 (semester aktif), BR-005 (ruangan tidak maintenance), BR-008 (jadwal per semester) |
| **Catatan** | Semua field wajib kecuali Keterangan |

### US-012: Edit Jadwal Perkuliahan

| Atribut | Deskripsi |
|---|---|
| **ID** | US-012 |
| **Judul** | Edit Jadwal Perkuliahan |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Admin dapat mengubah data jadwal yang sudah ada melalui form edit dengan pre-populated data |
| **Prioritas** | Critical |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | US-011 (Tambah Jadwal) |
| **Acceptance Criteria** | **Given** Admin melihat tabel jadwal<br>**When** mengklik tombol "Detail" lalu "Edit"<br>**Then** modal form edit muncul dengan data existing terisi<br>**When** mengubah data dan mengklik Simpan<br>**Then** sistem memvalidasi perubahan<br>**And** memeriksa bentrok untuk perubahan baru<br>**And** data terupdate di database<br>**And** tampilkan toast sukses |
| **Business Rules** | Sama dengan US-011 |
| **Catatan** | Tombol Edit di modal Detail dan di baris tabel |

### US-013: Hapus Jadwal Perkuliahan

| Atribut | Deskripsi |
|---|---|
| **ID** | US-013 |
| **Judul** | Hapus Jadwal Perkuliahan |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Admin dapat menghapus jadwal dengan konfirmasi sebelum penghapusan |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | US-011 (Tambah Jadwal) |
| **Acceptance Criteria** | **Given** Admin melihat modal Detail atau tabel jadwal<br>**When** mengklik tombol "Hapus"<br>**Then** modal konfirmasi muncul "Apakah Anda yakin ingin menghapus jadwal ini?"<br>**When** mengkonfirmasi<br>**Then** data terhapus dari database<br>**And** tampilkan toast "Jadwal berhasil dihapus"<br>**And** tabel jadwal terupdate |
| **Business Rules** | - |
| **Catatan** | Konfirmasi wajib sebelum penghapusan |

### US-014: Deteksi Bentrok Otomatis

| Atribut | Deskripsi |
|---|---|
| **ID** | US-014 |
| **Judul** | Deteksi Bentrok Otomatis |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Sistem secara otomatis mendeteksi bentrok jadwal (ruangan dan dosen) saat penambahan atau pengeditan jadwal dan menampilkan pesan error yang spesifik |
| **Prioritas** | Critical |
| **Estimasi Kompleksitas** | 5 Story Points |
| **Dependency** | Seluruh data jadwal perkuliahan |
| **Acceptance Criteria** | **Given** Admin mengisi form tambah/edit jadwal<br>**When** memilih ruangan yang sudah dipakai pada hari dan jam yang sama<br>**Then** tampilkan pesan error "Ruangan [nama] sudah dipakai pada [hari] [jam] untuk matakuliah [nama]"<br>**And** tombol Simpan disabled<br>**When** memilih dosen yang sudah memiliki jadwal di hari dan jam yang sama<br>**Then** tampilkan pesan error "Dosen [nama] memiliki jadwal bentrok pada [hari] [jam]"<br>**And** tombol Simpan disabled |
| **Business Rules** | BR-001 (tidak bentrok ruangan), BR-002 (tidak bentrok dosen) |
| **Catatan** | Validasi real-time saat user mengubah field |

### US-015: Filter Multi-Kriteria Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | US-015 |
| **Judul** | Filter Multi-Kriteria Jadwal |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menyediakan 6 dropdown filter (Fakultas, Prodi, Semester, Kelas, Hari, Gedung) yang dapat dikombinasikan untuk memfilter jadwal |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data master (fakultas, prodi, semester, kelas, hari, gedung) |
| **Acceptance Criteria** | **Given** halaman Jadwal Perkuliahan terbuka<br>**When** memilih filter Fakultas "FTEIC"<br>**Then** tabel jadwal hanya menampilkan jadwal fakultas FTEIC<br>**When** menambahkan filter Hari "Senin"<br>**Then** tabel hanya menampilkan jadwal FTEIC di hari Senin<br>**When** mengklik Reset Filter<br>**Then** semua filter direset dan tabel menampilkan semua jadwal |
| **Business Rules** | - |
| **Catatan** | Filter menggunakan kombinasi AND logic |

### US-016: Pencarian Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | US-016 |
| **Judul** | Pencarian Jadwal |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menyediakan field pencarian untuk mencari jadwal berdasarkan nama mata kuliah, dosen, atau ruangan dengan partial matching |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Data jadwal |
| **Acceptance Criteria** | **Given** halaman Jadwal Perkuliahan terbuka<br>**When** memasukkan "Algoritma" di search field<br>**Then** tabel hanya menampilkan jadwal yang mengandung "Algoritma"<br>**When** memasukkan "Dr. Andi"<br>**Then** tabel hanya menampilkan jadwal dosen "Dr. Andi"<br>**And** pencarian case-insensitive<br>**And** pencarian partial matching |
| **Business Rules** | - |
| **Catatan** | Search mencari di kolom: mata kuliah, dosen, ruangan |

### US-017: Tampilan Tabel Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | US-017 |
| **Judul** | Tampilan Tabel Jadwal |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan jadwal dalam format tabel dengan kolom: Checkbox, Hari, Jam, Mata Kuliah, Dosen, Ruangan, Gedung, SKS, Status, Aksi |
| **Prioritas** | Critical |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data jadwal |
| **Acceptance Criteria** | **Given** halaman Jadwal Perkuliahan terbuka<br>**When** view mode "Tabel" aktif<br>**Then** tampilkan tabel dengan 10 kolom<br>**And** setiap baris memiliki checkbox di kolom pertama<br>**And** kolom Aksi berisi tombol "Detail"<br>**And** baris memiliki hover effect<br>**And** tabel scrollable horizontal di tablet/mobile |
| **Business Rules** | - |
| **Catatan** | Tabel default view di halaman |

### US-018: Tampilan Mingguan Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | US-018 |
| **Judul** | Tampilan Mingguan Jadwal |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan jadwal dalam grid mingguan (Jam x Hari) dengan card jadwal di setiap cell |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 5 Story Points |
| **Dependency** | Data jadwal |
| **Acceptance Criteria** | **Given** halaman Jadwal Perkuliahan terbuka<br>**When** mengklik tombol "Mingguan"<br>**Then** tampilkan grid 6 kolom (Jam, Senin-Jumat)<br>**And** setiap cell berisi card mini jadwal jika ada<br>**And** card menampilkan nama mata kuliah dan ruangan<br>**When** mengklik card<br>**Then** tampilkan detail jadwal |
| **Business Rules** | - |
| **Catatan** | Navigasi prev/next minggu |

### US-019: Tampilan Bulanan Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | US-019 |
| **Judul** | Tampilan Bulanan Jadwal |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan jadwal dalam grid kalender bulanan dengan jadwal di setiap tanggal |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 5 Story Points |
| **Dependency** | Data jadwal |
| **Acceptance Criteria** | **Given** halaman Jadwal Perkuliahan terbuka<br>**When** mengklik tombol "Bulanan"<br>**Then** tampilkan grid kalender bulanan dengan header hari<br>**And** setiap tanggal menampilkan jadwal yang ada<br>**When** mengklik tanggal tertentu<br>**Then** filter jadwal untuk tanggal tersebut<br>**And** navigasi prev/next bulan tersedia |
| **Business Rules** | - |
| **Catatan** | - |

### US-020: Tampilan Kalender Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | US-020 |
| **Judul** | Tampilan Kalender Jadwal |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan jadwal dalam view kalender interaktif |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 5 Story Points |
| **Dependency** | Data jadwal, kalender library |
| **Acceptance Criteria** | **Given** halaman Jadwal Perkuliahan terbuka<br>**When** mengklik tombol "Kalender"<br>**Then** tampilkan view kalender full-screen<br>**And** event jadwal ditampilkan di setiap hari<br>**When** mengklik event jadwal<br>**Then** tampilkan detail jadwal |
| **Business Rules** | - |
| **Catatan** | Menggunakan kalender library |

### US-021: Detail Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | US-021 |
| **Judul** | Detail Jadwal |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan modal detail jadwal dengan informasi lengkap: Mata Kuliah, Dosen, Hari & Jam, Ruangan, Kelas, SKS, Status |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Data jadwal |
| **Acceptance Criteria** | **Given** pengguna melihat tabel jadwal<br>**When** mengklik tombol "Detail" di baris jadwal<br>**Then** modal detail muncul<br>**And** menampilkan 6 field: Mata Kuliah, Dosen, Hari & Jam, Ruangan, Kelas, SKS<br>**And** menampilkan Status jadwal<br>**And** footer berisi tombol: Tutup, Edit, Hapus |
| **Business Rules** | - |
| **Catatan** | Modal dengan grid 2x3 field |

### US-022: Status Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | US-022 |
| **Judul** | Status Jadwal |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan badge status jadwal (Aktif/Dipesan) di kolom Status tabel |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 1 Story Point |
| **Dependency** | Data jadwal |
| **Acceptance Criteria** | **Given** pengguna melihat tabel jadwal<br>**When** melihat kolom Status<br>**Then** badge "Aktif" ditampilkan dengan border putih<br>**And** badge "Dipesan" ditampilkan dengan background hitam |
| **Business Rules** | - |
| **Catatan** | Status dari field di database |

### US-023: Pagination Tabel Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | US-023 |
| **Judul** | Pagination Tabel Jadwal |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan pagination di bawah tabel jadwal dengan tombol prev/next, nomor halaman, dan info "Menampilkan X-Y dari Z data" |
| **Prioritas** | Low |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Data jadwal |
| **Acceptance Criteria** | **Given** tabel jadwal memiliki lebih dari 10 data<br>**When** halaman 1 aktif<br>**Then** tampilkan 10 jadwal pertama<br>**And** tampilkan info "Menampilkan 1-10 dari Z data"<br>**When** mengklik halaman 2<br>**Then** tampilkan jadwal 11-20<br>**And** halaman aktif di-highlight |
| **Business Rules** | Default 10 data per halaman |
| **Catatan** | Pagination menggunakan server-side |

### US-024: Empty State Tabel Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | US-024 |
| **Judul** | Empty State Tabel Jadwal |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan UI empty state dengan ikon, pesan informatif, dan tombol Reset Filter ketika filter/pencarian tidak menghasilkan data |
| **Prioritas** | Low |
| **Estimasi Kompleksitas** | 1 Story Point |
| **Dependency** | Filter dan pencarian |
| **Acceptance Criteria** | **Given** filter atau pencarian menghasilkan 0 data<br>**When** tabel kosong<br>**Then** tampilkan empty state dengan ikon 📭<br>**And** pesan "Tidak ada jadwal ditemukan"<br>**And** sub-pesan "Coba ubah filter atau kata kunci pencarian"<br>**And** tombol "Reset Filter"<br>**When** mengklik Reset Filter<br>**Then** semua filter direset |
| **Business Rules** | - |
| **Catatan** | Empty state component reusable |

---

# 5. Epic 3: Academic Calendar

## 5.1 Nama Epic
**EP-03: Academic Calendar**

## 5.2 Tujuan Epic
Menyediakan kalender akademik interaktif untuk menampilkan dan mengelola event-event penting dalam satu tahun ajaran.

## 5.3 Deskripsi Epic
Modul kalender akademik menampilkan kalender bulanan dengan event, navigasi antar bulan, legenda tipe event, tabel daftar event, dan kemampuan CRUD event untuk Admin.

## 5.4 Daftar User Story

### US-025: Tampilan Kalender Bulanan

| Atribut | Deskripsi |
|---|---|
| **ID** | US-025 |
| **Judul** | Tampilan Kalender Bulanan |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan kalender akademik dalam format grid bulanan penuh (7 kolom x 5-6 baris) dengan event yang ditampilkan pada tanggal terkait |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 5 Story Points |
| **Dependency** | Data event kalender akademik |
| **Acceptance Criteria** | **Given** pengguna membuka halaman Kalender Akademik<br>**When** halaman dimuat<br>**Then** tampilkan grid kalender bulanan dengan header hari (Senin-Minggu)<br>**And** setiap cell menampilkan tanggal<br>**And** event ditampilkan pada tanggal yang sesuai dengan label tipe event<br>**And** tanggal di luar bulan berjalan ditampilkan dengan style berbeda |
| **Business Rules** | Tahun ajaran aktif dari pengaturan |
| **Catatan** | Event dengan style berbeda berdasarkan tipe |

### US-026: Navigasi Periode Kalender

| Atribut | Deskripsi |
|---|---|
| **ID** | US-026 |
| **Judul** | Navigasi Periode Kalender |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menyediakan tombol navigasi prev/next untuk bergeser antar bulan |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | US-025 (Tampilan Kalender) |
| **Acceptance Criteria** | **Given** halaman Kalender Akademik terbuka<br>**When** mengklik tombol "Prev"<br>**Then** kalender bergeser ke bulan sebelumnya<br>**When** mengklik tombol "Next"<br>**Then** kalender bergeser ke bulan berikutnya<br>**And** label tahun ajaran aktif tetap ditampilkan |
| **Business Rules** | Tahun ajaran aktif dari pengaturan |
| **Catatan** | Label "Juli 2026 - Juni 2027" sebagai tahun ajaran |

### US-027: Legenda Tipe Event

| Atribut | Deskripsi |
|---|---|
| **ID** | US-027 |
| **Judul** | Legenda Tipe Event |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan legenda tipe event dengan indikator visual (warna/pattern) berbeda di atas kalender |
| **Prioritas** | Low |
| **Estimasi Kompleksitas** | 1 Story Point |
| **Dependency** | Data tipe event |
| **Acceptance Criteria** | **Given** halaman Kalender Akademik terbuka<br>**When** melihat bagian legenda<br>**Then** tampilkan minimal 5 tipe event: Awal/Akhir Semester, UTS, UAS, Wisuda, Libur<br>**And** setiap tipe memiliki indikator visual berbeda |
| **Business Rules** | - |
| **Catatan** | Menggunakan pola visual: hitam solid, putih border, abu-abu, border putus-putus, bulat |

### US-028: Tambah Event Kalender

| Atribut | Deskripsi |
|---|---|
| **ID** | US-028 |
| **Judul** | Tambah Event Kalender |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Admin dapat menambahkan event akademik melalui modal form dengan field: Nama Event, Tanggal Mulai, Tanggal Selesai, Tipe Event (6 pilihan), Keterangan |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data kalender akademik |
| **Acceptance Criteria** | **Given** Admin membuka halaman Kalender Akademik<br>**When** mengklik tombol "+ Tambah Event"<br>**Then** modal form muncul<br>**And** field: Nama Event (wajib), Tanggal Mulai (wajib), Tanggal Selesai, Tipe Event (wajib), Keterangan<br>**And** pilihan Tipe Event: Awal Semester, Akhir Semester, UTS, UAS, Wisuda, Libur<br>**When** mengisi form dan klik Simpan<br>**Then** data tersimpan<br>**And** event muncul di kalender<br>**And** tampilkan toast sukses |
| **Business Rules** | Tipe event harus dari daftar (BR-032) |
| **Catatan** | Tipe event dipilih melalui tombol kategori |

### US-029: Edit Event Kalender

| Atribut | Deskripsi |
|---|---|
| **ID** | US-029 |
| **Judul** | Edit Event Kalender |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Admin dapat mengubah data event yang sudah ada |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | US-028 (Tambah Event) |
| **Acceptance Criteria** | **Given** Admin melihat daftar event di tabel<br>**When** mengklik tombol Edit di baris event<br>**Then** modal form edit muncul dengan data existing<br>**When** mengubah data dan klik Simpan<br>**Then** data terupdate di kalender dan tabel |
| **Business Rules** | Sama dengan US-028 |
| **Catatan** | - |

### US-030: Hapus Event Kalender

| Atribut | Deskripsi |
|---|---|
| **ID** | US-030 |
| **Judul** | Hapus Event Kalender |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Admin dapat menghapus event dengan konfirmasi |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 1 Story Point |
| **Dependency** | US-028 (Tambah Event) |
| **Acceptance Criteria** | **Given** Admin melihat tabel daftar event<br>**When** mengklik tombol Hapus<br>**Then** modal konfirmasi muncul<br>**When** mengkonfirmasi<br>**Then** event terhapus dari kalender dan tabel<br>**And** tampilkan toast sukses |
| **Business Rules** | - |
| **Catatan** | Konfirmasi wajib |

### US-031: Tabel Daftar Event

| Atribut | Deskripsi |
|---|---|
| **ID** | US-031 |
| **Judul** | Tabel Daftar Event |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan tabel daftar event akademik di bawah kalender dengan kolom: Tanggal, Event, Tipe, Keterangan |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Data event |
| **Acceptance Criteria** | **Given** halaman Kalender Akademik terbuka<br>**When** melihat bagian Tabel Daftar Event<br>**Then** tampilkan tabel dengan 4 kolom: Tanggal, Event, Tipe, Keterangan<br>**And** data terurut berdasarkan tanggal<br>**And** tabel responsif |
| **Business Rules** | - |
| **Catatan** | Menampilkan semua event semester aktif |

---

# 6. Epic 4: Exam Scheduling

## 6.1 Nama Epic
**EP-04: Exam Scheduling**

## 6.2 Tujuan Epic
Mengelola jadwal ujian tengah semester (UTS) dan akhir semester (UAS) dengan pengelompokan berdasarkan periode.

## 6.3 Deskripsi Epic
Modul ini menyediakan pengelolaan jadwal ujian dengan tab periode (UTS/UAS Ganjil/Genap), filter, tabel jadwal ujian, CRUD jadwal ujian, dan export PDF.

## 6.4 Daftar User Story

### US-032: Tab Periode Ujian

| Atribut | Deskripsi |
|---|---|
| **ID** | US-032 |
| **Judul** | Tab Periode Ujian |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan 4 tab untuk beralih antar periode ujian: UTS Semester Ganjil, UAS Semester Ganjil, UTS Semester Genap, UAS Semester Genap |
| **Prioritas** | Critical |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Data jadwal ujian |
| **Acceptance Criteria** | **Given** pengguna membuka halaman Jadwal UTS/UAS<br>**When** halaman dimuat<br>**Then** tampilkan 4 tab: UTS Ganjil, UAS Ganjil, UTS Genap, UAS Genap<br>**And** tab aktif memiliki style berbeda<br>**When** mengklik tab berbeda<br>**Then** tabel jadwal ujian berubah sesuai periode yang dipilih |
| **Business Rules** | BR-010 (UTS/UAS periode terpisah) |
| **Catatan** | Default tab sesuai semester aktif |

### US-033: Tambah Jadwal Ujian

| Atribut | Deskripsi |
|---|---|
| **ID** | US-033 |
| **Judul** | Tambah Jadwal Ujian |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Admin dapat menambahkan jadwal ujian baru melalui form |
| **Prioritas** | Critical |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Master Mata Kuliah, Master Dosen, Master Ruangan, Semester Aktif |
| **Acceptance Criteria** | **Given** Admin membuka halaman Jadwal UTS/UAS<br>**When** mengklik tombol "+ Tambah Jadwal Ujian"<br>**Then** form tambah jadwal ujian muncul<br>**And** field: Tanggal, Jam, Mata Kuliah, Dosen, Ruangan, Kelas, Peserta<br>**When** mengisi form dan klik Simpan<br>**Then** data tersimpan<br>**And** tampilkan toast sukses |
| **Business Rules** | Tanggal ujian harus dalam periode yang dipilih, peserta > 0 |
| **Catatan** | - |

### US-034: Filter Jadwal Ujian

| Atribut | Deskripsi |
|---|---|
| **ID** | US-034 |
| **Judul** | Filter Jadwal Ujian |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menyediakan 4 dropdown filter: Fakultas, Program Studi, Semester, Mata Kuliah |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Data master |
| **Acceptance Criteria** | **Given** halaman Jadwal UTS/UAS terbuka<br>**When** memilih filter Fakultas<br>**Then** tabel hanya menampilkan jadwal ujian untuk fakultas tersebut<br>**When** menambahkan filter Prodi<br>**Then** tabel lebih spesifik lagi<br>**And** semua filter dapat dikombinasikan |
| **Business Rules** | - |
| **Catatan** | 4 dropdown dalam 1 card filter |

### US-035: Tabel Jadwal Ujian

| Atribut | Deskripsi |
|---|---|
| **ID** | US-035 |
| **Judul** | Tabel Jadwal Ujian |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan tabel jadwal ujian dengan kolom: Tanggal, Jam, Mata Kuliah, Dosen, Ruangan, Kelas, Peserta, Status |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data jadwal ujian |
| **Acceptance Criteria** | **Given** halaman Jadwal UTS/UAS terbuka<br>**When** data jadwal ujian tersedia<br>**Then** tampilkan tabel dengan 8 kolom<br>**And** setiap baris menampilkan data lengkap jadwal ujian<br>**And** kolom Status menampilkan badge "Terjadwal" |
| **Business Rules** | BR-013 (jadwal ujian mencatat jumlah peserta) |
| **Catatan** | Tabel scrollable horizontal di mobile |

### US-036: Export PDF Jadwal Ujian

| Atribut | Deskripsi |
|---|---|
| **ID** | US-036 |
| **Judul** | Export PDF Jadwal Ujian |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Admin dapat mengekspor jadwal ujian ke format PDF |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | PDF library |
| **Acceptance Criteria** | **Given** Admin membuka halaman Jadwal UTS/UAS<br>**When** mengklik tombol "Export PDF"<br>**Then** sistem generate file PDF<br>**And** file PDF terbuka atau ter-download<br>**And** file berisi tabel jadwal ujian sesuai periode yang aktif |
| **Business Rules** | - |
| **Catatan** | Export hanya untuk periode yang sedang dipilih |

### US-037: Edit dan Hapus Jadwal Ujian

| Atribut | Deskripsi |
|---|---|
| **ID** | US-037 |
| **Judul** | Edit dan Hapus Jadwal Ujian |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Admin dapat mengubah dan menghapus jadwal ujian |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | US-033 (Tambah Jadwal Ujian) |
| **Acceptance Criteria** | **Given** Admin melihat tabel jadwal ujian<br>**When** mengklik tombol Edit<br>**Then** form edit muncul dengan data existing<br>**When** mengubah data dan klik Simpan<br>**Then** data terupdate<br>**When** mengklik tombol Hapus<br>**Then** konfirmasi muncul<br>**And** setelah konfirmasi data terhapus |
| **Business Rules** | - |
| **Catatan** | Edit dan hapus dalam satu baris aksi |

---

# 7. Epic 5: Lecturer Schedule

## 7.1 Nama Epic
**EP-05: Lecturer Schedule**

## 7.2 Tujuan Epic
Menampilkan jadwal mengajar personal dosen secara lengkap dengan pencarian, profil, beban mengajar, dan jadwal mingguan.

## 7.3 Deskripsi Epic
Modul ini memungkinkan pencarian dosen, menampilkan profil dosen, statistik beban mengajar, jadwal mingguan, dan status mengajar hari ini.

## 7.4 Daftar User Story

### US-038: Pencarian dan Filter Dosen

| Atribut | Deskripsi |
|---|---|
| **ID** | US-038 |
| **Judul** | Pencarian dan Filter Dosen |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menyediakan input pencarian nama dosen, dropdown filter Fakultas, dan dropdown filter Prodi |
| **Prioritas** | Critical |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data dosen, data master |
| **Acceptance Criteria** | **Given** pengguna membuka halaman Jadwal Dosen<br>**When** memasukkan nama dosen di search field<br>**Then** sistem menampilkan profil dan jadwal dosen yang sesuai<br>**When** memilih filter Fakultas<br>**Then** dropdown dosen hanya menampilkan dosen dari fakultas tersebut<br>**When** memilih filter Prodi<br>**Then** dropdown lebih spesifik |
| **Business Rules** | - |
| **Catatan** | Untuk Dosen, secara default menampilkan data pribadi |

### US-039: Profil Dosen

| Atribut | Deskripsi |
|---|---|
| **ID** | US-039 |
| **Judul** | Profil Dosen |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan kartu profil dosen berisi foto, nama, NIDN, badge fakultas, prodi, dan program (S1/S2/S3) |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Data dosen |
| **Acceptance Criteria** | **Given** dosen dipilih di halaman Jadwal Dosen<br>**When** profil dosen ditampilkan<br>**Then** tampilkan kartu profil dengan foto placeholder<br>**And** nama lengkap, NIDN<br>**And** badge: Fakultas, Prodi, Program<br>**And** data real-time dari database |
| **Business Rules** | - |
| **Catatan** | Card dengan layout responsif |

### US-040: Statistik Beban Mengajar

| Atribut | Deskripsi |
|---|---|
| **ID** | US-040 |
| **Judul** | Statistik Beban Mengajar |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan 4 kartu statistik beban mengajar: Total Jam, Jumlah Mata Kuliah, Jumlah Kelas, Total SKS |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Data jadwal dosen |
| **Acceptance Criteria** | **Given** dosen dipilih<br>**When** melihat statistik beban mengajar<br>**Then** tampilkan 4 kartu: Jam Mengajar, Mata Kuliah, Kelas, SKS Total<br>**And** angka sesuai data jadwal semester aktif |
| **Business Rules** | Data hanya semester aktif |
| **Catatan** | Grid 4 kolom |

### US-041: Jadwal Mingguan Dosen

| Atribut | Deskripsi |
|---|---|
| **ID** | US-041 |
| **Judul** | Jadwal Mingguan Dosen |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan jadwal mengajar dosen dalam grid mingguan (Jam x Hari) dengan card jadwal di setiap cell |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 5 Story Points |
| **Dependency** | US-038 (Pencarian Dosen), data jadwal |
| **Acceptance Criteria** | **Given** dosen dipilih<br>**When** melihat jadwal mingguan<br>**Then** tampilkan grid 6 kolom (Jam, Senin-Jumat)<br>**And** setiap cell berisi card jadwal jika ada<br>**And** card menampilkan nama mata kuliah dan ruangan<br>**And** navigasi prev/next minggu tersedia |
| **Business Rules** | - |
| **Catatan** | Grid responsif, scrollable horizontal |

### US-042: Status Mengajar Hari Ini

| Atribut | Deskripsi |
|---|---|
| **ID** | US-042 |
| **Judul** | Status Mengajar Hari Ini |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan jadwal mengajar dosen hari ini dengan status "Sedang Berlangsung" atau "Akan Datang" |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Data jadwal hari ini |
| **Acceptance Criteria** | **Given** dosen dipilih<br>**When** melihat Status Mengajar Hari Ini<br>**Then** tampilkan jadwal dosen untuk hari ini<br>**And** setiap item menampilkan jam, mata kuliah, ruangan, kelas<br>**And** badge status "Sedang Berlangsung" atau "Akan Datang" |
| **Business Rules** | Berdasarkan hari dan waktu sistem |
| **Catatan** | Section di bawah jadwal mingguan |

### US-043: Export Jadwal Dosen

| Atribut | Deskripsi |
|---|---|
| **ID** | US-043 |
| **Judul** | Export Jadwal Dosen |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Admin dapat mengekspor jadwal dosen ke format file |
| **Prioritas** | Low |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Export library |
| **Acceptance Criteria** | **Given** Admin membuka halaman Jadwal Dosen<br>**When** mengklik tombol "Export"<br>**Then** file jadwal dosen ter-download<br>**And** file berisi data jadwal lengkap dosen yang dipilih |
| **Business Rules** | - |
| **Catatan** | Format PDF atau Excel |

---

# 8. Epic 6: Student Schedule

## 8.1 Nama Epic
**EP-06: Student Schedule**

## 8.2 Tujuan Epic
Menampilkan jadwal perkuliahan personal mahasiswa secara lengkap dengan jadwal hari ini, mingguan, ujian, cetak, dan export.

## 8.3 Deskripsi Epic
Modul ini menampilkan informasi mahasiswa, jadwal hari ini, jadwal mingguan, jadwal UTS/UAS, serta fitur cetak dan export ICS.

## 8.4 Daftar User Story

### US-044: Informasi Mahasiswa dan Jadwal Hari Ini

| Atribut | Deskripsi |
|---|---|
| **ID** | US-044 |
| **Judul** | Informasi Mahasiswa dan Jadwal Hari Ini |
| **Role** | Mahasiswa (pribadi) |
| **Deskripsi** | Sistem menampilkan informasi mahasiswa (nama, NIM, semester) dan daftar jadwal hari ini dalam format card highlight |
| **Prioritas** | Critical |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data mahasiswa, data jadwal |
| **Acceptance Criteria** | **Given** Mahasiswa login dan membuka halaman Jadwal Mahasiswa<br>**When** halaman dimuat<br>**Then** tampilkan sapaan "Selamat datang, [Nama] (NIM: [NIM])"<br>**And** badge "Semester [X]"<br>**And** section Jadwal Hari Ini dengan card highlight<br>**And** setiap card menampilkan: jam, pemisah vertikal, nama mata kuliah, dosen, ruangan, SKS |
| **Business Rules** | Hanya menampilkan jadwal mahasiswa yang login |
| **Catatan** | Card dengan background berbeda (highlight) |

### US-045: Jadwal Mingguan Mahasiswa

| Atribut | Deskripsi |
|---|---|
| **ID** | US-045 |
| **Judul** | Jadwal Mingguan Mahasiswa |
| **Role** | Mahasiswa (pribadi) |
| **Deskripsi** | Sistem menampilkan jadwal dalam grid mingguan (Jam x Hari) dengan card jadwal |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 5 Story Points |
| **Dependency** | US-044, data jadwal mahasiswa |
| **Acceptance Criteria** | **Given** halaman Jadwal Mahasiswa terbuka<br>**When** melihat section Jadwal Mingguan<br>**Then** tampilkan grid 6 kolom (Jam, Senin-Jumat)<br>**And** setiap cell berisi card jadwal<br>**And** card menampilkan nama mata kuliah dan ruangan<br>**And** scrollable horizontal di mobile |
| **Business Rules** | Hanya jadwal mahasiswa yang login |
| **Catatan** | - |

### US-046: Jadwal UTS/UAS Mahasiswa

| Atribut | Deskripsi |
|---|---|
| **ID** | US-046 |
| **Judul** | Jadwal UTS/UAS Mahasiswa |
| **Role** | Mahasiswa (pribadi) |
| **Deskripsi** | Sistem menampilkan kartu jadwal UTS dan UAS mahasiswa secara terpisah dalam 2 card |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data jadwal ujian |
| **Acceptance Criteria** | **Given** halaman Jadwal Mahasiswa terbuka<br>**When** melihat section Jadwal UTS<br>**Then** tampilkan list jadwal UTS dengan tanggal, jam, ruangan, dosen<br>**When** melihat section Jadwal UAS<br>**Then** tampilkan list jadwal UAS atau empty state "Jadwal UAS akan diumumkan" |
| **Business Rules** | BR-010 (UTS/UAS periode terpisah) |
| **Catatan** | 2 card side-by-side di desktop, stacked di mobile |

### US-047: Cetak Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | US-047 |
| **Judul** | Cetak Jadwal |
| **Role** | Mahasiswa |
| **Deskripsi** | Mahasiswa dapat mencetak jadwal perkuliahan dengan format yang rapi |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Data jadwal mahasiswa |
| **Acceptance Criteria** | **Given** halaman Jadwal Mahasiswa terbuka<br>**When** mengklik tombol "Cetak Jadwal"<br>**Then** print-friendly view muncul<br>**And** browser print dialog terbuka<br>**And** jadwal ditampilkan dalam format cetak yang rapi |
| **Business Rules** | - |
| **Catatan** | Format cetak hanya berisi jadwal, tanpa sidebar/header web |

### US-048: Export ICS

| Atribut | Deskripsi |
|---|---|
| **ID** | US-048 |
| **Judul** | Export ICS |
| **Role** | Mahasiswa |
| **Deskripsi** | Mahasiswa dapat mengekspor jadwal ke format ICS (iCalendar) untuk diimport ke aplikasi kalender |
| **Prioritas** | Low |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | ICS library |
| **Acceptance Criteria** | **Given** halaman Jadwal Mahasiswa terbuka<br>**When** mengklik tombol "Export ICS"<br>**Then** file .ics ter-download<br>**And** file berisi seluruh jadwal mahasiswa<br>**And** file dapat diimport ke Google Calendar/Apple Calendar |
| **Business Rules** | Format iCalendar standard |
| **Catatan** | File .ics dengan event lengkap |

---

# 9. Epic 7: Course Management

## 9.1 Nama Epic
**EP-07: Course Management**

## 9.2 Tujuan Epic
Mengelola data master mata kuliah secara terstruktur untuk mendukung proses penjadwalan.

## 9.3 Deskripsi Epic
Modul ini menyediakan CRUD mata kuliah, filter, pencarian, tabel, status, dan import Excel.

## 9.4 Daftar User Story

### US-049: Tambah Mata Kuliah

| Atribut | Deskripsi |
|---|---|
| **ID** | US-049 |
| **Judul** | Tambah Mata Kuliah |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Admin dapat menambah mata kuliah baru melalui modal form dengan field: Kode MK, Nama MK, SKS, Semester, Prodi, Dosen Pengampu, Deskripsi |
| **Prioritas** | Critical |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data master Prodi, Data Dosen |
| **Acceptance Criteria** | **Given** Admin membuka halaman Manajemen Mata Kuliah<br>**When** mengklik tombol "+ Tambah Mata Kuliah"<br>**Then** modal form muncul dengan 7 field<br>**When** mengisi form dengan Kode MK unik dan klik Simpan<br>**Then** data tersimpan<br>**And** toast sukses ditampilkan<br>**And** tabel mata kuliah terupdate |
| **Business Rules** | BR-011 (kode unik), BR-012 (dosen pengampu > 1) |
| **Catatan** | Kode MK harus unik |

### US-050: Edit dan Hapus Mata Kuliah

| Atribut | Deskripsi |
|---|---|
| **ID** | US-050 |
| **Judul** | Edit dan Hapus Mata Kuliah |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Admin dapat mengubah dan menghapus data mata kuliah |
| **Prioritas** | Critical |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | US-049 (Tambah Mata Kuliah) |
| **Acceptance Criteria** | **Given** Admin melihat tabel mata kuliah<br>**When** mengklik tombol Edit<br>**Then** form edit muncul dengan data existing<br>**When** mengubah data dan klik Simpan<br>**Then** data terupdate<br>**When** mengklik tombol Hapus dengan konfirmasi<br>**Then** data terhapus |
| **Business Rules** | Kode MK tidak boleh duplikat saat edit |
| **Catatan** | Tombol Edit di setiap baris |

### US-051: Filter dan Pencarian Mata Kuliah

| Atribut | Deskripsi |
|---|---|
| **ID** | US-051 |
| **Judul** | Filter dan Pencarian Mata Kuliah |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menyediakan 3 dropdown filter (Fakultas, Prodi, Semester) dan input pencarian berdasarkan nama atau kode |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Data master |
| **Acceptance Criteria** | **Given** halaman Manajemen Mata Kuliah terbuka<br>**When** memilih filter Fakultas<br>**Then** tabel hanya menampilkan mata kuliah untuk fakultas tersebut<br>**When** memasukkan "IF101" di search<br>**Then** tabel menampilkan mata kuliah dengan kode "IF101" |
| **Business Rules** | - |
| **Catatan** | Search partial matching |

### US-052: Tabel Mata Kuliah

| Atribut | Deskripsi |
|---|---|
| **ID** | US-052 |
| **Judul** | Tabel Mata Kuliah |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan tabel daftar mata kuliah dengan kolom: Kode, Mata Kuliah, SKS, Semester, Prodi, Dosen Pengampu, Status, Aksi |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data mata kuliah |
| **Acceptance Criteria** | **Given** halaman Manajemen Mata Kuliah terbuka<br>**When** data tersedia<br>**Then** tampilkan tabel dengan 8 kolom<br>**And** kolom Status menampilkan badge "Aktif"<br>**And** kolom Aksi berisi tombol "Edit" |
| **Business Rules** | - |
| **Catatan** | - |

### US-053: Import Excel Mata Kuliah

| Atribut | Deskripsi |
|---|---|
| **ID** | US-053 |
| **Judul** | Import Excel Mata Kuliah |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Admin dapat mengimpor data mata kuliah dari file Excel (.xlsx/.xls) |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Excel parser library |
| **Acceptance Criteria** | **Given** Admin membuka halaman Manajemen Mata Kuliah<br>**When** mengklik tombol "Import Excel"<br>**Then** file dialog muncul untuk upload file<br>**When** memilih file Excel valid<br>**Then** data terimpor ke database<br>**And** toast sukses dengan jumlah data yang diimpor<br>**When** file tidak valid<br>**Then** tampilkan pesan error |
| **Business Rules** | Validasi format dan duplikat kode |
| **Catatan** | Mendukung .xlsx dan .xls |

### US-054: Pagination dan Empty State Mata Kuliah

| Atribut | Deskripsi |
|---|---|
| **ID** | US-054 |
| **Judul** | Pagination dan Empty State Mata Kuliah |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan pagination di bawah tabel dan empty state saat tidak ada data |
| **Prioritas** | Low |
| **Estimasi Kompleksitas** | 1 Story Point |
| **Dependency** | Data mata kuliah |
| **Acceptance Criteria** | **Given** tabel mata kuliah memiliki lebih dari 10 data<br>**When** melihat bawah tabel<br>**Then** pagination muncul dengan info "Menampilkan 1-10 dari Z mata kuliah"<br>**When** filter menghasilkan 0 data<br>**Then** empty state muncul dengan pesan dan tombol reset |
| **Business Rules** | - |
| **Catatan** | - |

---

# 10. Epic 8: Room Management

## 10.1 Nama Epic
**EP-08: Room Management**

## 10.2 Tujuan Epic
Mengelola data master ruangan beserta fasilitas, kapasitas, tipe, dan tingkat penggunaan.

## 10.3 Deskripsi Epic
Modul ini menyediakan CRUD ruangan, filter, pencarian, tampilan kartu, grafik penggunaan, dan export data.

## 10.4 Daftar User Story

### US-055: Tambah Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | US-055 |
| **Judul** | Tambah Ruangan |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Admin dapat menambah ruangan baru melalui modal form dengan field: Nama Ruangan, Gedung, Lantai, Kapasitas, Tipe Ruangan (Kelas/Laboratorium/Auditorium), dan Checklist Fasilitas (AC, Proyektor, Smart TV, Komputer, Internet, Laboratorium, Whiteboard) |
| **Prioritas** | Critical |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data master Gedung |
| **Acceptance Criteria** | **Given** Admin membuka halaman Manajemen Ruangan<br>**When** mengklik tombol "+ Tambah Ruangan"<br>**Then** modal form muncul dengan field-field wajib<br>**And** 7 checkbox fasilitas tersedia<br>**When** mengisi form dan klik Simpan<br>**Then** data tersimpan<br>**And** toast sukses ditampilkan |
| **Business Rules** | BR-019 (kapasitas > 0), nama unik per gedung |
| **Catatan** | Fasilitas menggunakan checkbox grid 2x3 |

### US-056: Edit dan Hapus Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | US-056 |
| **Judul** | Edit dan Hapus Ruangan |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Admin dapat mengubah dan menghapus data ruangan |
| **Prioritas** | Critical |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | US-055 (Tambah Ruangan) |
| **Acceptance Criteria** | **Given** Admin melihat kartu ruangan<br>**When** mengklik tombol Edit<br>**Then** form edit muncul dengan data existing<br>**When** mengubah data dan klik Simpan<br>**Then** data terupdate<br>**When** mengklik tombol Hapus dengan konfirmasi<br>**Then** data terhapus |
| **Business Rules** | Nama ruangan tetap unik per gedung |
| **Catatan** | Edit dapat diakses dari kartu atau tabel |

### US-057: Filter dan Pencarian Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | US-057 |
| **Judul** | Filter dan Pencarian Ruangan |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menyediakan 3 dropdown filter (Gedung, Tipe Ruangan, Kapasitas) dan input pencarian nama ruangan |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Data ruangan |
| **Acceptance Criteria** | **Given** halaman Manajemen Ruangan terbuka<br>**When** memilih filter Gedung "Gedung A"<br>**Then** tampilkan hanya ruangan di Gedung A<br>**When** memilih Tipe "Laboratorium"<br>**Then** tampilkan hanya laboratorium<br>**When** memasukkan "R.301" di search<br>**Then** tampilkan ruangan yang sesuai |
| **Business Rules** | - |
| **Catatan** | - |

### US-058: Tampilan Kartu Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | US-058 |
| **Judul** | Tampilan Kartu Ruangan |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan data ruangan dalam format kartu dengan informasi: nama, gedung, lantai, tipe, kapasitas, fasilitas (checklist), tingkat penggunaan (progress bar) |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data ruangan |
| **Acceptance Criteria** | **Given** halaman Manajemen Ruangan terbuka<br>**When** data ruangan tersedia<br>**Then** tampilkan grid kartu ruangan (3 kolom di desktop, 2 di tablet, 1 di mobile)<br>**And** setiap kartu menampilkan: nama, gedung, lantai, tipe badge<br>**And** kapasitas<br>**And** checklist fasilitas (☑/☐)<br>**And** progress bar tingkat penggunaan dengan persentase |
| **Business Rules** | Tipe: Kelas, Laboratorium, Auditorium (BR-069)<br>Fasilitas: AC, Proyektor, Smart TV, Komputer, Internet, Laboratorium, Whiteboard (BR-070) |
| **Catatan** | Kartu dengan border, hover effect |

### US-059: Grafik Penggunaan Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | US-059 |
| **Judul** | Grafik Penggunaan Ruangan |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan grafik batang tingkat penggunaan seluruh ruangan dengan nama ruangan dan gedung |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data penggunaan ruangan |
| **Acceptance Criteria** | **Given** halaman Manajemen Ruangan terbuka<br>**When** melihat section Grafik Penggunaan<br>**Then** tampilkan grafik batang untuk minimal 6 ruangan<br>**And** sumbu X menampilkan nama ruangan dan gedung<br>**And** sumbu Y menampilkan persentase<br>**And** batang hitam dengan background chart |
| **Business Rules** | - |
| **Catatan** | Grafik di bawah grid kartu |

### US-060: Export Data Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | US-060 |
| **Judul** | Export Data Ruangan |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Admin dapat mengekspor data ruangan ke format file |
| **Prioritas** | Low |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Export library |
| **Acceptance Criteria** | **Given** Admin membuka halaman Manajemen Ruangan<br>**When** mengklik tombol "Export Data"<br>**Then** file data ruangan ter-download<br>**And** file berisi data lengkap semua ruangan |
| **Business Rules** | - |
| **Catatan** | Format PDF atau Excel |

---

# 11. Epic 9: Room Status

## 11.1 Nama Epic
**EP-09: Room Status**

## 11.2 Tujuan Epic
Menampilkan status penggunaan ruangan secara real-time untuk memudahkan monitoring dan pencarian ruangan kosong.

## 11.3 Deskripsi Epic
Modul ini menampilkan grid ruangan dengan status real-time (Kosong/Dipakai/Maintenance/Dipesan), Smart Room Finder, detail ruangan, dan ringkasan status.

## 11.4 Daftar User Story

### US-061: Smart Room Finder

| Atribut | Deskripsi |
|---|---|
| **ID** | US-061 |
| **Judul** | Smart Room Finder |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menyediakan panel pencarian ruangan kosong berdasarkan: Hari, Jam, Gedung, Kapasitas minimum |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data jadwal, data ruangan |
| **Acceptance Criteria** | **Given** pengguna membuka halaman Status Ruangan<br>**When** melihat Smart Room Finder<br>**Then** tampilkan 4 filter: Hari, Jam, Gedung, Kapasitas<br>**And** tombol "Cari Ruangan"<br>**When** mengisi filter dan klik Cari<br>**Then** grid ruangan hanya menampilkan ruangan yang sesuai kriteria<br>**And** ruangan kosong pada jam/hari yang dipilih |
| **Business Rules** | Hanya ruangan non-maintenance |
| **Catatan** | Panel di atas grid ruangan |

### US-062: Status Real-time Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | US-062 |
| **Judul** | Status Real-time Ruangan |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan status ruangan secara real-time: Kosong (hijau), Dipakai (merah), Dipesan (kuning), Maintenance (abu-abu) |
| **Prioritas** | Critical |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data jadwal, data status ruangan |
| **Acceptance Criteria** | **Given** halaman Status Ruangan terbuka<br>**When** data status dimuat<br>**Then** setiap ruangan memiliki indikator status dengan warna berbeda<br>**And** Kosong: indikator hijau<br>**And** Dipakai: indikator merah<br>**And** Dipesan: indikator kuning<br>**And** Maintenance: indikator abu-abu |
| **Business Rules** | BR-009 (status real-time) |
| **Catatan** | Status diperbarui secara real-time |

### US-063: Grid Ruangan dengan Status

| Atribut | Deskripsi |
|---|---|
| **ID** | US-063 |
| **Judul** | Grid Ruangan dengan Status |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan seluruh ruangan dalam format grid dengan informasi status, kapasitas, fasilitas, jadwal hari ini |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 5 Story Points |
| **Dependency** | Data ruangan, data jadwal |
| **Acceptance Criteria** | **Given** halaman Status Ruangan terbuka<br>**When** data dimuat<br>**Then** tampilkan grid ruangan (4 kolom di desktop)<br>**And** setiap card menampilkan: nama ruangan, gedung, kapasitas<br>**And** badge status (Kosong/Dipakai/Maintenance/Dipesan)<br>**And** jika dipakai: mata kuliah, dosen, jam aktif<br>**And** jadwal berikutnya |
| **Business Rules** | - |
| **Catatan** | Card dengan style berbeda berdasarkan status |

### US-064: Filter Gedung dan Tipe

| Atribut | Deskripsi |
|---|---|
| **ID** | US-064 |
| **Judul** | Filter Gedung dan Tipe |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menyediakan filter berdasarkan gedung dan tipe ruangan |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 1 Story Point |
| **Dependency** | Data ruangan |
| **Acceptance Criteria** | **Given** halaman Status Ruangan terbuka<br>**When** memilih filter Gedung "Gedung A"<br>**Then** grid hanya menampilkan ruangan Gedung A<br>**When** memilih Tipe "Laboratorium"<br>**Then** grid hanya menampilkan laboratorium |
| **Business Rules** | - |
| **Catatan** | - |

### US-065: Ringkasan Status Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | US-065 |
| **Judul** | Ringkasan Status Ruangan |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan 4 kartu ringkasan: Total Ruangan, Sedang Dipakai, Kosong, Maintenance |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Data status ruangan |
| **Acceptance Criteria** | **Given** halaman Status Ruangan terbuka<br>**When** melihat ringkasan<br>**Then** tampilkan 4 kartu: Total, Sedang Dipakai, Kosong, Maintenance<br>**And** angka sesuai kondisi real-time |
| **Business Rules** | - |
| **Catatan** | Ringkasan di bawah grid |

### US-066: Denah Lokasi Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | US-066 |
| **Judul** | Denah Lokasi Ruangan |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan denah atau peta lokasi ruangan di setiap gedung |
| **Prioritas** | Low |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data denah gedung |
| **Acceptance Criteria** | **Given** halaman Status Ruangan terbuka<br>**When** memilih opsi Denah Lokasi<br>**Then** tampilkan denah gedung dengan lokasi ruangan<br>**And** indikator status di setiap ruangan pada denah |
| **Business Rules** | - |
| **Catatan** | Fitur tambahan, bisa menggunakan gambar statis atau interaktif |

---

# 12. Epic 10: Announcement

## 12.1 Nama Epic
**EP-10: Announcement**

## 12.2 Tujuan Epic
Mengelola pengumuman akademik dengan kategori, prioritas, target audiens, dan mekanisme draft/publikasi.

## 12.3 Deskripsi Epic
Modul ini menyediakan CRUD pengumuman dengan 5 kategori, 3 prioritas, target audiens yang dapat dipilih, dan fitur draft/publikasi.

## 12.4 Daftar User Story

### US-067: Buat Pengumuman

| Atribut | Deskripsi |
|---|---|
| **ID** | US-067 |
| **Judul** | Buat Pengumuman |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Admin dapat membuat pengumuman baru melalui modal form dengan field: Judul, Kategori, Prioritas, Isi Pengumuman, Target Audiens (checkbox) |
| **Prioritas** | Critical |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | - |
| **Acceptance Criteria** | **Given** Admin membuka halaman Pengumuman<br>**When** mengklik tombol "+ Buat Pengumuman"<br>**Then** modal form muncul<br>**And** field: Judul (wajib), Kategori (wajib), Prioritas, Isi Pengumuman (wajib)<br>**And** Target Audiens: checkbox Mahasiswa, Dosen, Admin<br>**And** tombol: Batal, Simpan Draft, Publikasikan<br>**When** mengisi form dan klik Publikasikan<br>**Then** pengumuman terpublikasi<br>**And** toast sukses |
| **Business Rules** | BR-014 (target audiens), BR-015 (prioritas), BR-016 (draft) |
| **Catatan** | Minimal 1 target audiens harus dipilih |

### US-068: Edit dan Hapus Pengumuman

| Atribut | Deskripsi |
|---|---|
| **ID** | US-068 |
| **Judul** | Edit dan Hapus Pengumuman |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Admin dapat mengubah dan menghapus pengumuman |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | US-067 (Buat Pengumuman) |
| **Acceptance Criteria** | **Given** Admin melihat daftar pengumuman<br>**When** mengklik Edit<br>**Then** form edit muncul dengan data existing<br>**When** mengubah data dan klik Simpan<br>**Then** data terupdate<br>**When** mengklik Hapus dengan konfirmasi<br>**Then** pengumuman terhapus |
| **Business Rules** | - |
| **Catatan** | - |

### US-069: Kategori Pengumuman

| Atribut | Deskripsi |
|---|---|
| **ID** | US-069 |
| **Judul** | Kategori Pengumuman |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Sistem mendukung 5 kategori pengumuman: Perubahan Jadwal, Perubahan Ruangan, Libur, Agenda Kampus, Akademik |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 1 Story Point |
| **Dependency** | - |
| **Acceptance Criteria** | **Given** Admin membuat pengumuman<br>**When** memilih dropdown Kategori<br>**Then** tampilkan 5 opsi: Perubahan Jadwal, Perubahan Ruangan, Libur, Agenda Kampus, Akademik<br>**And** kategori ditampilkan sebagai label di kartu pengumuman |
| **Business Rules** | - |
| **Catatan** | - |

### US-070: Prioritas Pengumuman

| Atribut | Deskripsi |
|---|---|
| **ID** | US-070 |
| **Judul** | Prioritas Pengumuman |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Sistem mendukung 3 tingkatan prioritas: Normal, Penting, Mendesak |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 1 Story Point |
| **Dependency** | - |
| **Acceptance Criteria** | **Given** Admin membuat pengumuman<br>**When** memilih dropdown Prioritas<br>**Then** tampilkan 3 opsi: Normal, Penting, Mendesak<br>**And** badge prioritas "PENTING" ditampilkan dengan style berbeda (black background)<br>**And** pengumuman Mendesak muncul paling atas di daftar |
| **Business Rules** | BR-015 (prioritas) |
| **Catatan** | - |

### US-071: Daftar Pengumuman

| Atribut | Deskripsi |
|---|---|
| **ID** | US-071 |
| **Judul** | Daftar Pengumuman |
| **Role** | Semua Role (Admin membuat, Dosen/Mahasiswa membaca) |
| **Deskripsi** | Sistem menampilkan daftar pengumuman dalam format kartu dengan kategori, tanggal, judul, konten preview |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data pengumuman |
| **Acceptance Criteria** | **Given** pengguna membuka halaman Pengumuman<br>**When** data pengumuman tersedia<br>**Then** tampilkan daftar pengumuman dalam kartu<br>**And** setiap kartu menampilkan: avatar, label kategori, tanggal, badge prioritas (jika Penting/Mendesak), judul, konten preview<br>**And** tombol "Lihat Detail" dan "Bagikan" |
| **Business Rules** | Hanya pengumuman terpublikasi |
| **Catatan** | Filter berdasarkan kategori via tab |

### US-072: Filter Kategori Pengumuman

| Atribut | Deskripsi |
|---|---|
| **ID** | US-072 |
| **Judul** | Filter Kategori Pengumuman |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menyediakan tab filter kategori: Semua, Perubahan Jadwal, Perubahan Ruangan, Libur, Agenda Kampus, Akademik |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Data pengumuman |
| **Acceptance Criteria** | **Given** halaman Pengumuman terbuka<br>**When** melihat tab kategori<br>**Then** tampilkan 6 tab: Semua, Perubahan Jadwal, Perubahan Ruangan, Libur, Agenda Kampus, Akademik<br>**When** mengklik tab "Libur"<br>**Then** daftar hanya menampilkan pengumuman kategori Libur |
| **Business Rules** | - |
| **Catatan** | Tab "Semua" adalah default |

### US-073: Draft dan Publikasi Pengumuman

| Atribut | Deskripsi |
|---|---|
| **ID** | US-073 |
| **Judul** | Draft dan Publikasi Pengumuman |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Sistem mendukung penyimpanan draft sebelum dipublikasikan |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | US-067 (Buat Pengumuman) |
| **Acceptance Criteria** | **Given** Admin mengisi form pengumuman<br>**When** mengklik "Simpan Draft"<br>**Then** pengumuman tersimpan dengan status draft<br>**And** tidak tampil di daftar pengumuman untuk pengguna lain<br>**When** mengklik "Publikasikan"<br>**Then** status berubah menjadi published<br>**And** pengumuman tampil di daftar untuk target audiens |
| **Business Rules** | BR-016 (draft) |
| **Catatan** | Draft hanya terlihat oleh Admin |

---

# 13. Epic 11: Notification

## 13.1 Nama Epic
**EP-11: Notification**

## 13.2 Tujuan Epic
Menampilkan notifikasi sistem real-time kepada pengguna mengenai perubahan jadwal, ruangan, dan pengingat akademik.

## 13.3 Deskripsi Epic
Modul ini menampilkan daftar notifikasi dengan badge, filter tipe, dan fitur tandai sudah dibaca.

## 13.4 Daftar User Story

### US-074: Daftar dan Filter Notifikasi

| Atribut | Deskripsi |
|---|---|
| **ID** | US-074 |
| **Judul** | Daftar dan Filter Notifikasi |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan daftar notifikasi dengan tombol filter tipe: Semua, Jadwal, Ruangan, Pengingat |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data notifikasi |
| **Acceptance Criteria** | **Given** pengguna membuka halaman Notifikasi<br>**When** halaman dimuat<br>**Then** tampilkan daftar notifikasi<br>**And** tombol filter: Semua (X), Jadwal (Y), Ruangan (Z), Pengingat (N)<br>**When** mengklik filter "Jadwal"<br>**Then** daftar hanya menampilkan notifikasi perubahan jadwal |
| **Business Rules** | - |
| **Catatan** | Filter default "Semua" |

### US-075: Badge Notifikasi

| Atribut | Deskripsi |
|---|---|
| **ID** | US-075 |
| **Judul** | Badge Notifikasi |
| **Role** | Semua Role |
| **Deskripsi** | Sistem menampilkan badge jumlah notifikasi belum terbaca di sidebar dan header |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 2 Story Points |
| **Dependency** | Data notifikasi |
| **Acceptance Criteria** | **Given** pengguna login<br>**When** terdapat notifikasi belum dibaca<br>**Then** badge angka muncul di sidebar menu Notifikasi<br>**And** badge angka muncul di tombol lonceng header<br>**When** semua notifikasi sudah dibaca<br>**Then** badge hilang |
| **Business Rules** | - |
| **Catatan** | Badge hitam dengan angka putih |

### US-076: Notifikasi Perubahan Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | US-076 |
| **Judul** | Notifikasi Perubahan Jadwal |
| **Role** | Semua Role |
| **Deskripsi** | Sistem secara otomatis mengirimkan notifikasi kepada pengguna yang terdampak ketika terjadi perubahan jadwal |
| **Prioritas** | Critical |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Modul Academic Scheduling |
| **Acceptance Criteria** | **Given** Admin mengubah jadwal perkuliahan<br>**When** perubahan berhasil disimpan<br>**Then** notifikasi terkirim kepada dosen dan mahasiswa yang terdampak<br>**And** notifikasi berisi: jenis perubahan, detail perubahan, timestamp<br>**And** notifikasi muncul di daftar notifikasi |
| **Business Rules** | - |
| **Catatan** | Notifikasi push atau in-app |

### US-077: Notifikasi Perubahan Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | US-077 |
| **Judul** | Notifikasi Perubahan Ruangan |
| **Role** | Semua Role |
| **Deskripsi** | Sistem secara otomatis mengirimkan notifikasi ketika terjadi perubahan ruangan pada jadwal |
| **Prioritas** | Critical |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Modul Academic Scheduling |
| **Acceptance Criteria** | **Given** Admin mengubah ruangan pada jadwal<br>**When** perubahan berhasil disimpan<br>**Then** notifikasi terkirim kepada dosen dan mahasiswa yang terdampak<br>**And** notifikasi berisi: ruangan lama → ruangan baru, jadwal terdampak |
| **Business Rules** | - |
| **Catatan** | - |

### US-078: Pengingat UTS/UAS

| Atribut | Deskripsi |
|---|---|
| **ID** | US-078 |
| **Judul** | Pengingat UTS/UAS |
| **Role** | Semua Role |
| **Deskripsi** | Sistem mengirimkan notifikasi pengingat menjelang UTS/UAS (3 hari sebelum pelaksanaan) |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Modul Exam Scheduling, Scheduler system |
| **Acceptance Criteria** | **Given** UTS/UAS akan dilaksanakan dalam 3 hari<br>**When** scheduler berjalan<br>**Then** notifikasi pengingat terkirim kepada dosen dan mahasiswa<br>**And** notifikasi berisi: pengingat UTS/UAS, tanggal pelaksanaan<br>**And** notifikasi muncul di daftar notifikasi |
| **Business Rules** | Pengingat 3 hari sebelum UTS/UAS |
| **Catatan** | Dapat dikonfigurasi di Settings |

---

# 14. Epic 12: Reporting

## 14.1 Nama Epic
**EP-12: Reporting**

## 14.2 Tujuan Epic
Menyediakan laporan analitis komprehensif untuk monitoring dan evaluasi aktivitas akademik.

## 14.3 Deskripsi Epic
Modul ini menampilkan statistik ringkasan, status pengisian jadwal, deteksi bentrok, grafik jam tersibuk, beban mengajar dosen, penggunaan gedung, dan statistik perubahan jadwal.

## 14.4 Daftar User Story

### US-079: Ringkasan Statistik Laporan

| Atribut | Deskripsi |
|---|---|
| **ID** | US-079 |
| **Judul** | Ringkasan Statistik Laporan |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Sistem menampilkan ringkasan jumlah dosen, mahasiswa, mata kuliah, dan jadwal aktif |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data master, data jadwal |
| **Acceptance Criteria** | **Given** Admin membuka halaman Laporan<br>**When** halaman dimuat<br>**Then** tampilkan ringkasan statistik: jumlah dosen, mahasiswa, mata kuliah, jadwal aktif<br>**And** status pengisian jadwal (persentase terisi) |
| **Business Rules** | Data semester aktif |
| **Catatan** | - |

### US-080: Grafik Jam Kuliah Tersibuk

| Atribut | Deskripsi |
|---|---|
| **ID** | US-080 |
| **Judul** | Grafik Jam Kuliah Tersibuk |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Sistem menampilkan grafik batang jam kuliah tersibuk (08:00, 10:00, 12:00, 13:00, 15:00, 17:00) |
| **Prioritas** | Medium |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data jadwal |
| **Acceptance Criteria** | **Given** halaman Laporan terbuka<br>**When** melihat grafik Jam Kuliah Tersibuk<br>**Then** tampilkan grafik batang untuk 6 slot waktu<br>**And** sumbu X: jam, sumbu Y: jumlah jadwal<br>**And** batang hitam dengan label persentase |
| **Business Rules** | - |
| **Catatan** | - |

### US-081: Beban Mengajar Dosen

| Atribut | Deskripsi |
|---|---|
| **ID** | US-081 |
| **Judul** | Beban Mengajar Dosen |
| **Role** | Super Admin, Admin Akademik |
| **Deskripsi** | Sistem menampilkan daftar beban mengajar dosen dalam bentuk horizontal bar chart dengan total SKS |
| **Prioritas** | High |
| **Estimasi Kompleksitas** | 3 Story Points |
| **Dependency** | Data jadwal |
| **Acceptance Criteria** | **Given** halaman Laporan terbuka<br>**When** melihat bagian Beban Mengajar Dosen<br>**Then** tampilkan daftar 5+ dosen dengan bar chart<br>**And** setiap bar menampilkan nama dosen, progress bar, total SKS<br>**And** deng