<x-app-layout>
    <div class="p-5 lg:p-7 max-w-[1600px] mx-auto">
        {{-- Hero + Kalender --}}
        <div class="grid grid-cols-1 lg:grid-cols-[1fr_320px] gap-5 mb-6">
            {{-- Hero Banner --}}
            <div class="hero-banner">
                <img src="{{ asset('images/SILUET LOGO ITICM.png') }}" alt="" class="hero-banner__logo-bg" aria-hidden="true">
                <div class="hero-banner__greeting">
                    <span class="hero-banner__badge">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                        <span id="dagTime">{{ now()->translatedFormat('l') }}, <span id="liveClock">{{ now()->format('H:i') }}</span></span>
                    </span>
                    <h1 class="hero-banner__title" id="greetingText" data-user="{{ $user->name }}">Selamat {{ now()->format('H') < 12 ? 'Pagi' : (now()->format('H') < 15 ? 'Siang' : (now()->format('H') < 18 ? 'Sore' : 'Malam')) }}, {{ $user->name }}</h1>
                    <p class="hero-banner__subtitle">{{ now()->translatedFormat('d F Y') }} · {{ $activeSemester['is_available'] ? $activeSemester['label'] : $activeSemester['name'] }}</p>
                </div>
                
            </div>

            {{-- Mini Calendar --}}
            <div class="dashboard-panel bg-white rounded-xl border border-gray-100 shadow-sm p-5 flex flex-col">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">Kalender</h2>
                    <span class="text-sm font-semibold text-gray-500">{{ $miniCalendar['month'] }}</span>
                </div>
                <div class="db-cal-grid flex-1" id="calGrid"></div>
                <div class="mt-3 text-xs text-gray-400 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded" style="background:#003296;"></span> Hari ini
                </div>
            </div>
        </div>

        {{-- Stat Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
            <a href="{{ route('courses.index') }}" class="fin-card">
                <div class="fin-card__head">
                    <div class="fin-card__icon" style="background: #f0fdf4;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 14l9-5-9-5-9 5 9 5z"/><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                    </div>
                    <div>
                        <div class="fin-card__title">Total Mata Kuliah</div>
                        <span class="fin-card__subtitle">Mata Kuliah Aktif</span>
                    </div>
                </div>
                <div class="fin-card__body">
                    <div class="fin-card__value">{{ number_format($statistics['total_courses']) }}</div>
                    <div class="fin-card__foot">
                        <span class="fin-card__meta-label">Tahun Akademik Ini</span>
                        <span class="fin-card__trend fin-card__trend--neutral">Aktif</span>
                    </div>
                </div>
            </a>
            <a href="{{ route('schedules.index') }}" class="fin-card">
                <div class="fin-card__head">
                    <div class="fin-card__icon" style="background: #eff6ff;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div>
                        <div class="fin-card__title">Total Dosen</div>
                        <span class="fin-card__subtitle">{{ number_format($statistics['total_lecturers']) }} Aktif Mengajar</span>
                    </div>
                </div>
                <div class="fin-card__body">
                    <div class="fin-card__value">{{ number_format($statistics['total_lecturers']) }}</div>
                    <div class="fin-card__foot">
                        <span class="fin-card__meta-label">Pengajar</span>
                        <span class="fin-card__trend fin-card__trend--neutral">Aktif</span>
                    </div>
                </div>
            </a>
            <a href="{{ route('schedules.index') }}" class="fin-card">
                <div class="fin-card__head">
                    <div class="fin-card__icon" style="background: #fef3c7;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                    </div>
                    <div>
                        <div class="fin-card__title">Total Mahasiswa</div>
                        <span class="fin-card__subtitle">Seluruh Program Studi</span>
                    </div>
                </div>
                <div class="fin-card__body">
                    <div class="fin-card__value">{{ number_format($statistics['total_students'], 0, ',', '.') }}</div>
                    <div class="fin-card__foot">
                        <span class="fin-card__meta-label">vs Semester Lalu</span>
                        <span class="fin-card__trend fin-card__trend--up">+{{ number_format($statistics['student_growth'], 1) }}%</span>
                    </div>
                </div>
            </a>
            <a href="{{ route('rooms.index') }}" class="fin-card">
                <div class="fin-card__head">
                    <div class="fin-card__icon" style="background: #fae8ff;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c026d3" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    </div>
                    <div>
                        <div class="fin-card__title">Total Ruangan</div>
                        <span class="fin-card__subtitle">{{ $statistics['rooms_in_maintenance'] }} Pemeliharaan</span>
                    </div>
                </div>
                <div class="fin-card__body">
                    <div class="fin-card__value">{{ number_format($statistics['total_rooms']) }}</div>
                    <div class="fin-card__foot">
                        <span class="fin-card__meta-label">Kapasitas Total</span>
                        <span class="fin-card__trend fin-card__trend--neutral">Tersedia</span>
                    </div>
                </div>
            </a>
        </div>

        {{-- Main Layout --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            {{-- Left Column (2/3) --}}
            <div class="lg:col-span-2 flex flex-col gap-5 min-w-0">

                {{-- Jadwal Hari Ini --}}
                <div class="dashboard-panel bg-white rounded-xl border border-gray-100 shadow-sm">
                    <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900">Jadwal Hari Ini</h2>
                        <a href="{{ route('schedules.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Lihat Semua</a>
                    </div>
                    <div class="p-5 space-y-4">
                        @forelse($todaySchedule as $schedule)
                            @php
                                $status = $schedule['status'] ?? 'Akan Datang';
                                $statusConfig = match($status) {
                                    'Berlangsung' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'dot' => 'bg-green-500'],
                                    'Selesai' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-600', 'dot' => 'bg-gray-400'],
                                    default => ['bg' => 'bg-amber-100', 'text' => 'text-amber-700', 'dot' => 'bg-amber-500'],
                                };
                            @endphp
                            <div class="flex items-center gap-4 p-3 rounded-lg hover:bg-gray-50 transition-colors">
                                @php $times = explode(' - ', $schedule['time']); @endphp
                                <div class="text-center w-20 flex-shrink-0">
                                    <p class="text-sm font-semibold text-gray-900">{{ $times[0] ?? '' }}</p>
                                    <p class="text-xs text-gray-400">- {{ $times[1] ?? '' }}</p>
                                </div>
                                <div class="w-px h-10 bg-gray-200"></div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-medium text-gray-900 truncate">{{ $schedule['course_name'] ?? 'N/A' }}</p>
                                    <p class="text-sm text-gray-500">{{ $schedule['lecturer_name'] ?? 'N/A' }} · {{ $schedule['room_name'] ?? 'N/A' }}</p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusConfig['bg'] }} {{ $statusConfig['text'] }}">{{ $status }}</span>
                            </div>
                        @empty
                            <div class="text-center py-8 text-sm text-gray-400">Tidak ada jadwal hari ini</div>
                        @endforelse
                    </div>
                </div>

                {{-- Room Pulse Timeline --}}
                <div class="dashboard-panel bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-gray-900">Denyut Penggunaan Ruangan — Hari Ini</h2>
                        <a href="{{ route('rooms.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Kelola Ruangan</a>
                    </div>
                    <div class="space-y-2 mb-4 text-xs text-gray-500 flex flex-wrap gap-4">
                        <span class="flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded" style="background:#003296;"></i>Terpakai</span>
                        <span class="flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded" style="background:#E2E8F0;"></i>Kosong</span>
                        <span class="flex items-center gap-1.5"><i class="w-2.5 h-2.5 rounded" style="background:#D4890A;"></i>Pemeliharaan</span>
                        <span class="flex items-center gap-1.5 text-red-500 font-medium">┃ Sekarang</span>
                    </div>
                    <div id="pulseRows"></div>
                    <div class="grid grid-cols-[auto_1fr] gap-4 mt-2">
                        <div></div>
                        <div class="flex justify-between text-[10px] text-gray-400">
                            <span>07:00</span><span>10:00</span><span>13:00</span><span>16:00</span><span>19:00</span><span>21:00</span>
                        </div>
                    </div>
                </div>

                {{-- Weekly Usage Chart --}}
            <div class="dashboard-panel bg-white rounded-xl border border-gray-100 shadow-sm p-5 flex flex-col flex-1">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">Grafik Penggunaan Ruangan (Minggu Ini)</h2>
                    <a href="{{ route('rooms.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Detail</a>
                </div>
                <div class="flex-1 min-h-[6rem] relative">
                    <canvas id="weeklyChart" class="absolute inset-0 w-full h-full"></canvas>
                </div>
            </div>

            </div>

            {{-- Right Column (1/3) --}}
            <div class="flex flex-col gap-5">

                {{-- Pengumuman Terbaru --}}
                <div class="dashboard-panel bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-gray-900">Pengumuman Terbaru</h2>
                        <a href="{{ route('announcements.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Lihat Semua</a>
                    </div>
                    @forelse($announcements as $announcement)
                        @php
                            $isUrgent = str()->contains(strtolower($announcement['priority'] ?? ''), 'penting') || str()->contains(strtolower($announcement['priority'] ?? ''), 'mendesak');
                        @endphp
                        <div class="border-b border-gray-100 py-3 last:border-0 last:py-0">
                            @if($isUrgent)
                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold bg-red-50 text-red-600 mb-1">{{ $announcement['category'] ?? 'Penting' }}</span>
                            @else
                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-600 mb-1">{{ $announcement['category'] ?? 'Info' }}</span>
                            @endif
                            <p class="font-medium text-gray-900 text-sm">{{ $announcement['title'] }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $announcement['date'] }} · {{ $announcement['time_ago'] }}</p>
                        </div>
                    @empty
                        <div class="text-center py-4 text-sm text-gray-400">Tidak ada pengumuman</div>
                    @endforelse
                </div>

                {{-- Aktivitas Terakhir --}}
                <div class="dashboard-panel bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Aktivitas Terakhir</h2>
                    @foreach($recentActivity as $activity)
                        @php
                            $action = $activity['action'] ?? '';
                            $avConfig = match(true) {
                                str()->contains($action, 'menambahkan') => ['bg' => 'bg-blue-100', 'text' => 'text-blue-600'],
                                str()->contains($action, 'memperbarui') => ['bg' => 'bg-green-100', 'text' => 'text-green-600'],
                                str()->contains($action, 'menghapus') => ['bg' => 'bg-red-100', 'text' => 'text-red-600'],
                                default => ['bg' => 'bg-gray-100', 'text' => 'text-gray-600'],
                            };
                        @endphp
                        <div class="flex gap-3 py-3 border-b border-gray-100 last:border-0 last:py-0">
                            <div class="w-8 h-8 rounded-lg {{ $avConfig['bg'] }} flex items-center justify-center flex-shrink-0 text-sm font-bold {{ $avConfig['text'] }}">
                                {{ $activity['initials'] ?? '?' }}
                            </div>
                            <div>
                                <p class="text-sm text-gray-900"><span class="font-semibold">{{ $activity['user'] }}</span> {{ $activity['action'] }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $activity['time'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Akses Cepat --}}
                <div class="dashboard-panel bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Akses Cepat</h2>
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('courses.index') }}" class="flex flex-col items-center justify-center p-3 rounded-lg border border-gray-100 hover:border-blue-100 hover:bg-blue-50 hover:text-blue-700 transition-colors group">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-600 mb-2 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 14l9-5-9-5-9 5 9 5z" /><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" /></svg>
                            <span class="text-[11px] font-semibold text-gray-600 group-hover:text-blue-700 transition-colors">Mata Kuliah</span>
                        </a>
                        <a href="{{ route('schedules.index') }}" class="flex flex-col items-center justify-center p-3 rounded-lg border border-gray-100 hover:border-green-100 hover:bg-green-50 hover:text-green-700 transition-colors group">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-green-600 mb-2 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2" /><line x1="16" y1="2" x2="16" y2="6" /><line x1="8" y1="2" x2="8" y2="6" /><line x1="3" y1="10" x2="21" y2="10" /></svg>
                            <span class="text-[11px] font-semibold text-gray-600 group-hover:text-green-700 transition-colors">Jadwal Baru</span>
                        </a>
                        <a href="{{ route('rooms.index') }}" class="flex flex-col items-center justify-center p-3 rounded-lg border border-gray-100 hover:border-purple-100 hover:bg-purple-50 hover:text-purple-700 transition-colors group">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-purple-600 mb-2 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                            <span class="text-[11px] font-semibold text-gray-600 group-hover:text-purple-700 transition-colors">Kelola Ruang</span>
                        </a>
                        <a href="{{ route('faculties.index') }}" class="flex flex-col items-center justify-center p-3 rounded-lg border border-gray-100 hover:border-amber-100 hover:bg-amber-50 hover:text-amber-700 transition-colors group">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-amber-600 mb-2 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            <span class="text-[11px] font-semibold text-gray-600 group-hover:text-amber-700 transition-colors">Data Fakultas</span>
                        </a>
                    </div>
                </div>

                {{-- Progres Semester --}}
                <div class="dashboard-panel bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-2">
                        <h2 class="text-lg font-semibold text-gray-900">Progres Semester</h2>
                        <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded">Minggu {{ $activeSemester['week'] }} / {{ $activeSemester['total_weeks'] }}</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="relative w-24 h-24 flex-shrink-0">
                            <canvas id="semesterProgressChart"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                <span class="text-lg font-bold text-blue-700">{{ $activeSemester['progress_pct'] }}%</span>
                                <span class="text-[9px] font-medium text-gray-400 uppercase tracking-wide">Selesai</span>
                            </div>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-gray-500 leading-relaxed">{{ $activeSemester['name'] }} {{ $activeSemester['label'] }} berjalan optimal.</p>
                            <div class="mt-3 space-y-1 text-[10px] text-gray-400 font-medium">
                                <p>Mulai: {{ $activeSemester['is_available'] ? $activeSemester['start_date']->translatedFormat('d M') : 'Awal Perkuliahan' }}</p>
                                <p>Target: {{ $activeSemester['is_available'] ? 'UAS (' . $activeSemester['end_date']->translatedFormat('M') . ')' : 'UAS' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Ringkasan Ruangan --}}
                <div class="dashboard-panel bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-gray-900">Status Ruangan</h2>
                        <span class="flex items-center justify-center w-5 h-5 rounded-full bg-blue-100 text-blue-600 text-[10px] font-bold">{{ $roomStatus['occupied'] }}</span>
                    </div>
                    <div class="space-y-3">
                        <a href="{{ route('rooms.index') }}" class="flex items-start gap-3 p-3 rounded-lg border border-gray-100 hover:border-gray-200 hover:shadow-sm transition-all cursor-pointer">
                            <div class="w-8 h-8 rounded-lg bg-green-50 text-green-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">Tersedia</p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $roomStatus['empty'] }} ruangan siap digunakan.</p>
                            </div>
                        </a>
                        <a href="{{ route('rooms.index') }}" class="flex items-start gap-3 p-3 rounded-lg border border-gray-100 hover:border-gray-200 hover:shadow-sm transition-all cursor-pointer">
                            <div class="w-8 h-8 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">Dipakai</p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $roomStatus['occupied'] }} ruangan sedang dipakai.</p>
                            </div>
                        </a>
                        <a href="{{ route('rooms.index') }}" class="flex items-start gap-3 p-3 rounded-lg border border-gray-100 hover:border-gray-200 hover:shadow-sm transition-all cursor-pointer">
                            <div class="w-8 h-8 rounded-lg bg-red-50 text-red-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">Pemeliharaan</p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $roomStatus['maintenance'] }} ruangan dalam pemeliharaan.</p>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- Laporan Cepat --}}
                <div class="dashboard-panel bg-white rounded-xl border border-gray-100 shadow-sm p-5 flex flex-col flex-1">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Laporan & Rekapitulasi</h2>
                    <div class="flex-1 flex flex-col justify-center space-y-3">
                        <a href="{{ route('reports.index') }}" class="flex items-center justify-between p-3 rounded-lg border border-gray-100 hover:border-blue-200 hover:bg-blue-50 transition-colors group">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900 group-hover:text-blue-700 transition-colors">Rekap Kehadiran</p>
                                    <p class="text-[11px] text-gray-500 mt-0.5">PDF • Diperbarui Hari Ini</p>
                                </div>
                            </div>
                            <div class="w-7 h-7 rounded-full bg-white flex items-center justify-center shadow-sm text-gray-400 group-hover:text-blue-600 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                            </div>
                        </a>
                        <a href="{{ route('reports.index') }}" class="flex items-center justify-between p-3 rounded-lg border border-gray-100 hover:border-green-200 hover:bg-green-50 transition-colors group">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-green-100 text-green-600 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="8" y1="13" x2="16" y2="13"></line><line x1="8" y1="17" x2="16" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900 group-hover:text-green-700 transition-colors">Penggunaan Ruang</p>
                                    <p class="text-[11px] text-gray-500 mt-0.5">Excel • Data Bulanan</p>
                                </div>
                            </div>
                            <div class="w-7 h-7 rounded-full bg-white flex items-center justify-center shadow-sm text-gray-400 group-hover:text-green-600 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Stats --}}
        <div class="dashboard-panel bg-white rounded-xl border border-gray-100 shadow-sm p-5 mt-6">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Statistik Perkuliahan Semester Ini</h2>
                    <p class="text-sm text-gray-500 mt-0.5">Ringkasan distribusi beban akademik</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Distribusi SKS per Hari --}}
                <div>
                    <p class="text-sm font-semibold text-gray-700 mb-3">Distribusi SKS per Hari</p>
                    <div class="h-32"><canvas id="sksChart"></canvas></div>
                </div>

                {{-- Beban Mengajar per Fakultas --}}
                <div>
                    <p class="text-sm font-semibold text-gray-700 mb-3">Beban Mengajar per Fakultas</p>
                    <div class="space-y-3">
                        @foreach($semesterStats['teaching_load'] as $load)
                            <div class="flex items-center gap-3">
                                <div class="w-20 text-sm font-medium text-gray-700">{{ $load['faculty'] }}</div>
                                <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-blue-600 rounded-full" style="width:{{ $load['percentage'] }}%"></div>
                                </div>
                                <div class="w-12 text-right text-sm font-bold text-gray-900">{{ $load['percentage'] }}%</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Tingkat Penggunaan Gedung --}}
                <div>
                    <p class="text-sm font-semibold text-gray-700 mb-3">Tingkat Penggunaan Gedung</p>
                    <div class="space-y-3">
                        @foreach($semesterStats['building_usage'] as $building)
                            @php
                                $barColor = $building['percentage'] >= 80 ? 'bg-red-500' : ($building['percentage'] >= 60 ? 'bg-amber-500' : 'bg-green-500');
                            @endphp
                            <div class="flex items-center gap-3">
                                <div class="w-20 text-sm font-medium text-gray-700">{{ $building['building'] }}</div>
                                <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full {{ $barColor }} rounded-full" style="width:{{ $building['percentage'] }}%"></div>
                                </div>
                                <div class="w-12 text-right text-sm font-bold text-gray-900">{{ $building['percentage'] }}%</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // ---- Calendar ----
        const calGrid = document.getElementById('calGrid');
        if (calGrid) {
            const dows = ['S','S','R','K','J','S','M'];
            const daysInMonth = {{ $miniCalendar['days_in_month'] }};
            const startDayOfWeek = {{ $miniCalendar['start_day_of_week'] }};
            const currentDay = {{ $miniCalendar['current_day'] }};
            let calHtml = dows.map(d => `<div class="dow">${d}</div>`).join('');

            const prevMonthDays = startDayOfWeek === 0 ? 6 : startDayOfWeek - 1;
            for (let i = prevMonthDays; i > 0; i--) {
                calHtml += `<div class="day muted">${i}</div>`;
            }
            for (let d = 1; d <= daysInMonth; d++) {
                let cls = 'day';
                if (d === currentDay) cls += ' today';
                calHtml += `<div class="${cls}">${d}</div>`;
            }
            const totalCells = prevMonthDays + daysInMonth;
            const remaining = (7 - (totalCells % 7)) % 7;
            for (let d = 1; d <= remaining; d++) {
                calHtml += `<div class="day muted">${d}</div>`;
            }
            calGrid.innerHTML = calHtml;
        }

        // ---- Room Pulse Timeline ----
        const pulseContainer = document.getElementById('pulseRows');
        if (pulseContainer) {
            const pulses = @json($roomPulses['pulses'] ?? []);
            const dayStart = {{ $roomPulses['day_start'] ?? 7 }};
            const dayEnd = {{ $roomPulses['day_end'] ?? 21 }};
            const nowHour = {{ $roomPulses['now_hour'] ?? 10 }};

            let html = '';
            pulses.forEach(function(room) {
                let blocksHtml = '';
                if (room.blocks && room.blocks.length > 0) {
                    room.blocks.forEach(function(b) {
                        const left = ((b.start - dayStart) / (dayEnd - dayStart)) * 100;
                        const width = ((b.end - b.start) / (dayEnd - dayStart)) * 100;
                        const color = b.type === 'maintenance' ? '#C86400' : '#003296';
                        blocksHtml += `<div class="db-pulse-block" style="left:${left}%;width:${width}%;background:${color};" title="${b.course || ''} — ${b.lecturer || ''}"></div>`;
                    });
                }
                const nowLeft = ((nowHour - dayStart) / (dayEnd - dayStart)) * 100;
                html += `<div class="db-pulse-row">
                    <div class="db-pulse-room">${room.name}</div>
                    <div class="db-pulse-track">${blocksHtml}<div class="db-pulse-now" style="left:${nowLeft}%;"></div></div>
                </div>`;
            });
            pulseContainer.innerHTML = html;
        }

        // ---- Chart.js defaults ----
        if (typeof Chart !== 'undefined') {
            Chart.defaults.font.family = "'Inter', sans-serif";
            Chart.defaults.color = '#94A3B8';
            Chart.defaults.font.size = 11.5;

            // Weekly usage chart
            const weeklyCtx = document.getElementById('weeklyChart');
            if (weeklyCtx) {
                new Chart(weeklyCtx, {
                    type: 'bar',
                    data: {
                        labels: @json(collect($weeklyUsage)->pluck('day')),
                        datasets: [{
                            label: 'Ruangan Terpakai',
                            data: @json(collect($weeklyUsage)->pluck('percentage')),
                            backgroundColor: '#003296',
                            borderRadius: 6,
                            maxBarThickness: 14
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { display: false } },
                            y: { grid: { color: '#F1F5F9' }, beginAtZero: true, ticks: { stepSize: 20 } }
                        }
                    }
                });
            }

            // Semester progress doughnut
            const semesterProgressCtx = document.getElementById('semesterProgressChart');
            if (semesterProgressCtx) {
                const semesterProgress = {{ (int) $activeSemester['progress_pct'] }};
                new Chart(semesterProgressCtx, {
                    type: 'doughnut',
                    data: {
                        datasets: [{
                            data: [semesterProgress, Math.max(0, 100 - semesterProgress)],
                            backgroundColor: ['#003296', '#E8EEF8'],
                            borderWidth: 0,
                            borderRadius: 5,
                            spacing: 2,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '78%',
                        rotation: -90,
                        circumference: 360,
                        plugins: { tooltip: { enabled: false }, legend: { display: false } }
                    }
                });
            }

            // SKS distribution chart
            const sksCtx = document.getElementById('sksChart');
            if (sksCtx) {
                new Chart(sksCtx, {
                    type: 'line',
                    data: {
                        labels: @json(collect($semesterStats['sks_distribution'])->pluck('day')),
                        datasets: [{
                            data: @json(collect($semesterStats['sks_distribution'])->pluck('total_sks')),
                            borderColor: '#003296',
                            backgroundColor: 'rgba(0,50,150,0.08)',
                            fill: true,
                            tension: 0.35,
                            pointRadius: 3,
                            pointBackgroundColor: '#003296',
                            borderWidth: 2.5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { display: false } },
                            y: { grid: { color: '#F1F5F9' } }
                        }
                    }
                });
            }
        }
    });

    // ---- Live Clock & Greeting ----
    function updateClock() {
        const now = new Date();
        const h = String(now.getHours()).padStart(2, '0');
        const m = String(now.getMinutes()).padStart(2, '0');
        const el = document.getElementById('liveClock');
        if (el) el.textContent = h + ':' + m;
        const g = document.getElementById('greetingText');
        if (g) {
            const hr = now.getHours();
            const greet = hr < 12 ? 'Pagi' : (hr < 15 ? 'Siang' : (hr < 18 ? 'Sore' : 'Malam'));
            g.textContent = 'Selamat ' + greet + ', ' + g.dataset.user;
        }
    }
    updateClock();
    setInterval(updateClock, 10000);
    </script>
</x-app-layout>
