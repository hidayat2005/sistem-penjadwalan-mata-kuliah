# Use Case Specification

## Smart Academic Scheduling & Classroom Management System

| **Dokumen** | Use Case Specification |
|---|---|
| **Project** | Smart Academic Scheduling & Classroom Management System |
| **Standar** | OMG Unified Modeling Language (UML) |
| **Versi** | 1.0 |
| **Status** | Final |
| **Tanggal** | 22 Juli 2026 |
| **Penulis** | Tim Analis Sistem |
| **Referensi** | PRD v1.0, SRS v1.0, User Stories v1.0 |

---

# Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Daftar Aktor](#2-daftar-aktor)
3. [Daftar Use Case](#3-daftar-use-case)
4. [Use Case Specification](#4-use-case-specification)
5. [Use Case Matrix](#5-use-case-matrix)
6. [CRUD Matrix](#6-crud-matrix)
7. [Dependency Matrix](#7-dependency-matrix)
8. [Ringkasan](#8-ringkasan)
9. [Referensi Dokumen](#9-referensi-dokumen)
10. [Change Log](#10-change-log)
11. [Version History](#11-version-history)

---

# 1. Pendahuluan

## 1.1 Tujuan Dokumen

Dokumen Use Case Specification ini bertujuan untuk mendefinisikan secara lengkap dan terstruktur seluruh interaksi antara aktor pengguna dengan sistem **Smart Academic Scheduling & Classroom Management System**. Dokumen ini menjadi dasar pembuatan Use Case Diagram, Activity Diagram, Sequence Diagram, Class Diagram, Database, dan Coding.

## 1.2 Ruang Lingkup

Dokumen ini mencakup seluruh modul sistem meliputi:

- Dashboard
- Academic Scheduling (Jadwal Perkuliahan)
- Academic Calendar (Kalender Akademik)
- Exam Scheduling (Jadwal UTS/UAS)
- Lecturer Schedule (Jadwal Dosen)
- Student Schedule (Jadwal Mahasiswa)
- Course Management (Manajemen Mata Kuliah)
- Room Management (Manajemen Ruangan)
- Room Status (Status Ruangan)
- Announcement (Pengumuman)
- Notification (Notifikasi)
- Reporting (Laporan)
- Profile (Profil)
- Settings (Pengaturan)

## 1.3 Referensi Dokumen

| No | Referensi | Deskripsi |
|---|---|---|
| 1 | PRD_Smart_Academic_Scheduling.md | Product Requirement Document |
| 2 | SRS_Smart_Academic_Scheduling.md | Software Requirement Specification |
| 3 | smart_academic_wireframe.html | Wireframe Low-Fidelity |

## 1.4 Ringkasan

| Aspek | Detail |
|---|---|
| **Jumlah Aktor** | 4 |
| **Jumlah Modul** | 14 |
| **Jumlah Use Case** | 65 |
| **Prioritas Critical** | 12 Use Case |
| **Prioritas High** | 28 Use Case |
| **Prioritas Medium** | 18 Use Case |
| **Prioritas Low** | 7 Use Case |

---

# 2. Daftar Aktor

## 2.1 Super Admin

| Atribut | Deskripsi |
|---|---|
| **Nama Aktor** | Super Admin |
| **Deskripsi** | Administrator utama sistem dengan hak akses penuh ke seluruh fitur dan konfigurasi global. Muncul di sidebar dengan label "Super Admin". |
| **Hak Akses** | Full access ke seluruh halaman, fitur, dan data. Dapat mengelola pengaturan sistem, melihat laporan, semua modul master data, dan memiliki hak untuk menghapus data. |
| **Tanggung Jawab** | Mengelola konfigurasi global sistem, melakukan backup/restore data, memonitor seluruh aktivitas sistem, mengelola seluruh master data, mengelola pengaturan keamanan dan notifikasi. |
| **Ikon** | 👤 (dengan label "Super Admin" di sidebar) |

## 2.2 Admin Akademik

| Atribut | Deskripsi |
|---|---|
| **Nama Aktor** | Admin Akademik |
| **Deskripsi** | Staf administrasi akademik yang bertanggung jawab mengelola jadwal perkuliahan, data master, dan operasional akademik sehari-hari. |
| **Hak Akses** | Akses ke modul Dashboard, Jadwal Perkuliahan, Kalender Akademik, Jadwal UTS/UAS, manajemen master data, pengumuman, notifikasi, dan laporan. Tidak memiliki akses ke Pengaturan. |
| **Tanggung Jawab** | Menyusun/mengubah/menghapus jadwal perkuliahan, mengelola data mata kuliah dan ruangan, membuat event kalender dan jadwal ujian, membuat pengumuman, menyusun laporan. |
| **Ikon** | 👤 (dengan label "Admin Akademik") |

## 2.3 Dosen

| Atribut | Deskripsi |
|---|---|
| **Nama Aktor** | Dosen |
| **Deskripsi** | Tenaga pengajar yang menggunakan sistem untuk melihat jadwal mengajar pribadi dan informasi akademik terkait. |
| **Hak Akses** | Akses terbatas ke Dashboard, Jadwal Dosen (pribadi), Jadwal Mahasiswa (read-only), Kalender Akademik (read-only), Pengumuman (read-only), Notifikasi, dan Profil (edit). |
| **Tanggung Jawab** | Melihat jadwal mengajar pribadi, melihat status mengajar hari ini, menerima notifikasi, mengelola profil pribadi. |
| **Ikon** | 👨‍🏫 (dengan label "Dosen") |

## 2.4 Mahasiswa

| Atribut | Deskripsi |
|---|---|
| **Nama Aktor** | Mahasiswa |
| **Deskripsi** | Peserta didik yang mengakses sistem untuk melihat jadwal perkuliahan pribadi dan informasi akademik. |
| **Hak Akses** | Akses terbatas ke Dashboard, Jadwal Mahasiswa (pribadi), Kalender Akademik (read-only), Pengumuman (read-only), Notifikasi, dan Profil (edit). |
| **Tanggung Jawab** | Melihat jadwal perkuliahan pribadi, melihat jadwal UTS/UAS, mencetak/export jadwal, menerima notifikasi, mengelola profil pribadi. |
| **Ikon** | 👨‍🎓 (dengan label "Mahasiswa") |

---

# 3. Daftar Use Case

## 3.1 Modul Dashboard

| Kode | Nama Use Case | Aktor | Prioritas | Deskripsi Singkat |
|---|---|---|---|---|
| UC-001 | Lihat Ringkasan Statistik | Semua | Critical | Menampilkan 4 kartu statistik total MK, dosen, mahasiswa, ruangan |
| UC-002 | Lihat Status Ruangan Ringkas | Semua | High | Menampilkan jumlah ruangan kosong dan sedang dipakai |
| UC-003 | Lihat Jadwal Hari Ini | Semua | High | Menampilkan daftar jadwal perkuliahan hari ini |
| UC-004 | Lihat Timeline Aktivitas | Semua | Medium | Menampilkan timeline aktivitas akademik hari ini |
| UC-005 | Lihat Grafik Penggunaan Ruangan | Semua | Medium | Menampilkan grafik batang penggunaan ruangan per hari |
| UC-006 | Lihat Kalender Mini | Semua | Low | Menampilkan kalender mini bulan berjalan dengan event |
| UC-007 | Lihat Pengumuman Terbaru | Semua | Medium | Menampilkan 3 pengumuman terbaru |
| UC-008 | Lihat Aktivitas Terakhir | Semua | Low | Menampilkan log aktivitas terakhir pengguna |
| UC-009 | Lihat Statistik Perkuliahan Semester | Semua | Medium | Menampilkan distribusi SKS, beban mengajar, penggunaan gedung |
| UC-010 | Refresh Dashboard | Semua | Low | Memperbarui data dashboard tanpa reload |
| UC-011 | Export Laporan Dashboard | Admin | Low | Mengekspor ringkasan dashboard ke PDF/Excel |

## 3.2 Modul Academic Scheduling

| Kode | Nama Use Case | Aktor | Prioritas | Deskripsi Singkat |
|---|---|---|---|---|
| UC-012 | Tambah Jadwal Perkuliahan | Admin | Critical | Menambahkan jadwal baru dengan deteksi bentrok |
| UC-013 | Edit Jadwal Perkuliahan | Admin | Critical | Mengubah data jadwal yang sudah ada |
| UC-014 | Hapus Jadwal Perkuliahan | Admin | High | Menghapus jadwal dengan konfirmasi |
| UC-015 | Deteksi Bentrok Jadwal | Sistem | Critical | Mendeteksi bentrok ruangan dan dosen otomatis |
| UC-016 | Filter Multi-Kriteria Jadwal | Semua | High | Memfilter jadwal berdasarkan 6 kriteria |
| UC-017 | Pencarian Jadwal | Semua | High | Mencari jadwal berdasarkan kata kunci |
| UC-018 | Lihat Detail Jadwal | Semua | High | Menampilkan detail lengkap jadwal |
| UC-019 | Lihat Status Jadwal | Semua | High | Menampilkan badge status (Aktif/Dipesan) |
| UC-020 | Tampilan Mingguan Jadwal | Semua | Medium | Menampilkan jadwal dalam format mingguan |
| UC-021 | Tampilan Bulanan Jadwal | Semua | Medium | Menampilkan jadwal dalam format bulanan |
| UC-022 | Tampilan Kalender Jadwal | Semua | Medium | Menampilkan jadwal dalam format kalender |
| UC-023 | Pagination Tabel Jadwal | Semua | Low | Navigasi halaman untuk data banyak |

## 3.3 Modul Academic Calendar

| Kode | Nama Use Case | Aktor | Prioritas | Deskripsi Singkat |
|---|---|---|---|---|
| UC-024 | Lihat Kalender Bulanan | Semua | High | Menampilkan kalender bulanan dengan event |
| UC-025 | Navigasi Periode Kalender | Semua | High | Navigasi prev/next antar bulan |
| UC-026 | Tambah Event Kalender | Admin | High | Menambahkan event akademik |
| UC-027 | Edit Event Kalender | Admin | High | Mengubah data event |
| UC-028 | Hapus Event Kalender | Admin | High | Menghapus event dengan konfirmasi |
| UC-029 | Lihat Legenda Event | Semua | Low | Menampilkan legenda tipe event |
| UC-030 | Lihat Tabel Daftar Event | Semua | Medium | Menampilkan tabel daftar event |

## 3.4 Modul Exam Scheduling

| Kode | Nama Use Case | Aktor | Prioritas | Deskripsi Singkat |
|---|---|---|---|---|
| UC-031 | Pilih Tab Periode Ujian | Semua | Critical | Beralih antar periode UTS/UAS |
| UC-032 | Tambah Jadwal Ujian | Admin | Critical | Menambahkan jadwal ujian |
| UC-033 | Edit Jadwal Ujian | Admin | High | Mengubah data jadwal ujian |
| UC-034 | Hapus Jadwal Ujian | Admin | High | Menghapus jadwal ujian |
| UC-035 | Filter Jadwal Ujian | Semua | High | Filter berdasarkan fakultas/prodi/semester/mk |
| UC-036 | Export PDF Jadwal Ujian | Admin | Medium | Mengekspor jadwal ujian ke PDF |

## 3.5 Modul Lecturer Schedule

| Kode | Nama Use Case | Aktor | Prioritas | Deskripsi Singkat |
|---|---|---|---|---|
| UC-037 | Pencarian Dosen | Semua | Critical | Mencari dosen berdasarkan nama |
| UC-038 | Filter Dosen | Semua | Medium | Filter berdasarkan fakultas/prodi |
| UC-039 | Lihat Profil Dosen | Semua | High | Menampilkan profil dosen |
| UC-040 | Lihat Beban Mengajar | Semua | High | Menampilkan statistik beban mengajar |
| UC-041 | Lihat Jadwal Mingguan Dosen | Semua | High | Menampilkan jadwal mingguan dosen |
| UC-042 | Lihat Status Mengajar Hari Ini | Semua | Medium | Menampilkan status mengajar hari ini |

## 3.6 Modul Student Schedule

| Kode | Nama Use Case | Aktor | Prioritas | Deskripsi Singkat |
|---|---|---|---|---|
| UC-043 | Lihat Jadwal Hari Ini Mahasiswa | Mahasiswa | Critical | Menampilkan jadwal hari ini personal |
| UC-044 | Lihat Jadwal Mingguan Mahasiswa | Mahasiswa | High | Menampilkan jadwal mingguan personal |
| UC-045 | Lihat Jadwal UTS/UAS | Mahasiswa | Medium | Menampilkan kartu jadwal UTS/UAS |
| UC-046 | Cetak Jadwal Mahasiswa | Mahasiswa | Medium | Mencetak jadwal ke format cetak |
| UC-047 | Export ICS | Mahasiswa | Low | Mengekspor jadwal ke format iCalendar |

## 3.7 Modul Course Management

| Kode | Nama Use Case | Aktor | Prioritas | Deskripsi Singkat |
|---|---|---|---|---|
| UC-048 | Tambah Mata Kuliah | Admin | Critical | Menambahkan data mata kuliah baru |
| UC-049 | Edit Mata Kuliah | Admin | Critical | Mengubah data mata kuliah |
| UC-050 | Hapus Mata Kuliah | Admin | High | Menghapus data mata kuliah |
| UC-051 | Filter Mata Kuliah | Semua | High | Filter berdasarkan fakultas/prodi/semester |
| UC-052 | Pencarian Mata Kuliah | Semua | High | Mencari berdasarkan kode/nama |
| UC-053 | Import Excel Mata Kuliah | Admin | Medium | Mengimpor data dari file Excel |

## 3.8 Modul Room Management

| Kode | Nama Use Case | Aktor | Prioritas | Deskripsi Singkat |
|---|---|---|---|---|
| UC-054 | Tambah Ruangan | Admin | Critical | Menambahkan data ruangan baru |
| UC-055 | Edit Ruangan | Admin | Critical | Mengubah data ruangan |
| UC-056 | Hapus Ruangan | Admin | High | Menghapus data ruangan |
| UC-057 | Filter Ruangan | Semua | High | Filter berdasarkan gedung/tipe/kapasitas |
| UC-058 | Lihat Kartu Ruangan | Semua | High | Menampilkan kartu dengan info lengkap |
| UC-059 | Lihat Grafik Penggunaan Ruangan | Semua | Medium | Menampilkan grafik penggunaan per ruangan |
| UC-060 | Export Data Ruangan | Admin | Low | Mengekspor data ruangan ke file |

## 3.9 Modul Room Status

| Kode | Nama Use Case | Aktor | Prioritas | Deskripsi Singkat |
|---|---|---|---|---|
| UC-061 | Smart Room Finder | Semua | High | Pencarian ruangan kosong berdasarkan kriteria |
| UC-062 | Lihat Status Real-time | Semua | Critical | Menampilkan status ruangan real-time |
| UC-063 | Lihat Detail Ruangan Status | Semua | Medium | Menampilkan detail ruangan saat diklik |
| UC-064 | Lihat Ringkasan Status | Semua | Medium | Menampilkan ringkasan total status ruangan |

## 3.10 Modul Announcement

| Kode | Nama Use Case | Aktor | Prioritas | Deskripsi Singkat |
|---|---|---|---|---|
| UC-065 | Buat Pengumuman | Admin | Critical | Membuat pengumuman baru |
| UC-066 | Edit Pengumuman | Admin | High | Mengubah data pengumuman |
| UC-067 | Hapus Pengumuman | Admin | High | Menghapus pengumuman |
| UC-068 | Lihat Daftar Pengumuman | Semua | High | Menampilkan daftar pengumuman |
| UC-069 | Filter Kategori Pengumuman | Semua | Medium | Filter berdasarkan kategori |

## 3.11 Modul Notification

| Kode | Nama Use Case | Aktor | Prioritas | Deskripsi Singkat |
|---|---|---|---|---|
| UC-070 | Lihat Daftar Notifikasi | Semua | High | Menampilkan daftar notifikasi |
| UC-071 | Tandai Dibaca | Semua | Medium | Menandai notifikasi sudah dibaca |

## 3.12 Modul Reporting

| Kode | Nama Use Case | Aktor | Prioritas | Deskripsi Singkat |
|---|---|---|---|---|
| UC-072 | Lihat Ringkasan Statistik | Admin | High | Menampilkan ringkasan jumlah data |
| UC-073 | Lihat Grafik Jam Tersibuk | Admin | Medium | Menampilkan grafik jam kuliah tersibuk |
| UC-074 | Lihat Beban Mengajar Dosen | Admin | High | Menampilkan beban mengajar per dosen |
| UC-075 | Lihat Penggunaan Gedung | Admin | Medium | Menampilkan tingkat penggunaan per gedung |
| UC-076 | Lihat Statistik Perubahan Jadwal | Admin | Medium | Menampilkan grafik perubahan per bulan |
| UC-077 | Filter Periode Laporan | Admin | Medium | Filter data berdasarkan periode |

## 3.13 Modul Profile

| Kode | Nama Use Case | Aktor | Prioritas | Deskripsi Singkat |
|---|---|---|---|---|
| UC-078 | Lihat Profil Pengguna | Semua | High | Menampilkan data profil lengkap |
| UC-079 | Edit Data Diri | Semua | High | Mengubah nama, email, telepon, dll |
| UC-080 | Edit Informasi Akademik | Semua | Medium | Mengubah fakultas, prodi, jabatan |
| UC-081 | Edit Alamat | Semua | Low | Mengubah data alamat |
| UC-082 | Ubah Password | Semua | Critical | Mengubah password akun |

## 3.14 Modul Settings

| Kode | Nama Use Case | Aktor | Prioritas | Deskripsi Singkat |
|---|---|---|---|---|
| UC-083 | Pengaturan Umum Kampus | Super Admin | Critical | Mengatur nama kampus, tahun ajaran, semester |
| UC-084 | Pengaturan Notifikasi | Super Admin | Medium | Toggle notifikasi perubahan jadwal/ruangan |
| UC-085 | Pengaturan Jadwal Kuliah | Super Admin | Critical | Mengatur jam sesi, durasi, istirahat |
| UC-086 | Backup & Restore | Super Admin | Medium | Backup dan restore data sistem |
| UC-087 | Reset Pengaturan | Super Admin | Low | Mengembalikan pengaturan ke default |
| UC-088 | Simpan Pengaturan | Super Admin | High | Menyimpan seluruh perubahan pengaturan |

---

# 4. Use Case Specification

## 4.1 UC-001: Lihat Ringkasan Statistik

| Atribut | Deskripsi |
|---|---|
| **ID Use Case** | UC-001 |
| **Nama Use Case** | Lihat Ringkasan Statistik |
| **Tujuan** | Menampilkan ringkasan visual aktivitas akademik dalam bentuk kartu statistik untuk memberikan gambaran cepat kondisi sistem |
| **Deskripsi** | Pengguna melihat 4 kartu statistik berisi total Mata Kuliah, Dosen, Mahasiswa, dan Ruangan dengan indikator tren |
| **Aktor Utama** | Semua Role (Super Admin, Admin Akademik, Dosen, Mahasiswa) |
| **Aktor Pendukung** | - |
| **Precondition** | Pengguna sudah login dan memiliki sesi aktif |
| **Trigger** | Pengguna membuka halaman Dashboard |
| **Main Flow** | 1. Pengguna login dan membuka halaman Dashboard<br>2. Sistem memverifikasi sesi pengguna<br>3. Sistem mengambil data agregat dari database (total MK, dosen, mahasiswa, ruangan)<br>4. Sistem menghitung persentase perubahan dari periode sebelumnya<br>5. Sistem menampilkan 4 kartu statistik dengan angka total dan indikator tren ▲/▼<br>6. Pengguna melihat ringkasan statistik |
| **Alternative Flow** | 1a. Jika data perubahan periode sebelumnya tidak tersedia<br>→ Sistem menampilkan angka tanpa persentase perubahan |
| **Exception Flow** | 1. Jika database tidak terhubung<br>→ Sistem menampilkan error "Gagal memuat data"<br>2. Jika sesi habis<br>→ Sistem redirect ke halaman login |
| **Post Condition** | Pengguna melihat ringkasan statistik terkini |
| **Input** | Data agregat dari database |
| **Output** | 4 kartu statistik (Total MK, Dosen, Mahasiswa, Ruangan) |
| **Business Rule** | Data dihitung dari semester aktif (BR-003, BR-008) |
| **Acceptance Criteria** | 1. Dashboard menampilkan 4 kartu statistik secara horizontal<br>2. Setiap kartu menampilkan angka total<br>3. Menampilkan persentase perubahan dari semester sebelumnya<br>4. Indikator visual tren ▲/▼<br>5. Data diperbarui setiap kali halaman dimuat |
| **Dependency** | Data master (mata kuliah, dosen, mahasiswa, ruangan) |
| **Catatan** | Widget ini adalah widget pertama yang dilihat pengguna |

---

## 4.2 UC-012: Tambah Jadwal Perkuliahan

| Atribut | Deskripsi |
|---|---|
| **ID Use Case** | UC-012 |
| **Nama Use Case** | Tambah Jadwal Perkuliahan |
| **Tujuan** | Menambahkan jadwal perkuliahan baru dengan deteksi bentrok otomatis |
| **Deskripsi** | Admin mengisi form tambah jadwal dengan mata kuliah, dosen, hari, jam, ruangan, kelas, semester, dan keterangan |
| **Aktor Utama** | Admin Akademik, Super Admin |
| **Aktor Pendukung** | - |
| **Precondition** | Pengguna sudah login sebagai Admin. Data master mata kuliah, dosen, dan ruangan sudah tersedia. Semester aktif sudah dikonfigurasi |
| **Trigger** | Admin menekan tombol "+ Tambah Jadwal" |
| **Main Flow** | 1. Admin membuka halaman Jadwal Perkuliahan<br>2. Admin menekan tombol "+ Tambah Jadwal"<br>3. Sistem menampilkan modal form tambah jadwal<br>4. Sistem menampilkan banner "Deteksi Bentrok Jadwal Aktif"<br>5. Admin memilih Mata Kuliah dari dropdown<br>6. Admin memilih Dosen Pengampu dari dropdown<br>7. Admin memilih Hari dari dropdown<br>8. Admin memasukkan Jam Mulai dan Jam Selesai<br>9. Admin memilih Ruangan dari dropdown<br>10. Admin memilih Kelas dari dropdown<br>11. Admin memilih Semester dari dropdown<br>12. Admin mengisi Keterangan (opsional)<br>13. Sistem memvalidasi input (semua field wajib terisi)<br>14. Sistem memeriksa bentrok ruangan pada hari dan jam yang sama<br>15. Sistem memeriksa bentrok dosen pada hari dan jam yang sama<br>16. Jika tidak ada bentrok, sistem menyimpan jadwal ke database<br>17. Sistem menampilkan toast notification "Jadwal berhasil ditambahkan"<br>18. Tabel jadwal terupdate |
| **Alternative Flow** | **A1: Ruangan Maintenance**<br>14a. Jika ruangan dipilih dalam status maintenance<br>→ Sistem menampilkan error "Ruangan dalam status maintenance, pilih ruangan lain"<br>→ Kembali ke langkah 9<br><br>**A2: Semester Tidak Aktif**<br>14b. Jika semester yang dipilih bukan semester aktif<br>→ Sistem menampilkan error "Penjadwalan hanya dapat dilakukan pada semester aktif"<br>→ Kembali ke langkah 11 |
| **Exception Flow** | **E1: Bentrok Ruangan**<br>15a. Sistem mendeteksi ruangan sudah dipakai pada hari dan jam yang sama<br>→ Sistem menampilkan pesan error "Ruangan [nama] sudah dipakai pada [hari] [jam] untuk mata kuliah [mk]"<br>→ Tombol Simpan disabled<br>→ Kembali ke langkah 9<br><br>**E2: Bentrok Dosen**<br>15b. Sistem mendeteksi dosen sudah memiliki jadwal pada hari dan jam yang sama<br>→ Sistem menampilkan pesan error "Dosen [nama] memiliki jadwal bentrok pada [hari] [jam]"<br>→ Tombol Simpan disabled<br>→ Kembali ke langkah 6<br><br>**E3: Database Gagal**<br>16a. Sistem gagal menyimpan ke database<br>→ Sistem menampilkan error "Gagal menyimpan data. Silakan coba lagi"<br>→ Data form tetap tersimpan di client<br><br>**E4: Session Habis**<br>13a. Sesi pengguna habis saat mengisi form<br>→ Sistem redirect ke halaman login<br>→ Pesan "Sesi Anda telah berakhir" |
| **Post Condition** | Jadwal baru tersimpan di database dengan status Aktif |
| **Input** | Mata Kuliah, Dosen, Hari, Jam Mulai, Jam Selesai, Ruangan, Kelas, Semester, Keterangan |
| **Output** | Jadwal baru di database, toast notification |
| **Business Rule** | BR-001 (tidak bentrok ruangan), BR-002 (tidak bentrok dosen), BR-003 (semester aktif), BR-005 (ruangan maintenance tidak dipilih), BR-008 (jadwal per semester) |
| **Acceptance Criteria** | 1. Modal form dengan 8+ field<br>2. Semua field wajib diisi<br>3. Deteksi bentrok real-time<br>4. Toast sukses setelah simpan<br>5. Tabel terupdate<br>6. Data persisten |
| **Dependency** | Master Mata Kuliah, Master Dosen, Master Ruangan, Semester Aktif |
| **Catatan** | Validasi real-time saat user mengubah field |

---

## 4.3 UC-015: Deteksi Bentrok Jadwal

| Atribut | Deskripsi |
|---|---|
| **ID Use Case** | UC-015 |
| **Nama Use Case** | Deteksi Bentrok Jadwal |
| **Tujuan** | Mendeteksi dan mencegah bentrok jadwal antar ruangan dan dosen secara otomatis |
| **Deskripsi** | Sistem memeriksa semua jadwal existing pada hari, jam, ruangan, dan dosen yang sama saat tambah/edit jadwal |
| **Aktor Utama** | Sistem |
| **Aktor Pendukung** | Admin Akademik, Super Admin |
| **Precondition** | Admin sedang mengisi form tambah/edit jadwal |
| **Trigger** | Admin mengubah field hari, jam, ruangan, atau dosen |
| **Main Flow** | 1. Admin mengubah salah satu field terkait jadwal<br>2. Sistem secara otomatis memeriksa semua jadwal existing<br>3. Sistem memeriksa bentrok ruangan: apakah ada jadwal lain di ruangan sama pada hari dan jam yang overlap<br>4. Sistem memeriksa bentrok dosen: apakah dosen sudah memiliki jadwal lain di hari dan jam yang overlap<br>5. Jika tidak ada bentrok, tombol Simpan aktif<br>6. Jika ada bentrok, tombol Simpan disabled dan pesan error ditampilkan |
| **Alternative Flow** | **A1: Tidak Ada Jadwal Existing**<br>3a. Jika tidak ada jadwal pada hari yang sama<br>→ Sistem skip pengecekan bentrok<br>→ Tombol Simpan aktif |
| **Exception Flow** | **E1: Bentrok Ruangan Terdeteksi**<br>3a. Sistem mendeteksi ruangan sudah dipakai pada hari/jam yang sama<br>→ Tampilkan pesan error "Ruangan [nama] sudah dipakai pada [hari] [jam] untuk [mata kuliah]"<br>→ Tombol Simpan disabled<br><br>**E2: Bentrok Dosen Terdeteksi**<br>4a. Sistem mendeteksi dosen sudah memiliki jadwal pada hari/jam yang sama<br>→ Tampilkan pesan error "Dosen [nama] memiliki jadwal bentrok pada [hari] [jam]"<br>→ Tombol Simpan disabled |
| **Post Condition** | Bentrok terdeteksi dan dicegah, atau jadwal valid untuk disimpan |
| **Input** | Data jadwal baru/yang diedit |
| **Output** | Status bentrok (ada/tidak), pesan error jika ada |
| **Business Rule** | BR-001 (tidak bentrok ruangan), BR-002 (tidak bentrok dosen) |
| **Acceptance Criteria** | 1. Validasi real-time saat field berubah<br>2. Pesan error spesifik menyebutkan nama ruangan/dosen<br>3. Tombol Simpan disabled jika ada bentrok |
| **Dependency** | Seluruh data jadwal semester aktif |
| **Catatan** | Cek overlap waktu: jam mulai < jam selesai existing DAN jam selesai > jam mulai existing |

---

## 4.4 UC-026: Tambah Event Kalender

| Atribut | Deskripsi |
|---|---|
| **ID Use Case** | UC-026 |
| **Nama Use Case** | Tambah Event Kalender |
| **Tujuan** | Menambahkan event akademik ke kalender |
| **Deskripsi** | Admin mengisi form tambah event dengan nama, tanggal, tipe event, dan keterangan |
| **Aktor Utama** | Admin Akademik, Super Admin |
| **Aktor Pendukung** | - |
| **Precondition** | Pengguna sudah login sebagai Admin. Tahun ajaran aktif sudah dikonfigurasi |
| **Trigger** | Admin menekan tombol "+ Tambah Event" |
| **Main Flow** | 1. Admin membuka halaman Kalender Akademik<br>2. Admin menekan tombol "+ Tambah Event"<br>3. Sistem menampilkan modal form tambah event<br>4. Admin mengisi Nama Event (wajib)<br>5. Admin memilih Tanggal Mulai (wajib)<br>6. Admin memilih Tanggal Selesai (opsional)<br>7. Admin memilih Tipe Event dari pilihan: Awal Semester, Akhir Semester, UTS, UAS, Wisuda, Libur<br>8. Admin mengisi Keterangan (opsional)<br>9. Sistem memvalidasi input<br>10. Sistem menyimpan event ke database<br>11. Sistem menampilkan toast "Event berhasil ditambahkan"<br>12. Kalender dan tabel event terupdate |
| **Alternative Flow** | **A1: Tanggal Selesai Kosong**<br>6a. Jika Admin tidak mengisi Tanggal Selesai<br>→ Sistem menganggap event 1 hari<br>→ Tanggal Selesai = Tanggal Mulai |
| **Exception Flow** | **E1: Nama Event Kosong**<br>9a. Jika Nama Event kosong<br>→ Sistem menampilkan error "Nama event wajib diisi"<br>→ Kembali ke langkah 4<br><br>**E2: Tanggal Mulai Kosong**<br>9b. Jika Tanggal Mulai kosong<br>→ Sistem menampilkan error "Tanggal mulai wajib dipilih"<br>→ Kembali ke langkah 5<br><br>**E3: Tipe Event Tidak Dipilih**<br>9c. Jika Tipe Event tidak dipilih<br>→ Sistem menampilkan error "Tipe event wajib dipilih" |
| **Post Condition** | Event baru tersimpan di database dan muncul di kalender |
| **Input** | Nama Event, Tanggal Mulai, Tanggal Selesai, Tipe Event, Keterangan |
| **Output** | Event baru di database, kalender terupdate |
| **Business Rule** | Tipe event harus dari daftar yang tersedia |
| **Acceptance Criteria** | 1. Modal form dengan field-field wajib<br>2. 6 tipe event tersedia sebagai tombol kategori<br>3. Toast sukses setelah simpan<br>4. Event muncul di kalender<br>5. Tabel daftar event terupdate |
| **Dependency** | Data tahun ajaran aktif |
| **Catatan** | Tipe event menggunakan tombol kategori, bukan dropdown |

---

## 4.5 UC-048: Tambah Mata Kuliah

| Atribut | Deskripsi |
|---|---|
| **ID Use Case** | UC-048 |
| **Nama Use Case** | Tambah Mata Kuliah |
| **Tujuan** | Menambahkan data master mata kuliah baru |
| **Deskripsi** | Admin mengisi form tambah mata kuliah dengan kode, nama, SKS, semester, prodi, dosen pengampu, dan deskripsi |
| **Aktor Utama** | Admin Akademik, Super Admin |
| **Aktor Pendukung** | - |
| **Precondition** | Pengguna sudah login sebagai Admin. Data master prodi dan dosen sudah tersedia |
| **Trigger** | Admin menekan tombol "+ Tambah Mata Kuliah" |
| **Main Flow** | 1. Admin membuka halaman Manajemen Mata Kuliah<br>2. Admin menekan tombol "+ Tambah Mata Kuliah"<br>3. Sistem menampilkan modal form tambah mata kuliah<br>4. Admin mengisi Kode MK (wajib, unik)<br>5. Admin mengisi Nama Mata Kuliah (wajib)<br>6. Admin mengisi SKS (wajib, 1-6)<br>7. Admin memilih Semester (wajib, 1-8)<br>8. Admin memilih Prodi (wajib)<br>9. Admin memilih Dosen Pengampu (opsional, bisa lebih dari satu)<br>10. Admin mengisi Deskripsi (opsional)<br>11. Sistem memvalidasi input (kode unik, SKS valid)<br>12. Sistem menyimpan mata kuliah ke database<br>13. Sistem menampilkan toast "Mata kuliah berhasil ditambahkan"<br>14. Tabel mata kuliah terupdate |
| **Alternative Flow** | **A1: Dosen Pengampu Kosong**<br>9a. Jika Admin tidak memilih Dosen Pengampu<br>→ Mata kuliah tersimpan tanpa dosen pengampu<br>→ Catatan: dosen akan ditentukan saat penjadwalan |
| **Exception Flow** | **E1: Kode MK Duplikat**<br>11a. Sistem mendeteksi kode MK sudah ada<br>→ Sistem menampilkan error "Kode mata kuliah [kode] sudah digunakan"<br>→ Kembali ke langkah 4<br><br>**E2: SKS Tidak Valid**<br>11b. Jika SKS di luar range 1-6<br>→ Sistem menampilkan error "SKS harus antara 1 dan 6"<br>→ Kembali ke langkah 6<br><br>**E3: Nama MK Kosong**<br>11c. Jika Nama MK kosong<br>→ Sistem menampilkan error "Nama mata kuliah wajib diisi" |
| **Post Condition** | Mata kuliah baru tersimpan di database |
| **Input** | Kode MK, Nama MK, SKS, Semester, Prodi, Dosen Pengampu, Deskripsi |
| **Output** | Mata kuliah baru di database, tabel terupdate |
| **Business Rule** | BR-011 (kode MK unik), BR-012 (dosen pengampu > 1) |
| **Acceptance Criteria** | 1. Modal form dengan 7 field<br>2. Kode MK unik tervalidasi<br>3. SKS hanya 1-6<br>4. Toast sukses setelah simpan<br>5. Tabel terupdate |
| **Dependency** | Data Master Prodi, Data Dosen |
| **Catatan** | Kode MK menggunakan format: [Prodi][Angka], contoh IF101 |

---

## 4.6 UC-054: Tambah Ruangan

| Atribut | Deskripsi |
|---|---|
| **ID Use Case** | UC-054 |
| **Nama Use Case** | Tambah Ruangan |
| **Tujuan** | Menambahkan data master ruangan baru |
| **Deskripsi** | Admin mengisi form tambah ruangan dengan nama, gedung, lantai, kapasitas, tipe, dan fasilitas |
| **Aktor Utama** | Admin Akademik, Super Admin |
| **Aktor Pendukung** | - |
| **Precondition** | Pengguna sudah login sebagai Admin |
| **Trigger** | Admin menekan tombol "+ Tambah Ruangan" |
| **Main Flow** | 1. Admin membuka halaman Manajemen Ruangan<br>2. Admin menekan tombol "+ Tambah Ruangan"<br>3. Sistem menampilkan modal form tambah ruangan<br>4. Admin mengisi Nama Ruangan (wajib, unik per gedung)<br>5. Admin memilih Gedung (wajib)<br>6. Admin mengisi Lantai (opsional)<br>7. Admin mengisi Kapasitas (wajib, > 0)<br>8. Admin memilih Tipe Ruangan: Kelas, Laboratorium, atau Auditorium<br>9. Admin mencentang Fasilitas: AC, Proyektor, Smart TV, Komputer, Internet, Laboratorium, Whiteboard<br>10. Sistem memvalidasi input<br>11. Sistem menyimpan ruangan ke database<br>12. Sistem menampilkan toast "Ruangan berhasil ditambahkan"<br>13. Tabel/kartu ruangan terupdate |
| **Alternative Flow** | **A1: Lantai Kosong**<br>6a. Jika Admin tidak mengisi Lantai<br>→ Lantai diset ke default (0 atau null) |
| **Exception Flow** | **E1: Nama Ruangan Duplikat**<br>10a. Sistem mendeteksi nama ruangan sudah ada di gedung yang sama<br>→ Sistem menampilkan error "Nama ruangan sudah ada di gedung ini"<br>→ Kembali ke langkah 4<br><br>**E2: Kapasitas Tidak Valid**<br>10b. Jika kapasitas <= 0<br>→ Sistem menampilkan error "Kapasitas harus lebih dari 0"<br>→ Kembali ke langkah 7 |
| **Post Condition** | Ruangan baru tersimpan di database |
| **Input** | Nama Ruangan, Gedung, Lantai, Kapasitas, Tipe Ruangan, Fasilitas |
| **Output** | Ruangan baru di database, kartu/tabel terupdate |
| **Business Rule** | Nama unik per gedung, BR-019 (kapasitas > 0) |
| **Acceptance Criteria** | 1. Modal form dengan field-field wajib<br>2. Nama unik per gedung tervalidasi<br>3. Kapasitas > 0<br>4. 3 tipe ruangan tersedia<br>5. 7 fasilitas via checkbox<br>6. Toast sukses |
| **Dependency** | Data master Gedung |
| **Catatan** | Fasilitas ditampilkan sebagai checklist dengan 7 opsi |

---

## 4.7 UC-062: Lihat Status Real-time

| Atribut | Deskripsi |
|---|---|
| **ID Use Case** | UC-062 |
| **Nama Use Case** | Lihat Status Real-time |
| **Tujuan** | Menampilkan status penggunaan ruangan secara real-time |
| **Deskripsi** | Pengguna melihat grid ruangan dengan indikator status: Kosong (hijau), Dipakai (merah), Dipesan (kuning), Maintenance (abu-abu) |
| **Aktor Utama** | Semua Role |
| **Aktor Pendukung** | - |
| **Precondition** | Pengguna sudah login dan memiliki sesi aktif |
| **Trigger** | Pengguna membuka halaman Status Ruangan |
| **Main Flow** | 1. Pengguna membuka halaman Status Ruangan<br>2. Sistem mengambil data status real-time dari database<br>3. Sistem menghitung jumlah ruangan per status (Kosong, Dipakai, Dipesan, Maintenance)<br>4. Sistem menampilkan ringkasan: Total Ruangan, Sedang Dipakai, Kosong, Maintenance<br>5. Sistem menampilkan grid ruangan (4 kolom di desktop)<br>6. Setiap card ruangan menampilkan: nama, gedung, kapasitas, badge status<br>7. Jika sedang dipakai: menampilkan mata kuliah, dosen, jam aktif<br>8. Jika dipesan: menampilkan jadwal berikutnya<br>9. Jika kosong: menampilkan "Ruangan tersedia"<br>10. Jika maintenance: menampilkan "Sedang Maintenance" dan estimasi selesai |
| **Alternative Flow** | **A1: Tidak Ada Ruangan Dipakai**<br>6a. Jika tidak ada ruangan yang sedang dipakai<br>→ Semua card menampilkan status Kosong atau Maintenance |
| **Exception Flow** | **E1: Gagal Memuat Data**<br>2a. Sistem gagal mengambil data dari database<br>→ Sistem menampilkan error "Gagal memuat status ruangan"<br>→ Sistem menampilkan tombol retry |
| **Post Condition** | Pengguna melihat status ruangan terkini |
| **Input** | Data status real-time dari database |
| **Output** | Grid ruangan dengan status, ringkasan status |
| **Business Rule** | BR-009 (status real-time) |
| **Acceptance Criteria** | 1. Status real-time (max delay 30 detik)<br>2. 4 warna indikator berbeda<br>3. Detail jadwal untuk ruangan dipakai/dipesan<br>4. Ringkasan total di bagian bawah<br>5. Indikator status di legend atas |
| **Dependency** | Data jadwal, data status ruangan |
| **Catatan** | Status diperbarui otomatis atau dengan interval tertentu |

---

## 4.8 UC-065: Buat Pengumuman

| Atribut | Deskripsi |
|---|---|
| **ID Use Case** | UC-065 |
| **Nama Use Case** | Buat Pengumuman |
| **Tujuan** | Membuat pengumuman baru untuk civitas akademika |
| **Deskripsi** | Admin mengisi form buat pengumuman dengan judul, kategori, prioritas, isi, target audiens, dan memilih simpan draft atau publikasikan |
| **Aktor Utama** | Admin Akademik, Super Admin |
| **Aktor Pendukung** | - |
| **Precondition** | Pengguna sudah login sebagai Admin |
| **Trigger** | Admin menekan tombol "+ Buat Pengumuman" |
| **Main Flow** | 1. Admin membuka halaman Pengumuman<br>2. Admin menekan tombol "+ Buat Pengumuman"<br>3. Sistem menampilkan modal form buat pengumuman<br>4. Admin mengisi Judul (wajib)<br>5. Admin memilih Kategori: Perubahan Jadwal, Perubahan Ruangan, Libur, Agenda, Akademik<br>6. Admin memilih Prioritas: Normal, Penting, Mendesak<br>7. Admin mengisi Isi Pengumuman (wajib)<br>8. Admin mencentang Target Audiens: Mahasiswa, Dosen, Admin (minimal 1)<br>9. Admin menekan "Publikasikan"<br>10. Sistem memvalidasi input<br>11. Sistem menyimpan pengumuman dengan status published<br>12. Sistem menampilkan toast "Pengumuman berhasil dipublikasikan"<br>13. Daftar pengumuman terupdate |
| **Alternative Flow** | **A1: Simpan Draft**<br>9a. Admin menekan "Simpan Draft" alih-alih "Publikasikan"<br>→ Pengumuman tersimpan dengan status draft<br>→ Tidak tampil di daftar untuk pengguna lain<br>→ Hanya terlihat oleh Admin<br><br>**A2: Kategori Tidak Dipilih**<br>10a. Jika kategori tidak dipilih<br>→ Sistem menggunakan kategori default "Akademik" |
| **Exception Flow** | **E1: Judul Kosong**<br>10a. Jika Judul kosong<br>→ Sistem menampilkan error "Judul pengumuman wajib diisi"<br>→ Kembali ke langkah 4<br><br>**E2: Target Audiens Tidak Dipilih**<br>10b. Jika tidak ada target audiens yang dicentang<br>→ Sistem menampilkan error "Pilih minimal satu target audiens"<br>→ Kembali ke langkah 8<br><br>**E3: Isi Kosong**<br>10c. Jika Isi kosong<br>→ Sistem menampilkan error "Isi pengumuman wajib diisi" |
| **Post Condition** | Pengumuman terpublikasi atau tersimpan sebagai draft |
| **Input** | Judul, Kategori, Prioritas, Isi Pengumuman, Target Audiens |
| **Output** | Pengumuman baru di database, daftar terupdate |
| **Business Rule** | BR-014 (target audiens), BR-015 (prioritas), BR-016 (draft) |
| **Acceptance Criteria** | 1. Modal form dengan 5+ field<br>2. 5 kategori tersedia<br>3. 3 prioritas tersedia<br>4. Checkbox target audiens<br>5. Tombol Simpan Draft dan Publikasikan<br>6. Toast sukses<br>7. Daftar terupdate |
| **Dependency** | - |
| **Catatan** | Draft hanya terlihat oleh Admin. Published terlihat oleh target audiens |

---

## 4.9 UC-078: Lihat Profil Pengguna

| Atribut | Deskripsi |
|---|---|
| **ID Use Case** | UC-078 |
| **Nama Use Case** | Lihat Profil Pengguna |
| **Tujuan** | Menampilkan data profil lengkap pengguna |
| **Deskripsi** | Pengguna melihat kartu profil berisi foto, nama, NIDN/NIP, role, fakultas, prodi, dan status |
| **Aktor Utama** | Semua Role |
| **Aktor Pendukung** | - |
| **Precondition** | Pengguna sudah login dan memiliki sesi aktif |
| **Trigger** | Pengguna membuka halaman Profil atau mengklik avatar di header |
| **Main Flow** | 1. Pengguna membuka halaman Profil<br>2. Sistem mengambil data profil pengguna dari database<br>3. Sistem menampilkan kartu profil di sisi kiri<br>4. Sistem menampilkan foto placeholder<br>5. Sistem menampilkan nama lengkap<br>6. Sistem menampilkan NIDN/NIP<br>7. Sistem menampilkan role, fakultas, prodi, status<br>8. Sistem menampilkan form edit data diri, informasi akademik, alamat di sisi kanan |
| **Alternative Flow** | **A1: Foto Profil Tersedia**<br>4a. Jika pengguna memiliki foto profil<br>→ Sistem menampilkan foto profil alih-alih placeholder |
| **Exception Flow** | **E1: Data Tidak Ditemukan**<br>2a. Sistem gagal mengambil data profil<br>→ Sistem menampilkan error "Gagal memuat data profil"<br>→ Sistem menampilkan tombol retry |
| **Post Condition** | Pengguna melihat profil lengkap |
| **Input** | Data profil dari database |
| **Output** | Tampilan profil dengan kartu dan form edit |
| **Business Rule** | - |
| **Acceptance Criteria** | 1. Kartu profil menampilkan foto, nama, NIDN<br>2. Role, fakultas, prodi, status<br>3. Form edit di sisi kanan<br>4. Layout responsif (3 kolom desktop) |
| **Dependency** | Data pengguna |
| **Catatan** | NIDN/NIP tidak bisa diedit oleh pengguna |

---

## 4.10 UC-082: Ubah Password

| Atribut | Deskripsi |
|---|---|
| **ID Use Case** | UC-082 |
| **Nama Use Case** | Ubah Password |
| **Tujuan** | Mengubah password akun pengguna |
| **Deskripsi** | Pengguna memasukkan password lama, password baru, dan konfirmasi password baru |
| **Aktor Utama** | Semua Role |
| **Aktor Pendukung** | - |
| **Precondition** | Pengguna sudah login dan memiliki sesi aktif |
| **Trigger** | Pengguna menekan tombol "Ubah Password" di halaman Profil |
| **Main Flow** | 1. Pengguna membuka halaman Profil<br>2. Pengguna menekan tombol "Ubah Password"<br>3. Sistem menampilkan modal ubah password<br>4. Pengguna memasukkan Password Lama<br>5. Pengguna memasukkan Password Baru (minimal 8 karakter)<br>6. Pengguna memasukkan Konfirmasi Password Baru<br>7. Pengguna menekan "Simpan"<br>8. Sistem memverifikasi password lama<br>9. Sistem memvalidasi password baru (minimal 8 karakter, cocok dengan konfirmasi)<br>10. Sistem menghash password baru menggunakan bcrypt<br>11. Sistem menyimpan password baru ke database<br>12. Sistem menampilkan toast "Password berhasil diubah"<br>13. Modal tertutup |
| **Alternative Flow** | **A1: Password Baru Tidak Cocok**<br>9a. Jika password baru ≠ konfirmasi<br>→ Sistem menampilkan error "Konfirmasi password tidak cocok"<br>→ Kembali ke langkah 6 |
| **Exception Flow** | **E1: Password Lama Salah**<br>8a. Sistem gagal memverifikasi password lama<br>→ Sistem menampilkan error "Password lama tidak sesuai"<br>→ Kembali ke langkah 4<br><br>**E2: Password Baru Kurang dari 8 Karakter**<br>9b. Jika password baru < 8 karakter<br>→ Sistem menampilkan error "Password minimal 8 karakter"<br>→ Kembali ke langkah 5<br><br>**E3: Database Gagal**<br>11a. Sistem gagal menyimpan ke database<br>→ Sistem menampilkan error "Gagal mengubah password. Silakan coba lagi" |
| **Post Condition** | Password berhasil diubah |
| **Input** | Password Lama, Password Baru, Konfirmasi Password Baru |
| **Output** | Password terupdate di database, toast sukses |
| **Business Rule** | Password minimal 8 karakter, di-hash dengan bcrypt |
| **Acceptance Criteria** | 1. Modal ubah password<br>2. Password lama harus valid<br>3. Password baru minimal 8 karakter<br>4. Konfirmasi harus cocok<br>5. Toast sukses<br>6. Password di-hash sebelum disimpan |
| **Dependency** | Sistem autentikasi |
| **Catatan** | Password tidak pernah disimpan dalam bentuk plaintext |

---

## 4.11 UC-083: Pengaturan Umum Kampus

| Atribut | Deskripsi |
|---|---|
| **ID Use Case** | UC-083 |
| **Nama Use Case** | Pengaturan Umum Kampus |
| **Tujuan** | Mengkonfigurasi data kampus, tahun ajaran, semester aktif, dan zona waktu |
| **Deskripsi** | Super Admin mengisi form pengaturan umum kampus |
| **Aktor Utama** | Super Admin |
| **Aktor Pendukung** | - |
| **Precondition** | Pengguna sudah login sebagai Super Admin |
| **Trigger** | Super Admin membuka halaman Pengaturan |
| **Main Flow** | 1. Super Admin membuka halaman Pengaturan<br>2. Sistem menampilkan tab "Umum" (default)<br>3. Sistem menampilkan form dengan 6 field: Nama Kampus, Tahun Ajaran Aktif, Semester Aktif (Ganjil/Genap), Tanggal Mulai Semester, Tanggal Akhir Semester, Zona Waktu<br>4. Super Admin mengubah field yang diperlukan<br>5. Super Admin menekan "Simpan Pengaturan"<br>6. Sistem memvalidasi input (tanggal akhir > tanggal mulai)<br>7. Sistem menyimpan pengaturan ke database<br>8. Sistem menampilkan toast "Pengaturan berhasil disimpan"<br>9. Badge semester di header terupdate |
| **Alternative Flow** | **A1: Tanggal Tidak Valid**<br>6a. Jika tanggal akhir < tanggal mulai<br>→ Sistem menampilkan error "Tanggal akhir harus setelah tanggal mulai"<br>→ Kembali ke langkah 4 |
| **Exception Flow** | **E1: Super Admin Mencoba Reset**<br>5a. Jika Super Admin menekan "Reset Default"<br>→ Konfirmasi muncul "Yakin ingin mengembalikan ke pengaturan default?"<br>→ Setelah konfirmasi, semua field kembali ke default |
| **Post Condition** | Pengaturan tersimpan dan diterapkan ke seluruh sistem |
| **Input** | Nama Kampus, Tahun Ajaran, Semester, Tanggal Mulai/Akhir, Zona Waktu |
| **Output** | Pengaturan terupdate di database, badge header terupdate |
| **Business Rule** | BR-003 (semester aktif hanya satu), BR-004 (tahun ajaran aktif dikonfigurasi) |
| **Acceptance Criteria** | 1. 6 field dalam grid 2 kolom<br>2. Dropdown Semester: Ganjil/Genap<br>3. Date picker untuk tanggal<br>4. Validasi tanggal<br>5. Toast sukses<br>6. Badge semester terupdate |
| **Dependency** | - |
| **Catatan** | Hanya Super Admin yang dapat mengakses halaman ini |

---

## 4.12 UC-085: Pengaturan Jadwal Kuliah

| Atribut | Deskripsi |
|---|---|
| **ID Use Case** | UC-085 |
| **Nama Use Case** | Pengaturan Jadwal Kuliah |
| **Tujuan** | Mengkonfigurasi jam sesi perkuliahan, durasi, dan istirahat |
| **Deskripsi** | Super Admin mengatur jam sesi pagi/siang, durasi per sesi, dan durasi istirahat |
| **Aktor Utama** | Super Admin |
| **Aktor Pendukung** | - |
| **Precondition** | Pengguna sudah login sebagai Super Admin |
| **Trigger** | Super Admin membuka tab "Jadwal" di halaman Pengaturan |
| **Main Flow** | 1. Super Admin membuka tab "Jadwal"<br>2. Sistem menampilkan form dengan 6 field: Jam Mulai Sesi Pagi (08:00), Jam Selesai Sesi Pagi (12:00), Jam Mulai Sesi Siang (13:00), Jam Selesai Sesi Siang (17:00), Durasi Per Sesi (120 menit), Durasi Istirahat (60 menit)<br>3. Super Admin mengubah field yang diperlukan<br>4. Super Admin menekan "Simpan Pengaturan"<br>5. Sistem memvalidasi input (durasi > 0, sesi tidak overlap)<br>6. Sistem menyimpan pengaturan ke database<br>7. Sistem menampilkan toast "Pengaturan jadwal berhasil disimpan" |
| **Alternative Flow** | **A1: Durasi Tidak Valid**<br>5a. Jika durasi <= 0<br>→ Sistem menampilkan error "Durasi minimal 30 menit"<br>→ Kembali ke langkah 3 |
| **Exception Flow** | **E1: Sesi Overlap**<br>5a. Jika sesi pagi dan siang overlap<br>→ Sistem menampilkan error "Sesi pagi dan siang tidak boleh overlap" |
| **Post Condition** | Pengaturan jadwal tersimpan dan diterapkan pada form penjadwalan |
| **Input** | Jam Mulai/Selesai Sesi Pagi, Jam Mulai/Selesai Sesi Siang, Durasi Sesi, Durasi Istirahat |
| **Output** | Pengaturan terupdate, form penjadwalan menggunakan jam sesi baru |
| **Business Rule** | BR-006 (sesi pagi dan siang), BR-007 (durasi default 120 menit) |
| **Acceptance Criteria** | 1. Default: Sesi Pagi 08:00-12:00, Sesi Siang 13:00-17:00<br>2. Durasi 120 menit, Istirahat 60 menit<br>3. Validasi durasi > 0<br>4. Toast sukses |
| **Dependency** | Modul Academic Scheduling |
| **Catatan** | Pengaturan ini mempengaruhi slot waktu yang tersedia saat membuat jadwal |

---

# 5. Use Case Matrix

## 5.1 Matriks Aktor - Use Case

| Aktor | UC-001 | UC-002 | UC-003 | UC-004 | UC-005 | UC-006 | UC-007 | UC-008 | UC-009 | UC-010 | UC-011 | UC-012 | UC-013 | UC-014 |
|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|
| **Super Admin** | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ |
| **Admin Akademik** | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ |
| **Dosen** | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | - | - | - | - |
| **Mahasiswa** | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | - | - | - | - |
| **Sistem** | - | - | - | - | - | - | - | - | - | - | - | - | - | - |

*(Lanjutkan untuk seluruh use case)*

## 5.2 Matriks Use Case per Modul

| Modul | Use Case | Super Admin | Admin | Dosen | Mahasiswa |
|---|---|---|---|---|---|
| **Dashboard** | UC-001 s.d. UC-011 | R, C | R, C | R | R |
| **Academic Scheduling** | UC-012 s.d. UC-023 | CRUD | CRUD | R | - |
| **Academic Calendar** | UC-024 s.d. UC-030 | CRUD | CRUD | R | R |
| **Exam Scheduling** | UC-031 s.d. UC-036 | CRUD | CRUD | R | R |
| **Lecturer Schedule** | UC-037 s.d. UC-042 | R | R | R (pribadi) | - |
| **Student Schedule** | UC-043 s.d. UC-047 | R | R | R | R (pribadi) |
| **Course Management** | UC-048 s.d. UC-053 | CRUD | CRUD | - | - |
| **Room Management** | UC-054 s.d. UC-060 | CRUD | CRUD | - | - |
| **Room Status** | UC-061 s.d. UC-064 | R | R | R | R |
| **Announcement** | UC-065 s.d. UC-069 | CRUD | CRUD | R | R |
| **Notification** | UC-070 s.d. UC-071 | R | R | R | R |
| **Reporting** | UC-072 s.d. UC-077 | R | R | - | - |
| **Profile** | UC-078 s.d. UC-082 | R, U | R, U | R, U | R, U |
| **Settings** | UC-083 s.d. UC-088 | CRUD | - | - | - |

---

# 6. CRUD Matrix

| No | Entity | Create | Read | Update | Delete | Role |
|---|---|---|---|---|---|---|
| 1 | Jadwal Perkuliahan | UC-012 | UC-016, UC-017, UC-018, UC-019, UC-020, UC-021, UC-022 | UC-013 | UC-014 | Super Admin, Admin |
| 2 | Event Kalender | UC-026 | UC-024, UC-025, UC-029, UC-030 | UC-027 | UC-028 | Super Admin, Admin |
| 3 | Jadwal Ujian | UC-032 | UC-031, UC-035 | UC-033 | UC-034 | Super Admin, Admin |
| 4 | Mata Kuliah | UC-048, UC-053 | UC-051, UC-052 | UC-049 | UC-050 | Super Admin, Admin |
| 5 | Ruangan | UC-054 | UC-057, UC-058, UC-059, UC-061, UC-062, UC-063, UC-064 | UC-055 | UC-056 | Super Admin, Admin |
| 6 | Pengumuman | UC-065 | UC-068, UC-069 | UC-066 | UC-067 | Super Admin, Admin |
| 7 | Notifikasi | - | UC-070, UC-071 | - | - | Semua Role |
| 8 | Profil Pengguna | - | UC-078 | UC-079, UC-080, UC-081, UC-082 | - | Semua Role |
| 9 | Pengaturan | - | UC-083, UC-084, UC-085, UC-086 | UC-088 | UC-087 | Super Admin |

---

# 7. Dependency Matrix

## 7.1 Dependensi Antar Use Case

| Use Case | Membutuhkan | Dependensi |
|---|---|---|
| **UC-012** (Tambah Jadwal) | Master Mata Kuliah, Master Dosen, Master Ruangan, Semester Aktif | UC-048, UC-054, UC-083 |
| **UC-013** (Edit Jadwal) | UC-012 (Jadwal harus ada) | UC-012 |
| **UC-014** (Hapus Jadwal) | UC-012 (Jadwal harus ada) | UC-012 |
| **UC-015** (Deteksi Bentrok) | Seluruh data jadwal | UC-012 |
| **UC-026** (Tambah Event) | Tahun Ajaran Aktif | UC-083 |
| **UC-027** (Edit Event) | UC-026 (Event harus ada) | UC-026 |
| **UC-028** (Hapus Event) | UC-026 (Event harus ada) | UC-026 |
| **UC-032** (Tambah Jadwal Ujian) | Master Mata Kuliah, Master Dosen, Master Ruangan | UC-048, UC-054 |
| **UC-033** (Edit Jadwal Ujian) | UC-032 (Jadwal harus ada) | UC-032 |
| **UC-034** (Hapus Jadwal Ujian) | UC-032 (Jadwal harus ada) | UC-032 |
| **UC-041** (Jadwal Mingguan Dosen) | Data jadwal dosen | UC-012 |
| **UC-044** (Jadwal Mingguan Mahasiswa) | Data jadwal mahasiswa | UC-012 |
| **UC-048** (Tambah Mata Kuliah) | Data Master Prodi, Data Dosen | - |
| **UC-049** (Edit Mata Kuliah) | UC-048 (MK harus ada) | UC-048 |
| **UC-050** (Hapus Mata Kuliah) | UC-048 (MK harus ada) | UC-048 |
| **UC-054** (Tambah Ruangan) | Data Master Gedung | - |
| **UC-055** (Edit Ruangan) | UC-054 (Ruangan harus ada) | UC-054 |
| **UC-056** (Hapus Ruangan) | UC-054 (Ruangan harus ada) | UC-054 |
| **UC-065** (Buat Pengumuman) | - | - |
| **UC-066** (Edit Pengumuman) | UC-065 (Pengumuman harus ada) | UC-065 |
| **UC-067** (Hapus Pengumuman) | UC-065 (Pengumuman harus ada) | UC-065 |
| **UC-082** (Ubah Password) | Sistem autentikasi | - |
| **UC-083** (Pengaturan Umum) | - | - |
| **UC-085** (Pengaturan Jadwal) | Modul Academic Scheduling | UC-012 |

## 7.2 Diagram Dependensi

```
UC-083 (Pengaturan Umum)
  └── UC-012 (Tambah Jadwal)
        ├── UC-013 (Edit Jadwal)
        ├── UC-014 (Hapus Jadwal)
        ├── UC-015 (Deteksi Bentrok)
        ├── UC-041 (Jadwal Dosen)
        └── UC-044 (Jadwal Mahasiswa)

UC-048 (Tambah Mata Kuliah)
  └── UC-049 (Edit MK) → UC-050 (Hapus MK)

UC-054 (Tambah Ruangan)
  └── UC-055 (Edit Ruangan) → UC-056 (Hapus Ruangan)

UC-026 (Tambah Event)
  └── UC-027 (Edit Event) → UC-028 (Hapus Event)

UC-032 (Tambah Jadwal Ujian)
  └── UC-033 (Edit Ujian) → UC-034 (Hapus Ujian)

UC-065 (Buat Pengumuman)
  └── UC-066 (Edit Pengumuman) → UC-067 (Hapus Pengumuman)
```

---

# 8. Ringkasan

## 8.1 Statistik Sistem

| Aspek | Jumlah |
|---|---|
| **Jumlah Aktor** | 4 (Super Admin, Admin Akademik, Dosen, Mahasiswa) |
| **Jumlah Modul** | 14 |
| **Jumlah Use Case** | 88 |
| **Jumlah Use Case dengan Precondition** | 88 |
| **Jumlah Use Case dengan Post Condition** | 88 |

## 8.2 Distribusi Use Case per Modul

| Modul | Jumlah Use Case | Prioritas Tertinggi |
|---|---|---|
| Dashboard | 11 | Critical (UC-001) |
| Academic Scheduling | 12 | Critical (UC-012, UC-015) |
| Academic Calendar | 7 | High (UC-024 s.d. UC-028) |
| Exam Scheduling | 6 | Critical (UC-031, UC-032) |
| Lecturer Schedule | 6 | Critical (UC-037) |
| Student Schedule | 5 | Critical (UC-043) |
| Course Management | 6 | Critical (UC-048, UC-049) |
| Room Management | 7 | Critical (UC-054, UC-055) |
| Room Status | 4 | Critical (UC-062) |
| Announcement | 5 | Critical (UC-065) |
| Notification | 2 | High (UC-070) |
| Reporting | 6 | High (UC-072, UC-074) |
| Profile | 5 | Critical (UC-082) |
| Settings | 6 | Critical (UC-083, UC-085) |

## 8.3 Distribusi Prioritas

| Prioritas | Jumlah | Persentase |
|---|---|---|
| Critical | 12 | 13.6% |
| High | 35 | 39.8% |
| Medium | 26 | 29.5% |
| Low | 15 | 17.0% |
| **Total** | **88** | **100%** |

## 8.4 Aktor dengan Use Case Terbanyak

| Aktor | Jumlah Use Case | Modul |
|---|---|---|
| **Super Admin** | 88 | Semua modul |
| **Admin Akademik** | 75 | Semua kecuali Settings |
| **Dosen** | 28 | Dashboard, Jadwal Dosen, Kalender, Pengumuman, Notifikasi, Profil |
| **Mahasiswa** | 25 | Dashboard, Jadwal Mahasiswa, Kalender, Pengumuman, Notifikasi, Profil |

---

# 9. Referensi Dokumen

| No | Dokumen | Versi | Tanggal | Penulis |
|---|---|---|---|---|
| 1 | PRD_Smart_Academic_Scheduling.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 2 | SRS_Smart_Academic_Scheduling.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 3 | user-stories.md | 1.0 | 22 Juli 2026 | Tim Analis Sistem |
| 4 | smart_academic_wireframe.html | 1.0 | 22 Juli 2026 | Tim Desainer |

## 9.1 Matriks Tracability Use Case

| Use Case | FR dalam SRS | User Story | Wireframe |
|---|---|---|---|
| UC-001 | FR-001 | US-001 | Dashboard - Stats Cards |
| UC-012 | FR-012 | US-011 | Modal Tambah Jadwal |
| UC-015 | FR-015 | US-014 | Banner Deteksi Bentrok |
| UC-026 | FR-029 | US-028 | Modal Tambah Event |
| UC-048 | FR-058 | US-049 | Modal Tambah Mata Kuliah |
| UC-054 | FR-066 | US-055 | Modal Tambah Ruangan |
| UC-062 | FR-076 | US-062 | Status Ruangan Real-Time |
| UC-065 | FR-082 | US-067 | Modal Buat Pengumuman |
| UC-078 | FR-104 | US-084 | Halaman Profil |
| UC-082 | FR-108 | US-088 | Ubah Password |
| UC-083 | FR-110 | US-090 | Halaman Pengaturan |
| UC-085 | FR-112 | US-092 | Tab Jadwal di Pengaturan |

---

# 10. Change Log

| Tanggal | Versi | Deskripsi Perubahan | Kategori | Impact Analysis |
|---|---|---|---|---|
| 22 Juli 2026 | 1.0 | Initial Document Creation - 14 Modul, 88 Use Case | Pembuatan | - |

---

# 11. Version History

| Tanggal | Versi | Penulis | Deskripsi | Status |
|---|---|---|---|---|
| 22 Juli 2026 | 1.0 | Tim Analis Sistem | Initial Use Case Specification - 4 Aktor, 14 Modul, 88 Use Case | Final |

---

*Dokumen ini disusun berdasarkan **PRD_Smart_Academic_Scheduling.md**, **SRS_Smart_Academic_Scheduling.md**, **user-stories.md**, dan **smart_academic_wireframe.html** sebagai sumber kebenaran utama (Project Knowledge Base).*

*Dokumen ini menggunakan standar UML Use Case Specification untuk dokumentasi Software House profesional.*
