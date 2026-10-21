# Software Requirement Specification (SRS)

## Smart Academic Scheduling & Classroom Management System

| **Dokumen** | Software Requirement Specification |
|---|---|
| **Project** | Smart Academic Scheduling & Classroom Management System |
| **Standar** | IEEE 830 (Sederhana) |
| **Versi** | 1.0 |
| **Status** | Final |
| **Tanggal** | 22 Juli 2026 |
| **Penulis** | Tim Analis Sistem |

---

# Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Gambaran Umum Sistem](#2-gambaran-umum-sistem)
3. [Aktor Sistem](#3-aktor-sistem)
4. [Daftar Modul](#4-daftar-modul)
5. [Functional Requirements](#5-functional-requirements)
6. [Non Functional Requirements](#6-non-functional-requirements)
7. [Business Rules](#7-business-rules)
8. [Validasi](#8-validasi)
9. [Error Handling](#9-error-handling)
10. [Security Requirement](#10-security-requirement)
11. [Acceptance Criteria](#11-acceptance-criteria)
12. [Ringkasan Modul dan Total Requirement](#12-ringkasan-modul-dan-total-requirement)

---

# 1. Pendahuluan

## 1.1 Tujuan Dokumen

Dokumen Software Requirement Specification (SRS) ini bertujuan untuk mendefinisikan secara lengkap, terstruktur, dan detail seluruh kebutuhan fungsional dan non-fungsional sistem **Smart Academic Scheduling & Classroom Management System**. Dokumen ini disusun berdasarkan **Product Requirement Document (PRD)** dan **Wireframe** yang telah disepakati sebagai acuan utama pengembangan sistem.

Dokumen ini menjadi:

- Acuan utama bagi tim pengembang dalam membangun sistem
- Dasar bagi tim penguji dalam menyusun skenario pengujian
- Referensi bagi stakeholder dalam memvalidasi kesesuaian sistem
- Pedoman dokumentasi teknis dan pengguna

## 1.2 Ruang Lingkup

Sistem mencakup pengelolaan seluruh proses penjadwalan akademik di lingkungan perguruan tinggi, meliputi manajemen jadwal perkuliahan, kalender akademik, jadwal ujian (UTS/UAS), jadwal dosen, jadwal mahasiswa, manajemen data master (mata kuliah dan ruangan), status ruangan real-time, pengumuman, notifikasi, laporan analitik, profil pengguna, dan pengaturan sistem.

**Dalam Lingkup:**

| Area | Deskripsi |
|---|---|
| Dashboard | Ringkasan aktivitas akademik, statistik perkuliahan, grafik penggunaan ruangan, kalender mini, pengumuman terbaru, aktivitas terakhir |
| Jadwal Perkuliahan | CRUD jadwal perkuliahan, filter multi-kriteria, tampilan tabel/mingguan/bulanan/kalender, deteksi bentrok otomatis |
| Kalender Akademik | Kalender tahun ajaran, penambahan event akademik, tipe event (awal/akhir semester, UTS, UAS, wisuda, libur) |
| Jadwal UTS/UAS | Pengelolaan jadwal ujian tengah dan akhir semester, filter per fakultas/prodi/semester, export PDF |
| Jadwal Dosen | Pencarian jadwal mengajar dosen, tampilan mingguan, status mengajar, beban mengajar |
| Jadwal Mahasiswa | Jadwal perkuliahan personal per mahasiswa, jadwal hari ini, jadwal mingguan, jadwal UTS/UAS, cetak/export ICS |
| Manajemen Mata Kuliah | CRUD mata kuliah, filter per fakultas/prodi/semester, import Excel |
| Manajemen Ruangan | CRUD ruangan, data kapasitas/fasilitas/tipe ruangan, grafik penggunaan ruangan |
| Status Ruangan | Status real-time ruangan (kosong/dipakai/maintenance), filter gedung/tipe |
| Pengumuman | CRUD pengumuman, kategori, prioritas, target audiens |
| Notifikasi | Daftar notifikasi, badge notifikasi, notifikasi perubahan jadwal/ruangan |
| Laporan | Laporan statistik perkuliahan, beban mengajar dosen, penggunaan gedung, jam kuliah tersibuk |
| Profil | Pengelolaan data profil pengguna, ubah password |
| Pengaturan | Konfigurasi sistem: data kampus, tahun ajaran, sesi perkuliahan, notifikasi, backup |

**Luar Lingkup:**

| No | Item | Alasan |
|---|---|---|
| 1 | Modul penerimaan mahasiswa baru (PMB) | Tidak tercantum dalam wireframe |
| 2 | Modul keuangan / pembayaran UKT | Tidak tercantum dalam wireframe |
| 3 | Modul akademik nilai dan KRS online | Tidak tercantum dalam wireframe |
| 4 | Modul absensi perkuliahan | Tidak tercantum dalam wireframe |
| 5 | Modul e-learning / LMS | Tidak tercantum dalam wireframe |
| 6 | Aplikasi mobile native | Hanya tampilan web responsif |
| 7 | Integrasi dengan sistem pihak ketiga | Tidak tercantum dalam wireframe |
| 8 | Sistem manajemen pengguna eksplisit | Tidak ada halaman manajemen pengguna dalam wireframe |

## 1.3 Definisi

| Istilah | Definisi |
|---|---|
| **SRS** | Software Requirement Specification – Dokumen spesifikasi kebutuhan perangkat lunak |
| **PRD** | Product Requirement Document – Dokumen kebutuhan produk |
| **RBAC** | Role-Based Access Control – Kontrol akses berbasis peran |
| **CRUD** | Create, Read, Update, Delete – Operasi dasar manipulasi data |
| **UTS** | Ujian Tengah Semester |
| **UAS** | Ujian Akhir Semester |
| **SKS** | Satuan Kredit Semester |
| **NIDN** | Nomor Induk Dosen Nasional |
| **NIM** | Nomor Induk Mahasiswa |
| **CSRF** | Cross-Site Request Forgery |
| **XSS** | Cross-Site Scripting |
| **PDF** | Portable Document Format |
| **ICS** | iCalendar Format – Format kalender elektronik |
| **GPU** | Grafik Penggunaan Ruangan |
| **FR** | Functional Requirement |
| **NFR** | Non-Functional Requirement |
| **BR** | Business Rule |
| **SR** | Security Requirement |
| **AC** | Acceptance Criteria |

## 1.4 Singkatan

- **FR** : Functional Requirement
- **NFR** : Non-Functional Requirement
- **BR** : Business Rule
- **SR** : Security Requirement
- **AC** : Acceptance Criteria
- **E** : Error Code
- **UI** : User Interface
- **API** : Application Programming Interface
- **SQL** : Structured Query Language

## 1.5 Referensi

| No | Referensi | Deskripsi |
|---|---|---|
| 1 | PRD_Smart_Academic_Scheduling.md v1.0 | Product Requirement Document |
| 2 | smart_academic_wireframe.html v1.0 | Wireframe Low-Fidelity |
| 3 | IEEE Std 830-1998 | IEEE Recommended Practice for Software Requirements Specifications |
| 4 | ISO/IEC 25010:2011 | Systems and software Quality Requirements and Evaluation (SQuaRE) |

---

# 2. Gambaran Umum Sistem

## 2.1 Tujuan Sistem

Membangun sistem informasi penjadwalan akademik yang cerdas, terintegrasi, dan andal yang mampu mengelola seluruh proses penjadwalan perkuliahan, manajemen ruangan, kalender akademik, jadwal ujian, serta menyediakan informasi real-time mengenai status ruangan dan aktivitas akademik di lingkungan perguruan tinggi sehingga tercipta lingkungan perkuliahan yang tertib, efisien, dan transparan bagi seluruh pemangku kepentingan.

## 2.2 Lingkungan Sistem

| Aspek | Spesifikasi |
|---|---|
| **Platform** | Web Application (Browser-based) |
| **Arsitektur** | Client-Server dengan RESTful API |
| **Frontend** | HTML5, CSS3, JavaScript (framework modern) |
| **Backend** | Server-side framework (Laravel / equivalent) |
| **Database** | Relational Database (MySQL / PostgreSQL) |
| **Browser Support** | Google Chrome (v90+), Mozilla Firefox (v88+), Apple Safari (v14+), Microsoft Edge (v90+) |
| **Responsive** | Desktop (1024px+), Tablet (768px-1023px), Mobile (<768px) |
| **Zona Waktu** | WIB (Asia/Jakarta) – dapat dikonfigurasi |
| **Bahasa** | Bahasa Indonesia |

## 2.3 Karakteristik Pengguna

| Role | Estimasi Jumlah | Karakteristik | Kebutuhan |
|---|---|---|---|
| **Super Admin** | 1-3 orang | Administrator sistem, memiliki keahlian teknis tinggi | Akses penuh ke seluruh fitur dan konfigurasi |
| **Admin Akademik** | 5-10 orang | Staf administrasi, familiar dengan operasional akademik | Akses ke modul penjadwalan, master data, laporan |
| **Dosen** | 50-200 orang | Tenaga pengajar, akses terbatas | Lihat jadwal pribadi, notifikasi, profil |
| **Mahasiswa** | 1000-5000 orang | Peserta didik, akses read-only | Lihat jadwal pribadi, kalender, pengumuman |

## 2.4 Batasan Sistem

1. Sistem hanya mendukung 4 (empat) role pengguna: Super Admin, Admin Akademik, Dosen, dan Mahasiswa. Tidak ada mekanisme pembuatan role kustom.
2. Tidak mendukung integrasi dengan sistem pihak ketiga (sistem akademik lain, LMS, sistem keuangan, dll).
3. Tidak menyediakan aplikasi mobile native. Sistem hanya dapat diakses melalui web browser.
4. Tidak mencakup modul absensi perkuliahan, manajemen nilai, KRS online, atau PMB.
5. Tidak menyediakan fitur penjadwalan otomatis berbasis algoritma (auto-scheduling).
6. Tidak ada halaman khusus untuk manajemen pengguna (user management) secara eksplisit.
7. Sistem tidak mendukung multi-bahasa.

## 2.5 Asumsi

1. Setiap pengguna memiliki perangkat yang terhubung ke internet dan browser modern yang didukung.
2. Data master (data dosen, mahasiswa, fakultas, program studi) sudah tersedia sebelum sistem digunakan.
3. Sistem memiliki mekanisme autentikasi (login/logout) meskipun tidak ditampilkan secara eksplisit dalam wireframe.
4. Setiap periode semester hanya terdapat satu semester aktif yang digunakan sebagai dasar penjadwalan.
5. Pengguna telah mendapatkan hak akses yang sesuai dengan role masing-masing.
6. Seluruh data waktu menggunakan zona waktu WIB (Asia/Jakarta) sebagai default.

---

# 3. Aktor Sistem

## 3.1 Super Admin

| Atribut | Deskripsi |
|---|---|
| **Nama Aktor** | Super Admin |
| **Deskripsi** | Administrator utama sistem dengan hak akses tak terbatas ke seluruh fitur dan konfigurasi sistem. Muncul di sidebar dengan label "Super Admin". |
| **Hak Akses** | Akses penuh ke seluruh halaman, fitur, dan data. Dapat mengelola pengaturan sistem, melihat laporan, semua modul master data, dan memiliki hak untuk menghapus data. |
| **Tanggung Jawab** | 1. Mengelola konfigurasi global sistem (kampus, tahun ajaran, semester, sesi perkuliahan)<br>2. Melakukan backup dan restore data sistem<br>3. Memonitor seluruh aktivitas sistem<br>4. Mengelola seluruh master data<br>5. Mengelola pengaturan keamanan dan notifikasi |

## 3.2 Admin Akademik

| Atribut | Deskripsi |
|---|---|
| **Nama Aktor** | Admin Akademik |
| **Deskripsi** | Staf administrasi akademik yang bertanggung jawab mengelola jadwal perkuliahan, data master, dan operasional akademik sehari-hari. |
| **Hak Akses** | Akses ke modul Dashboard, Jadwal Perkuliahan, Kalender Akademik, Jadwal UTS/UAS, manajemen master data, pengumuman, notifikasi, dan laporan. Tidak memiliki akses ke Pengaturan tingkat sistem (hanya Super Admin). |
| **Tanggung Jawab** | 1. Menyusun, mengubah, dan menghapus jadwal perkuliahan<br>2. Mengelola data master mata kuliah dan ruangan<br>3. Membuat event kalender akademik dan jadwal ujian<br>4. Membuat dan mempublikasikan pengumuman<br>5. Menyusun laporan statistik perkuliahan<br>6. Mengelola notifikasi dan pengumuman |

## 3.3 Dosen

| Atribut | Deskripsi |
|---|---|
| **Nama Aktor** | Dosen |
| **Deskripsi** | Tenaga pengajar yang menggunakan sistem untuk melihat jadwal mengajar pribadi dan informasi akademik terkait. |
| **Hak Akses** | Akses terbatas ke Dashboard (ringkasan), Jadwal Dosen (pribadi), Jadwal Mahasiswa (read-only), Kalender Akademik (read-only), Pengumuman (read-only), Notifikasi, dan Profil (edit). Tidak dapat membuat/mengubah/menghapus jadwal, data master, atau pengaturan. |
| **Tanggung Jawab** | 1. Melihat jadwal mengajar pribadi<br>2. Melihat status mengajar hari ini<br>3. Melihat jadwal ujian terkait<br>4. Menerima notifikasi perubahan jadwal/ruangan<br>5. Mengelola data profil pribadi<br>6. Mengubah password akun |

## 3.4 Mahasiswa

| Atribut | Deskripsi |
|---|---|
| **Nama Aktor** | Mahasiswa |
| **Deskripsi** | Peserta didik yang mengakses sistem untuk melihat jadwal perkuliahan pribadi dan informasi akademik. |
| **Hak Akses** | Akses terbatas ke Dashboard (ringkasan), Jadwal Mahasiswa (pribadi), Kalender Akademik (read-only), Pengumuman (read-only), Notifikasi, dan Profil (edit). Tidak memiliki akses ke data master, penjadwalan, pengaturan, atau laporan. |
| **Tanggung Jawab** | 1. Melihat jadwal perkuliahan pribadi (hari ini, mingguan)<br>2. Melihat jadwal UTS/UAS pribadi<br>3. Mencetak / export jadwal (PDF/ICS)<br>4. Menerima notifikasi dan pengumuman<br>5. Mengelola data profil pribadi<br>6. Mengubah password akun |

---

# 4. Daftar Modul

| No | Nama Modul | Tujuan | Halaman | Menu Sidebar | Role yang Dapat Mengakses |
|---|---|---|---|---|---|
| M-01 | Dashboard | Menyediakan ringkasan visual aktivitas akademik terkini dan akses cepat ke halaman-halaman utama | Dashboard | Dashboard | Semua Role |
| M-02 | Academic Scheduling | Mengelola seluruh jadwal perkuliahan dalam semester aktif dengan deteksi bentrok otomatis | Jadwal Perkuliahan | Jadwal Perkuliahan | Super Admin, Admin Akademik |
| M-03 | Academic Calendar | Menampilkan dan mengelola kalender akademik tahun ajaran berjalan | Kalender Akademik | Kalender Akademik | Super Admin, Admin Akademik (CRUD), Dosen (R), Mahasiswa (R) |
| M-04 | Exam Scheduling | Mengelola jadwal ujian tengah semester (UTS) dan akhir semester (UAS) | Jadwal UTS/UAS | Jadwal UTS/UAS | Super Admin, Admin Akademik |
| M-05 | Lecturer Schedule | Menampilkan jadwal mengajar dosen secara personal dan detail beban mengajar | Jadwal Dosen | Jadwal Dosen | Super Admin, Admin Akademik, Dosen (pribadi) |
| M-06 | Student Schedule | Menampilkan jadwal perkuliahan personal mahasiswa secara lengkap | Jadwal Mahasiswa | Jadwal Mahasiswa | Mahasiswa (pribadi), Dosen (R), Super Admin (R), Admin (R) |
| M-07 | Course Management | Mengelola data master mata kuliah dan kurikulum | Manajemen Mata Kuliah | Manajemen Mata Kuliah | Super Admin, Admin Akademik |
| M-08 | Room Management | Mengelola data master ruangan beserta fasilitas dan kapasitas | Manajemen Ruangan | Manajemen Ruangan | Super Admin, Admin Akademik |
| M-09 | Room Status | Menampilkan status penggunaan ruangan secara real-time | Status Ruangan | Status Ruangan | Semua Role |
| M-10 | Announcement | Mengelola pengumuman yang ditujukan kepada civitas akademika | Pengumuman | Pengumuman | Super Admin, Admin Akademik (CRUD), Dosen (R), Mahasiswa (R) |
| M-11 | Notification | Menampilkan notifikasi sistem kepada pengguna | Notifikasi | Notifikasi | Semua Role |
| M-12 | Reporting | Menyediakan laporan analitis untuk monitoring dan evaluasi akademik | Laporan | Laporan | Super Admin, Admin Akademik |
| M-13 | Profile | Mengelola data profil pengguna | Profil | Profil | Semua Role |
| M-14 | Settings | Mengkonfigurasi pengaturan sistem secara global | Pengaturan | Pengaturan | Super Admin |

---

# 5. Functional Requirements

## 5.1 Modul Dashboard (M-01)

### FR-001: Ringkasan Statistik

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-001 |
| **Nama** | Ringkasan Statistik |
| **Deskripsi** | Sistem menampilkan kartu statistik total mata kuliah, dosen, mahasiswa, dan ruangan |
| **Input** | Data agregat dari seluruh tabel master |
| **Proses** | Sistem melakukan query untuk menghitung total setiap entitas dan menghitung persentase perubahan dari periode sebelumnya |
| **Output** | 4 kartu statistik dengan angka total dan indikator tren (naik/turun) |
| **Validasi** | Data harus akurat dan diperbarui setiap kali halaman dimuat |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | Data master (mata kuliah, dosen, mahasiswa, ruangan) |
| **Acceptance Criteria** | 1. Dashboard menampilkan 4 kartu statistik secara horizontal<br>2. Setiap kartu menampilkan angka total dalam font besar<br>3. Menampilkan persentase perubahan dari semester sebelumnya<br>4. Indikator visual tren (▲/▼) dengan warna berbeda<br>5. Data diperbarui saat tombol refresh diklik |

### FR-002: Status Ruangan Ringkas

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-002 |
| **Nama** | Status Ruangan Ringkas |
| **Deskripsi** | Sistem menampilkan jumlah ruangan kosong dan sedang dipakai, dapat diklik menuju halaman Status Ruangan |
| **Input** | Status real-time ruangan dari database |
| **Proses** | Sistem menghitung jumlah ruangan berdasarkan status (kosong/dipakai) |
| **Output** | 2 kartu dengan indikator visual (warna/ikon) dan jumlah |
| **Validasi** | Status harus sesuai dengan kondisi real-time ruangan |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | FR-076 (Status Real-time) |
| **Acceptance Criteria** | 1. Kartu "Ruangan Kosong" dengan indikator hijau dan jumlah<br>2. Kartu "Sedang Dipakai" dengan indikator merah dan jumlah<br>3. Kedua kartu dapat diklik menuju halaman Status Ruangan |

### FR-003: Jadwal Hari Ini

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-003 |
| **Nama** | Jadwal Hari Ini |
| **Deskripsi** | Sistem menampilkan daftar jadwal perkuliahan hari ini dengan informasi waktu, mata kuliah, dosen, ruangan, dan status |
| **Input** | Jadwal perkuliahan dengan tanggal = hari ini |
| **Proses** | Sistem melakukan filter jadwal berdasarkan hari dan tanggal sistem saat ini |
| **Output** | Daftar jadwal hari ini dalam format list dengan detail lengkap |
| **Validasi** | Hanya menampilkan jadwal yang sesuai dengan hari sistem |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | FR-018 (Tampilan Tabel Jadwal) |
| **Acceptance Criteria** | 1. Menampilkan daftar jadwal hari ini (minimal 3 item)<br>2. Setiap item menampilkan jam, mata kuliah, dosen, ruangan<br>3. Status "Berlangsung" atau "Akan Datang"<br>4. Tombol "Lihat Semua" menuju halaman Jadwal Perkuliahan |

### FR-004: Timeline Aktivitas Akademik

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-004 |
| **Nama** | Timeline Aktivitas Akademik |
| **Deskripsi** | Sistem menampilkan timeline aktivitas akademik hari ini |
| **Input** | Log aktivitas akademik hari ini |
| **Proses** | Sistem mengelompokkan aktivitas berdasarkan waktu kejadian dan menampilkannya dalam format timeline |
| **Output** | Timeline vertikal dengan titik-titik indikator dan deskripsi aktivitas |
| **Validasi** | Timeline hanya untuk aktivitas hari ini |
| **Role** | Semua Role |
| **Prioritas** | Sedang |
| **Dependensi** | Sistem logging aktivitas |
| **Acceptance Criteria** | 1. Timeline vertikal dengan garis waktu di sebelah kiri<br>2. Setiap item memiliki timestamp dan deskripsi<br>3. Indikator visual berbeda untuk tipe aktivitas berbeda<br>4. Scrollable jika aktivitas lebih dari 5 |

### FR-005: Grafik Penggunaan Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-005 |
| **Nama** | Grafik Penggunaan Ruangan |
| **Deskripsi** | Sistem menampilkan grafik batang penggunaan ruangan per hari dalam seminggu |
| **Input** | Data penggunaan ruangan 7 hari terakhir |
| **Proses** | Sistem melakukan agregasi data penggunaan ruangan per hari |
| **Output** | Grafik batang dengan sumbu X (hari) dan sumbu Y (persentase) |
| **Validasi** | Data yang akurat untuk 7 hari terakhir |
| **Role** | Semua Role |
| **Prioritas** | Sedang |
| **Dependensi** | FR-074 (Grafik Penggunaan Ruangan) |
| **Acceptance Criteria** | 1. Grafik batang untuk hari Senin sampai Sabtu<br>2. Setiap batang merepresentasikan persentase penggunaan<br>3. Legenda menjelaskan warna (terpakai/kosong)<br>4. Tooltip menampilkan detail saat mouse hover |

### FR-006: Kalender Mini

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-006 |
| **Nama** | Kalender Mini |
| **Deskripsi** | Sistem menampilkan kalender mini bulan berjalan dengan tanda event akademik |
| **Input** | Event kalender akademik bulan berjalan |
| **Proses** | Sistem merender grid kalender dengan highlight tanggal yang memiliki event |
| **Output** | Grid kalender mini dengan indikator event |
| **Validasi** | Tanggal dan bulan harus sesuai dengan sistem |
| **Role** | Semua Role |
| **Prioritas** | Rendah |
| **Dependensi** | FR-026 (Tampilan Kalender Bulanan) |
| **Acceptance Criteria** | 1. Grid kalender 7 kolom (Senin-Minggu)<br>2. Highlight pada tanggal hari ini<br>3. Marker/indikator untuk tanggal yang memiliki event<br>4. Label bulan dan tahun di header |

### FR-007: Pengumuman Terbaru

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-007 |
| **Nama** | Pengumuman Terbaru |
| **Deskripsi** | Sistem menampilkan daftar pengumuman terbaru, dapat diklik menuju halaman Pengumuman |
| **Input** | 3 pengumuman terbaru yang telah dipublikasikan |
| **Proses** | Sistem melakukan sorting berdasarkan tanggal publikasi (descending) dan membatasi 3 hasil |
| **Output** | List pengumuman dengan judul, preview, dan tanggal |
| **Validasi** | Hanya pengumuman dengan status published |
| **Role** | Semua Role |
| **Prioritas** | Sedang |
| **Dependensi** | FR-082 (Tambah Pengumuman) |
| **Acceptance Criteria** | 1. Menampilkan 3 pengumuman terbaru<br>2. Setiap item: tanggal, kategori, judul, preview singkat<br>3. Item dapat diklik untuk melihat detail<br>4. Tombol "Lihat Semua" menuju halaman Pengumuman |

### FR-008: Aktivitas Terakhir

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-008 |
| **Nama** | Aktivitas Terakhir |
| **Deskripsi** | Sistem menampilkan log aktivitas terakhir pengguna dalam sistem |
| **Input** | User activity log |
| **Proses** | Sistem memfilter log berdasarkan user yang login dan menampilkan 3 aktivitas terbaru |
| **Output** | List aktivitas dengan avatar, deskripsi, dan timestamp relatif |
| **Validasi** | Hanya aktivitas user yang sedang login |
| **Role** | Semua Role |
| **Prioritas** | Rendah |
| **Dependensi** | Sistem audit trail |
| **Acceptance Criteria** | 1. Menampilkan 3 aktivitas terbaru<br>2. Setiap item: avatar, nama user, aksi, timestamp relatif<br>3. Format timestamp "X jam/menit/hari yang lalu" |
| **Catatan** | Fitur ini hanya reusable dari data log yang sudah ada |

### FR-009: Statistik Perkuliahan Semester

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-009 |
| **Nama** | Statistik Perkuliahan Semester |
| **Deskripsi** | Sistem menampilkan distribusi SKS per hari, beban mengajar per fakultas, dan tingkat penggunaan gedung |
| **Input** | Data statistik semester aktif |
| **Proses** | Sistem melakukan agregasi data perkuliahan per hari, per fakultas, dan per gedung |
| **Output** | 3 panel statistik: grafik distribusi SKS, bar chart beban mengajar, progress bar penggunaan gedung |
| **Validasi** | Data hanya untuk semester aktif |
| **Role** | Semua Role |
| **Prioritas** | Sedang |
| **Dependensi** | Data jadwal perkuliahan semester aktif |
| **Acceptance Criteria** | 1. Grafik distribusi SKS per hari (5 hari)<br>2. Bar chart beban mengajar per fakultas<br>3. Progress bar tingkat penggunaan per gedung<br>4. Data real-time dan akurat |

### FR-010: Refresh Data

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-010 |
| **Nama** | Refresh Data |
| **Deskripsi** | Sistem menyediakan tombol untuk memperbarui data dashboard |
| **Input** | Klik tombol refresh oleh user |
| **Proses** | Sistem me-refresh seluruh data widget dashboard dari server |
| **Output** | Seluruh widget terupdate |
| **Validasi** | Tidak ada data cache yang kedaluwarsa |
| **Role** | Semua Role |
| **Prioritas** | Rendah |
| **Dependensi** | Semua widget dashboard |
| **Acceptance Criteria** | 1. Tombol refresh dengan ikon<br>2. Loading state saat proses refresh<br>3. Data terbaru setelah selesai<br>4. Tidak memerlukan reload halaman penuh |
| **Catatan** | Dimungkinkan sebagai single button untuk semua widget |

### FR-011: Export Laporan Dashboard

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-011 |
| **Nama** | Export Laporan Dashboard |
| **Deskripsi** | Sistem menyediakan tombol untuk mengekspor ringkasan dashboard ke format dokumen |
| **Input** | Snapshot seluruh data dashboard |
| **Proses** | Sistem meng-generate file dari konten dashboard |
| **Output** | File downloadable (PDF/Excel) |
| **Validasi** | Format file sesuai standar |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Sedang |
| **Dependensi** | Library export |
| **Acceptance Criteria** | 1. Tombol export visible untuk role tertentu<br>2. File berisi ringkasan dashboard<br>3. Download otomatis setelah generate |

## 5.2 Modul Academic Scheduling (M-02)

### FR-012: Tambah Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-012 |
| **Nama** | Tambah Jadwal |
| **Deskripsi** | Sistem menyediakan form untuk menambah jadwal perkuliahan baru dengan data mata kuliah, dosen, hari, jam, ruangan, kelas, semester |
| **Input** | Mata kuliah, dosen, hari, jam mulai, jam selesai, ruangan, kelas, semester, keterangan |
| **Proses** | Sistem memvalidasi input, memeriksa bentrok jadwal (ruangan dan dosen), kemudian menyimpan ke database |
| **Output** | Jadwal baru tersimpan dengan status Aktif |
| **Validasi** | 1. Semua field wajib diisi (kecuali keterangan)<br>2. Tidak ada bentrok jadwal dosen dan ruangan<br>3. Jam selesai > jam mulai<br>4. Ruangan tidak dalam status maintenance |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Tinggi |
| **Dependensi** | Data master: mata kuliah, dosen, ruangan |
| **Acceptance Criteria** | 1. Modal form dengan grid 2 kolom<br>2. Dropdown untuk mata kuliah, dosen, hari, ruangan, kelas, semester<br>3. Input time untuk jam mulai dan jam selesai<br>4. Banner peringatan "Deteksi Bentrok Jadwal Aktif"<br>5. Tombol Batal dan Simpan<br>6. Toast notification sukses/gagal |

### FR-013: Edit Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-013 |
| **Nama** | Edit Jadwal |
| **Deskripsi** | Sistem menyediakan fitur untuk mengubah data jadwal perkuliahan yang sudah ada |
| **Input** | Data jadwal yang diperbarui |
| **Proses** | Sistem memvalidasi perubahan dan memeriksa bentrok sebelum menyimpan |
| **Output** | Data jadwal terupdate |
| **Validasi** | Sama dengan validasi pada FR-012 |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Tinggi |
| **Dependensi** | FR-012 (Tambah Jadwal) |
| **Acceptance Criteria** | 1. Pre-populated form dengan data existing<br>2. Dropdown/input yang sama dengan form tambah<br>3. Deteksi bentrok untuk perubahan<br>4. Konfirmasi sebelum simpan |

### FR-014: Hapus Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-014 |
| **Nama** | Hapus Jadwal |
| **Deskripsi** | Sistem menyediakan fitur untuk menghapus jadwal perkuliahan |
| **Input** | ID jadwal yang akan dihapus |
| **Proses** | Sistem menampilkan konfirmasi, kemudian menghapus data dari database |
| **Output** | Jadwal terhapus |
| **Validasi** | Konfirmasi user sebelum penghapusan |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Tinggi |
| **Dependensi** | FR-012 (Tambah Jadwal) |
| **Acceptance Criteria** | 1. Tombol hapus di setiap baris jadwal<br>2. Modal konfirmasi "Apakah Anda yakin?"<br>3. Data terhapus setelah konfirmasi<br>4. Toast notification sukses |

### FR-015: Deteksi Bentrok Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-015 |
| **Nama** | Deteksi Bentrok Jadwal |
| **Deskripsi** | Sistem secara otomatis mendeteksi dan menampilkan peringatan ketika terjadi bentrok ruangan atau bentrok jadwal dosen saat penambahan/pengeditan jadwal |
| **Input** | Data jadwal baru/yang diedit |
| **Proses** | Sistem memeriksa semua jadwal existing pada hari, jam, ruangan, dan dosen yang sama |
| **Output** | Notifikasi peringatan bentrok jika ditemukan konflik |
| **Validasi** | Pengecekan untuk bentrok ruangan dan bentrok dosen |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Tinggi |
| **Dependensi** | Seluruh data jadwal |
| **Acceptance Criteria** | 1. Banner peringatan "Deteksi Bentrok Jadwal Aktif"<br>2. Validasi real-time saat input<br>3. Pesan spesifik bentrok (ruangan/dosen)<br>4. Tidak mengizinkan simpan jika bentrok |

### FR-016: Filter Multi-Kriteria

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-016 |
| **Nama** | Filter Multi-Kriteria |
| **Deskripsi** | Sistem menyediakan filter berdasarkan fakultas, prodi, semester, kelas, hari, dan gedung |
| **Input** | Pilihan filter dari user |
| **Proses** | Sistem memfilter jadwal berdasarkan seluruh kriteria yang dipilih |
| **Output** | Tabel jadwal yang sudah difilter |
| **Validasi** | Filter dapat dikombinasikan |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | Data master: fakultas, prodi, semester, kelas, hari, gedung |
| **Acceptance Criteria** | 1. 6 dropdown filter dalam grid<br>2. Filter dapat dikombinasikan (AND)<br>3. Hasil filter langsung tampil<br>4. Tombol Reset Filter |

### FR-017: Pencarian Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-017 |
| **Nama** | Pencarian Jadwal |
| **Deskripsi** | Sistem menyediakan pencarian berdasarkan nama mata kuliah, dosen, atau ruangan |
| **Input** | Kata kunci pencarian |
| **Proses** | Sistem mencari data di kolom mata kuliah, dosen, dan ruangan |
| **Output** | Hasil pencarian dalam tabel |
| **Validasi** | Partial matching |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | Data jadwal |
| **Acceptance Criteria** | 1. Input search dengan placeholder<br>2. Tombol Cari<br>3. Search berdasarkan mata kuliah, dosen, ruangan<br>4. Case-insensitive search |

### FR-018: Tampilan Tabel

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-018 |
| **Nama** | Tampilan Tabel |
| **Deskripsi** | Sistem menampilkan jadwal dalam format tabel dengan kolom hari, jam, mata kuliah, dosen, ruangan, gedung, SKS, status, dan aksi |
| **Input** | Data jadwal |
| **Proses** | Sistem merender data dalam format tabel HTML |
| **Output** | Tabel jadwal dengan sortable columns |
| **Validasi** | Data sesuai filter dan pencarian |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | Data jadwal |
| **Acceptance Criteria** | 1. Tabel dengan kolom: Hari, Jam, Mata Kuliah, Dosen, Ruangan, Gedung, SKS, Status, Aksi<br>2. Checkbox di setiap baris<br>3. Hover effect (highlight row)<br>4. Scrollable horizontal untuk tablet/mobile |

### FR-019: Tampilan Mingguan

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-019 |
| **Nama** | Tampilan Mingguan |
| **Deskripsi** | Sistem menampilkan jadwal dalam format tampilan mingguan |
| **Input** | Data jadwal 1 minggu |
| **Proses** | Sistem mengelompokkan jadwal per hari dan per slot waktu |
| **Output** | Grid jadwal mingguan (hari x jam) |
| **Validasi** | Data minggu berjalan |
| **Role** | Semua Role |
| **Prioritas** | Sedang |
| **Dependensi** | Data jadwal |
| **Acceptance Criteria** | 1. Grid 6 kolom (Jam, Senin-Jumat)<br>2. Setiap cell berisi card mini jadwal<br>3. Navigasi prev/next minggu |

### FR-020: Tampilan Bulanan

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-020 |
| **Nama** | Tampilan Bulanan |
| **Deskripsi** | Sistem menampilkan jadwal dalam format tampilan bulanan |
| **Input** | Data jadwal 1 bulan |
| **Proses** | Sistem mengelompokkan jadwal per tanggal dalam grid bulanan |
| **Output** | Kalender bulanan dengan jadwal |
| **Validasi** | Data bulan berjalan |
| **Role** | Semua Role |
| **Prioritas** | Sedang |
| **Dependensi** | Data jadwal |
| **Acceptance Criteria** | 1. Grid kalender bulanan<br>2. Setiap tanggal menampilkan jadwal<br>3. Navigasi prev/next bulan |

### FR-021: Tampilan Kalender

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-021 |
| **Nama** | Tampilan Kalender |
| **Deskripsi** | Sistem menampilkan jadwal dalam format kalender |
| **Input** | Data jadwal |
| **Proses** | Sistem merender jadwal dalam view kalender |
| **Output** | View kalender interaktif |
| **Validasi** | Data sesuai periode |
| **Role** | Semua Role |
| **Prioritas** | Sedang |
| **Dependensi** | Data jadwal |
| **Acceptance Criteria** | 1. Tampilan kalender full<br>2. Event jadwal di setiap hari<br>3. Navigasi periode |

### FR-022: Detail Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-022 |
| **Nama** | Detail Jadwal |
| **Deskripsi** | Sistem menampilkan modal detail jadwal berisi informasi lengkap jadwal perkuliahan |
| **Input** | Klik tombol detail di baris jadwal |
| **Proses** | Sistem mengambil data lengkap jadwal berdasarkan ID |
| **Output** | Modal detail jadwal |
| **Validasi** | Data valid |
| **Role** | Semua Role |
| **Prioritas** | Sedang |
| **Dependensi** | Data jadwal |
| **Acceptance Criteria** | 1. Modal dengan grid 2x3 field<br>2. Menampilkan: mata kuliah, dosen, hari & jam, ruangan, kelas, SKS<br>3. Tombol Tutup, Edit, Hapus |

### FR-023: Status Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-023 |
| **Nama** | Status Jadwal |
| **Deskripsi** | Sistem menampilkan status jadwal (Aktif/Dipesan) |
| **Input** | Data status jadwal |
| **Proses** | Sistem menampilkan badge status |
| **Output** | Badge status di kolom tabel |
| **Validasi** | Status sesuai data |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | Data jadwal |
| **Acceptance Criteria** | 1. Badge "Aktif" dengan style border putih<br>2. Badge "Dipesan" dengan style black background |

### FR-024: Pagination

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-024 |
| **Nama** | Pagination |
| **Deskripsi** | Sistem menampilkan pagination pada tabel jadwal |
| **Input** | Data jadwal |
| **Proses** | Sistem membagi data menjadi halaman-halaman |
| **Output** | Pagination control |
| **Validasi** | Jumlah data per halaman (default 10) |
| **Role** | Semua Role |
| **Prioritas** | Rendah |
| **Dependensi** | Data jadwal |
| **Acceptance Criteria** | 1. Pagination di bawah tabel<br>2. Tombol prev/next, nomor halaman<br>3. Halaman aktif di-highlight |

### FR-025: Empty State

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-025 |
| **Nama** | Empty State |
| **Deskripsi** | Sistem menampilkan pesan dan tombol reset filter ketika tidak ada jadwal yang sesuai dengan pencarian |
| **Input** | Hasil filter/kosong |
| **Proses** | Sistem menampilkan UI empty state |
| **Output** | Pesan "Tidak ada jadwal ditemukan" dan tombol Reset Filter |
| **Validasi** | Data benar-benar kosong |
| **Role** | Semua Role |
| **Prioritas** | Rendah |
| **Dependensi** | Filter/pencarian |
| **Acceptance Criteria** | 1. Ikon empty state<br>2. Pesan informatif<br>3. Tombol Reset Filter |

## 5.3 Modul Academic Calendar (M-03)

### FR-026: Tampilan Kalender Bulanan

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-026 |
| **Nama** | Tampilan Kalender Bulanan |
| **Deskripsi** | Sistem menampilkan kalender akademik dalam tampilan bulanan penuh |
| **Input** | Event kalender akademik |
| **Proses** | Sistem merender grid kalender 7x5/6 |
| **Output** | Grid kalender dengan event |
| **Validasi** | Tahun ajaran aktif |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | Data event kalender |
| **Acceptance Criteria** | 1. Grid kalender dengan header hari<br>2. Setiap cell menampilkan tanggal<br>3. Event ditampilkan dalam cell |

### FR-027: Navigasi Periode

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-027 |
| **Nama** | Navigasi Periode |
| **Deskripsi** | Sistem menyediakan navigasi prev/next antar bulan |
| **Input** | Klik prev/next |
| **Proses** | Sistem menggeser tampilan kalender 1 bulan |
| **Output** | Kalender bulan yang dipilih |
| **Validasi** | Data event sesuai periode |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | FR-026 |
| **Acceptance Criteria** | 1. Tombol "< Prev" dan "Next >"<br>2. Label tahun ajaran aktif |

### FR-028: Tampilan Tahun Ajaran

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-028 |
| **Nama** | Tampilan Tahun Ajaran |
| **Deskripsi** | Sistem menampilkan rentang tahun ajaran aktif |
| **Input** | Konfigurasi tahun ajaran |
| **Proses** | Sistem menampilkan label tahun ajaran |
| **Output** | Label "Tahun Ajaran 2025/2026" |
| **Validasi** | Tahun ajaran dari settings |
| **Role** | Semua Role |
| **Prioritas** | Sedang |
| **Dependensi** | FR-110 (Pengaturan) |
| **Acceptance Criteria** | 1. Label tahun ajaran di subjudul halaman |

### FR-029: Tambah Event

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-029 |
| **Nama** | Tambah Event |
| **Deskripsi** | Sistem menyediakan form untuk menambah event akademik (nama, tanggal, tipe event, keterangan) |
| **Input** | Nama event, tanggal mulai, tanggal selesai, tipe event, keterangan |
| **Proses** | Sistem memvalidasi dan menyimpan event baru |
| **Output** | Event baru di kalender dan tabel |
| **Validasi** | Nama event wajib, tanggal mulai wajib, tipe event wajib |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Tinggi |
| **Dependensi** | FR-026 |
| **Acceptance Criteria** | 1. Modal form Tambah Event<br>2. Input nama event, tanggal mulai, tanggal selesai<br>3. Pilihan tipe event (tombol kategori)<br>4. Textarea keterangan<br>5. Tombol Batal dan Simpan |

### FR-030: Edit Event

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-030 |
| **Nama** | Edit Event |
| **Deskripsi** | Sistem menyediakan fitur untuk mengubah data event kalender |
| **Input** | Data event yang diperbarui |
| **Proses** | Sistem memvalidasi dan menyimpan perubahan |
| **Output** | Event terupdate |
| **Validasi** | Sama dengan validasi tambah event |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Tinggi |
| **Dependensi** | FR-029 |
| **Acceptance Criteria** | 1. Pre-populated form edit<br>2. Tombol simpan dan batal |

### FR-031: Hapus Event

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-031 |
| **Nama** | Hapus Event |
| **Deskripsi** | Sistem menyediakan fitur untuk menghapus event kalender |
| **Input** | ID event |
| **Proses** | Konfirmasi dan hapus |
| **Output** | Event terhapus |
| **Validasi** | Konfirmasi user |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Tinggi |
| **Dependensi** | FR-029 |
| **Acceptance Criteria** | 1. Konfirmasi hapus<br>2. Data terhapus |

### FR-032: Tipe Event

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-032 |
| **Nama** | Tipe Event |
| **Deskripsi** | Sistem mendukung tipe event: Awal Semester, Akhir Semester, UTS, UAS, Wisuda, Libur |
| **Input** | Pilihan tipe event |
| **Proses** | Sistem menyimpan tipe event |
| **Output** | Event dengan label tipe |
| **Validasi** | Tipe harus dari daftar yang ditentukan |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Tinggi |
| **Dependensi** | FR-029 |
| **Acceptance Criteria** | 1. 6 tipe event tersedia sebagai tombol kategori di modal<br>2. Tipe event tampil di kalender dengan style berbeda |

### FR-033: Legenda Event

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-033 |
| **Nama** | Legenda Event |
| **Deskripsi** | Sistem menampilkan legenda tipe event dengan indikator visual yang berbeda |
| **Input** | Data tipe event |
| **Proses** | Sistem merender legenda |
| **Output** | Legenda di atas kalender |
| **Validasi** | Sesuai tipe event |
| **Role** | Semua Role |
| **Prioritas** | Rendah |
| **Dependensi** | FR-032 |
| **Acceptance Criteria** | 1. Legenda dengan 5+ warna/pattern berbeda<br>2. Label setiap tipe event |

### FR-034: Tabel Daftar Event

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-034 |
| **Nama** | Tabel Daftar Event |
| **Deskripsi** | Sistem menampilkan tabel daftar event dengan kolom tanggal, event, tipe, dan keterangan |
| **Input** | Seluruh event |
| **Proses** | Sistem merender tabel event |
| **Output** | Tabel event |
| **Validasi** | Semua event semester aktif |
| **Role** | Semua Role |
| **Prioritas** | Sedang |
| **Dependensi** | Data event |
| **Acceptance Criteria** | 1. Tabel dengan kolom: Tanggal, Event, Tipe, Keterangan<br>2. Data terurut berdasarkan tanggal |

## 5.4 Modul Exam Scheduling (M-04)

### FR-035: Tab Periode Ujian

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-035 |
| **Nama** | Tab Periode Ujian |
| **Deskripsi** | Sistem menampilkan tab untuk beralih antar periode: UTS Ganjil, UAS Ganjil, UTS Genap, UAS Genap |
| **Input** | Klik tab |
| **Proses** | Sistem memfilter jadwal berdasarkan periode |
| **Output** | Tabel jadwal periode yang dipilih |
| **Validasi** | Data sesuai periode |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | Data jadwal ujian |
| **Acceptance Criteria** | 1. 4 tab: UTS Ganjil, UAS Ganjil, UTS Genap, UAS Genap<br>2. Tab aktif berbeda style |

### FR-036: Tambah Jadwal Ujian

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-036 |
| **Nama** | Tambah Jadwal Ujian |
| **Deskripsi** | Sistem menyediakan form untuk menambah jadwal ujian |
| **Input** | Data jadwal ujian |
| **Proses** | Validasi dan simpan |
| **Output** | Jadwal ujian baru |
| **Validasi** | Data wajib diisi |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Tinggi |
| **Dependensi** | Data master |
| **Acceptance Criteria** | 1. Form tambah jadwal ujian<br>2. Field: tanggal, jam, mata kuliah, dosen, ruangan, kelas, peserta |

### FR-037: Edit Jadwal Ujian

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-037 |
| **Nama** | Edit Jadwal Ujian |
| **Deskripsi** | Sistem menyediakan fitur untuk mengubah data jadwal ujian |
| **Input** | Data update jadwal |
| **Proses** | Validasi dan simpan |
| **Output** | Jadwal terupdate |
| **Validasi** | Sama dengan tambah |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Tinggi |
| **Dependensi** | FR-036 |
| **Acceptance Criteria** | 1. Form edit dengan data existing |

### FR-038: Hapus Jadwal Ujian

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-038 |
| **Nama** | Hapus Jadwal Ujian |
| **Deskripsi** | Sistem menyediakan fitur untuk menghapus jadwal ujian |
| **Input** | ID jadwal ujian |
| **Proses** | Konfirmasi dan hapus |
| **Output** | Jadwal terhapus |
| **Validasi** | Konfirmasi |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Tinggi |
| **Dependensi** | FR-036 |
| **Acceptance Criteria** | 1. Tombol hapus di setiap baris |

### FR-039: Filter Jadwal Ujian

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-039 |
| **Nama** | Filter Jadwal Ujian |
| **Deskripsi** | Sistem menyediakan filter berdasarkan fakultas, prodi, semester, dan mata kuliah |
| **Input** | Pilihan filter |
| **Proses** | Filter data jadwal |
| **Output** | Tabel jadwal terfilter |
| **Validasi** | Data sesuai filter |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | Data jadwal |
| **Acceptance Criteria** | 1. 4 dropdown filter dalam card<br>2. Filter dapat dikombinasikan |

### FR-040: Tabel Jadwal Ujian

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-040 |
| **Nama** | Tabel Jadwal Ujian |
| **Deskripsi** | Sistem menampilkan tabel jadwal ujian dengan kolom tanggal, jam, mata kuliah, dosen, ruangan, kelas, peserta, dan status |
| **Input** | Data jadwal ujian |
| **Proses** | Render tabel |
| **Output** | Tabel jadwal ujian |
| **Validasi** | Data sesuai filter |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | Data jadwal |
| **Acceptance Criteria** | 1. Tabel dengan 8 kolom<br>2. Row hover effect |

### FR-041: Export PDF Jadwal Ujian

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-041 |
| **Nama** | Export PDF Jadwal Ujian |
| **Deskripsi** | Sistem menyediakan tombol untuk mengekspor jadwal ujian ke format PDF |
| **Input** | Data jadwal ujian |
| **Proses** | Generate PDF |
| **Output** | File PDF |
| **Validasi** | Format PDF |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Sedang |
| **Dependensi** | Library PDF |
| **Acceptance Criteria** | 1. Tombol Export PDF<br>2. File PDF terbuka/download |

### FR-042: Status Jadwal Ujian

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-042 |
| **Nama** | Status Jadwal Ujian |
| **Deskripsi** | Sistem menampilkan status jadwal ujian (Terjadwal) |
| **Input** | Data status |
| **Proses** | Render badge status |
| **Output** | Badge "Terjadwal" |
| **Validasi** | Sesuai data |
| **Role** | Semua Role |
| **Prioritas** | Sedang |
| **Dependensi** | Data jadwal |
| **Acceptance Criteria** | 1. Badge status di kolom status |

## 5.5 Modul Lecturer Schedule (M-05)

### FR-043: Pencarian Dosen

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-043 |
| **Nama** | Pencarian Dosen |
| **Deskripsi** | Sistem menyediakan pencarian berdasarkan nama dosen |
| **Input** | Nama dosen |
| **Proses** | Sistem mencari dosen berdasarkan nama |
| **Output** | Profil dan jadwal dosen yang dicari |
| **Validasi** | Partial name matching |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | Data dosen |
| **Acceptance Criteria** | 1. Input search untuk nama dosen |
| **Catatan** | Untuk role Dosen, secara default menampilkan data pribadi |

### FR-044: Filter Dosen

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-044 |
| **Nama** | Filter Dosen |
| **Deskripsi** | Sistem menyediakan filter berdasarkan fakultas dan prodi |
| **Input** | Pilihan filter |
| **Proses** | Filter data dosen |
| **Output** | Daftar dosen sesuai filter |
| **Validasi** | Data sesuai filter |
| **Role** | Semua Role |
| **Prioritas** | Sedang |
| **Dependensi** | Data master |
| **Acceptance Criteria** | 1. Dua dropdown filter: fakultas, prodi |

### FR-045: Profil Dosen

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-045 |
| **Nama** | Profil Dosen |
| **Deskripsi** | Sistem menampilkan kartu profil dosen berisi foto, nama, NIDN, fakultas, prodi |
| **Input** | Data dosen |
| **Proses** | Render kartu profil |
| **Output** | Kartu profil dosen |
| **Validasi** | Data dosen valid |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | Data dosen |
| **Acceptance Criteria** | 1. Kartu dengan foto placeholder, nama, NIDN<br>2. Badge fakultas, prodi, program |

### FR-046: Beban Mengajar

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-046 |
| **Nama** | Beban Mengajar |
| **Deskripsi** | Sistem menampilkan statistik beban mengajar dosen: total jam, mata kuliah, kelas, dan SKS |
| **Input** | Data jadwal dosen |
| **Proses** | Sistem menghitung total jam, jumlah mata kuliah, kelas, dan total SKS |
| **Output** | 4 kartu statistik mini |
| **Validasi** | Data semester aktif |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | Data jadwal |
| **Acceptance Criteria** | 1. 4 kartu: Jam Mengajar, Mata Kuliah, Kelas, SKS Total |

### FR-047: Jadwal Mingguan Dosen

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-047 |
| **Nama** | Jadwal Mingguan Dosen |
| **Deskripsi** | Sistem menampilkan jadwal mengajar dosen dalam format tabel mingguan (hari x slot waktu) |
| **Input** | Data jadwal dosen |
| **Proses** | Render grid mingguan |
| **Output** | Grid jadwal mingguan |
| **Validasi** | Data dosen terpilih |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | FR-043 |
| **Acceptance Criteria** | 1. Grid 6 kolom (Jam, Senin-Jumat)<br>2. Card jadwal di setiap cell<br>3. Navigasi minggu |

### FR-048: Navigasi Minggu

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-048 |
| **Nama** | Navigasi Minggu |
| **Deskripsi** | Sistem menyediakan navigasi antar minggu |
| **Input** | Klik prev/next |
| **Proses** | Geser tampilan 1 minggu |
| **Output** | Jadwal minggu yang dipilih |
| **Validasi** | Data tersedia |
| **Role** | Semua Role |
| **Prioritas** | Sedang |
| **Dependensi** | FR-047 |
| **Acceptance Criteria** | 1. Tombol prev/next<br>2. Label "Minggu Ini" |

### FR-049: Status Mengajar Hari Ini

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-049 |
| **Nama** | Status Mengajar Hari Ini |
| **Deskripsi** | Sistem menampilkan status mengajar dosen pada hari ini |
| **Input** | Data jadwal hari ini |
| **Proses** | Filter jadwal hari ini |
| **Output** | Card status mengajar hari ini |
| **Validasi** | Hari ini |
| **Role** | Semua Role |
| **Prioritas** | Sedang |
| **Dependensi** | FR-043 |
| **Acceptance Criteria** | 1. Card dengan jam, mata kuliah, ruangan<br>2. Badge status "Sedang Berlangsung" |

### FR-050: Export Jadwal Dosen

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-050 |
| **Nama** | Export Jadwal Dosen |
| **Deskripsi** | Sistem menyediakan tombol export jadwal dosen |
| **Input** | Data jadwal |
| **Proses** | Generate file |
| **Output** | File export |
| **Validasi** | Format standar |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Rendah |
| **Dependensi** | Library export |
| **Acceptance Criteria** | 1. Tombol Export |

## 5.6 Modul Student Schedule (M-06)

### FR-051: Informasi Mahasiswa

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-051 |
| **Nama** | Informasi Mahasiswa |
| **Deskripsi** | Sistem menampilkan informasi mahasiswa (nama, NIM, semester) |
| **Input** | Data mahasiswa yang login |
| **Proses** | Sistem menampilkan data profile mahasiswa di header halaman |
| **Output** | Label "Selamat datang, [Nama] (NIM: [NIM])" dan badge semester |
| **Validasi** | Data mahasiswa dari session |
| **Role** | Mahasiswa |
| **Prioritas** | Tinggi |
| **Dependensi** | Data mahasiswa |
| **Acceptance Criteria** | 1. Menampilkan nama, NIM, dan semester<br>2. Data sesuai dengan user login |

### FR-052: Jadwal Hari Ini

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-052 |
| **Nama** | Jadwal Hari Ini |
| **Deskripsi** | Sistem menampilkan jadwal perkuliahan mahasiswa untuk hari ini |
| **Input** | Data jadwal mahasiswa hari ini |
| **Proses** | Filter jadwal berdasarkan NIM mahasiswa dan hari sistem |
| **Output** | Card jadwal hari ini dengan detail lengkap |
| **Validasi** | Hanya jadwal mahasiswa yang login |
| **Role** | Mahasiswa |
| **Prioritas** | Tinggi |
| **Dependensi** | Data relasi mahasiswa-mata kuliah |
| **Acceptance Criteria** | 1. Card highlight dengan background berbeda<br>2. Setiap item: jam, pemisah vertikal, mata kuliah, dosen, ruangan, SKS<br>3. Informasi hari dan tanggal |

### FR-053: Jadwal Mingguan

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-053 |
| **Nama** | Jadwal Mingguan |
| **Deskripsi** | Sistem menampilkan jadwal perkuliahan mahasiswa dalam format mingguan |
| **Input** | Data jadwal mahasiswa 1 minggu |
| **Proses** | Render grid mingguan |
| **Output** | Grid jadwal mingguan |
| **Validasi** | Data mahasiswa terkait |
| **Role** | Mahasiswa |
| **Prioritas** | Tinggi |
| **Dependensi** | FR-052 |
| **Acceptance Criteria** | 1. Grid mingguan (Jam x Hari)<br>2. Scrollable horizontal<br>3. Card di setiap cell |

### FR-054: Jadwal UTS

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-054 |
| **Nama** | Jadwal UTS |
| **Deskripsi** | Sistem menampilkan kartu jadwal UTS mahasiswa |
| **Input** | Data jadwal UTS mahasiswa |
| **Proses** | Filter jadwal UTS berdasarkan NIM |
| **Output** | Card jadwal UTS |
| **Validasi** | Data UTS tersedia |
| **Role** | Mahasiswa |
| **Prioritas** | Sedang |
| **Dependensi** | Data jadwal UTS |
| **Acceptance Criteria** | 1. Card list jadwal UTS<br>2. Informasi tanggal, jam, ruangan, dosen |

### FR-055: Jadwal UAS

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-055 |
| **Nama** | Jadwal UAS |
| **Deskripsi** | Sistem menampilkan kartu jadwal UAS mahasiswa |
| **Input** | Data jadwal UAS mahasiswa |
| **Proses** | Filter jadwal UAS |
| **Output** | Card jadwal UAS |
| **Validasi** | Data tersedia |
| **Role** | Mahasiswa |
| **Prioritas** | Sedang |
| **Dependensi** | Data jadwal UAS |
| **Acceptance Criteria** | 1. Card jadwal UAS<br>2. Empty state jika belum tersedia |

### FR-056: Cetak Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-056 |
| **Nama** | Cetak Jadwal |
| **Deskripsi** | Sistem menyediakan tombol untuk mencetak jadwal mahasiswa |
| **Input** | Data jadwal |
| **Proses** | Generate printable view |
| **Output** | Print dialog browser |
| **Validasi** | Format cetak |
| **Role** | Mahasiswa |
| **Prioritas** | Sedang |
| **Dependensi** | Data jadwal |
| **Acceptance Criteria** | 1. Tombol Cetak Jadwal<br>2. Print-friendly format |

### FR-057: Export ICS

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-057 |
| **Nama** | Export ICS |
| **Deskripsi** | Sistem menyediakan tombol untuk mengekspor jadwal ke format ICS (iCalendar) |
| **Input** | Data jadwal |
| **Proses** | Generate file ICS |
| **Output** | File ICS download |
| **Validasi** | Format iCalendar |
| **Role** | Mahasiswa |
| **Prioritas** | Rendah |
| **Dependensi** | Library ICS |
| **Acceptance Criteria** | 1. Tombol Export ICS<br>2. File .ics dapat di-download |

## 5.7 Modul Course Management (M-07)

### FR-058: Tambah Mata Kuliah

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-058 |
| **Nama** | Tambah Mata Kuliah |
| **Deskripsi** | Sistem menyediakan form untuk menambah mata kuliah baru (kode, nama, SKS, semester, prodi, dosen pengampu, deskripsi) |
| **Input** | Kode MK, nama MK, SKS, semester, prodi, dosen pengampu, deskripsi |
| **Proses** | Validasi unique kode dan simpan |
| **Output** | Mata kuliah baru |
| **Validasi** | 1. Kode MK unik<br>2. SKS 1-6<br>3. Semester 1-8 |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Tinggi |
| **Dependensi** | Data master prodi, dosen |
| **Acceptance Criteria** | 1. Modal form Tambah Mata Kuliah<br>2. Field: Kode MK, Nama, SKS, Semester, Prodi, Dosen Pengampu, Deskripsi<br>3. Toast sukses setelah simpan |

### FR-059: Edit Mata Kuliah

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-059 |
| **Nama** | Edit Mata Kuliah |
| **Deskripsi** | Sistem menyediakan fitur untuk mengubah data mata kuliah |
| **Input** | Data update |
| **Proses** | Validasi dan simpan |
| **Output** | Data terupdate |
| **Validasi** | Kode MK tidak boleh duplikat |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Tinggi |
| **Dependensi** | FR-058 |
| **Acceptance Criteria** | 1. Tombol Edit di setiap baris tabel<br>2. Pre-populated form |

### FR-060: Hapus Mata Kuliah

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-060 |
| **Nama** | Hapus Mata Kuliah |
| **Deskripsi** | Sistem menyediakan fitur untuk menghapus mata kuliah |
| **Input** | ID MK |
| **Proses** | Konfirmasi dan hapus |
| **Output** | Data terhapus |
| **Validasi** | Konfirmasi |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Tinggi |
| **Dependensi** | FR-058 |
| **Acceptance Criteria** | 1. Konfirmasi hapus |

### FR-061: Filter Mata Kuliah

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-061 |
| **Nama** | Filter Mata Kuliah |
| **Deskripsi** | Sistem menyediakan filter berdasarkan fakultas, prodi, dan semester |
| **Input** | Pilihan filter |
| **Proses** | Filter data |
| **Output** | Tabel terfilter |
| **Validasi** | Data sesuai filter |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | Data master |
| **Acceptance Criteria** | 1. 3 dropdown filter |

### FR-062: Pencarian Mata Kuliah

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-062 |
| **Nama** | Pencarian Mata Kuliah |
| **Deskripsi** | Sistem menyediakan pencarian berdasarkan nama atau kode mata kuliah |
| **Input** | Kata kunci |
| **Proses** | Search data |
| **Output** | Hasil pencarian |
| **Validasi** | Partial matching |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | Data mata kuliah |
| **Acceptance Criteria** | 1. Input search field |

### FR-063: Tabel Mata Kuliah

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-063 |
| **Nama** | Tabel Mata Kuliah |
| **Deskripsi** | Sistem menampilkan tabel daftar mata kuliah dengan kolom kode, nama, SKS, semester, prodi, dosen pengampu, status, dan aksi |
| **Input** | Data mata kuliah |
| **Proses** | Render tabel |
| **Output** | Tabel mata kuliah |
| **Validasi** | Data sesuai filter |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | Data master |
| **Acceptance Criteria** | 1. Tabel dengan 8 kolom<br>2. Edit di tombol aksi |

### FR-064: Status Mata Kuliah

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-064 |
| **Nama** | Status Mata Kuliah |
| **Deskripsi** | Sistem menampilkan status mata kuliah (Aktif) |
| **Input** | Data status |
| **Proses** | Render badge |
| **Output** | Badge status |
| **Validasi** | Data valid |
| **Role** | Semua Role |
| **Prioritas** | Sedang |
| **Dependensi** | Data MK |
| **Acceptance Criteria** | 1. Badge "Aktif" di kolom status |

### FR-065: Import Excel

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-065 |
| **Nama** | Import Excel |
| **Deskripsi** | Sistem menyediakan fitur import data mata kuliah dari file Excel |
| **Input** | File Excel |
| **Proses** | Parse dan import data ke database |
| **Output** | Data mata kuliah baru dari file |
| **Validasi** | Format Excel valid, no duplicate kode |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Sedang |
| **Dependensi** | Library Excel parser |
| **Acceptance Criteria** | 1. Tombol Import Excel<br>2. File dialog untuk upload<br>3. Import sukses/tidak |

## 5.8 Modul Room Management (M-08)

### FR-066: Tambah Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-066 |
| **Nama** | Tambah Ruangan |
| **Deskripsi** | Sistem menyediakan form untuk menambah ruangan baru (nama, gedung, lantai, kapasitas, tipe, fasilitas) |
| **Input** | Nama ruangan, gedung, lantai, kapasitas, tipe, fasilitas |
| **Proses** | Validasi dan simpan |
| **Output** | Ruangan baru |
| **Validasi** | Nama ruangan unik per gedung |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Tinggi |
| **Dependensi** | Data master gedung |
| **Acceptance Criteria** | 1. Modal form Tambah Ruangan<br>2. Field: Nama, Gedung, Lantai, Kapasitas, Tipe<br>3. Checkbox fasilitas (7 item)<br>4. Toast sukses |

### FR-067: Edit Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-067 |
| **Nama** | Edit Ruangan |
| **Deskripsi** | Sistem menyediakan fitur untuk mengubah data ruangan |
| **Input** | Data update |
| **Proses** | Validasi dan simpan |
| **Output** | Data terupdate |
| **Validasi** | Sama dengan tambah |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Tinggi |
| **Dependensi** | FR-066 |
| **Acceptance Criteria** | 1. Tombol Edit terintegrasi |

### FR-068: Hapus Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-068 |
| **Nama** | Hapus Ruangan |
| **Deskripsi** | Sistem menyediakan fitur untuk menghapus ruangan |
| **Input** | ID ruangan |
| **Proses** | Konfirmasi dan hapus |
| **Output** | Data terhapus |
| **Validasi** | Konfirmasi |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Tinggi |
| **Dependensi** | FR-066 |

### FR-069: Tipe Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-069 |
| **Nama** | Tipe Ruangan |
| **Deskripsi** | Sistem mendukung tipe ruangan: Kelas, Laboratorium, Auditorium |
| **Input** | Pilihan tipe |
| **Proses** | Simpan tipe |
| **Output** | Label tipe di kartu |
| **Validasi** | Dari daftar |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Tinggi |
| **Dependensi** | FR-066 |

### FR-070: Fasilitas Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-070 |
| **Nama** | Fasilitas Ruangan |
| **Deskripsi** | Sistem mendukung pencatatan fasilitas ruangan: AC, Proyektor, Smart TV, Komputer, Internet, Laboratorium, Whiteboard |
| **Input** | Checkbox fasilitas |
| **Proses** | Simpan fasilitas |
| **Output** | Tag fasilitas di kartu |
| **Validasi** | 7 fasilitas standar |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Tinggi |
| **Dependensi** | FR-066 |

### FR-071: Filter Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-071 |
| **Nama** | Filter Ruangan |
| **Deskripsi** | Sistem menyediakan filter berdasarkan gedung, tipe ruangan, dan kapasitas |
| **Input** | Pilihan filter |
| **Proses** | Filter data |
| **Output** | Kartu ruangan terfilter |
| **Validasi** | Data sesuai |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | Data master |

### FR-072: Pencarian Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-072 |
| **Nama** | Pencarian Ruangan |
| **Deskripsi** | Sistem menyediakan pencarian berdasarkan nama ruangan |
| **Input** | Kata kunci |
| **Proses** | Search data |
| **Output** | Hasil pencarian |
| **Validasi** | Partial matching |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | Data ruangan |

### FR-073: Tampilan Kartu Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-073 |
| **Nama** | Tampilan Kartu Ruangan |
| **Deskripsi** | Sistem menampilkan data ruangan dalam bentuk kartu dengan informasi lengkap |
| **Input** | Data ruangan |
| **Proses** | Render kartu grid |
| **Output** | Grid kartu ruangan |
| **Validasi** | Data valid |
| **Role** | Semua Role |
| **Prioritas** | Tinggi |
| **Dependensi** | Data ruangan |

**Acceptance Criteria:** 1. Kartu menampilkan nama, gedung, lantai, tipe, kapasitas, fasilitas (checklist), tingkat penggunaan (progress bar)

### FR-074: Grafik Penggunaan Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-074 |
| **Nama** | Grafik Tingkat Penggunaan Ruangan |
| **Deskripsi** | Sistem menampilkan grafik batang tingkat penggunaan seluruh ruangan |
| **Input** | Data penggunaan |
| **Proses** | Render chart |
| **Output** | Grafik batang |
| **Validasi** | Data real-time |
| **Role** | Semua Role |
| **Prioritas** | Sedang |
| **Dependensi** | Data ruangan |

### FR-075: Export Data Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID** | FR-075 |
| **Nama** | Export Data Ruangan |
| **Deskripsi** | Sistem menyediakan tombol export data ruangan |
| **Input** | Data ruangan |
| **Proses** | Generate file |
| **Output** | File download |
| **Validasi** | Format standar |
| **Role** | Super Admin, Admin Akademik |
| **Prioritas** | Rendah |
| **Dependensi** | Library export |

## 5.9 Modul Room Status (M-09)

### FR-076 s.d. FR-081

| ID | Nama | Prioritas | Role | Atribut Pendek |
|----|------|-----------|------|-----------------|
| FR-076 | Status Real-time | Tinggi | Semua | Menampilkan status ruangan secara real-time (Tersedia/Dipakai/Maintenance) |
| FR-077 | Indikator Visual Status | Tinggi | Semua | Indikator warna/ikon berbeda untuk setiap status (hijau=tersedia, merah=dipakai, abu=maintenance) |
| FR-078 | Filter Status Ruangan | Tinggi | Semua | Filter berdasarkan gedung dan tipe ruangan |
| FR-079 | Grid Ruangan | Tinggi | Semua | Grid seluruh ruangan dengan indikator status dan detail singkat |
| FR-080 | Detail Ruangan Status | Sedang | Semua | Detail saat diklik: kapasitas, fasilitas, jadwal hari ini |
| FR-081 | Denah Lokasi | Rendah | Semua | Denah atau peta lokasi ruangan |

## 5.10 Modul Announcement (M-10)

### FR-082 s.d. FR-089

| ID | Nama | Prioritas | Role | Atribut Pendek |
|----|------|-----------|------|-----------------|
| FR-082 | Tambah Pengumuman | Tinggi | Super Admin, Admin | Form buat pengumuman: judul, kategori, prioritas, isi, target audiens |
| FR-083 | Edit Pengumuman | Tinggi | Super Admin, Admin | Edit data pengumuman |
| FR-084 | Hapus Pengumuman | Tinggi | Super Admin, Admin | Hapus pengumuman dengan konfirmasi |
| FR-085 | Kategori Pengumuman | Sedang | Super Admin, Admin | 5 kategori: Perubahan Jadwal, Perubahan Ruangan, Libur, Agenda, Akademik |
| FR-086 | Prioritas Pengumuman | Sedang | Super Admin, Admin | 3 prioritas: Normal, Penting, Mendesak |
| FR-087 | Target Audiens | Tinggi | Super Admin, Admin | Checkbox: Mahasiswa, Dosen, Admin |
| FR-088 | Draft dan Publikasi | Sedang | Super Admin, Admin | Tombol Simpan Draft dan Publikasikan |
| FR-089 | Daftar Pengumuman | Sedang | Semua | List pengumuman dalam bentuk kartu |

## 5.11 Modul Notification (M-11)

### FR-090 s.d. FR-094

| ID | Nama | Prioritas | Role | Atribut Pendek |
|----|------|-----------|------|-----------------|
| FR-090 | Daftar Notifikasi | Tinggi | Semua | List notifikasi dengan filter tipe (Semua, Jadwal, Ruangan, Pengingat) |
| FR-091 | Badge Notifikasi | Sedang | Semua | Badge jumlah notifikasi belum terbaca di sidebar dan header |
| FR-092 | Notifikasi Perubahan Jadwal | Tinggi | Semua | Notifikasi otomatis saat jadwal berubah |
| FR-093 | Notifikasi Perubahan Ruangan | Tinggi | Semua | Notifikasi otomatis saat ruangan berubah |
| FR-094 | Pengingat UTS/UAS | Sedang | Semua | Notifikasi pengingat menjelang UTS/UAS |

## 5.12 Modul Reporting (M-12)

### FR-095 s.d. FR-103

| ID | Nama | Prioritas | Role | Atribut Pendek |
|----|------|-----------|------|-----------------|
| FR-095 | Ringkasan Statistik | Tinggi | Super Admin, Admin | Ringkasan jumlah dosen, mahasiswa, dan mata kuliah |
| FR-096 | Status Pengisian Jadwal | Tinggi | Super Admin, Admin | Persentase jadwal terisi |
| FR-097 | Deteksi Bentrok | Tinggi | Super Admin, Admin | Jumlah bentrok terdeteksi |
| FR-098 | Grafik Jam Kuliah Tersibuk | Sedang | Super Admin, Admin | Grafik jam kuliah tersibuk |
| FR-099 | Beban Mengajar Dosen | Tinggi | Super Admin, Admin | Daftar beban mengajar per dosen (SKS) |
| FR-100 | Tingkat Penggunaan Gedung | Sedang | Super Admin, Admin | Persentase penggunaan per gedung |
| FR-101 | Statistik Perubahan Jadwal | Sedang | Super Admin, Admin | Grafik perubahan jadwal per bulan |
| FR-102 | Filter Periode Laporan | Sedang | Super Admin, Admin | Filter periode untuk data laporan |
| FR-103 | Refresh Data Laporan | Rendah | Super Admin, Admin | Tombol refresh data laporan |

## 5.13 Modul Profile (M-13)

### FR-104 s.d. FR-109

| ID | Nama | Prioritas | Role | Atribut Pendek |
|----|------|-----------|------|-----------------|
| FR-104 | Tampilan Profil | Tinggi | Semua | Kartu profil: foto, nama, NIDN/NIP, role, fakultas, prodi, status |
| FR-105 | Edit Data Diri | Tinggi | Semua | Form edit: nama, NIDN, email, telepon, tempat/tanggal lahir, jenis kelamin |
| FR-106 | Edit Informasi Akademik | Sedang | Semua | Form: fakultas, prodi, jabatan fungsional, pendidikan tertinggi |
| FR-107 | Edit Alamat | Rendah | Semua | Form: alamat, kota, provinsi, kode pos |
| FR-108 | Ubah Password | Tinggi | Semua | Fitur ubah password dengan input password lama & baru |
| FR-109 | Simpan Perubahan | Tinggi | Semua | Tombol untuk menyimpan perubahan profil |

## 5.14 Modul Settings (M-14)

### FR-110 s.d. FR-117

| ID | Nama | Prioritas | Role | Atribut Pendek |
|----|------|-----------|------|-----------------|
| FR-110 | Pengaturan Umum | Tinggi | Super Admin | Form: nama kampus, tahun ajaran, semester aktif, tanggal mulai/akhir, zona waktu |
| FR-111 | Pengaturan Notifikasi | Sedang | Super Admin | Toggle: perubahan jadwal, perubahan ruangan, pengingat UTS/UAS, push browser |
| FR-112 | Pengaturan Jadwal | Tinggi | Super Admin | Form: jam sesi pagi/siang, durasi sesi, durasi istirahat |
| FR-113 | Tab Ruangan | Rendah | Super Admin | Tab pengaturan terkait ruangan |
| FR-114 | Tab Keamanan | Sedang | Super Admin | Tab pengaturan keamanan |
| FR-115 | Backup & Restore | Sedang | Super Admin | Tab backup dan restore data |
| FR-116 | Reset Pengaturan | Rendah | Super Admin | Tombol reset ke default |
| FR-117 | Simpan Pengaturan | Tinggi | Super Admin | Tombol simpan semua perubahan |

## 5.15 Modul Authentication & Global

### FR-118 s.d. FR-126

| ID | Nama | Prioritas | Role | Atribut Pendek |
|----|------|-----------|------|-----------------|
| FR-118 | Login | Tinggi | Semua | Halaman autentikasi untuk masuk sistem |
| FR-119 | Logout | Tinggi | Semua | Fitur logout dari sesi pengguna |
| FR-120 | Pencarian Global | Sedang | Semua | Pencarian global di header untuk jadwal, ruangan, dosen |
| FR-121 | Informasi Semester Aktif | Sedang | Semua | Badge semester aktif di header |
| FR-122 | Breadcrumb | Rendah | Semua | Breadcrumb navigasi di setiap halaman |
| FR-123 | Responsive Mobile Menu | Tinggi | Semua | Menu navigasi responsif untuk mobile |
| FR-124 | Loading State | Sedang | Semua | Skeleton loading saat memuat data |
| FR-125 | Empty State | Rendah | Semua | Pesan empty state saat tidak ada data |
| FR-126 | Toast Notification | Rendah | Semua | Notifikasi sementara untuk konfirmasi aksi |

---

# 6. Non Functional Requirements

## 6.1 Performance

| ID | Kebutuhan | Target |
|----|-----------|--------|
| NFR-001 | Response time halaman dashboard | Maksimal 3 detik |
| NFR-002 | Response time halaman laporan | Maksimal 5 detik |
| NFR-003 | Pengguna simultan | Minimal 500 pengguna |
| NFR-004 | Waktu pencarian dan filtering | Maksimal 2 detik |
| NFR-005 | Waktu render grafik dan chart | Maksimal 3 detik |
| NFR-006 | Waktu export PDF/Excel | Maksimal 10 detik untuk 1000 baris |

## 6.2 Availability

| ID | Kebutuhan | Target |
|----|-----------|--------|
| NFR-007 | Uptime sistem | Minimal 99% selama jam operasional (Senin-Jumat, 07:00-18:00) |
| NFR-008 | Maintenance terinformasi | Minimal H-7 notifikasi maintenance terjadwal |
| NFR-009 | Maximum downtime | Tidak lebih dari 2 jam per bulan |

## 6.3 Security

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| NFR-010 | Autentikasi | Berbasis sesi/token untuk seluruh akses |
| NFR-011 | Otorisasi | RBAC untuk membatasi akses setiap pengguna |
| NFR-012 | Password hashing | Data sensitif (password) di-hash menggunakan bcrypt |
| NFR-013 | Proteksi serangan | CSRF, XSS, SQL Injection protection |
| NFR-014 | Log aktivitas | Catat log aktivitas pengguna untuk audit |
| NFR-015 | Session management | Timeout 30 menit inactivity, regenerate session ID |

## 6.4 Maintainability

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| NFR-016 | Modular coding | Kode terstruktur, mengikuti standar coding konsisten |
| NFR-017 | Dokumentasi | Dokumentasi teknis dan dokumentasi pengguna |
| NFR-018 | Konfigurasi | Mendukung konfigurasi melalui environment/settings panel |
| NFR-019 | Version control | Source code dikelola menggunakan version control |

## 6.5 Scalability

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| NFR-020 | Penambahan entitas | Mendukung penambahan fakultas, prodi, user tanpa perubahan kode signifikan |
| NFR-021 | Pertumbuhan data | Mampu menangani 10.000+ entri jadwal per semester |

## 6.6 Reliability

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| NFR-022 | Konsistensi data | Mencegah data corruption saat error/crash |
| NFR-023 | Backup periodik | Backup data secara periodik dan mekanisme restore |

## 6.7 Compatibility

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| NFR-024 | Browser support | Chrome, Firefox, Safari, Edge (2 versi terbaru) |

## 6.8 Accessibility

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| NFR-025 | Keyboard navigation | Navigasi menggunakan keyboard |
| NFR-026 | Kontras warna | Kontras cukup untuk keterbacaan |

## 6.9 Usability

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| NFR-027 | Intuitif | Antarmuka intuitif dan konsisten antar halaman |
| NFR-028 | Pesan error | Pesan error jelas dan membantu |
| NFR-029 | Konfirmasi hapus | Konfirmasi sebelum operasi penghapusan |
| NFR-030 | Indikator visual | Loading, empty, dan error state |

## 6.10 Responsive Design

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| NFR-031 | Multi-device | Responsif untuk desktop, tablet, mobile |
| NFR-032 | Mobile menu | Menu khusus untuk layar < 1024px |

## 6.11 Backup

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| NFR-033 | Backup otomatis | Backup database harian otomatis |
| NFR-034 | Restore | Mekanisme restore dari backup |
| NFR-035 | Backup storage | Backup disimpan di lokasi aman (cloud/external) |

## 6.12 Logging

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| NFR-036 | System log | Log error sistem, query lambat, crash |
| NFR-037 | Access log | Log akses halaman, login/logout |
| NFR-038 | Retention | Log disimpan minimal 90 hari |

## 6.13 Audit Trail

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| NFR-039 | Data changes | Audit trail untuk setiap CREATE, UPDATE, DELETE |
| NFR-040 | Metadata audit | Who, what, when, old value, new value, IP address |

---

# 7. Business Rules

| No | Aturan Bisnis | Deskripsi | Sumber |
|----|---------------|-----------|--------|
| BR-001 | Tidak ada bentrok ruangan | Sistem mencegah penjadwalan dua perkuliahan di ruangan yang sama pada hari dan jam yang bersamaan | Wireframe: Modal Tambah Jadwal |
| BR-002 | Tidak ada bentrok jadwal dosen | Sistem mencegah penjadwalan dosen pada hari dan jam yang bersamaan untuk mata kuliah berbeda | Wireframe: Modal Tambah Jadwal |
| BR-003 | Semester aktif hanya satu | Sistem hanya mengizinkan satu semester aktif dalam satu waktu | Wireframe: Pengaturan |
| BR-004 | Tahun ajaran aktif dikonfigurasi | Tahun ajaran aktif ditentukan melalui pengaturan sistem oleh Super Admin | Wireframe: Pengaturan |
| BR-005 | Ruangan maintenance tidak dapat dipilih | Ruangan dengan status maintenance tidak dapat dipilih dalam form penjadwalan | Dashboard: kartu Total Ruangan |
| BR-006 | Waktu sesi pagi dan siang | Perkuliahan dibagi menjadi sesi pagi (08:00-12:00) dan sesi siang (13:00-17:00) dengan durasi dan istirahat yang dapat dikonfigurasi | Wireframe: Pengaturan Jadwal |
| BR-007 | Durasi sesi default 120 menit | Default durasi per sesi perkuliahan adalah 120 menit dengan istirahat 60 menit | Wireframe: Pengaturan Jadwal |
| BR-008 | Data jadwal bersifat per semester | Seluruh jadwal dikelompokkan berdasarkan semester aktif | Header: badge semester |
| BR-009 | Status ruangan diperbarui real-time | Status ruangan harus mencerminkan kondisi terkini (kosong/dipakai/maintenance) | Halaman Status Ruangan |
| BR-010 | UTS dan UAS memiliki periode terpisah | Jadwal UTS dan UAS dikelola dalam tab terpisah per periode (ganjil/genap) | Tab UTS/UAS |
| BR-011 | Satu mata kuliah memiliki kode unik | Setiap mata kuliah diidentifikasi dengan kode yang unik | Tabel Manajemen Mata Kuliah |
| BR-012 | Dosen pengampu dapat lebih dari satu | Satu mata kuliah dapat memiliki lebih dari satu dosen pengampu | Form Tambah Mata Kuliah |
| BR-013 | Jadwal ujian mencatat jumlah peserta | Setiap jadwal ujian mencatat jumlah peserta ujian | Tabel Jadwal UTS/UAS |
| BR-014 | Pengumuman memiliki target audiens | Pengumuman dapat ditargetkan kepada mahasiswa, dosen, dan/atau admin | Form Buat Pengumuman |
| BR-015 | Pengumuman memiliki prioritas | Pengumuman memiliki tingkatan prioritas: Normal, Penting, Mendesak | Form Buat Pengumuman |
| BR-016 | Pengumuman dapat disimpan sebagai draft | Pengumuman dapat disimpan sebagai draft sebelum dipublikasikan | Form Buat Pengumuman |
| BR-017 | Data mahasiswa terhubung dengan jadwal | Setiap jadwal mahasiswa terkait dengan mata kuliah yang diambil | Analisis wireframe |
| BR-018 | Hari aktif perkuliahan | Perkuliahan dilaksanakan Senin sampai Sabtu | Wireframe: Grid jadwal |
| BR-019 | Kapasitas ruangan tidak boleh 0 | Setiap ruangan harus memiliki kapasitas minimal 1 mahasiswa | Form Tambah Ruangan |
| BR-020 | Setiap event kalender memiliki tipe | Event kalender harus dikategorikan dalam tipe yang tersedia | Form Tambah Event |

---

# 8. Validasi

## 8.1 Validasi Data Master

| No | Entitas | Field | Validasi | Pesan Error |
|----|---------|-------|----------|-------------|
| V-001 | Mata Kuliah | Kode MK | Wajib, unik, format alfanumerik | "Kode mata kuliah wajib diisi" / "Kode mata kuliah sudah digunakan" |
| V-002 | Mata Kuliah | Nama | Wajib, maks 255 karakter | "Nama mata kuliah wajib diisi" |
| V-003 | Mata Kuliah | SKS | Wajib, angka 1-6 | "SKS harus antara 1 dan 6" |
| V-004 | Mata Kuliah | Semester | Wajib, angka 1-8 | "Semester harus antara 1 dan 8" |
| V-005 | Ruangan | Nama | Wajib, unik per gedung | "Nama ruangan wajib diisi" / "Nama ruangan sudah ada di gedung ini" |
| V-006 | Ruangan | Kapasitas | Wajib, angka > 0 | "Kapasitas harus lebih dari 0" |
| V-007 | Ruangan | Gedung | Wajib | "Gedung wajib dipilih" |
| V-008 | Dosen | NIDN | Wajib, unik, format 10 digit | "NIDN tidak valid" |
| V-009 | Mahasiswa | NIM | Wajib, unik, format 10 digit | "NIM tidak valid" |
| V-010 | User | Email | Wajib, format email valid, unik | "Email tidak valid" / "Email sudah digunakan" |

## 8.2 Validasi Jadwal Perkuliahan

| No | Validasi | Keterangan |
|----|----------|------------|
| V-011 | Ruangan wajib dipilih | Dropdown tidak boleh kosong |
| V-012 | Dosen wajib dipilih | Dosen harus ditentukan |
| V-013 | Mata kuliah wajib dipilih | Harus ada mata kuliah yang dipilih |
| V-014 | Hari wajib dipilih | Hari perkuliahan harus ditentukan |
| V-015 | Jam selesai > jam mulai | Validasi range waktu |
| V-016 | Waktu dalam sesi aktif | Harus dalam range sesi pagi/siang |
| V-017 | Tidak bentrok dengan jadwal lain | Sistem mendeteksi konflik |
| V-018 | Ruangan tidak maintenance | Status ruangan bukan maintenance |
| V-019 | Semester harus aktif | Gunakan semester dari pengaturan |

## 8.3 Validasi Jadwal Ujian

| No | Validasi | Keterangan |
|----|----------|------------|
| V-020 | Tanggal ujian dalam periode | Harus dalam range tanggal UTS/UAS |
| V-021 | Jumlah peserta > 0 | Peserta harus diisi |
| V-022 | Ruangan tersedia | Tidak ada ujian lain di ruangan sama |

## 8.4 Validasi Pengumuman

| No | Validasi | Keterangan |
|----|----------|------------|
| V-023 | Judul wajib | Tidak boleh kosong |
| V-024 | Target audiens minimal 1 | Pilih minimal satu target |
| V-025 | Isi pengumuman wajib | Konten tidak boleh kosong |
| V-026 | Kategori wajib | Harus memilih kategori |

## 8.5 Validasi Pengaturan

| No | Validasi | Keterangan |
|----|----------|------------|
| V-027 | Tanggal akhir > tanggal mulai | Tanggal akhir semester harus setelah tanggal mulai |
| V-028 | Durasi sesi > 0 | Durasi minimal 30 menit |
| V-029 | Durasi istirahat >= 0 | Durasi istirahat minimal 0 menit |
| V-030 | Zona waktu wajib | Harus memilih zona waktu |

## 8.6 Validasi Profil

| No | Validasi | Keterangan |
|----|----------|------------|
| V-031 | Nama lengkap wajib | Tidak boleh kosong |
| V-032 | Email valid | Format email dengan @ |
| V-033 | Password baru minimal 8 karakter | Kekuatan password |
| V-034 | Password baru = konfirmasi password | Kedua field harus sama |
| V-035 | Password lama harus benar | Verifikasi sebelum ganti password |

---

# 9. Error Handling

## 9.1 Error Authentication

| Kode | Error | Pesan | Penanganan |
|------|-------|-------|------------|
| E-001 | Login gagal | "Email atau password salah" | Tampilkan error di form login |
| E-002 | Account lockout | "Akun Anda terkunci. Silakan coba lagi dalam 15 menit" | Lockout selama 15 menit |
| E-003 | Session expired | "Sesi Anda telah berakhir. Silakan login kembali" | Redirect ke halaman login |
| E-004 | Akses ditolak | "Anda tidak memiliki izin untuk mengakses halaman ini" | Tampilkan halaman 403 |

## 9.2 Error Jadwal

| Kode | Error | Pesan | Penanganan |
|------|-------|-------|------------|
| E-005 | Bentrok ruangan | "Ruangan [nama] sudah dipakai pada [hari] [jam] untuk mata kuliah [mk]" | Notifikasi di form |
| E-006 | Bentrok dosen | "Dosen [nama] memiliki jadwal bentrok pada [hari] [jam]" | Notifikasi di form |
| E-007 | Ruangan maintenance | "Ruangan dalam status maintenance. Pilih ruangan lain." | Filter ruangan dari dropdown |
| E-008 | Semester tidak aktif | "Penjadwalan hanya dapat dilakukan pada semester aktif" | Blokir form |

## 9.3 Error Data Master

| Kode | Error | Pesan | Penanganan |
|------|-------|-------|------------|
| E-009 | Duplikat kode | "Kode [entitas] sudah digunakan" | Validasi unik |
| E-010 | Data tidak ditemukan | "Data tidak ditemukan. Periksa ID atau refresh halaman" | Tampilkan empty state |
| E-011 | Gagal simpan | "Gagal menyimpan data. Silakan coba lagi" | Retry / contact support |
| E-012 | Gagal hapus | "Data sedang digunakan oleh data lain" | Restrict delete |

## 9.4 Error Import/Export

| Kode | Error | Pesan | Penanganan |
|------|-------|-------|------------|
| E-013 | Format file tidak valid | "Format file tidak didukung. Gunakan format .xlsx atau .xls" | Validasi file |
| E-014 | Import gagal | "Import gagal pada baris [n]. [detail error]" | Tampilkan log error |
| E-015 | Export gagal | "Gagal mengekspor data. Silakan coba lagi" | Retry mechanism |

## 9.5 Error Sistem

| Kode | Error | Pesan | Penanganan |
|------|-------|-------|------------|
| E-016 | Database error | "Terjadi kesalahan sistem. Silakan hubungi administrator" | Log error, notify admin |
| E-017 | Timeout | "Permintaan timeout. Silakan coba lagi" | Retry 3x |
| E-018 | Server error 500 | "Terjadi kesalahan server. Tim kami sedang menanganinya" | Halaman error |
| E-019 | Not found 404 | "Halaman tidak ditemukan" | Halaman 404 dengan navigasi |
| E-020 | Rate limit | "Terlalu banyak permintaan. Silakan tunggu beberapa saat" | Tampilkan countdown |

## 9.6 Error Recovery Strategy

1. **Auto-save**: Form data disimpan secara otomatis setiap 30 detik ke local storage
2. **Retry mechanism**: 3x retry dengan exponential backoff untuk network error
3. **Graceful degradation**: Skeleton loading saat data belum termuat
4. **Validation cascade**: Client-side validation dulu, baru server-side
5. **User feedback**: Toast notification untuk setiap aksi sukses/gagal

---

# 10. Security Requirement

## 10.1 Authentication

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| SR-001 | Password minimum | Minimum 8 karakter dengan kombinasi huruf dan angka |
| SR-002 | Lockout mechanism | Lockout setelah 5 kali gagal login (15 menit) |
| SR-003 | Session timeout | Timeout setelah 30 menit tidak ada aktivitas |
| SR-004 | Remember me | Token aman untuk fitur "Remember Me" (30 hari) |
| SR-005 | Password change | Password lama wajib diverifikasi sebelum perubahan |

## 10.2 Authorization / RBAC

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| SR-006 | Role-based access | 4 role dengan permission matrix berbeda |
| SR-007 | Server-side enforcement | Otorisasi diverifikasi di server-side |
| SR-008 | Client-side enforcement | UI menyesuaikan dengan role (hide/show element) |
| SR-009 | API authorization | Setiap endpoint API memiliki middleware otorisasi |

## 10.3 CSRF Protection

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| SR-010 | CSRF token | Token CSRF untuk semua POST/PUT/DELETE requests |
| SR-011 | SameSite cookie | Cookie attribute SameSite=Lax |
| SR-012 | HTTP-only cookie | Session cookie menggunakan HTTP-only flag |

## 10.4 XSS Protection

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| SR-013 | Output escaping | Escape semua output user input di view |
| SR-014 | Content Security Policy | Implementasi CSP header |
| SR-015 | Input sanitization | Sanitasi HTML tags dari input |

## 10.5 SQL Injection Protection

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| SR-016 | Parameterized queries | Semua query menggunakan parameterized/binding |
| SR-017 | ORM protection | Menggunakan ORM dengan built-in injection protection |
| SR-018 | Input validation | Validate type dan format input sebelum query |

## 10.6 Data Validation

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| SR-019 | Client validation | Validasi di frontend untuk UX |
| SR-020 | Server validation | Validasi di backend untuk security |
| SR-021 | Double validation | Selalu validasi di kedua sisi |

## 10.7 Password Hashing

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| SR-022 | Hashing algorithm | Bcrypt dengan cost factor 10+ |
| SR-023 | Salt | Salt unik untuk setiap password |
| SR-024 | Never plaintext | Password tidak boleh disimpan/disimpan dalam bentuk plaintext |

## 10.8 Rate Limiting

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| SR-025 | API rate limit | 100 requests/minute per user |
| SR-026 | Login rate limit | 5 attempts per 15 minutes per IP |
| SR-027 | Global rate limit | 1000 requests/minute untuk seluruh sistem |

## 10.9 Session Management

| ID | Kebutuhan | Deskripsi |
|----|-----------|-----------|
| SR-028 | Session storage | Session disimpan di server dengan ID unik |
| SR-029 | Session regeneration | Regenerate session ID setelah login sukses |
| SR-030 | Session invalidation | Invalidate semua session pada logout/password change |
| SR-031 | Secure flag | Session cookie menggunakan Secure flag di production |

---

# 11. Acceptance Criteria

## 11.1 Modul Dashboard

| Kode | Kriteria | Status |
|------|----------|--------|
| AC-DASH-001 | Dashboard menampilkan 4 kartu statistik (mata kuliah, dosen, mahasiswa, ruangan) dengan angka real-time | Wajib |
| AC-DASH-002 | Kartu status ruangan (kosong/dipakai) dapat diklik menuju halaman Status Ruangan | Wajib |
| AC-DASH-003 | Widget Jadwal Hari Ini menampilkan daftar jadwal dengan informasi lengkap | Wajib |
| AC-DASH-004 | Timeline aktivitas akademik menampilkan 4+ aktivitas dengan timestamp | Wajib |
| AC-DASH-005 | Grafik penggunaan ruangan menampilkan 6 hari dengan legenda | Wajib |
| AC-DASH-006 | Kalender mini menampilkan grid bulan berjalan dengan event markers | Wajib |
| AC-DASH-007 | Widget pengumuman terbaru menampilkan 3 item dengan link ke halaman Pengumuman | Wajib |
| AC-DASH-008 | Statistik perkuliahan semester menampilkan 3 panel (distribusi SKS, beban mengajar, penggunaan gedung) | Wajib |
| AC-DASH-009 | Tombol Refresh memperbarui data tanpa reload halaman penuh | Wajib |
| AC-DASH-010 | Tombol Export tersedia untuk role Super Admin dan Admin Akademik | Wajib |

## 11.2 Modul Academic Scheduling

| Kode | Kriteria | Status |
|------|----------|--------|
| AC-SCHED-001 | Tambah jadwal melalui modal form dengan 8+ field validasi | Wajib |
| AC-SCHED-002 | Deteksi bentrok otomatis untuk ruangan dan dosen | Wajib |
| AC-SCHED-003 | Filter multi-kriteria (6 dropdown) berfungsi dengan kombinasi AND | Wajib |
| AC-SCHED-004 | Tabel menampilkan 10 kolom dengan data lengkap | Wajib |
| AC-SCHED-005 | Tampilan mingguan, bulanan, kalender tersedia dan berfungsi | Wajib |
| AC-SCHED-006 | Detail jadwal menampilkan informasi lengkap dalam modal | Wajib |
| AC-SCHED-007 | Pagination berfungsi untuk dataset besar (10 per halaman) | Wajib |
| AC-SCHED-008 | Empty state muncul saat tidak ada data sesuai filter | Wajib |

## 11.3 Modul Academic Calendar

| Kode | Kriteria | Status |
|------|----------|--------|
| AC-CAL-001 | Kalender grid menampilkan 7 kolom hari dengan event | Wajib |
| AC-CAL-002 | Navigasi prev/next antar bulan berfungsi | Wajib |
| AC-CAL-003 | Tahun ajaran aktif ditampilkan di header | Wajib |
| AC-CAL-004 | Tambah event dengan form: nama, tanggal, tipe, keterangan | Wajib |
| AC-CAL-005 | 6 tipe event (Awal/Akhir Semester, UTS, UAS, Wisuda, Libur) tersedia | Wajib |
| AC-CAL-006 | Legenda tipe event ditampilkan dengan indikator visual berbeda | Wajib |
| AC-CAL-007 | Tabel daftar event menampilkan 4 kolom (tanggal, event, tipe, keterangan) | Wajib |

## 11.4 Modul Exam Scheduling

| Kode | Kriteria | Status |
|------|----------|--------|
| AC-EXAM-001 | 4 tab periode (UTS/UAS Ganjil/Genap) berfungsi | Wajib |
| AC-EXAM-002 | Filter fakultas, prodi, semester, mata kuliah berfungsi | Wajib |
| AC-EXAM-003 | Tabel menampilkan 8 kolom dengan data | Wajib |
| AC-EXAM-004 | Tombol Export PDF menghasilkan file dengan format yang benar | Wajib |

## 11.5 Modul Lecturer Schedule

| Kode | Kriteria | Status |
|------|----------|--------|
| AC-LEC-001 | Pencarian dosen berdasarkan nama berfungsi | Wajib |
| AC-LEC-002 | Filter fakultas dan prodi berfungsi | Wajib |
| AC-LEC-003 | Profil dosen menampilkan foto, nama, NIDN, fakultas, prodi | Wajib |
| AC-LEC-004 | Statistik beban mengajar (4 kartu) menampilkan data akurat | Wajib |
| AC-LEC-005 | Grid jadwal mingguan (hari x jam) berfungsi dengan scroll | Wajib |
| AC-LEC-006 | Navigasi minggu prev/next berfungsi | Wajib |
| AC-LEC-007 | Status mengajar hari ini ditampilkan | Wajib |

## 11.6 Modul Student Schedule

| Kode | Kriteria | Status |
|------|----------|--------|
| AC-STU-001 | Informasi mahasiswa (nama, NIM, semester) ditampilkan | Wajib |
| AC-STU-002 | Jadwal hari ini ditampilkan dalam card dengan detail | Wajib |
| AC-STU-003 | Grid jadwal mingguan berfungsi | Wajib |
| AC-STU-004 | Jadwal UTS dan UAS dalam kartu terpisah | Wajib |
| AC-STU-005 | Tombol Cetak Jadwal dan Export ICS berfungsi | Wajib |

## 11.7 Modul Course Management

| Kode | Kriteria | Status |
|------|----------|--------|
| AC-COURSE-001 | CRUD mata kuliah berfungsi dengan validasi | Wajib |
| AC-COURSE-002 | Filter fakultas, prodi, semester berfungsi | Wajib |
| AC-COURSE-003 | Tabel menampilkan kode, nama, SKS, semester, prodi, dosen pengampu, status | Wajib |
| AC-COURSE-004 | Import Excel berfungsi dengan validasi format | Wajib |

## 11.8 Modul Room Management

| Kode | Kriteria | Status |
|------|----------|--------|
| AC-ROOM-MGT-001 | CRUD ruangan berfungsi dengan validasi | Wajib |
| AC-ROOM-MGT-002 | 7 fasilitas dapat dipilih via checkbox | Wajib |
| AC-ROOM-MGT-003 | Kartu ruangan menampilkan semua informasi | Wajib |
| AC-ROOM-MGT-004 | Grafik penggunaan ruangan menampilkan data | Wajib |

## 11.9 Modul Room Status

| Kode | Kriteria | Status |
|------|----------|--------|
| AC-ROOM-STAT-001 | Status real-time (Tersedia/Dipakai/Maintenance) dengan indikator warna | Wajib |
| AC-ROOM-STAT-002 | Smart Room Finder dengan filter hari, jam, gedung, kapasitas | Wajib |
| AC-ROOM-STAT-003 | Grid ruangan dengan status dan detail (kapasitas, fasilitas, jadwal) | Wajib |
| AC-ROOM-STAT-004 | Ringkasan total ruangan, sedang dipakai, kosong, maintenance | Wajib |

## 11.10 Modul Announcement

| Kode | Kriteria | Status |
|------|----------|--------|
| AC-ANNOUNCE-001 | CRUD pengumuman berfungsi dengan validasi | Wajib |
| AC-ANNOUNCE-002 | 5 kategori pengumuman tersedia | Wajib |
| AC-ANNOUNCE-003 | 3 prioritas (Normal, Penting, Mendesak) tersedia | Wajib |
| AC-ANNOUNCE-004 | Target audiens (Mahasiswa, Dosen, Admin) dapat dipilih | Wajib |
| AC-ANNOUNCE-005 | Draft dan publikasi berfungsi | Wajib |
| AC-ANNOUNCE-006 | Kartu pengumuman menampilkan kategori, tanggal, judul, konten | Wajib |

## 11.11 Modul Notification

| Kode | Kriteria | Status |
|------|----------|--------|
| AC-NOTIF-001 | Daftar notifikasi dengan filter tipe (Semua, Jadwal, Ruangan, Pengingat) | Wajib |
| AC-NOTIF-002 | Badge notifikasi di sidebar dan header | Wajib |
| AC-NOTIF-003 | Notifikasi perubahan jadwal dan ruangan otomatis | Wajib |
| AC-NOTIF-004 | Tombol "Tandai Semua Dibaca" dan "Hapus Semua" | Wajib |

## 11.12 Modul Reporting

| Kode | Kriteria | Status |
|------|----------|--------|
| AC-REPORT-001 | 4+ grafik/chart menampilkan data analitik | Wajib |
| AC-REPORT-002 | Filter periode laporan berfungsi | Wajib |
| AC-REPORT-003 | Export PDF dan Export Excel berfungsi | Wajib |
| AC-REPORT-004 | Data real-time dengan tombol refresh | Wajib |

## 11.13 Modul Profile

| Kode | Kriteria | Status |
|------|----------|--------|
| AC-PROFILE-001 | Kartu profil menampilkan foto, nama, NIDN/NIP, role, fakultas, prodi, status | Wajib |
| AC-PROFILE-002 | Edit data diri (6 field) berfungsi dengan validasi | Wajib |
| AC-PROFILE-003 | Edit informasi akademik (4 field) berfungsi | Wajib |
| AC-PROFILE-004 | Edit alamat (4 field) berfungsi | Wajib |
| AC-PROFILE-005 | Ubah password memvalidasi password lama | Wajib |
| AC-PROFILE-006 | Tombol Simpan menyimpan semua perubahan | Wajib |

## 11.14 Modul Settings

| Kode | Kriteria | Status |
|------|----------|--------|
| AC-SETTINGS-001 | Tab navigasi (6 tab) dengan state management | Wajib |
| AC-SETTINGS-002 | Pengaturan umum: nama kampus, tahun ajaran, semester, tanggal, zona waktu | Wajib |
| AC-SETTINGS-003 | Pengaturan notifikasi: 4 toggle berfungsi | Wajib |
| AC-SETTINGS-004 | Pengaturan jadwal: jam sesi pagi/siang, durasi, istirahat | Wajib |
| AC-SETTINGS-005 | Tombol Reset Default mengembalikan ke nilai awal | Wajib |
| AC-SETTINGS-006 | Tombol Simpan Pengaturan menyimpan semua perubahan | Wajib |

---

# 12. Ringkasan Modul dan Total Requirement

## 12.1 Ringkasan Modul

| No | Kode | Modul | Halaman | Role | Status |
|----|------|-------|---------|------|--------|
| 1 | M-01 | Dashboard | Dashboard | Semua | Analisis Selesai |
| 2 | M-02 | Academic Scheduling | Jadwal Perkuliahan | Super Admin, Admin | Analisis Selesai |
| 3 | M-03 | Academic Calendar | Kalender Akademik | Semua | Analisis Selesai |
| 4 | M-04 | Exam Scheduling | Jadwal UTS/UAS | Super Admin, Admin | Analisis Selesai |
| 5 | M-05 | Lecturer Schedule | Jadwal Dosen | Semua | Analisis Selesai |
| 6 | M-06 | Student Schedule | Jadwal Mahasiswa | Mahasiswa, Dosen (R) | Analisis Selesai |
| 7 | M-07 | Course Management | Manajemen Mata Kuliah | Super Admin, Admin | Analisis Selesai |
| 8 | M-08 | Room Management | Manajemen Ruangan | Super Admin, Admin | Analisis Selesai |
| 9 | M-09 | Room Status | Status Ruangan | Semua | Analisis Selesai |
| 10 | M-10 | Announcement | Pengumuman | Semua | Analisis Selesai |
| 11 | M-11 | Notification | Notifikasi | Semua | Analisis Selesai |
| 12 | M-12 | Reporting | Laporan | Super Admin, Admin | Analisis Selesai |
| 13 | M-13 | Profile | Profil | Semua | Analisis Selesai |
| 14 | M-14 | Settings | Pengaturan | Super Admin | Analisis Selesai |
| 15 | Auth | Authentication & Global | - | Semua | Analisis Selesai |

## 12.2 Total Requirement

| Kategori | Jumlah | Kode Range |
|----------|--------|------------|
| **Functional Requirements** | **126** | **FR-001 s.d. FR-126** |
| **Non Functional Requirements** | **40** | **NFR-001 s.d. NFR-040** |
| **Business Rules** | **20** | **BR-001 s.d. BR-020** |
| **Validation Rules** | **35** | **V-001 s.d. V-035** |
| **Error Codes** | **20** | **E-001 s.d. E-020** |
| **Security Requirements** | **31** | **SR-001 s.d. SR-031** |
| **Acceptance Criteria** | **85** | **AC-* (14 modul)** |

### Breakdown per Modul

| Modul | FR | NFR | AC | BR |
|-------|----|-----|----|----|
| Dashboard | 11 | 5 | 10 | 2 |
| Academic Scheduling | 14 | 4 | 8 | 4 |
| Academic Calendar | 9 | 2 | 7 | 1 |
| Exam Scheduling | 8 | 2 | 4 | 1 |
| Lecturer Schedule | 8 | 2 | 7 | 0 |
| Student Schedule | 7 | 2 | 5 | 0 |
| Course Management | 8 | 3 | 4 | 1 |
| Room Management | 10 | 3 | 4 | 2 |
| Room Status | 6 | 2 | 4 | 1 |
| Announcement | 8 | 2 | 6 | 3 |
| Notification | 5 | 2 | 4 | 0 |
| Reporting | 9 | 3 | 4 | 0 |
| Profile | 6 | 2 | 6 | 0 |
| Settings | 8 | 3 | 6 | 3 |
| Authentication & Global | 9 | 3 | - | 2 |
| **Total** | **126** | **40** | **85** | **20** |

## 12.3 Komponen UI Teridentifikasi

| Komponen | Jumlah | Deskripsi |
|----------|--------|-----------|
| Halaman Utama | 14 | Dashboard, Jadwal Perkuliahan, Kalender Akademik, Jadwal UTS/UAS, Jadwal Dosen, Jadwal Mahasiswa, Manajemen Mata Kuliah, Manajemen Ruangan, Status Ruangan, Pengumuman, Notifikasi, Laporan, Profil, Pengaturan |
| Modal Dialog | 8 | Tambah Jadwal, Detail Jadwal, Tambah Event, Tambah Ruangan, Tambah Mata Kuliah, Buat Pengumuman, Filter Lanjutan, Loading State |
| Komponen Global | 4 | Sidebar, Header, Breadcrumb, Toast Notification |
| Role Pengguna | 4 | Super Admin, Admin Akademik, Dosen, Mahasiswa |

---

*Dokumen ini disusun berdasarkan **PRD_Smart_Academic_Scheduling.md** dan **smart_academic_wireframe.html** sebagai acuan utama.*

*Dokumen ini menggunakan format IEEE 830 yang telah disederhanakan.*
