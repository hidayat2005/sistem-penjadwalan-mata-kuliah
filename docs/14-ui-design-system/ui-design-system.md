# UI Design System

## Smart Academic Scheduling & Classroom Management System

| **Dokumen** | UI Design System |
|---|---|
| **Project** | Smart Academic Scheduling & Classroom Management System |
| **Framework** | Laravel 13 |
| **CSS** | Tailwind CSS 4 |
| **Build Tool** | Vite |
| **Versi** | 1.0 |
| **Status** | Final |
| **Tanggal** | 23 Juli 2026 |
| **Penulis** | Tim UI/UX Designer |
| **Referensi** | Wireframe v1.0, PRD, SRS, Architecture Blueprint |

---

# Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Design Philosophy](#2-design-philosophy)
3. [Color System](#3-color-system)
4. [Typography](#4-typography)
5. [Spacing System](#5-spacing-system)
6. [Grid System](#6-grid-system)
7. [Border Radius](#7-border-radius)
8. [Shadow System](#8-shadow-system)
9. [Icon System](#9-icon-system)
10. [Component Library](#10-component-library)
11. [Form Guideline](#11-form-guideline)
12. [Table Guideline](#12-table-guideline)
13. [Dashboard Guideline](#13-dashboard-guideline)
14. [Responsive Guideline](#14-responsive-guideline)
15. [Accessibility](#15-accessibility)
16. [Animation](#16-animation)
17. [Blade Component Planning](#17-blade-component-planning)
18. [Layout Blueprint](#18-layout-blueprint)
19. [Page Mapping](#19-page-mapping)
20. [Asset Planning](#20-asset-planning)
21. [Design Tokens](#21-design-tokens)
22. [Component Checklist](#22-component-checklist)
23. [Traceability Matrix](#23-traceability-matrix)
24. [Ringkasan](#24-ringkasan)
25. [Referensi Dokumen](#25-referensi-dokumen)
26. [Change Log](#26-change-log)
27. [Version History](#27-version-history)

---

# 1. Pendahuluan

## 1.1 Tujuan Dokumen

Dokumen UI Design System ini menjadi acuan utama seluruh proses pembuatan antarmuka pengguna sistem **Smart Academic Scheduling & Classroom Management System**. Dokumen ini mendefinisikan:

- Design tokens (warna, tipografi, spacing)
- Komponen UI yang reusable
- Layout dan struktur halaman
- Responsive design guidelines
- Accessibility standards
- Blade component planning

## 1.2 Design Principle

| Prinsip | Deskripsi |
|---|---|
| **Modern Dashboard** | Tampilan dashboard modern dengan data visualization |
| **Minimalist** | Desain bersih dan fokus pada konten |
| **Enterprise** | Tampilan profesional untuk lingkungan perguruan tinggi |
| **Responsive** | Berfungsi di semua ukuran layar |
| **Accessible** | Memenuhi standar WCAG 2.1 |
| **Consistent** | Konsisten di seluruh halaman |
| **Reusable** | Komponen yang dapat digunakan kembali |

## 1.3 Referensi

| No | Dokumen | Deskripsi |
|---|---|---|
| 1 | Wireframe v1.0 | Referensi visual utama |
| 2 | PRD | Kebutuhan produk |
| 3 | SRS | Spesifikasi teknis |
| 4 | Architecture Blueprint | Arsitektur Laravel |
| 5 | Development Standards | Standar pengembangan |

## 1.4 Ringkasan

| Aspek | Detail |
|---|---|
| **Total Layout** | 4 |
| **Total Component** | 35 |
| **Total Widget** | 15 |
| **Total Page** | 14 |
| **Color Palette** | 8 group |
| **Breakpoints** | 5 |

---

# 2. Design Philosophy

## 2.1 Visual Identity

| Aspek | Deskripsi |
|---|---|
| **Tema** | Clean & Professional |
| **Tone** | Formal Akademik |
| **Warna Dominan** | Biru (Trust & Professional) |
| **Tipe** | Dashboard-centric |
| **Gaya** | Flat design dengan subtle shadows |

## 2.2 Design Principles

| Principle | Implementasi |
|---|---|
| **Hierarchy** | Informasi tersusun berdasarkan tingkat kepentingan |
| **Consistency** | Komponen yang sama terlihat sama di seluruh halaman |
| **Feedback** | Setiap aksi pengguna mendapat feedback visual |
| **Efficiency** | Minimal klik untuk mencapai tujuan |
| **Forgiveness** | Konfirmasi untuk aksi destruktif |
| **Accessibility** | Dapat diakses oleh semua pengguna |

## 2.3 Design System Version

| Versi | Tanggal | Deskripsi |
|---|---|---|
| 1.0 | 23 Juli 2026 | Initial Design System |

---

# 3. Color System

## 3.1 Primary Colors

| Name | HEX | RGB | Tailwind | Penggunaan |
|---|---|---|---|---|
| **Primary 50** | #EFF6FF | 239, 246, 255 | blue-50 | Light background |
| **Primary 100** | #DBEAFE | 219, 234, 254 | blue-100 | Hover state |
| **Primary 200** | #BFDBFE | 191, 219, 254 | blue-200 | Focus ring |
| **Primary 300** | #93C5FD | 147, 197, 253 | blue-300 | Active state |
| **Primary 400** | #60A5FA | 96, 165, 250 | blue-400 | Secondary action |
| **Primary 500** | #3B82F6 | 59, 130, 246 | blue-500 | **Primary color** |
| **Primary 600** | #2563EB | 37, 99, 235 | blue-600 | Primary hover |
| **Primary 700** | #1D4ED8 | 29, 78, 216 | blue-700 | Primary active |
| **Primary 800** | #1E40AF | 30, 64, 175 | blue-800 | Dark variant |
| **Primary 900** | #1E3A8A | 30, 58, 138 | blue-900 | Darkest variant |

## 3.2 Secondary Colors

| Name | HEX | RGB | Tailwind | Penggunaan |
|---|---|---|---|---|
| **Secondary 50** | #F8FAFC | 248, 250, 252 | slate-50 | Background secondary |
| **Secondary 100** | #F1F5F9 | 241, 245, 249 | slate-100 | Card background |
| **Secondary 200** | #E2E8F0 | 226, 232, 240 | slate-200 | Border color |
| **Secondary 300** | #CBD5E1 | 203, 213, 225 | slate-300 | Disabled state |
| **Secondary 400** | #94A3B8 | 148, 163, 184 | slate-400 | Placeholder text |
| **Secondary 500** | #64748B | 100, 116, 139 | slate-500 | Secondary text |
| **Secondary 600** | #475569 | 71, 85, 105 | slate-600 | Secondary hover |
| **Secondary 700** | #334155 | 51, 65, 85 | slate-700 | Dark text |
| **Secondary 800** | #1E293B | 30, 41, 59 | slate-800 | Primary text |
| **Secondary 900** | #0F172A | 15, 23, 42 | slate-900 | Darkest text |

## 3.3 Success Colors

| Name | HEX | RGB | Tailwind | Penggunaan |
|---|---|---|---|---|
| **Success 50** | #F0FDF4 | 240, 253, 244 | green-50 | Light success bg |
| **Success 500** | #22C55E | 34, 197, 94 | green-500 | **Success color** |
| **Success 600** | #16A34A | 22, 163, 74 | green-600 | Success hover |
| **Success 700** | #15803D | 21, 128, 61 | green-700 | Success dark |

## 3.4 Warning Colors

| Name | HEX | RGB | Tailwind | Penggunaan |
|---|---|---|---|---|
| **Warning 50** | #FFFBEB | 255, 251, 235 | amber-50 | Light warning bg |
| **Warning 500** | #F59E0B | 245, 158, 11 | amber-500 | **Warning color** |
| **Warning 600** | #D97706 | 217, 119, 6 | amber-600 | Warning hover |
| **Warning 700** | #B45309 | 180, 83, 9 | amber-700 | Warning dark |

## 3.5 Danger Colors

| Name | HEX | RGB | Tailwind | Penggunaan |
|---|---|---|---|---|
| **Danger 50** | #FEF2F2 | 254, 242, 242 | red-50 | Light danger bg |
| **Danger 500** | #EF4444 | 239, 68, 68 | red-500 | **Danger color** |
| **Danger 600** | #DC2626 | 220, 38, 38 | red-600 | Danger hover |
| **Danger 700** | #B91C1C | 185, 28, 28 | red-700 | Danger dark |

## 3.6 Info Colors

| Name | HEX | RGB | Tailwind | Penggunaan |
|---|---|---|---|---|
| **Info 50** | #F0F9FF | 240, 249, 255 | sky-50 | Light info bg |
| **Info 500** | #0EA5E9 | 14, 165, 233 | sky-500 | **Info color** |
| **Info 600** | #0284C7 | 2, 132, 199 | sky-600 | Info hover |
| **Info 700** | #0369A1 | 3, 105, 161 | sky-700 | Info dark |

## 3.7 Neutral Colors

| Name | HEX | RGB | Tailwind | Penggunaan |
|---|---|---|---|---|
| **White** | #FFFFFF | 255, 255, 255 | white | Background |
| **Gray 50** | #F9FAFB | 249, 250, 251 | gray-50 | Light bg |
| **Gray 100** | #F3F4F6 | 243, 244, 246 | gray-100 | Hover bg |
| **Gray 200** | #E5E7EB | 229, 231, 235 | gray-200 | Border |
| **Gray 300** | #D1D5DB | 209, 213, 219 | gray-300 | Disabled |
| **Gray 400** | #9CA3AF | 156, 163, 175 | gray-400 | Placeholder |
| **Gray 500** | #6B7280 | 107, 114, 128 | gray-500 | Secondary text |
| **Gray 600** | #4B5563 | 75, 85, 99 | gray-600 | Text |
| **Gray 700** | #374151 | 55, 65, 81 | gray-700 | Dark text |
| **Gray 800** | #1F2937 | 31, 41, 55 | gray-800 | Headings |
| **Gray 900** | #111827 | 17, 24, 39 | gray-900 | Primary text |
| **Black** | #000000 | 0, 0, 0 | black | Darkest |

## 3.8 Semantic Colors

| Semantic | Color | Tailwind | Penggunaan |
|---|---|---|---|
| **Background** | White | white | Page background |
| **Surface** | Gray 50 | gray-50 | Card, sidebar |
| **Border** | Gray 200 | gray-200 | Borders, dividers |
| **Text Primary** | Gray 900 | gray-900 | Headings, body |
| **Text Secondary** | Gray 500 | gray-500 | Captions, labels |
| **Text Muted** | Gray 400 | gray-400 | Placeholders |
| **Hover** | Gray 100 | gray-100 | Hover backgrounds |
| **Focus** | Primary 500 | blue-500 | Focus rings |
| **Disabled** | Gray 300 | gray-300 | Disabled elements |

---

# 4. Typography

## 4.1 Font Family

| Type | Font | Fallback |
|---|---|---|
| **Primary** | Inter | system-ui, -apple-system, sans-serif |
| **Monospace** | JetBrains Mono | monospace |

## 4.2 Heading Scale

| Level | Size | Weight | Line Height | Tailwind | Penggunaan |
|---|---|---|---|---|---|
| **H1** | 30px | 800 | 36px | text-3xl font-extrabold | Page title |
| **H2** | 24px | 700 | 32px | text-2xl font-bold | Section title |
| **H3** | 20px | 600 | 28px | text-xl font-semibold | Card title |
| **H4** | 18px | 600 | 24px | text-lg font-semibold | Subsection |
| **H5** | 16px | 600 | 20px | text-base font-semibold | Widget title |
| **H6** | 14px | 600 | 20px | text-sm font-semibold | Small heading |

## 4.3 Body Text Scale

| Type | Size | Weight | Line Height | Tailwind | Penggunaan |
|---|---|---|---|---|---|
| **Body Large** | 18px | 400 | 28px | text-lg | Large body |
| **Body** | 16px | 400 | 24px | text-base | Default body |
| **Body Small** | 14px | 400 | 20px | text-sm | Small body |
| **Caption** | 12px | 400 | 16px | text-xs | Captions, labels |
| **Overline** | 10px | 600 | 12px | text-[10px] font-semibold uppercase | Overline text |

## 4.4 Special Text

| Type | Size | Weight | Tailwind | Penggunaan |
|---|---|---|---|---|
| **Button Large** | 16px | 600 | text-base font-semibold | Large buttons |
| **Button** | 14px | 600 | text-sm font-semibold | Default buttons |
| **Button Small** | 12px | 600 | text-xs font-semibold | Small buttons |
| **Table Header** | 12px | 700 | text-xs font-bold | Table headers |
| **Table Body** | 14px | 400 | text-sm | Table body |
| **Label** | 14px | 500 | text-sm font-medium | Form labels |
| **Input** | 14px | 400 | text-sm | Form inputs |

---

# 5. Spacing System

## 5.1 Spacing Scale

| Token | Value | Tailwind | Penggunaan |
|---|---|---|---|
| **space-1** | 4px | p-1, m-1, gap-1 | Extra small spacing |
| **space-2** | 8px | p-2, m-2, gap-2 | Small spacing |
| **space-3** | 12px | p-3, m-3, gap-3 | Medium spacing |
| **space-4** | 16px | p-4, m-4, gap-4 | Default spacing |
| **space-5** | 20px | p-5, m-5, gap-5 | Medium-large spacing |
| **space-6** | 24px | p-6, m-6, gap-6 | Large spacing |
| **space-8** | 32px | p-8, m-8, gap-8 | Extra large spacing |
| **space-10** | 40px | p-10, m-10, gap-10 | XXL spacing |
| **space-12** | 48px | p-12, m-12, gap-12 | XXXL spacing |
| **space-16** | 64px | p-16, m-16, gap-16 | Section spacing |

## 5.2 Spacing Usage

| Context | Spacing | Contoh |
|---|---|---|
| **Card Padding** | space-4 (16px) | p-4 |
| **Card Gap** | space-6 (24px) | gap-6 |
| **Section Margin** | space-8 (32px) | mb-8 |
| **Inline Elements** | space-2 (8px) | gap-2 |
| **Form Fields** | space-4 (16px) | gap-4 |
| **Table Cell** | space-3 (12px) | p-3 |
| **Button Padding** | space-2 space-4 | px-4 py-2 |
| **Input Padding** | space-2 space-3 | px-3 py-2 |

---

# 6. Grid System

## 6.1 Layout Grid

| Element | Width | Tailwind | Keterangan |
|---|---|---|---|
| **Container** | 1280px max | max-w-7xl mx-auto | Main container |
| **Sidebar** | 256px | w-64 | Fixed sidebar |
| **Navbar** | Fluid | h-16 | Fixed header |
| **Content** | Fluid | flex-1 | Main content area |
| **Footer** | Full | py-4 | Footer area |

## 6.2 Content Grid

| Breakpoint | Columns | Gap | Tailwind |
|---|---|---|---|
| **Mobile** | 1 | 16px | grid-cols-1 gap-4 |
| **Tablet** | 2 | 16px | sm:grid-cols-2 gap-4 |
| **Laptop** | 3 | 24px | lg:grid-cols-3 gap-6 |
| **Desktop** | 4 | 24px | xl:grid-cols-4 gap-6 |
| **Large Desktop** | 4 | 24px | 2xl:grid-cols-4 gap-6 |

## 6.3 Dashboard Grid

| Widget | Columns | Tailwind |
|---|---|---|
| **Stat Cards** | 4 | grid-cols-2 lg:grid-cols-4 |
| **Main Widgets** | 3 | grid-cols-1 lg:grid-cols-3 |
| **Left Column** | 2/3 | lg:col-span-2 |
| **Right Column** | 1/3 | lg:col-span-1 |
| **Charts Row** | 3 | grid-cols-1 md:grid-cols-3 |

---

# 7. Border Radius

## 7.1 Radius Scale

| Token | Value | Tailwind | Penggunaan |
|---|---|---|---|
| **radius-none** | 0 | rounded-none | No radius |
| **radius-sm** | 4px | rounded-sm | Small elements |
| **radius-md** | 6px | rounded-md | Buttons, inputs |
| **radius-lg** | 8px | rounded-lg | Cards |
| **radius-xl** | 12px | rounded-xl | Modals |
| **radius-2xl** | 16px | rounded-2xl | Large cards |
| **radius-full** | 9999px | rounded-full | Avatars, badges |

## 7.2 Radius Usage

| Component | Radius | Tailwind |
|---|---|---|
| **Button** | 6px | rounded-md |
| **Input** | 6px | rounded-md |
| **Card** | 8px | rounded-lg |
| **Modal** | 12px | rounded-xl |
| **Avatar** | 9999px | rounded-full |
| **Badge** | 9999px | rounded-full |
| **Dropdown** | 8px | rounded-lg |
| **Tooltip** | 6px | rounded-md |
| **Alert** | 8px | rounded-lg |
| **Table** | 8px | rounded-lg overflow-hidden |

---

# 8. Shadow System

## 8.1 Shadow Scale

| Token | Value | Tailwind | Penggunaan |
|---|---|---|---|
| **shadow-sm** | 0 1px 2px 0 rgba(0,0,0,0.05) | shadow-sm | Subtle shadow |
| **shadow** | 0 1px 3px 0 rgba(0,0,0,0.1), 0 1px 2px -1px rgba(0,0,0,0.1) | shadow | Default shadow |
| **shadow-md** | 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -2px rgba(0,0,0,0.1) | shadow-md | Medium shadow |
| **shadow-lg** | 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -4px rgba(0,0,0,0.1) | shadow-lg | Large shadow |
| **shadow-xl** | 0 20px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1) | shadow-xl | Extra large shadow |

## 8.2 Shadow Usage

| Component | Shadow | Tailwind |
|---|---|---|
| **Card** | shadow | shadow |
| **Card Hover** | shadow-md | hover:shadow-md |
| **Dropdown** | shadow-lg | shadow-lg |
| **Modal** | shadow-xl | shadow-xl |
| **Tooltip** | shadow-md | shadow-md |
| **Navbar** | shadow-sm | shadow-sm |
| **Toast** | shadow-lg | shadow-lg |
| **Pagination** | shadow-sm | shadow-sm |
| **Button Focus** | ring | focus:ring-2 focus:ring-blue-500 |

---

# 9. Icon System

## 9.1 Icon Library

| Library | Kegunaan | Install |
|---|---|---|
| **Heroicons** | Icon utama | heroicons/heroicons |
| **Lucide** | Alternatif icon | lucide/lucide |

## 9.2 Icon per Module

### Dashboard

| Icon | Nama | Heroicon | Penggunaan |
|---|---|---|---|
| Dashboard | chart-bar | chart-bar-square | Menu Dashboard |
| Statistics | chart-pie | chart-pie | Stat cards |

### Academic Scheduling

| Icon | Nama | Heroicon | Penggunaan |
|---|---|---|---|
| Schedule | calendar | calendar-days | Menu Jadwal |
| Add | plus | plus | Tombol tambah |
| Edit | pencil | pencil | Tombol edit |
| Delete | trash | trash | Tombol hapus |
| Detail | eye | eye | Tombol detail |
| Filter | funnel | funnel | Filter |
| Search | search | magnifying-glass | Pencarian |

### Room Management

| Icon | Nama | Heroicon | Penggunaan |
|---|---|---|---|
| Room | home | home | Menu Ruangan |
| Building | building | building-office | Menu Gedung |
| Status | check-circle | check-circle | Status tersedia |
| Warning | exclamation | exclamation-triangle | Status maintenance |

### Course Management

| Icon | Nama | Heroicon | Penggunaan |
|---|---|---|---|
| Course | book-open | book-open | Menu Mata Kuliah |
| Import | arrow-up | arrow-up-tray | Import Excel |
| Export | arrow-down | arrow-down-tray | Export |

### Student & Lecturer

| Icon | Nama | Heroicon | Penggunaan |
|---|---|---|---|
| Student | academic-cap | academic-cap | Menu Mahasiswa |
| Lecturer | user | user | Menu Dosen |
| Profile | user-circle | user-circle | Profil |

### Notification & Announcement

| Icon | Nama | Heroicon | Penggunaan |
|---|---|---|---|
| Bell | bell | bell | Notifikasi |
| Megaphone | megaphone | megaphone | Pengumuman |
| Check | check | check | Tandai dibaca |

### Settings & Report

| Icon | Nama | Heroicon | Penggunaan |
|---|---|---|---|
| Cog | cog | cog | Pengaturan |
| Chart | chart-bar | chart-bar | Laporan |
| Download | download | arrow-down-tray | Download |
| Upload | upload | arrow-up-tray | Upload |

---

# 10. Component Library

## 10.1 Button

| Property | Value |
|---|---|
| **Tujuan** | Trigger aksi pengguna |
| **Variant** | Primary, Secondary, Danger, Ghost, Outline |
| **Size** | Small, Medium, Large |
| **State** | Default, Hover, Active, Disabled, Loading |

### Button Variants

| Variant | Background | Text | Border | Hover |
|---|---|---|---|---|
| **Primary** | Blue 600 | White | None | Blue 700 |
| **Secondary** | White | Gray 700 | Gray 300 | Gray 50 |
| **Danger** | Red 600 | White | None | Red 700 |
| **Ghost** | Transparent | Gray 600 | None | Gray 100 |
| **Outline** | Transparent | Blue 600 | Blue 600 | Blue 50 |

### Button Sizes

| Size | Padding | Font Size | Height |
|---|---|---|---|
| **Small** | 6px 12px | 12px | 32px |
| **Medium** | 8px 16px | 14px | 40px |
| **Large** | 10px 20px | 16px | 48px |

## 10.2 Card

| Property | Value |
|---|---|
| **Tujuan** | Container konten |
| **Variant** | Default, Hover, Bordered, Flat |
| **Padding** | 16px, 24px |
| **Border Radius** | 8px |

### Card Variants

| Variant | Background | Border | Shadow | Hover |
|---|---|---|---|---|
| **Default** | White | None | shadow | shadow-md |
| **Hover** | White | None | shadow | shadow-md + scale |
| **Bordered** | White | Gray 200 | None | Gray 50 |
| **Flat** | Gray 50 | None | None | None |

## 10.3 Table

| Property | Value |
|---|---|
| **Tujuan** | Menampilkan data tabular |
| **Variant** | Striped, Bordered, Compact |
| **Features** | Sorting, Searching, Pagination, Selection |

### Table Structure

| Element | Style |
|---|---|
| **Header** | Gray 50 background, Bold text, Gray 200 border |
| **Row** | White background, hover Gray 50 |
| **Striped** | Alternating White/Gray 50 |
| **Cell** | Padding 12px, Gray 200 border |
| **Action** | Right-aligned, icon buttons |

## 10.4 Modal

| Property | Value |
|---|---|
| **Tujuan** | Dialog overlay untuk form/detail |
| **Variant** | Default, Danger, Fullscreen |
| **Size** | Small (400px), Medium (600px), Large (800px) |

### Modal Structure

| Element | Style |
|---|---|
| **Overlay** | Black 50% opacity |
| **Container** | White, rounded-xl, shadow-xl |
| **Header** | Bold title, close button |
| **Body** | Padding 24px |
| **Footer** | Right-aligned buttons |

## 10.5 Input

| Property | Value |
|---|---|
| **Tujuan** | Input teks oleh pengguna |
| **Variant** | Default, Error, Success, Disabled |
| **Size** | Small, Medium, Large |

### Input Variants

| Variant | Border | Background | Text |
|---|---|---|---|
| **Default** | Gray 300 | White | Gray 900 |
| **Focus** | Blue 500 | White | Gray 900 |
| **Error** | Red 500 | White | Gray 900 |
| **Success** | Green 500 | White | Gray 900 |
| **Disabled** | Gray 200 | Gray 100 | Gray 400 |

## 10.6 Badge

| Property | Value |
|---|---|
| **Tujuan** | Menampilkan status atau label |
| **Variant** | Success, Warning, Danger, Info, Gray |
| **Size** | Small, Medium |

### Badge Variants

| Variant | Background | Text |
|---|---|---|
| **Success** | Green 100 | Green 700 |
| **Warning** | Amber 100 | Amber 700 |
| **Danger** | Red 100 | Red 700 |
| **Info** | Blue 100 | Blue 700 |
| **Gray** | Gray 100 | Gray 700 |

## 10.7 Alert

| Property | Value |
|---|---|
| **Tujuan** | Menampilkan pesan penting |
| **Variant** | Success, Warning, Danger, Info |
| **Features** | Icon, Title, Message, Close button |

### Alert Variants

| Variant | Background | Border | Icon |
|---|---|---|---|
| **Success** | Green 50 | Green 400 | Check circle |
| **Warning** | Amber 50 | Amber 400 | Exclamation |
| **Danger** | Red 50 | Red 400 | X circle |
| **Info** | Blue 50 | Blue 400 | Info circle |

## 10.8 Toast

| Property | Value |
|---|---|
| **Tujuan** | Notifikasi sementara |
| **Variant** | Success, Error, Warning, Info |
| **Position** | Top-right |
| **Duration** | 3-5 detik |

## 10.9 Dropdown

| Property | Value |
|---|---|
| **Tujuan** | Menu pilihan |
| **Variant** | Default, Icons |
| **Features** | Divider, Header, Disabled item |

## 10.10 Tabs

| Property | Value |
|---|---|
| **Tujuan** | Navigasi konten |
| **Variant** | Default, Pills, Underline |
| **State** | Active, Inactive, Disabled |

## 10.11 Breadcrumb

| Property | Value |
|---|---|
| **Tujuan** | Navigasi hierarki |
| **Variant** | Default, Icons |
| **Separator** | "/" or ">" |

## 10.12 Pagination

| Property | Value |
|---|---|
| **Tujuan** | Navigasi halaman data |
| **Variant** | Default, Compact |
| **Features** | Previous, Next, Page numbers |

## 10.13 Avatar

| Property | Value |
|---|---|
| **Tujuan** | Representasi user |
| **Variant** | Image, Initials, Icon |
| **Size** | Small (32px), Medium (40px), Large (48px) |

## 10.14 Stat Card

| Property | Value |
|---|---|
| **Tujuan** | Menampilkan statistik ringkas |
| **Variant** | Default, With Icon, With Chart |
| **Data** | Label, Value, Trend, Icon |

## 10.15 Loading States

| Component | Variant | Deskripsi |
|---|---|---|
| **Spinner** | Default, Small, Large | Loading indicator |
| **Skeleton** | Text, Card, Table | Placeholder loading |
| **Progress** | Bar, Circle | Progress indicator |

## 10.16 Empty State

| Property | Value |
|---|---|
| **Tujuan** | Menampilkan kondisi kosong |
| **Features** | Icon, Title, Message, Action button |

## 10.17 Tooltip

| Property | Value |
|---|---|
| **Tujuan** | Informasi tambahan saat hover |
| **Position** | Top, Bottom, Left, Right |

## 10.18 Calendar

| Property | Value |
|---|---|
| **Tujuan** | Tampilan kalender |
| **Variant** | Month, Week, Mini |
| **Features** | Event markers, Navigation |

## 10.19 Date Picker

| Property | Value |
|---|---|
| **Tujuan** | Input tanggal |
| **Features** | Calendar popup, Format, Range |

## 10.20 Time Picker

| Property | Value |
|---|---|
| **Tujuan** | Input waktu |
| **Features** | Clock popup, Format, Range |

## 10.21 Search Box

| Property | Value |
|---|---|
| **Tujuan** | Pencarian data |
| **Features** | Icon, Clear button, Autocomplete |

## 10.22 Filter Panel

| Property | Value |
|---|---|
| **Tujuan** | Filter data |
| **Features** | Multiple filters, Reset, Apply |

## 10.23 Chart Card

| Property | Value |
|---|---|
| **Tujuan** | Menampilkan chart |
| **Variant** | Bar, Line, Pie, Doughnut |
| **Features** | Legend, Tooltip, Export |

---

# 11. Form Guideline

## 11.1 Input Guidelines

| State | Style | Keterangan |
|---|---|---|
| **Default** | Gray 300 border, white bg | State normal |
| **Focus** | Blue 500 border, ring | Saat diklik |
| **Filled** | Gray 900 text | Sudah ada isi |
| **Placeholder** | Gray 400 text | Belum ada isi |
| **Disabled** | Gray 200 border, gray 100 bg | Tidak aktif |
| **Error** | Red 500 border, red 50 bg | Ada error |
| **Success** | Green 500 border, green 50 bg | Valid |

## 11.2 Validation Display

| Tipe | Lokasi | Style |
|---|---|---|
| **Error Message** | Bawah input | Red 600 text, text-xs |
| **Success Message** | Bawah input | Green 600 text, text-xs |
| **Required** | Label | Red 500 asterisk |
| **Optional** | Label | Gray 400 text |

## 11.3 Form Layout

| Layout | Keterangan |
|---|---|
| **Single Column** | Form sederhana |
| **Two Column** | Form dengan banyak field |
| **Horizontal** | Inline form |
| **Modal Form** | Form dalam modal |

## 11.4 Form Spacing

| Element | Spacing |
|---|---|
| **Form Group** | mb-4 (16px) |
| **Field Gap** | gap-4 (16px) |
| **Label to Input** | mb-1 (4px) |
| **Input to Error** | mt-1 (4px) |
| **Button Gap** | gap-2 (8px) |

---

# 12. Table Guideline

## 12.1 Table Structure

| Element | Description |
|---|---|
| **Container** | Card with border |
| **Header** | Bold text, sortable columns |
| **Body** | Alternating rows |
| **Footer** | Pagination, info text |
| **Actions** | Right-aligned buttons |

## 12.2 Table Features

| Feature | Implementation |
|---|---|
| **Sorting** | Click header to sort |
| **Searching** | Search input above table |
| **Pagination** | 10, 25, 50 items per page |
| **Filter** | Dropdown filters above table |
| **Selection** | Checkbox for bulk actions |
| **Actions** | Edit, Delete, Detail buttons |

## 12.3 Table Responsive

| Breakpoint | Behavior |
|---|---|
| **Mobile** | Horizontal scroll |
| **Tablet** | Horizontal scroll |
| **Desktop** | Full width |
| **Hide Columns** | Hide less important columns on small screens |

---

# 13. Dashboard Guideline

## 13.1 Stat Cards

| Layout | Keterangan |
|---|---|
| **Grid** | 4 columns (2 on mobile) |
| **Content** | Icon, Label, Value, Trend |
| **Style** | Card with subtle shadow |

## 13.2 Charts

| Chart Type | Usage |
|---|---|
| **Bar Chart** | Penggunaan ruangan per hari |
| **Line Chart** | Trend data |
| **Pie Chart** | Distribusi data |
| **Progress Bar** | Persentase penggunaan |

## 13.3 Recent Activity

| Element | Description |
|---|---|
| **Timeline** | Vertical timeline with dots |
| **Item** | Icon, Title, Description, Timestamp |
| **Max Items** | 5-10 items |

## 13.4 Quick Actions

| Element | Description |
|---|---|
| **Buttons** | Common actions |
| **Shortcuts** | Link to frequently used pages |

---

# 14. Responsive Guideline

## 14.1 Breakpoints

| Name | Width | Tailwind | Devices |
|---|---|---|---|
| **Mobile** | < 640px | sm: | Small phones |
| **Tablet** | 640px - 1023px | md: to lg: | Tablets, large phones |
| **Laptop** | 1024px - 1279px | lg: | Laptops |
| **Desktop** | 1280px - 1535px | xl: | Desktops |
| **Large Desktop** | ≥ 1536px | 2xl: | Large monitors |

## 14.2 Layout Response

| Component | Mobile | Tablet | Desktop |
|---|---|---|---|
| **Sidebar** | Hidden (hamburger) | Hidden (hamburger) | Visible |
| **Content** | Full width | Full width | Offset by sidebar |
| **Grid** | 1 column | 2 columns | 3-4 columns |
| **Table** | Horizontal scroll | Horizontal scroll | Full width |

## 14.3 Component Response

| Component | Mobile | Tablet | Desktop |
|---|---|---|---|
| **Stat Cards** | 2 columns | 2 columns | 4 columns |
| **Dashboard Grid** | 1 column | 2 columns | 3 columns |
| **Modal** | Full width | 600px | 800px |
| **Sidebar Menu** | Slide-in | Hidden | Fixed |

---

# 15. Accessibility

## 15.1 Keyboard Navigation

| Element | Behavior |
|---|---|
| **Tab** | Navigate to focusable elements |
| **Enter/Space** | Activate buttons/links |
| **Escape** | Close modal/dropdown |
| **Arrow Keys** | Navigate within components |

## 15.2 ARIA Attributes

| Component | ARIA |
|---|---|
| **Button** | aria-label, aria-disabled |
| **Input** | aria-label, aria-required, aria-invalid |
| **Modal** | aria-modal, aria-labelledby, role="dialog" |
| **Dropdown** | aria-haspopup, aria-expanded |
| **Alert** | role="alert", aria-live="polite" |
| **Table** | role="table", scope="col" |

## 15.3 Focus Management

| Element | Focus Style |
|---|---|
| **Button** | Ring 2px blue-500 |
| **Input** | Ring 2px blue-500 |
| **Link** | Ring 2px blue-500 |
| **Modal** | Focus trap inside modal |

## 15.4 Color Contrast

| Element | Minimum Contrast |
|---|---|
| **Normal Text** | 4.5:1 |
| **Large Text** | 3:1 |
| **UI Components** | 3:1 |

---

# 16. Animation

## 16.1 Transition

| Element | Property | Duration | Easing |
|---|---|---|---|
| **Button** | background-color | 150ms | ease-in-out |
| **Input** | border-color | 150ms | ease-in-out |
| **Card** | box-shadow | 200ms | ease-in-out |
| **Dropdown** | opacity, transform | 150ms | ease-out |
| **Modal** | opacity, transform | 200ms | ease-out |

## 16.2 Loading States

| State | Animation | Duration |
|---|---|---|
| **Spinner** | Rotate 360deg | 1s |
| **Skeleton** | Shimmer | 1.5s |
| **Progress** | Width change | Variable |

## 16.3 Micro-interactions

| Interaction | Animation |
|---|---|
| **Button Hover** | Scale 1.02 |
| **Card Hover** | Shadow increase |
| **Link Hover** | Color change |
| **Icon Hover** | Scale 1.1 |

---

# 17. Blade Component Planning

## 17.1 Layout Components

| Component | File | Deskripsi |
|---|---|---|
| **App Layout** | layouts/app.blade.php | Main layout dengan sidebar |
| **Guest Layout** | layouts/guest.blade.php | Layout untuk guest |
| **Print Layout** | layouts/print.blade.php | Layout untuk cetak |

## 17.2 UI Components

| Component | File | Deskripsi |
|---|---|---|
| **Alert** | components/alert.blade.php | Pesan alert |
| **Badge** | components/badge.blade.php | Badge status |
| **Button** | components/button.blade.php | Tombol aksi |
| **Card** | components/card.blade.php | Container konten |
| **DataTable** | components/data-table.blade.php | Tabel data |
| **Dropdown** | components/dropdown.blade.php | Menu dropdown |
| **Modal** | components/modal.blade.php | Dialog modal |
| **Pagination** | components/pagination.blade.php | Navigasi halaman |
| **Toast** | components/toast.blade.php | Notifikasi toast |
| **Tooltip** | components/tooltip.blade.php | Tooltip |
| **Avatar** | components/avatar.blade.php | User avatar |
| **Breadcrumb** | components/breadcrumb.blade.php | Navigasi breadcrumb |
| **Loading** | components/loading.blade.php | Loading indicator |
| **EmptyState** | components/empty-state.blade.php | State kosong |
| **Skeleton** | components/skeleton.blade.php | Skeleton loading |

## 17.3 Form Components

| Component | File | Deskripsi |
|---|---|---|
| **Input** | components/form/input.blade.php | Form input |
| **Select** | components/form/select.blade.php | Form select |
| **Textarea** | components/form/textarea.blade.php | Form textarea |
| **Checkbox** | components/form/checkbox.blade.php | Form checkbox |
| **Radio** | components/form/radio.blade.php | Form radio |
| **Toggle** | components/form/toggle.blade.php | Form toggle |
| **DatePicker** | components/form/date-picker.blade.php | Date picker |
| **TimePicker** | components/form/time-picker.blade.php | Time picker |
| **FileUpload** | components/form/file-upload.blade.php | File upload |
| **FormGroup** | components/form/form-group.blade.php | Form group wrapper |

## 17.4 Widget Components

| Component | File | Deskripsi |
|---|---|---|
| **StatCard** | widgets/stat-card.blade.php | Kartu statistik |
| **ChartCard** | widgets/chart-card.blade.php | Kartu chart |
| **CalendarMini** | widgets/calendar-mini.blade.php | Kalender mini |
| **Timeline** | widgets/timeline.blade.php | Timeline aktivitas |
| **ScheduleList** | widgets/schedule-list.blade.php | Daftar jadwal |
| **RoomStatus** | widgets/room-status.blade.php | Status ruangan |
| **AnnouncementCard** | widgets/announcement-card.blade.php | Kartu pengumuman |
| **NotificationList** | widgets/notification-list.blade.php | Daftar notifikasi |

---

# 18. Layout Blueprint

## 18.1 App Layout

```
┌─────────────────────────────────────────────────────────────────┐
│                         HEADER (h-16)                          │
│  [Hamburger] [Search] [Semester Badge] [Date] [Bell] [Avatar] │
├──────────────┬──────────────────────────────────────────────────┤
│              │                                                  │
│   SIDEBAR    │                    CONTENT                       │
│   (w-64)     │                    (flex-1)                     │
│              │                                                  │
│  [Logo]      │  ┌──────────────────────────────────────────┐   │
│  [Menu]      │  │ Breadcrumb                               │   │
│              │  └──────────────────────────────────────────┘   │
│  Main        │  ┌──────────────────────────────────────────┐   │
│  - Dashboard │  │                                          │   │
│  - Jadwal    │  │              Page Content                 │   │
│  - Kalender  │  │                                          │   │
│  - UTS/UAS   │  │                                          │   │
│  - Dosen     │  │                                          │   │
│  - Mahasiswa │  └──────────────────────────────────────────┘   │
│              │                                                  │
│  Master Data │                                                  │
│  - Mata Kuliah│                                                 │
│  - Ruangan   │                                                  │
│  - Status    │                                                  │
│              │                                                  │
│  Informasi   │                                                  │
│  - Pengumuman│                                                  │
│  - Notifikasi│                                                  │
│  - Laporan   │                                                  │
│              │                                                  │
│  Sistem      │                                                  │
│  - Profil    │                                                  │
│  - Pengaturan│                                                  │
│  - Logout    │                                                  │
│              │                                                  │
│  [User Info] │                                                  │
└──────────────┴──────────────────────────────────────────────────┘
```

## 18.2 Guest Layout

```
┌─────────────────────────────────────────────────────────────────┐
│                                                                 │
│                                                                 │
│                    ┌──────────────────┐                        │
│                    │      LOGO        │                        │
│                    │                  │                        │
│                    │   Login Form     │                        │
│                    │                  │                        │
│                    │   [Email]        │                        │
│                    │   [Password]     │                        │
│                    │   [Remember Me]  │                        │
│                    │   [Login]        │                        │
│                    │   [Forgot Pass]  │                        │
│                    └──────────────────┘                        │
│                                                                 │
│                                                                 │
└─────────────────────────────────────────────────────────────────┘
```

---

# 19. Page Mapping

## 19.1 Page - Layout Mapping

| Page | Layout | Component | Role |
|---|---|---|---|
| **Login** | guest | AuthForm | Guest |
| **Dashboard** | app | DashboardWidgets | Semua |
| **Jadwal Perkuliahan** | app | ScheduleTable, Filter, Modal | Admin |
| **Kalender Akademik** | app | CalendarGrid, EventList | Semua |
| **Jadwal UTS/UAS** | app | ExamTable, Tabs | Admin |
| **Jadwal Dosen** | app | LecturerProfile, WeeklySchedule | Admin, Dosen |
| **Jadwal Mahasiswa** | app | StudentSchedule, WeeklyGrid | Mahasiswa |
| **Manajemen Mata Kuliah** | app | CourseTable, FormModal | Admin |
| **Manajemen Ruangan** | app | RoomCards, Chart | Admin |
| **Status Ruangan** | app | RoomGrid, Finder | Semua |
| **Pengumuman** | app | AnnouncementCards, Filter | Semua |
| **Notifikasi** | app | NotificationList, Filter | Semua |
| **Laporan** | app | ReportCharts, Tables | Admin |
| **Profil** | app | ProfileForm, PasswordForm | Semua |
| **Pengaturan** | app | SettingsTabs, Forms | Super Admin |

---

# 20. Asset Planning

## 20.1 CSS Assets

| File | Deskripsi |
|---|---|
| **resources/css/app.css** | Custom CSS (minimal, gunakan Tailwind) |
| **resources/css/components.css** | Custom component styles (jika perlu) |

## 20.2 JavaScript Assets

| File | Deskripsi |
|---|---|
| **resources/js/app.js** | Alpine.js initialization |
| **resources/js/components.js** | Component scripts |

## 20.3 Image Assets

| Folder | Kegunaan |
|---|---|
| **public/images/logo/** | Logo sekolah/institusi |
| **public/images/avatars/** | Default avatars |
| **public/images/illustrations/** | Empty state illustrations |
| **public/images/icons/** | Custom icons (SVG) |

## 20.4 Font Assets

| Font | Source | Kegunaan |
|---|---|---|
| **Inter** | Google Fonts | Primary font |
| **JetBrains Mono** | Google Fonts | Monospace font |

---

# 21. Design Tokens

## 21.1 Color Tokens

```css
:root {
  /* Primary */
  --color-primary-50: #EFF6FF;
  --color-primary-500: #3B82F6;
  --color-primary-600: #2563EB;
  --color-primary-700: #1D4ED8;

  /* Secondary */
  --color-secondary-50: #F8FAFC;
  --color-secondary-100: #F1F5F9;
  --color-secondary-200: #E2E8F0;
  --color-secondary-500: #64748B;

  /* Success */
  --color-success-50: #F0FDF4;
  --color-success-500: #22C55E;

  /* Warning */
  --color-warning-50: #FFFBEB;
  --color-warning-500: #F59E0B;

  /* Danger */
  --color-danger-50: #FEF2F2;
  --color-danger-500: #EF4444;

  /* Info */
  --color-info-50: #F0F9FF;
  --color-info-500: #0EA5E9;

  /* Neutral */
  --color-white: #FFFFFF;
  --color-gray-100: #F3F4F6;
  --color-gray-200: #E5E7EB;
  --color-gray-300: #D1D5DB;
  --color-gray-400: #9CA3AF;
  --color-gray-500: #6B7280;
  --color-gray-600: #4B5563;
  --color-gray-700: #374151;
  --color-gray-800: #1F2937;
  --color-gray-900: #111827;
}
```

## 21.2 Typography Tokens

```css
:root {
  /* Font Family */
  --font-primary: 'Inter', system-ui, -apple-system, sans-serif;
  --font-mono: 'JetBrains Mono', monospace;

  /* Font Sizes */
  --text-xs: 0.75rem;
  --text-sm: 0.875rem;
  --text-base: 1rem;
  --text-lg: 1.125rem;
  --text-xl: 1.25rem;
  --text-2xl: 1.5rem;
  --text-3xl: 1.875rem;

  /* Font Weights */
  --font-normal: 400;
  --font-medium: 500;
  --font-semibold: 600;
  --font-bold: 700;
  --font-extrabold: 800;

  /* Line Heights */
  --leading-tight: 1.25;
  --leading-normal: 1.5;
  --leading-relaxed: 1.625;
}
```

## 21.3 Spacing Tokens

```css
:root {
  --space-1: 0.25rem;
  --space-2: 0.5rem;
  --space-3: 0.75rem;
  --space-4: 1rem;
  --space-5: 1.25rem;
  --space-6: 1.5rem;
  --space-8: 2rem;
  --space-10: 2.5rem;
  --space-12: 3rem;
  --space-16: 4rem;
}
```

## 21.4 Shadow Tokens

```css
:root {
  --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
  --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
  --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
  --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
  --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
}
```

## 21.5 Radius Tokens

```css
:root {
  --radius-none: 0;
  --radius-sm: 0.25rem;
  --radius-md: 0.375rem;
  --radius-lg: 0.5rem;
  --radius-xl: 0.75rem;
  --radius-2xl: 1rem;
  --radius-full: 9999px;
}
```

## 21.6 Breakpoint Tokens

```css
:root {
  --breakpoint-sm: 640px;
  --breakpoint-md: 768px;
  --breakpoint-lg: 1024px;
  --breakpoint-xl: 1280px;
  --breakpoint-2xl: 1536px;
}
```

---

# 22. Component Checklist

## 22.1 Layout Components

| No | Component | Status |
|---|---|---|
| 1 | layouts/app.blade.php | ☐ |
| 2 | layouts/guest.blade.php | ☐ |
| 3 | layouts/print.blade.php | ☐ |

## 22.2 UI Components

| No | Component | Status |
|---|---|---|
| 1 | components/alert.blade.php | ☐ |
| 2 | components/badge.blade.php | ☐ |
| 3 | components/button.blade.php | ☐ |
| 4 | components/card.blade.php | ☐ |
| 5 | components/data-table.blade.php | ☐ |
| 6 | components/dropdown.blade.php | ☐ |
| 7 | components/modal.blade.php | ☐ |
| 8 | components/pagination.blade.php | ☐ |
| 9 | components/toast.blade.php | ☐ |
| 10 | components/tooltip.blade.php | ☐ |
| 11 | components/avatar.blade.php | ☐ |
| 12 | components/breadcrumb.blade.php | ☐ |
| 13 | components/loading.blade.php | ☐ |
| 14 | components/empty-state.blade.php | ☐ |
| 15 | components/skeleton.blade.php | ☐ |

## 22.3 Form Components

| No | Component | Status |
|---|---|---|
| 1 | components/form/input.blade.php | ☐ |
| 2 | components/form/select.blade.php | ☐ |
| 3 | components/form/textarea.blade.php | ☐ |
| 4 | components/form/checkbox.blade.php | ☐ |
| 5 | components/form/radio.blade.php | ☐ |
| 6 | components/form/toggle.blade.php | ☐ |
| 7 | components/form/date-picker.blade.php | ☐ |
| 8 | components/form/time-picker.blade.php | ☐ |
| 9 | components/form/file-upload.blade.php | ☐ |
| 10 | components/form/form-group.blade.php | ☐ |

## 22.4 Widget Components

| No | Component | Status |
|---|---|---|
| 1 | widgets/stat-card.blade.php | ☐ |
| 2 | widgets/chart-card.blade.php | ☐ |
| 3 | widgets/calendar-mini.blade.php | ☐ |
| 4 | widgets/timeline.blade.php | ☐ |
| 5 | widgets/schedule-list.blade.php | ☐ |
| 6 | widgets/room-status.blade.php | ☐ |
| 7 | widgets/announcement-card.blade.php | ☐ |
| 8 | widgets/notification-list.blade.php | ☐ |

---

# 23. Traceability Matrix

## 23.1 Page - Component Mapping

| Page | Layout | Components | Widgets |
|---|---|---|---|
| Login | guest | form/input, form/form-group | - |
| Dashboard | app | card, data-table, dropdown | stat-card, chart-card, calendar-mini, timeline, schedule-list, room-status, announcement-card |
| Jadwal | app | card, data-table, modal, form/*, badge, pagination | - |
| Kalender | app | card, calendar, modal | - |
| UTS/UAS | app | card, data-table, tabs, badge | - |
| Jadwal Dosen | app | card, avatar | schedule-list |
| Jadwal Mahasiswa | app | card, badge | schedule-list |
| Mata Kuliah | app | card, data-table, modal, form/* | - |
| Ruangan | app | card, grid, badge | chart-card |
| Status Ruangan | app | card, grid, badge, search-box | room-status |
| Pengumuman | app | card, badge, dropdown | announcement-card |
| Notifikasi | app | card, badge | notification-list |
| Laporan | app | card, tabs | chart-card |
| Profil | app | card, form/* | - |
| Pengaturan | app | card, tabs, form/* | - |

## 23.2 Role - Page Access

| Page | Super Admin | Admin | Dosen | Mahasiswa |
|---|---|---|---|---|
| Dashboard | ✅ | ✅ | ✅ | ✅ |
| Jadwal | ✅ | ✅ | ❌ | ❌ |
| Kalender | ✅ | ✅ | ✅ | ✅ |
| UTS/UAS | ✅ | ✅ | ❌ | ❌ |
| Jadwal Dosen | ✅ | ✅ | ✅ | ❌ |
| Jadwal Mahasiswa | ✅ | ✅ | ❌ | ✅ |
| Mata Kuliah | ✅ | ✅ | ❌ | ❌ |
| Ruangan | ✅ | ✅ | ❌ | ❌ |
| Status Ruangan | ✅ | ✅ | ✅ | ✅ |
| Pengumuman | ✅ | ✅ | ✅ | ✅ |
| Notifikasi | ✅ | ✅ | ✅ | ✅ |
| Laporan | ✅ | ✅ | ❌ | ❌ |
| Profil | ✅ | ✅ | ✅ | ✅ |
| Pengaturan | ✅ | ❌ | ❌ | ❌ |

---

# 24. Ringkasan

## 24.1 Statistik Design System

| Aspek | Jumlah |
|---|---|
| **Total Layout** | 3 |
| **Total UI Component** | 15 |
| **Total Form Component** | 10 |
| **Total Widget Component** | 8 |
| **Total Page** | 15 |
| **Color Group** | 8 |
| **Breakpoints** | 5 |
| **Icon Set** | 30+ |

## 24.2 Technology Stack

| Komponen | Teknologi |
|---|---|
| **CSS Framework** | Tailwind CSS 4 |
| **Build Tool** | Vite |
| **JavaScript** | Alpine.js |
| **Icons** | Heroicons |
| **Fonts** | Inter, JetBrains Mono |
| **Charts** | Chart.js / ApexCharts |

---

# 25. Referensi Dokumen

| No | Dokumen | Versi |
|---|---|---|
| 1 | Wireframe v1.0 | smart_academic_wireframe.html |
| 2 | PRD_Smart_Academic_Scheduling.md | 1.0 |
| 3 | SRS_Smart_Academic_Scheduling.md | 1.0 |
| 4 | laravel-software-architecture-blueprint.md | 1.0 |
| 5 | laravel-project-structure-development-standards.md | 1.0 |

---

# 26. Change Log

| Tanggal | Versi | Deskripsi | Kategori |
|---|---|---|---|
| 23 Juli 2026 | 1.0 | Initial UI Design System | Pembuatan |

---

# 27. Version History

| Tanggal | Versi | Penulis | Deskripsi | Status |
|---|---|---|---|---|
| 23 Juli 2026 | 1.0 | Tim UI/UX | Initial UI Design System | Final |

---

*Dokumen ini menjadi acuan utama seluruh proses pembuatan UI menggunakan Tailwind CSS 4 dan Blade Components.*