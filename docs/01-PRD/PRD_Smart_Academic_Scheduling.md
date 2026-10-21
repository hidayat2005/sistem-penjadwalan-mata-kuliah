# Product Requirement Document (PRD)

## Smart Academic Scheduling & Classroom Management System

| **Dokumen** | Product Requirement Document |
|---|---|
| **Project** | Smart Academic Scheduling & Classroom Management System |
| **Versi** | 1.0 |
| **Status** | Draft |
| **Tanggal** | 22 Juli 2026 |
| **Penulis** | Tim Analis Sistem |

---

# Daftar Isi

1. [Project Overview](#1-project-overview)
2. [Vision](#2-vision)
3. [Objectives](#3-objectives)
4. [Scope](#4-scope)
5. [Stakeholder](#5-stakeholder)
6. [User Roles](#6-user-roles)
7. [Functional Modules](#7-functional-modules)
8. [Functional Requirements](#8-functional-requirements)
9. [Non Functional Requirements](#9-non-functional-requirements)
10. [Business Rules](#10-business-rules)
11. [Success Metrics](#11-success-metrics)
12. [Risks](#12-risks)
13. [Future Improvements](#13-future-improvements)
14. [Ringkasan Modul](#14-ringkasan-modul)

---

# 1. Project Overview

## Nama Project

**Smart Academic Scheduling & Classroom Management System**

Sistem Informasi Penjadwalan Akademik dan Manajemen Ruang Kelas Cerdas.

## Tujuan Sistem

Membangun sistem informasi terintegrasi yang mampu mengelola seluruh proses penjadwalan perkuliahan, manajemen ruangan, kalender akademik, jadwal ujian, serta menyediakan informasi real-time mengenai status ruangan dan aktivitas akademik di lingkungan perguruan tinggi.

## Latar Belakang

Perguruan tinggi memiliki kompleksitas tinggi dalam mengatur jadwal perkuliahan setiap semester. Jumlah mata kuliah, dosen, mahasiswa, dan ruangan yang banyak membutuhkan sistem penjadwalan yang cerdas dan terkomputerisasi. Wireframe yang telah disusun menggambarkan kebutuhan akan sebuah dashboard komprehensif, manajemen master data, serta fitur-fitur pendukung aktivitas akademik lainnya.

## Masalah yang Diselesaikan

1. **Bentrok Jadwal** – Sistem mendeteksi dan mencegah bentrok jadwal ruangan maupun jadwal dosen secara otomatis.
2. **Manajemen Ruangan Manual** – Proses peminjaman dan pengelolaan ruangan masih dilakukan secara manual dan tidak transparan.
3. **Informasi Akademik Terpencar** – Kalender akademik, jadwal ujian, dan pengumuman tersebar di berbagai media.
4. **Monitoring Real-time** – Tidak adanya dashboard yang menampilkan status ruangan dan aktivitas akademik secara langsung.
5. **Rekap Laporan** – Pembuatan laporan perkuliahan, beban mengajar dosen, dan penggunaan ruangan masih memakan waktu.

## Nilai Bisnis

1. **Efisiensi Operasional** – Mengurangi waktu penyusunan jadwal dari mingguan menjadi hitungan jam.
2. **Optimalisasi Ruangan** – Meningkatkan tingkat utilisasi ruangan melalui data penggunaan yang transparan.
3. **Pengambilan Keputusan** – Menyediakan data dan laporan analitis untuk pengambilan keputusan akademik.
4. **Kepuasan Stakeholder** – Dosen dan mahasiswa mendapatkan akses informasi jadwal yang akurat dan real-time.
5. **Otomatisasi** – Mengurangi pekerjaan administratif manual dalam pengelolaan jadwal dan ruangan.

---

# 2. Vision

Menjadi sistem penjadwalan akademik yang cerdas, terintegrasi, dan andal yang mampu mengoptimalkan seluruh sumber daya akademik perguruan tinggi sehingga tercipta lingkungan perkuliahan yang tertib, efisien, dan transparan bagi seluruh pemangku kepentingan.

---

# 3. Objectives

1. **Objektif 1** – Menyediakan platform terpusat untuk pengelolaan jadwal perkuliahan, jadwal ujian, dan kalender akademik.
2. **Objektif 2** – Mengelola data master mata kuliah, ruangan, dosen, dan mahasiswa secara terstruktur.
3. **Objektif 3** – Mendeteksi dan mencegah bentrok jadwal secara otomatis.
4. **Objektif 4** – Menampilkan status ruangan secara real-time beserta tingkat penggunaannya.
5. **Objektif 5** – Menyediakan dashboard informasi dan laporan analitis bagi pimpinan dan administrator.
6. **Objektif 6** – Mendukung distribusi pengumuman dan notifikasi kepada seluruh civitas akademika.
7. **Objektif 7** – Menyediakan akses informasi jadwal yang personal bagi dosen dan mahasiswa.

---

# 4. Scope

## Dalam Scope

| Area | Deskripsi |
|---|---|
| Dashboard | Ringkasan aktivitas akademik, statistik perkuliahan, grafik penggunaan ruangan, kalender mini, pengumuman terbaru, dan aktivitas terakhir |
| Jadwal Perkuliahan | CRUD jadwal perkuliahan, filter multi-kriteria, tampilan tabel/mingguan/bulanan/kalender, deteksi bentrok otomatis |
| Kalender Akademik | Kalender tahun ajaran, penambahan event akademik, tipe event (awal/akhir semester, UTS, UAS, wisuda, libur) |
| Jadwal UTS/UAS | Pengelolaan jadwal ujian tengah dan akhir semester, filter per fakultas/prodi/semester, export PDF |
| Jadwal Dosen | Pencarian jadwal mengajar dosen, tampilan mingguan, status mengajar, beban mengajar |
| Jadwal Mahasiswa | Jadwal perkuliahan personal per mahasiswa, jadwal hari ini, jadwal mingguan, jadwal UTS/UAS, cetak/export ICS |
| Manajemen Mata Kuliah | CRUD mata kuliah, filter per fakultas/prodi/semester, import Excel |
| Manajemen Ruangan | CRUD ruangan, data kapasitas/fasilitas/tipe ruangan, grafik penggunaan ruangan |
| Status Ruangan | Status real-time ruangan (kosong/dipakai/maintenance), filter gedung/tipe |
| Pengumuman | CRUD pengumuman, kategori, prioritas, target audiens (dosen/mahasiswa/admin) |
| Notifikasi | Daftar notifikasi, badge notifikasi, notifikasi perubahan jadwal/ruangan |
| Laporan | Laporan statistik perkuliahan, beban mengajar dosen, penggunaan gedung, jam kuliah tersibuk, perubahan jadwal |
| Profil | Pengelolaan data profil pengguna, ubah password |
| Pengaturan | Konfigurasi sistem: data kampus, tahun ajaran, sesi perkuliahan, notifikasi, backup |

## Luar Scope

| No | Item | Alasan |
|---|---|---|
| 1 | Modul penerimaan mahasiswa baru (PMB) | Tidak tercantum dalam wireframe |
| 2 | Modul keuangan / pembayaran UKT | Tidak tercantum dalam wireframe |
| 3 | Modul akademik nilai dan KRS online | Tidak tercantum dalam wireframe |
| 4 | Modul absensi perkuliahan | Tidak tercantum dalam wireframe |
| 5 | Modul e-learning / LMS | Tidak tercantum dalam wireframe |
| 6 | Modul perpustakaan | Tidak tercantum dalam wireframe |
| 7 | Aplikasi mobile native | Hanya tampilan web responsif yang tercantum |
| 8 | Integrasi dengan sistem pihak ketiga | Tidak tercantum dalam wireframe |
| 9 | Sistem manajemen pengguna (User Management) secara eksplisit | Tidak ada halaman manajemen pengguna dalam wireframe |

---

# 5. Stakeholder

| Stakeholder | Peran | Tanggung Jawab |
|---|---|---|
| **Super Admin** | Administrator utama sistem | Mengelola seluruh fitur sistem, mengatur konfigurasi global, mengelola master data, memonitor seluruh aktivitas sistem |
| **Admin Akademik** | Staf administrasi akademik | Menyusun dan mengelola jadwal perkuliahan, mengelola data mata kuliah dan ruangan, membuat pengumuman dan event kalender |
| **Dosen** | Tenaga pengajar | Melihat jadwal mengajar pribadi, melihat jadwal ujian, menerima notifikasi dan pengumuman |
| **Mahasiswa** | Peserta didik | Melihat jadwal perkuliahan pribadi, melihat jadwal ujian, mencetak jadwal, menerima notifikasi dan pengumuman |

**Catatan:** Wireframe tidak menampilkan halaman login secara eksplisit. Diasumsikan sistem memiliki mekanisme autentikasi yang memisahkan akses berdasarkan role di atas.

---

# 6. User Roles

| Role | Hak Akses |
|---|---|
| **Super Admin** | Akses penuh ke seluruh halaman dan fitur. Dapat mengelola pengaturan sistem, mengelola profil, melihat laporan, dan semua modul master data. Memiliki hak untuk menghapus data. Muncul di sidebar dengan label "Super Admin". |
| **Admin Akademik** | Akses ke modul Dashboard, Jadwal Perkuliahan, Kalender Akademik, Jadwal UTS/UAS, manajemen master data, pengumuman, notifikasi, dan laporan. Tidak memiliki akses ke Pengaturan tingkat sistem (hanya Super Admin). |
| **Dosen** | Akses terbatas ke Dashboard (ringkasan), Jadwal Dosen (pribadi), Jadwal Mahasiswa (read-only), Kalender Akademik, Pengumuman, Notifikasi, dan Profil. Tidak dapat membuat/mengubah/menghapus jadwal, data master, atau pengaturan. |
| **Mahasiswa** | Akses terbatas ke Dashboard (ringkasan), Jadwal Mahasiswa (pribadi), Kalender Akademik, Pengumuman, Notifikasi, dan Profil. Tidak memiliki akses ke data master dan pengaturan. |

**Catatan:** Wireframe tidak menampilkan secara eksplisit halaman login atau manajemen role. Hak akses di atas merupakan asumsi berdasarkan analisis kebutuhan setiap halaman yang tercantum dalam wireframe.

---

# 7. Functional Modules

## 7.1 Modul Dashboard

| Aspek | Deskripsi |
|---|---|
| **Tujuan** | Menyediakan ringkasan visual aktivitas akademik terkini dan akses cepat ke halaman-halaman utama |
| **Fitur** | Statistik total (mata kuliah, dosen, mahasiswa, ruangan); status ruangan real-time (kosong/dipakai); jadwal hari ini; timeline aktivitas akademik; grafik penggunaan ruangan mingguan; kalender mini; pengumuman terbaru; aktivitas terakhir; statistik perkuliahan semester (distribusi SKS, beban mengajar per fakultas, tingkat penggunaan gedung) |
| **Data** | Ringkasan data dari seluruh modul |
| **Role** | Super Admin, Admin Akademik, Dosen, Mahasiswa |

## 7.2 Modul Academic Scheduling (Jadwal Perkuliahan)

| Aspek | Deskripsi |
|---|---|
| **Tujuan** | Mengelola seluruh jadwal perkuliahan dalam semester aktif dengan deteksi bentrok otomatis |
| **Fitur** | CRUD jadwal, filter multi-kriteria (fakultas, prodi, semester, kelas, hari, gedung), tampilan tabel/mingguan/bulanan/kalender, deteksi bentrok, detail jadwal, pagination, empty state |
| **Data** | Mata kuliah, dosen, ruangan, hari, jam, kelas, semester, status |
| **Role** | Super Admin, Admin Akademik |

## 7.3 Modul Academic Calendar (Kalender Akademik)

| Aspek | Deskripsi |
|---|---|
| **Tujuan** | Menampilkan dan mengelola kalender akademik tahun ajaran berjalan |
| **Fitur** | Tampilan kalender bulanan, navigasi prev/next, event akademik dengan tipe (awal/akhir semester, UTS, UAS, wisuda, libur), penambahan event, tabel daftar event, legend tipe event |
| **Data** | Tanggal, nama event, tipe event, keterangan |
| **Role** | Super Admin, Admin Akademik, Dosen (read-only), Mahasiswa (read-only) |

## 7.4 Modul Exam Scheduling (Jadwal UTS/UAS)

| Aspek | Deskripsi |
|---|---|
| **Tujuan** | Mengelola jadwal ujian tengah semester (UTS) dan akhir semester (UAS) |
| **Fitur** | Tab pergantian periode ujian (UTS/UAS ganjil/genap), filter fakultas/prodi/semester/matakuliah, tabel jadwal ujian (tanggal, jam, mata kuliah, dosen, ruangan, kelas, peserta, status), export PDF |
| **Data** | Mata kuliah, dosen, ruangan, tanggal, jam, kelas, jumlah peserta, status |
| **Role** | Super Admin, Admin Akademik |

## 7.5 Modul Lecturer Schedule (Jadwal Dosen)

| Aspek | Deskripsi |
|---|---|
| **Tujuan** | Menampilkan jadwal mengajar dosen secara personal dan detail beban mengajar |
| **Fitur** | Pencarian nama dosen, filter fakultas/prodi, profil dosen (foto, nama, NIDN, fakultas, prodi), stat beban mengajar (jam, mata kuliah, kelas, SKS), tampilan jadwal mingguan, navigasi minggu, status mengajar hari ini, export |
| **Data** | Dosen, mata kuliah, ruangan, hari, jam, kelas, SKS |
| **Role** | Super Admin, Admin Akademik, Dosen (pribadi) |

## 7.6 Modul Student Schedule (Jadwal Mahasiswa)

| Aspek | Deskripsi |
|---|---|
| **Tujuan** | Menampilkan jadwal perkuliahan personal mahasiswa secara lengkap |
| **Fitur** | Informasi mahasiswa (nama, NIM, semester), jadwal hari ini, jadwal mingguan, jadwal UTS/UAS, cetak jadwal, export ICS |
| **Data** | Mahasiswa, mata kuliah, dosen, ruangan, hari, jam, SKS |
| **Role** | Super Admin, Admin Akademik, Mahasiswa (pribadi), Dosen (read-only) |

## 7.7 Modul Course Management (Manajemen Mata Kuliah)

| Aspek | Deskripsi |
|---|---|
| **Tujuan** | Mengelola data master mata kuliah dan kurikulum |
| **Fitur** | CRUD mata kuliah, filter fakultas/prodi/semester, import Excel, tabel daftar mata kuliah (kode, nama, SKS, semester, prodi, dosen pengampu, status) |
| **Data** | Kode MK, nama MK, SKS, semester, prodi, dosen pengampu, status, deskripsi |
| **Role** | Super Admin, Admin Akademik |

## 7.8 Modul Room Management (Manajemen Ruangan)

| Aspek | Deskripsi |
|---|---|
| **Tujuan** | Mengelola data master ruangan beserta fasilitas dan kapasitas |
| **Fitur** | CRUD ruangan, filter gedung/tipe/kapasitas, tampilan kartu ruangan dengan detail (nama, gedung, lantai, tipe, kapasitas, fasilitas, tingkat penggunaan), grafik penggunaan ruangan, export data |
| **Data** | Nama ruangan, gedung, lantai, kapasitas, tipe, fasilitas, tingkat penggunaan |
| **Role** | Super Admin, Admin Akademik |

## 7.9 Modul Room Status (Status Ruangan)

| Aspek | Deskripsi |
|---|---|
| **Tujuan** | Menampilkan status penggunaan ruangan secara real-time |
| **Fitur** | Filter gedung/tipe ruangan, tampilan grid ruangan dengan indikator status (tersedia/dipakai/maintenance), detail ruangan (kapasitas, fasilitas, jadwal hari ini), tampilan denah lokasi |
| **Data** | Ruangan, status, kapasitas, fasilitas, jadwal |
| **Role** | Super Admin, Admin Akademik, Dosen, Mahasiswa |

## 7.10 Modul Announcement (Pengumuman)

| Aspek | Deskripsi |
|---|---|
| **Tujuan** | Mengelola pengumuman yang ditujukan kepada civitas akademika |
| **Fitur** | CRUD pengumuman, kategori (perubahan jadwal, perubahan ruangan, libur, agenda, akademik), prioritas (normal, penting, mendesak), target audiens (mahasiswa, dosen, admin), publish/draft |
| **Data** | Judul, kategori, prioritas, isi pengumuman, target audiens, tanggal |
| **Role** | Super Admin, Admin Akademik (membuat), Dosen (membaca), Mahasiswa (membaca) |

## 7.11 Modul Notification (Notifikasi)

| Aspek | Deskripsi |
|---|---|
| **Tujuan** | Menampilkan notifikasi sistem kepada pengguna |
| **Fitur** | Daftar notifikasi, badge jumlah notifikasi belum terbaca, notifikasi perubahan jadwal/ruangan, pengingat UTS/UAS |
| **Data** | Pesan notifikasi, waktu, tipe, status baca |
| **Role** | Super Admin, Admin Akademik, Dosen, Mahasiswa |

## 7.12 Modul Reporting (Laporan)

| Aspek | Deskripsi |
|---|---|
| **Tujuan** | Menyediakan laporan analitis untuk monitoring dan evaluasi akademik |
| **Fitur** | Statistik ringkasan (dosen, mahasiswa, mata kuliah, jadwal), status pengisian jadwal, deteksi bentrok, grafik jam kuliah tersibuk, beban mengajar dosen, tingkat penggunaan gedung, statistik perubahan jadwal per bulan, filter periode, refresh data |
| **Data** | Seluruh data transaksional dan master |
| **Role** | Super Admin, Admin Akademik |

## 7.13 Modul Profile (Profil)

| Aspek | Deskripsi |
|---|---|
| **Tujuan** | Mengelola data profil pengguna |
| **Fitur** | Informasi profil (foto, nama, NIDN/NIP, role, fakultas, prodi, status), form edit data diri (nama, NIDN, email, telepon, tempat/tanggal lahir, jenis kelamin), informasi akademik (fakultas, prodi, jabatan fungsional, pendidikan tertinggi), alamat, ubah password |
| **Data** | Data diri pengguna, data akademik, alamat |
| **Role** | Super Admin, Admin Akademik, Dosen, Mahasiswa |

## 7.14 Modul Settings (Pengaturan)

| Aspek | Deskripsi |
|---|---|
| **Tujuan** | Mengkonfigurasi pengaturan sistem secara global |
| **Fitur** | Tab pengaturan: Umum (nama kampus, tahun ajaran, semester aktif, tanggal mulai/akhir, zona waktu), Notifikasi (toggle notifikasi perubahan jadwal/ruangan, pengingat UTS/UAS, push browser), Jadwal (jam sesi pagi/siang, durasi sesi, durasi istirahat), Ruangan, Keamanan, Backup & Restore, reset/simpan pengaturan |
| **Data** | Konfigurasi sistem |
| **Role** | Super Admin |

---

# 8. Functional Requirements

## 8.1 Modul Dashboard

| ID | Nama | Deskripsi | Prioritas | Role |
|---|---|---|---|---|
| FR-001 | Ringkasan Statistik | Sistem menampilkan kartu statistik total mata kuliah, dosen, mahasiswa, dan ruangan | Tinggi | Semua Role |
| FR-002 | Status Ruangan Ringkas | Sistem menampilkan jumlah ruangan kosong dan sedang dipakai, dapat diklik menuju halaman Status Ruangan | Tinggi | Semua Role |
| FR-003 | Jadwal Hari Ini | Sistem menampilkan daftar jadwal perkuliahan hari ini dengan informasi waktu, mata kuliah, dosen, ruangan, dan status | Tinggi | Semua Role |
| FR-004 | Timeline Aktivitas Akademik | Sistem menampilkan timeline aktivitas akademik hari ini | Sedang | Semua Role |
| FR-005 | Grafik Penggunaan Ruangan | Sistem menampilkan grafik batang penggunaan ruangan per hari dalam seminggu | Sedang | Semua Role |
| FR-006 | Kalender Mini | Sistem menampilkan kalender mini bulan berjalan dengan tanda event akademik | Rendah | Semua Role |
| FR-007 | Pengumuman Terbaru | Sistem menampilkan daftar pengumuman terbaru, dapat diklik menuju halaman Pengumuman | Sedang | Semua Role |
| FR-008 | Aktivitas Terakhir | Sistem menampilkan log aktivitas terakhir pengguna dalam sistem | Rendah | Semua Role |
| FR-009 | Statistik Perkuliahan Semester | Sistem menampilkan distribusi SKS per hari, beban mengajar per fakultas, dan tingkat penggunaan gedung | Sedang | Semua Role |
| FR-010 | Refresh Data | Sistem menyediakan tombol untuk memperbarui data dashboard | Rendah | Semua Role |
| FR-011 | Export Laporan Dashboard | Sistem menyediakan tombol untuk mengekspor ringkasan dashboard ke format dokumen | Sedang | Super Admin, Admin Akademik |

## 8.2 Modul Academic Scheduling (Jadwal Perkuliahan)

| ID | Nama | Deskripsi | Prioritas | Role |
|---|---|---|---|---|
| FR-012 | Tambah Jadwal | Sistem menyediakan form untuk menambah jadwal perkuliahan baru dengan data mata kuliah, dosen, hari, jam, ruangan, kelas, semester | Tinggi | Super Admin, Admin Akademik |
| FR-013 | Edit Jadwal | Sistem menyediakan fitur untuk mengubah data jadwal perkuliahan yang sudah ada | Tinggi | Super Admin, Admin Akademik |
| FR-014 | Hapus Jadwal | Sistem menyediakan fitur untuk menghapus jadwal perkuliahan | Tinggi | Super Admin, Admin Akademik |
| FR-015 | Deteksi Bentrok Jadwal | Sistem secara otomatis mendeteksi dan menampilkan peringatan ketika terjadi bentrok ruangan atau bentrok jadwal dosen saat penambahan/ pengeditan jadwal | Tinggi | Super Admin, Admin Akademik |
| FR-016 | Filter Multi-Kriteria | Sistem menyediakan filter berdasarkan fakultas, prodi, semester, kelas, hari, dan gedung | Tinggi | Semua Role |
| FR-017 | Pencarian Jadwal | Sistem menyediakan pencarian berdasarkan nama mata kuliah, dosen, atau ruangan | Tinggi | Semua Role |
| FR-018 | Tampilan Tabel | Sistem menampilkan jadwal dalam format tabel dengan kolom hari, jam, mata kuliah, dosen, ruangan, gedung, SKS, status, dan aksi | Tinggi | Semua Role |
| FR-019 | Tampilan Mingguan | Sistem menampilkan jadwal dalam format tampilan mingguan | Sedang | Semua Role |
| FR-020 | Tampilan Bulanan | Sistem menampilkan jadwal dalam format tampilan bulanan | Sedang | Semua Role |
| FR-021 | Tampilan Kalender | Sistem menampilkan jadwal dalam format kalender | Sedang | Semua Role |
| FR-022 | Detail Jadwal | Sistem menampilkan modal detail jadwal berisi informasi lengkap jadwal perkuliahan | Sedang | Semua Role |
| FR-023 | Status Jadwal | Sistem menampilkan status jadwal (Aktif/Dipesan) | Tinggi | Semua Role |
| FR-024 | Pagination | Sistem menampilkan pagination pada tabel jadwal | Rendah | Semua Role |
| FR-025 | Empty State | Sistem menampilkan pesan dan tombol reset filter ketika tidak ada jadwal yang sesuai dengan pencarian | Rendah | Semua Role |

## 8.3 Modul Academic Calendar (Kalender Akademik)

| ID | Nama | Deskripsi | Prioritas | Role |
|---|---|---|---|---|
| FR-026 | Tampilan Kalender Bulanan | Sistem menampilkan kalender akademik dalam tampilan bulanan penuh | Tinggi | Semua Role |
| FR-027 | Navigasi Periode | Sistem menyediakan navigasi prev/next antar bulan | Tinggi | Semua Role |
| FR-028 | Tampilan Tahun Ajaran | Sistem menampilkan rentang tahun ajaran aktif | Sedang | Semua Role |
| FR-029 | Tambah Event | Sistem menyediakan form untuk menambah event akademik (nama, tanggal, tipe event, keterangan) | Tinggi | Super Admin, Admin Akademik |
| FR-030 | Edit Event | Sistem menyediakan fitur untuk mengubah data event kalender | Tinggi | Super Admin, Admin Akademik |
| FR-031 | Hapus Event | Sistem menyediakan fitur untuk menghapus event kalender | Tinggi | Super Admin, Admin Akademik |
| FR-032 | Tipe Event | Sistem mendukung tipe event: Awal Semester, Akhir Semester, UTS, UAS, Wisuda, Libur | Tinggi | Super Admin, Admin Akademik |
| FR-033 | Legenda Event | Sistem menampilkan legenda tipe event dengan indikator visual yang berbeda | Rendah | Semua Role |
| FR-034 | Tabel Daftar Event | Sistem menampilkan tabel daftar event dengan kolom tanggal, event, tipe, dan keterangan | Sedang | Semua Role |

## 8.4 Modul Exam Scheduling (Jadwal UTS/UAS)

| ID | Nama | Deskripsi | Prioritas | Role |
|---|---|---|---|---|
| FR-035 | Tab Periode Ujian | Sistem menampilkan tab untuk beralih antar periode: UTS Ganjil, UAS Ganjil, UTS Genap, UAS Genap | Tinggi | Semua Role |
| FR-036 | Tambah Jadwal Ujian | Sistem menyediakan form untuk menambah jadwal ujian | Tinggi | Super Admin, Admin Akademik |
| FR-037 | Edit Jadwal Ujian | Sistem menyediakan fitur untuk mengubah data jadwal ujian | Tinggi | Super Admin, Admin Akademik |
| FR-038 | Hapus Jadwal Ujian | Sistem menyediakan fitur untuk menghapus jadwal ujian | Tinggi | Super Admin, Admin Akademik |
| FR-039 | Filter Jadwal Ujian | Sistem menyediakan filter berdasarkan fakultas, prodi, semester, dan mata kuliah | Tinggi | Semua Role |
| FR-040 | Tabel Jadwal Ujian | Sistem menampilkan tabel jadwal ujian dengan kolom tanggal, jam, mata kuliah, dosen, ruangan, kelas, peserta, dan status | Tinggi | Semua Role |
| FR-041 | Export PDF Jadwal Ujian | Sistem menyediakan tombol untuk mengekspor jadwal ujian ke format PDF | Sedang | Super Admin, Admin Akademik |
| FR-042 | Status Jadwal Ujian | Sistem menampilkan status jadwal ujian (Terjadwal) | Sedang | Semua Role |

## 8.5 Modul Lecturer Schedule (Jadwal Dosen)

| ID | Nama | Deskripsi | Prioritas | Role |
|---|---|---|---|---|
| FR-043 | Pencarian Dosen | Sistem menyediakan pencarian berdasarkan nama dosen | Tinggi | Semua Role |
| FR-044 | Filter Dosen | Sistem menyediakan filter berdasarkan fakultas dan prodi | Sedang | Semua Role |
| FR-045 | Profil Dosen | Sistem menampilkan kartu profil dosen berisi foto, nama, NIDN, fakultas, prodi | Tinggi | Semua Role |
| FR-046 | Beban Mengajar | Sistem menampilkan statistik beban mengajar dosen: total jam, mata kuliah, kelas, dan SKS | Tinggi | Semua Role |
| FR-047 | Jadwal Mingguan Dosen | Sistem menampilkan jadwal mengajar dosen dalam format tabel mingguan (hari x slot waktu) | Tinggi | Semua Role |
| FR-048 | Navigasi Minggu | Sistem menyediakan navigasi antar minggu | Sedang | Semua Role |
| FR-049 | Status Mengajar Hari Ini | Sistem menampilkan status mengajar dosen pada hari ini | Sedang | Semua Role |
| FR-050 | Export Jadwal Dosen | Sistem menyediakan tombol export jadwal dosen | Rendah | Super Admin, Admin Akademik |

## 8.6 Modul Student Schedule (Jadwal Mahasiswa)

| ID | Nama | Deskripsi | Prioritas | Role |
|---|---|---|---|---|
| FR-051 | Informasi Mahasiswa | Sistem menampilkan informasi mahasiswa (nama, NIM, semester) | Tinggi | Mahasiswa |
| FR-052 | Jadwal Hari Ini | Sistem menampilkan jadwal perkuliahan mahasiswa untuk hari ini | Tinggi | Mahasiswa |
| FR-053 | Jadwal Mingguan | Sistem menampilkan jadwal perkuliahan mahasiswa dalam format mingguan | Tinggi | Mahasiswa |
| FR-054 | Jadwal UTS | Sistem menampilkan kartu jadwal UTS mahasiswa | Sedang | Mahasiswa |
| FR-055 | Jadwal UAS | Sistem menampilkan kartu jadwal UAS mahasiswa | Sedang | Mahasiswa |
| FR-056 | Cetak Jadwal | Sistem menyediakan tombol untuk mencetak jadwal mahasiswa | Sedang | Mahasiswa |
| FR-057 | Export ICS | Sistem menyediakan tombol untuk mengekspor jadwal ke format ICS (iCalendar) | Rendah | Mahasiswa |

## 8.7 Modul Course Management (Manajemen Mata Kuliah)

| ID | Nama | Deskripsi | Prioritas | Role |
|---|---|---|---|---|
| FR-058 | Tambah Mata Kuliah | Sistem menyediakan form untuk menambah mata kuliah baru (kode, nama, SKS, semester, prodi, dosen pengampu, deskripsi) | Tinggi | Super Admin, Admin Akademik |
| FR-059 | Edit Mata Kuliah | Sistem menyediakan fitur untuk mengubah data mata kuliah | Tinggi | Super Admin, Admin Akademik |
| FR-060 | Hapus Mata Kuliah | Sistem menyediakan fitur untuk menghapus mata kuliah | Tinggi | Super Admin, Admin Akademik |
| FR-061 | Filter Mata Kuliah | Sistem menyediakan filter berdasarkan fakultas, prodi, dan semester | Tinggi | Semua Role |
| FR-062 | Pencarian Mata Kuliah | Sistem menyediakan pencarian berdasarkan nama atau kode mata kuliah | Tinggi | Semua Role |
| FR-063 | Tabel Mata Kuliah | Sistem menampilkan tabel daftar mata kuliah dengan kolom kode, nama, SKS, semester, prodi, dosen pengampu, status, dan aksi | Tinggi | Semua Role |
| FR-064 | Status Mata Kuliah | Sistem menampilkan status mata kuliah (Aktif) | Sedang | Semua Role |
| FR-065 | Import Excel | Sistem menyediakan fitur import data mata kuliah dari file Excel | Sedang | Super Admin, Admin Akademik |

## 8.8 Modul Room Management (Manajemen Ruangan)

| ID | Nama | Deskripsi | Prioritas | Role |
|---|---|---|---|---|
| FR-066 | Tambah Ruangan | Sistem menyediakan form untuk menambah ruangan baru (nama, gedung, lantai, kapasitas, tipe, fasilitas) | Tinggi | Super Admin, Admin Akademik |
| FR-067 | Edit Ruangan | Sistem menyediakan fitur untuk mengubah data ruangan | Tinggi | Super Admin, Admin Akademik |
| FR-068 | Hapus Ruangan | Sistem menyediakan fitur untuk menghapus ruangan | Tinggi | Super Admin, Admin Akademik |
| FR-069 | Tipe Ruangan | Sistem mendukung tipe ruangan: Kelas, Laboratorium, Auditorium | Tinggi | Super Admin, Admin Akademik |
| FR-070 | Fasilitas Ruangan | Sistem mendukung pencatatan fasilitas ruangan: AC, Proyektor, Smart TV, Komputer, Internet, Laboratorium, Whiteboard | Tinggi | Super Admin, Admin Akademik |
| FR-071 | Filter Ruangan | Sistem menyediakan filter berdasarkan gedung, tipe ruangan, dan kapasitas | Tinggi | Semua Role |
| FR-072 | Pencarian Ruangan | Sistem menyediakan pencarian berdasarkan nama ruangan | Tinggi | Semua Role |
| FR-073 | Tampilan Kartu Ruangan | Sistem menampilkan data ruangan dalam bentuk kartu dengan informasi lengkap | Tinggi | Semua Role |
| FR-074 | Grafik Penggunaan Ruangan | Sistem menampilkan grafik batang tingkat penggunaan seluruh ruangan | Sedang | Semua Role |
| FR-075 | Export Data Ruangan | Sistem menyediakan tombol export data ruangan | Rendah | Super Admin, Admin Akademik |

## 8.9 Modul Room Status (Status Ruangan)

| ID | Nama | Deskripsi | Prioritas | Role |
|---|---|---|---|---|
| FR-076 | Status Real-time | Sistem menampilkan status ruangan secara real-time (Tersedia / Dipakai / Maintenance) | Tinggi | Semua Role |
| FR-077 | Indikator Visual Status | Sistem menampilkan indikator warna/ikon yang berbeda untuk setiap status ruangan | Tinggi | Semua Role |
| FR-078 | Filter Status Ruangan | Sistem menyediakan filter berdasarkan gedung dan tipe ruangan | Tinggi | Semua Role |
| FR-079 | Grid Ruangan | Sistem menampilkan seluruh ruangan dalam bentuk grid dengan informasi status | Tinggi | Semua Role |
| FR-080 | Detail Ruangan Status | Sistem menampilkan detail ruangan saat diklik (kapasitas, fasilitas, jadwal hari ini) | Sedang | Semua Role |
| FR-081 | Denah Lokasi | Sistem menampilkan denah atau peta lokasi ruangan | Rendah | Semua Role |

## 8.10 Modul Announcement (Pengumuman)

| ID | Nama | Deskripsi | Prioritas | Role |
|---|---|---|---|---|
| FR-082 | Tambah Pengumuman | Sistem menyediakan form untuk membuat pengumuman baru (judul, kategori, prioritas, isi, target audiens) | Tinggi | Super Admin, Admin Akademik |
| FR-083 | Edit Pengumuman | Sistem menyediakan fitur untuk mengubah pengumuman | Tinggi | Super Admin, Admin Akademik |
| FR-084 | Hapus Pengumuman | Sistem menyediakan fitur untuk menghapus pengumuman | Tinggi | Super Admin, Admin Akademik |
| FR-085 | Kategori Pengumuman | Sistem mendukung kategori: Perubahan Jadwal, Perubahan Ruangan, Libur, Agenda, Akademik | Sedang | Super Admin, Admin Akademik |
| FR-086 | Prioritas Pengumuman | Sistem mendukung prioritas: Normal, Penting, Mendesak | Sedang | Super Admin, Admin Akademik |
| FR-087 | Target Audiens | Sistem mendukung pemilihan target audiens: Mahasiswa, Dosen, Admin | Tinggi | Super Admin, Admin Akademik |
| FR-088 | Draft dan Publikasi | Sistem mendukung penyimpanan draft dan publikasi pengumuman | Sedang | Super Admin, Admin Akademik |
| FR-089 | Daftar Pengumuman | Sistem menampilkan daftar pengumuman yang telah dibuat | Sedang | Semua Role |

## 8.11 Modul Notification (Notifikasi)

| ID | Nama | Deskripsi | Prioritas | Role |
|---|---|---|---|---|
| FR-090 | Daftar Notifikasi | Sistem menampilkan daftar notifikasi yang diterima pengguna | Tinggi | Semua Role |
| FR-091 | Badge Notifikasi | Sistem menampilkan badge jumlah notifikasi belum terbaca di sidebar dan header | Sedang | Semua Role |
| FR-092 | Notifikasi Perubahan Jadwal | Sistem mengirimkan notifikasi ketika terjadi perubahan jadwal | Tinggi | Semua Role |
| FR-093 | Notifikasi Perubahan Ruangan | Sistem mengirimkan notifikasi ketika terjadi perubahan ruangan | Tinggi | Semua Role |
| FR-094 | Pengingat UTS/UAS | Sistem mengirimkan notifikasi pengingat menjelang UTS/UAS | Sedang | Semua Role |

## 8.12 Modul Reporting (Laporan)

| ID | Nama | Deskripsi | Prioritas | Role |
|---|---|---|---|---|
| FR-095 | Ringkasan Statistik | Sistem menampilkan ringkasan jumlah dosen, mahasiswa, dan mata kuliah | Tinggi | Super Admin, Admin Akademik |
| FR-096 | Status Pengisian Jadwal | Sistem menampilkan persentase jadwal yang sudah terisi | Tinggi | Super Admin, Admin Akademik |
| FR-097 | Deteksi Bentrok | Sistem menampilkan jumlah bentrok jadwal yang terdeteksi | Tinggi | Super Admin, Admin Akademik |
| FR-098 | Grafik Jam Kuliah Tersibuk | Sistem menampilkan grafik jam kuliah tersibuk | Sedang | Super Admin, Admin Akademik |
| FR-099 | Beban Mengajar Dosen | Sistem menampilkan daftar beban mengajar dosen dalam SKS | Tinggi | Super Admin, Admin Akademik |
| FR-100 | Tingkat Penggunaan Gedung | Sistem menampilkan tingkat penggunaan per gedung dalam bentuk persentase | Sedang | Super Admin, Admin Akademik |
| FR-101 | Statistik Perubahan Jadwal | Sistem menampilkan grafik perubahan jadwal per bulan | Sedang | Super Admin, Admin Akademik |
| FR-102 | Filter Periode Laporan | Sistem menyediakan filter periode untuk data laporan | Sedang | Super Admin, Admin Akademik |
| FR-103 | Refresh Data Laporan | Sistem menyediakan tombol refresh untuk memperbarui data laporan | Rendah | Super Admin, Admin Akademik |

## 8.13 Modul Profile (Profil)

| ID | Nama | Deskripsi | Prioritas | Role |
|---|---|---|---|---|
| FR-104 | Tampilan Profil | Sistem menampilkan informasi profil lengkap pengguna (foto, nama, NIDN/NIP, role, fakultas, prodi, status) | Tinggi | Semua Role |
| FR-105 | Edit Data Diri | Sistem menyediakan form untuk mengubah data diri (nama, NIDN, email, telepon, tempat/tanggal lahir, jenis kelamin) | Tinggi | Semua Role |
| FR-106 | Edit Informasi Akademik | Sistem menyediakan form untuk mengubah informasi akademik (fakultas, prodi, jabatan fungsional, pendidikan tertinggi) | Sedang | Semua Role |
| FR-107 | Edit Alamat | Sistem menyediakan form untuk mengubah alamat (alamat, kota, provinsi, kode pos) | Rendah | Semua Role |
| FR-108 | Ubah Password | Sistem menyediakan fitur untuk mengubah kata sandi akun | Tinggi | Semua Role |
| FR-109 | Simpan Perubahan | Sistem menyediakan tombol untuk menyimpan perubahan profil | Tinggi | Semua Role |

## 8.14 Modul Settings (Pengaturan)

| ID | Nama | Deskripsi | Prioritas | Role |
|---|---|---|---|---|
| FR-110 | Pengaturan Umum | Sistem menyediakan form pengaturan data kampus, tahun ajaran, semester aktif, tanggal mulai/akhir semester, zona waktu | Tinggi | Super Admin |
| FR-111 | Pengaturan Notifikasi | Sistem menyediakan toggle untuk mengaktifkan/menonaktifkan notifikasi perubahan jadwal, perubahan ruangan, pengingat UTS/UAS, dan push browser | Sedang | Super Admin |
| FR-112 | Pengaturan Jadwal | Sistem menyediakan form pengaturan jam sesi pagi/siang, durasi sesi, durasi istirahat | Tinggi | Super Admin |
| FR-113 | Tab Ruangan | Sistem menyediakan tab pengaturan terkait ruangan | Rendah | Super Admin |
| FR-114 | Tab Keamanan | Sistem menyediakan tab pengaturan keamanan sistem | Sedang | Super Admin |
| FR-115 | Tab Backup & Restore | Sistem menyediakan tab untuk backup dan restore data sistem | Sedang | Super Admin |
| FR-116 | Reset Pengaturan | Sistem menyediakan tombol untuk mengembalikan pengaturan ke default | Rendah | Super Admin |
| FR-117 | Simpan Pengaturan | Sistem menyediakan tombol untuk menyimpan seluruh perubahan pengaturan | Tinggi | Super Admin |

## 8.15 Modul Authentication & Global

| ID | Nama | Deskripsi | Prioritas | Role |
|---|---|---|---|---|
| FR-118 | Login | Sistem menyediakan halaman autentikasi untuk masuk ke dalam sistem | Tinggi | Semua Role |
| FR-119 | Logout | Sistem menyediakan fitur logout dari sesi pengguna | Tinggi | Semua Role |
| FR-120 | Pencarian Global | Sistem menyediakan fitur pencarian global di header untuk mencari jadwal, ruangan, dan dosen | Sedang | Semua Role |
| FR-121 | Informasi Semester Aktif | Sistem menampilkan badge semester aktif di header | Sedang | Semua Role |
| FR-122 | Breadcrumb | Sistem menampilkan breadcrumb navigasi di setiap halaman | Rendah | Semua Role |
| FR-123 | Responsive Mobile Menu | Sistem menyediakan menu navigasi yang responsif untuk perangkat mobile | Tinggi | Semua Role |
| FR-124 | Loading State | Sistem menampilkan indikator loading (skeleton) saat memuat data | Sedang | Semua Role |
| FR-125 | Empty State | Sistem menampilkan pesan empty state ketika tidak ada data yang ditampilkan | Rendah | Semua Role |
| FR-126 | Toast Notification | Sistem menampilkan notifikasi sementara (toast) untuk konfirmasi aksi pengguna | Rendah | Semua Role |

---

# 9. Non Functional Requirements

| ID | Kategori | Deskripsi |
|---|---|---|
| NFR-001 | **Performance** | Sistem harus merespon interaksi pengguna dalam waktu maksimal 3 detik untuk halaman dashboard dan 5 detik untuk halaman laporan |
| NFR-002 | **Performance** | Sistem harus mampu menangani minimal 500 pengguna secara simultan tanpa penurunan kinerja yang signifikan |
| NFR-003 | **Performance** | Proses pencarian dan filtering data harus selesai dalam waktu maksimal 2 detik |
| NFR-004 | **Security** | Sistem harus menerapkan autentikasi berbasis sesi atau token untuk seluruh akses |
| NFR-005 | **Security** | Sistem harus menerapkan otorisasi berbasis role (RBAC) untuk membatasi akses setiap pengguna |
| NFR-006 | **Security** | Data sensitif seperti kata sandi harus disimpan dalam bentuk terenkripsi (hash) |
| NFR-007 | **Security** | Sistem harus memiliki proteksi terhadap serangan CSRF, XSS, dan SQL Injection |
| NFR-008 | **Security** | Sistem harus mencatat log aktivitas pengguna untuk keperluan audit |
| NFR-009 | **Usability** | Sistem harus memiliki antarmuka yang intuitif dan konsisten antar halaman |
| NFR-010 | **Usability** | Sistem harus menyediakan pesan error yang jelas dan membantu pengguna ketika terjadi kesalahan |
| NFR-011 | **Usability** | Sistem harus menyediakan konfirmasi sebelum melakukan operasi penghapusan data |
| NFR-012 | **Usability** | Sistem harus menyediakan indikator visual untuk status loading, empty state, dan error state |
| NFR-013 | **Maintainability** | Kode sistem harus ditulis dengan struktur yang modular dan mengikuti standar coding yang konsisten |
| NFR-014 | **Maintainability** | Sistem harus didokumentasi dengan baik mencakup dokumentasi teknis dan dokumentasi pengguna |
| NFR-015 | **Maintainability** | Sistem harus mendukung konfigurasi melalui file environment atau panel pengaturan |
| NFR-016 | **Availability** | Sistem harus memiliki uptime minimal 99% selama jam operasional perkuliahan (Senin-Jumat, 07:00-18:00) |
| NFR-017 | **Availability** | Sistem harus memiliki jadwal maintenance yang terjadwal dan diinformasikan kepada pengguna |
| NFR-018 | **Reliability** | Sistem harus menjaga konsistensi data dan mencegah data corruption pada saat terjadi error atau crash |
| NFR-019 | **Reliability** | Sistem harus melakukan backup data secara periodik dan menyediakan mekanisme restore |
| NFR-020 | **Compatibility** | Sistem harus kompatibel dengan browser modern (Chrome, Firefox, Safari, Edge versi terbaru) |
| NFR-021 | **Scalability** | Arsitektur sistem harus mendukung penambahan fakultas, prodi, dan pengguna tanpa perubahan signifikan pada kode |
| NFR-022 | **Scalability** | Sistem harus mampu menangani pertumbuhan data jadwal hingga 10.000+ entri per semester |
| NFR-023 | **Accessibility** | Sistem harus mendukung navigasi menggunakan keyboard |
| NFR-024 | **Accessibility** | Sistem harus memiliki kontras warna yang cukup untuk keterbacaan |
| NFR-025 | **Responsive Design** | Sistem harus responsif dan dapat diakses dengan baik pada perangkat desktop, tablet, dan mobile |
| NFR-026 | **Responsive Design** | Sistem harus menyediakan menu navigasi khusus (mobile menu) untuk perangkat dengan lebar layar di bawah 1024px |

---

# 10. Business Rules

| No | Aturan Bisnis | Deskripsi | Sumber Wireframe |
|---|---|---|---|
| BR-001 | Tidak ada bentrok ruangan | Sistem harus mencegah penjadwalan dua perkuliahan di ruangan yang sama pada hari dan jam yang bersamaan | Modal Tambah Jadwal: "Sistem mendeteksi bentrok jadwal secara otomatis" |
| BR-002 | Tidak ada bentrok jadwal dosen | Sistem harus mencegah penjadwalan dosen pada hari dan jam yang bersamaan untuk mata kuliah berbeda | Modal Tambah Jadwal: "Sistem mendeteksi bentrok jadwal secara otomatis" |
| BR-003 | Semester aktif hanya satu | Sistem hanya mengizinkan satu semester aktif dalam satu waktu untuk penjadwalan perkuliahan | Pengaturan: dropdown Semester Aktif (Ganjil/Genap) |
| BR-004 | Tahun ajaran aktif dikonfigurasi | Tahun ajaran aktif ditentukan melalui pengaturan sistem oleh Super Admin | Pengaturan: field Tahun Ajaran Aktif |
| BR-005 | Ruangan maintenance tidak dapat dipilih | Ruangan dengan status maintenance tidak dapat dipilih dalam form penjadwalan | Dashboard: "4 dalam maintenance" pada kartu Total Ruangan; Status Ruangan: indikasi maintenance |
| BR-006 | Waktu sesi pagi dan siang | Perkuliahan dibagi menjadi sesi pagi (08:00-12:00) dan sesi siang (13:00-17:00) dengan durasi dan istirahat yang dapat dikonfigurasi | Pengaturan Jadwal: jam sesi pagi/siang, durasi sesi, durasi istirahat |
| BR-007 | Durasi sesi default 120 menit | Default durasi per sesi perkuliahan adalah 120 menit dengan istirahat 60 menit | Pengaturan Jadwal: nilai default |
| BR-008 | Data jadwal bersifat per semester | Seluruh jadwal dikelompokkan berdasarkan semester aktif | Header: badge "Semester Ganjil 2025/2026" |
| BR-009 | Status ruangan diperbarui real-time | Status ruangan harus mencerminkan kondisi terkini (kosong/dipakai/maintenance) | Status Ruangan Real-Time page |
| BR-010 | UTS dan UAS memiliki periode terpisah | Jadwal UTS dan UAS dikelola dalam tab terpisah per periode (ganjil/genap) | Tab UTS/UAS pada halaman Jadwal UTS & UAS |
| BR-011 | Satu mata kuliah memiliki kode unik | Setiap mata kuliah diidentifikasi dengan kode yang unik | Tabel Manajemen Mata Kuliah: kolom Kode |
| BR-012 | Dosen pengampu dapat lebih dari satu | Satu mata kuliah dapat memiliki lebih dari satu dosen pengampu (dosen pengampu sebagai referensi) | Form Tambah Mata Kuliah: field Dosen Pengampu |
| BR-013 | Jadwal ujian mencatat jumlah peserta | Setiap jadwal ujian mencatat jumlah peserta ujian | Tabel Jadwal UTS/UAS: kolom Peserta |
| BR-014 | Pengumuman memiliki target audiens | Pengumuman dapat ditargetkan kepada mahasiswa, dosen, dan/atau admin | Form Buat Pengumuman: checkbox target audiens |
| BR-015 | Pengumuman memiliki prioritas | Pengumuman memiliki tingkatan prioritas: Normal, Penting, Mendesak | Form Buat Pengumuman: dropdown Prioritas |
| BR-016 | Pengumuman dapat disimpan sebagai draft | Pengumuman dapat disimpan sebagai draft sebelum dipublikasikan | Form Buat Pengumuman: tombol Simpan Draft |

---

# 11. Success Metrics

| No | Metrik | Target | Cara Ukur |
|---|---|---|---|
| 1 | **Efisiensi Penyusunan Jadwal** | Waktu penyusunan jadwal semester turun hingga 70% | Perbandingan waktu manual vs menggunakan sistem |
| 2 | **Zero Bentrok** | Tidak ada insiden bentrok jadwal setelah sistem berjalan | Jumlah bentrok yang terdeteksi sistem |
| 3 | **Utilisasi Ruangan** | Tingkat utilisasi ruangan meningkat menjadi >75% rata-rata | Data penggunaan dari modul laporan |
| 4 | **Adopsi Pengguna** | >90% dosen dan mahasiswa aktif mengakses sistem | Log aktivitas pengguna |
| 5 | **Kepuasan Admin** | Skor kepuasan >= 4 dari 5 dalam kemudahan penggunaan | Survei pengguna |
| 6 | **Akurasi Data** | 100% data jadwal akurat tanpa revisi mendadak | Jumlah perubahan jadwal setelah dipublikasi |
| 7. | **Ketersediaan Sistem** | Uptime 99% selama jam operasional | Monitoring sistem |

---

# 12. Risks

| No | Risiko | Dampak | Mitigasi |
|---|---|---|---|
| R-001 | Data migrasi dari sistem lama tidak lengkap atau tidak konsisten | Data jadwal tidak akurat, bentrok tidak terdeteksi | Melakukan audit data sebelum migrasi, validasi berlapis |
| R-002 | Resistensi pengguna terhadap sistem baru | Adopsi pengguna rendah | Pelatihan intensif, sosialisasi, pendampingan awal |
| R-003 | Kebutuhan kustomisasi di luar wireframe | Scope creep, keterlambatan | Memegang teguh wireframe sebagai acuan utama, perubahan melalui change request formal |
| R-004 | Performa menurun seiring pertumbuhan data | Loading lambat, pengalaman pengguna buruk | Optimasi query, indexing, pagination, caching |
| R-005 | Kesalahan deteksi bentrok karena data tidak valid | Jadwal tumpang tindih tidak terdeteksi | Validasi data masukan, log audit, mekanisme pengecekan manual |
| R-006 | Kehilangan data akibat gagal hardware atau human error | Data hilang, sistem tidak berfungsi | Backup periodik, mekanisme restore, redundancy database |
| R-007 | Keterbatasan infrastruktur server | Sistem lambat atau down saat beban tinggi | Scalable architecture, load testing, monitoring |

---

# 13. Future Improvements

| No | Improvement | Deskripsi |
|---|---|---|
| FI-001 | **Penjadwalan Otomatis (Auto Scheduling)** | Sistem secara otomatis menyusun jadwal optimal berdasarkan algoritma genetika atau constraint-based scheduling |
| FI-002 | **Aplikasi Mobile** | Pengembangan aplikasi mobile native (Android/iOS) untuk akses lebih mudah |
| FI-003 | **Integrasi Sistem Akademik** | Integrasi dengan sistem KRS, sistem nilai, dan sistem absensi |
| FI-004 | **Notifikasi Real-time (Push Notification)** | Notifikasi push real-time via email, WhatsApp, atau Telegram |
| FI-005 | **Manajemen Pengguna (User Management)** | Halaman khusus untuk mengelola pengguna, role, dan permission secara detail |
| FI-006 | **QR Code Absensi** | Integrasi QR code untuk absensi perkuliahan berbasis jadwal |
| FI-007 | **AI-based Conflict Resolution** | Sistem memberikan rekomendasi solusi ketika terjadi bentrok jadwal |
| FI-008 | **Multi Language** | Dukungan multi bahasa (Indonesia, Inggris) |
| FI-009 | **Audit Trail Lengkap** | Log aktivitas detail untuk setiap perubahan data |
| FI-010 | **Integrasi Google Calendar** | Sinkronisasi jadwal dengan Google Calendar |

---

# 14. Ringkasan Modul

Berdasarkan analisis wireframe **Smart Academic Scheduling & Classroom Management System**, ditemukan **14 halaman** yang dikelompokkan ke dalam **14 modul** sebagai berikut:

| No | Modul | Halaman | Deskripsi Singkat |
|---|---|---|---|
| 1 | **Dashboard** | Dashboard | Ringkasan aktivitas akademik, statistik, grafik, dan akses cepat |
| 2 | **Academic Scheduling** | Jadwal Perkuliahan | CRUD jadwal perkuliahan dengan deteksi bentrok dan filter multi-kriteria |
| 3 | **Academic Calendar** | Kalender Akademik | Kalender event akademik tahun ajaran |
| 4 | **Exam Scheduling** | Jadwal UTS/UAS | Pengelolaan jadwal ujian tengah dan akhir semester |
| 5 | **Lecturer Schedule** | Jadwal Dosen | Jadwal mengajar personal dosen dan beban mengajar |
| 6 | **Student Schedule** | Jadwal Mahasiswa | Jadwal perkuliahan personal mahasiswa |
| 7 | **Course Management** | Manajemen Mata Kuliah | CRUD data master mata kuliah |
| 8 | **Room Management** | Manajemen Ruangan | CRUD data master ruangan dengan fasilitas |
| 9 | **Room Status** | Status Ruangan | Status penggunaan ruangan real-time |
| 10 | **Announcement** | Pengumuman | Pengelolaan pengumuman dengan target audiens |
| 11 | **Notification** | Notifikasi | Notifikasi sistem perubahan jadwal/ruangan |
| 12 | **Reporting** | Laporan | Laporan analitis perkuliahan dan penggunaan sumber daya |
| 13 | **Profile** | Profil | Pengelolaan data profil pengguna |
| 14 | **Settings** | Pengaturan | Konfigurasi global sistem |

**Catatan Tambahan:**
- Wireframe juga menampilkan **8 modal dialog** (Tambah Jadwal, Detail Jadwal, Tambah Event Kalender, Tambah Ruangan, Tambah Mata Kuliah, Buat Pengumuman, Filter Lanjutan, Loading State) dan **1 komponen Toast Notification**.
- **4 role pengguna** teridentifikasi: Super Admin, Admin Akademik, Dosen, dan Mahasiswa.
- Halaman **Login** tidak ditampilkan dalam wireframe namun diasumsikan ada sebagai gerbang autentikasi sistem.
- Total **126 Functional Requirements** (FR-001 s.d. FR-126) dan **17 Non Functional Requirements** (NFR-001 s.d. NFR-026) telah diidentifikasi.

---

*Dokumen ini disusun berdasarkan analisis wireframe `smart_academic_wireframe.html` sebagai single source of truth.*
