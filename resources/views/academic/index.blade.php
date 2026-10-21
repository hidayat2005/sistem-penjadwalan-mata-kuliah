<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-xl text-gray-800">Jadwal Perkuliahan</h2>
                <p class="text-sm text-gray-500">Kelola seluruh jadwal perkuliahan semester aktif</p>
            </div>
            @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('schedules.create') }}" data-crud-modal data-crud-modal-title="Tambah Jadwal Perkuliahan" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-blue-600 to-blue-700 rounded-xl shadow-md shadow-blue-200 hover:shadow-lg hover:shadow-blue-300 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Tambah Jadwal
            </a>
            @endif
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">{{ session('success') }}</div>
            @endif
            @if($errors->has('conflict'))
                <div class="p-4 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">{{ $errors->first('conflict') }}</div>
            @endif



            @php
                $dayOrder = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                $grouped = $schedules->groupBy(function ($s) use ($dayOrder) {
                    return array_search($s->day, $dayOrder);
                })->sortKeys();

                $dayColors = [
                    'Senin'    => ['bg' => 'bg-blue-50',  'border' => 'border-blue-200',  'dot' => 'bg-blue-500',    'accent' => 'text-blue-700'],
                    'Selasa'   => ['bg' => 'bg-emerald-50','border' => 'border-emerald-200','dot' => 'bg-emerald-500','accent' => 'text-emerald-700'],
                    'Rabu'     => ['bg' => 'bg-amber-50', 'border' => 'border-amber-200', 'dot' => 'bg-amber-500',   'accent' => 'text-amber-700'],
                    'Kamis'    => ['bg' => 'bg-purple-50','border' => 'border-purple-200','dot' => 'bg-purple-500',  'accent' => 'text-purple-700'],
                    'Jumat'    => ['bg' => 'bg-rose-50',  'border' => 'border-rose-200',  'dot' => 'bg-rose-500',    'accent' => 'text-rose-700'],
                    'Sabtu'    => ['bg' => 'bg-slate-50', 'border' => 'border-slate-200', 'dot' => 'bg-slate-500',   'accent' => 'text-slate-700'],
                    'Minggu'   => ['bg' => 'bg-slate-50', 'border' => 'border-slate-200', 'dot' => 'bg-slate-500',   'accent' => 'text-slate-700'],
                ];

                $statusBadge = [
                    'Aktif'  => 'bg-green-100 text-green-700',
                    'Dipesan' => 'bg-amber-100 text-amber-700',
                    'Selesai' => 'bg-gray-100 text-gray-500',
                ];

                $currentDay = now()->translatedFormat('l');
            @endphp

            @if($schedules->isEmpty())
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-12 text-center">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <p class="text-gray-500 font-medium text-lg">Belum ada jadwal perkuliahan</p>
                    <p class="text-sm text-gray-400 mt-1">Klik "Tambah Jadwal" untuk membuat jadwal baru</p>
                </div>
            @else
                @foreach($grouped as $dayIndex => $daySchedules)
                    @php
                        $dayName = $dayOrder[$dayIndex] ?? '';
                        $colors = $dayColors[$dayName] ?? $dayColors['Senin'];
                        $isToday = $dayName === $currentDay;
                        $sorted = $daySchedules->sortBy('start_time');
                    @endphp
                    <div class="bg-white rounded-xl border {{ $colors['border'] }} shadow-sm overflow-hidden {{ $isToday ? 'ring-2 ring-offset-2 ring-blue-300' : '' }}">
                        {{-- Day Header --}}
                        <div class="{{ $colors['bg'] }} px-5 py-3 border-b {{ $colors['border'] }} flex items-center gap-3">
                            <span class="w-2.5 h-2.5 rounded-full {{ $colors['dot'] }}"></span>
                            <h3 class="font-bold text-[15px] {{ $colors['accent'] }}">{{ $dayName }}</h3>
                            @if($isToday)
                                <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-blue-600 text-white rounded-full">Hari Ini</span>
                            @endif
                            <span class="ml-auto text-xs font-medium {{ $colors['accent'] }} opacity-70">{{ $sorted->count() }} jadwal</span>
                        </div>

                        {{-- Schedule List --}}
                        <div class="divide-y divide-gray-100">
                            @foreach($sorted as $schedule)
                                <div class="flex items-stretch hover:bg-gray-50/50 transition-colors">
                                    {{-- Time Block --}}
                                    <div class="w-[120px] flex-shrink-0 px-4 py-4 flex flex-col items-center justify-center border-r border-gray-100 {{ $isToday ? 'bg-blue-50/30' : '' }}">
                                        <span class="text-sm font-bold text-ink-navy">{{ substr($schedule->start_time, 0, 5) }}</span>
                                        <span class="text-[10px] text-gray-400 my-0.5">→</span>
                                        <span class="text-xs text-gray-500">{{ substr($schedule->end_time, 0, 5) }}</span>
                                    </div>

                                    {{-- Content --}}
                                    <div class="flex-1 px-5 py-4">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="min-w-0">
                                                <h4 class="text-[14px] font-bold text-gray-900 truncate">{{ $schedule->course?->name ?? '-' }}</h4>
                                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-1.5">
                                                    <span class="inline-flex items-center gap-1 text-xs text-gray-500">
                                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                                        {{ $schedule->lecturer?->name ?? '-' }}
                                                    </span>
                                                    <span class="inline-flex items-center gap-1 text-xs text-gray-500">
                                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                                                        {{ $schedule->room?->name ?? '-' }}
                                                    </span>
                                                    @if($schedule->class_name)
                                                        <span class="inline-flex items-center gap-1 text-xs text-gray-500">
                                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                                            Kelas {{ $schedule->class_name }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            {{-- Right Side: Status + Actions --}}
                                            <div class="flex flex-col items-end gap-2 flex-shrink-0">
                                                <div class="flex items-center gap-2">
                                                    @if($schedule->publikasi_status === 'Draft')
                                                        <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-red-100 text-red-700">Draft (Konflik)</span>
                                                    @elseif($schedule->publikasi_status === 'Final')
                                                        <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-blue-100 text-blue-700">Belum Dipublikasi</span>
                                                    @else
                                                        <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-green-100 text-green-700">Dipublikasi</span>
                                                    @endif
                                                    <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full {{ $statusBadge[$schedule->status] ?? 'bg-gray-100 text-gray-500' }}">
                                                        {{ $schedule->status }}
                                                    </span>
                                                </div>
                                                <div class="flex gap-1 mt-1">
                                                    @if(auth()->user()->hasRole('admin'))
                                                        @if($schedule->publikasi_status === 'Draft')
                                                            <a href="{{ route('schedules.conflict', $schedule) }}" class="p-1.5 px-3 text-xs font-bold text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors flex items-center shadow-sm" title="Selesaikan Konflik">
                                                                Selesaikan
                                                            </a>
                                                        @endif
                                                        @if($schedule->publikasi_status === 'Final')
                                                            <form action="{{ route('schedules.publish', $schedule) }}" method="POST" onsubmit="return confirm('Publikasikan jadwal ini agar bisa dilihat Dosen dan Mahasiswa?')">
                                                                @csrf
                                                                <button type="submit" class="p-1.5 px-3 text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors flex items-center shadow-sm" title="Publikasi">
                                                                    Publikasi
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endif
                                                    
                                                    <a href="{{ route('schedules.show', $schedule) }}" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Detail">
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                    </a>
                                                    
                                                    @if(auth()->user()->hasRole('admin'))
                                                    <a href="{{ route('schedules.edit', $schedule) }}" data-crud-modal data-crud-modal-title="Edit Jadwal Perkuliahan" class="p-1.5 text-gray-400 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-colors" title="Edit">
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                    </a>
                                                    <form action="{{ route('schedules.destroy', $schedule) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        </button>
                                                    </form>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</x-app-layout>
