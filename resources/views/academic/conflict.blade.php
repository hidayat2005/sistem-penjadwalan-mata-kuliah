<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <div class="w-9 h-9 bg-amber-100 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h2 class="font-bold text-xl text-gray-800">Konflik Jadwal Terdeteksi</h2>
                </div>
                <p class="text-sm text-gray-500 ml-12">Algoritma Greedy telah menganalisis dan menemukan jadwal alternatif terbaik untuk Anda</p>
            </div>
            <a href="{{ route('schedules.index') }}"
               class="px-4 py-2 text-sm text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- === INFO JADWAL YANG KONFLIK === --}}
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-amber-200 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-amber-900 text-base mb-1">Jadwal yang Diproses (Status: Draft)</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-3">
                            <div>
                                <p class="text-xs text-amber-600 uppercase tracking-wide font-medium">Mata Kuliah</p>
                                <p class="text-sm font-semibold text-amber-900">{{ $schedule->course->name ?? '-' }}</p>
                                <p class="text-xs text-amber-600">{{ $schedule->course->code ?? '' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-amber-600 uppercase tracking-wide font-medium">Dosen</p>
                                <p class="text-sm font-semibold text-amber-900">{{ $schedule->lecturer->name ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-amber-600 uppercase tracking-wide font-medium">Waktu Asal</p>
                                <p class="text-sm font-semibold text-amber-900">{{ $schedule->day }}</p>
                                <p class="text-xs text-amber-600">{{ $schedule->start_time?->format('H:i') }} – {{ $schedule->end_time?->format('H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-amber-600 uppercase tracking-wide font-medium">Ruangan Asal</p>
                                <p class="text-sm font-semibold text-amber-900">{{ $schedule->room->name ?? '-' }}</p>
                                <p class="text-xs text-amber-600">Kapasitas: {{ $schedule->room->capacity ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- === DAFTAR KONFLIK TERDETEKSI === --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                    <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Konflik yang Terdeteksi</h3>
                        <p class="text-xs text-gray-500">{{ $konflikList->count() }} jenis konflik ditemukan</p>
                    </div>
                </div>
                <div class="divide-y divide-gray-50">
                    @forelse($konflikList as $konflik)
                        <div class="px-6 py-4 flex items-start gap-4">
                            {{-- Badge Jenis Konflik --}}
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold flex-shrink-0
                                {{ $konflik->jenis_konflik === 'Ruangan' ? 'bg-red-100 text-red-700' :
                                   ($konflik->jenis_konflik === 'Dosen' ? 'bg-purple-100 text-purple-700' : 'bg-orange-100 text-orange-700') }}">
                                @if($konflik->jenis_konflik === 'Ruangan')
                                    🏫
                                @elseif($konflik->jenis_konflik === 'Dosen')
                                    👨‍🏫
                                @else
                                    ⏰
                                @endif
                                {{ $konflik->jenis_konflik }}
                            </span>
                            <div class="flex-1">
                                <p class="text-sm text-gray-700">{{ $konflik->deskripsi }}</p>
                                @if($konflik->conflictingSchedule)
                                    <p class="text-xs text-gray-400 mt-1">
                                        Bentrok dengan: <strong>{{ $konflik->conflictingSchedule->course->name ?? '-' }}</strong>
                                        ({{ $konflik->conflictingSchedule->class_name }})
                                        di {{ $konflik->conflictingSchedule->room->name ?? '-' }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-gray-400 text-sm">
                            Tidak ada konflik yang ditemukan.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- === REKOMENDASI ALGORITMA GREEDY === --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-100">
                    <div class="flex items-center gap-3 mb-1">
                        <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Rekomendasi Algoritma Greedy</h3>
                            <p class="text-xs text-gray-500">Diurutkan berdasarkan skor terbaik · {{ $rekomendasi->count() }} alternatif ditemukan</p>
                        </div>
                    </div>
                    {{-- Penjelasan bobot --}}
                    <div class="mt-3 flex flex-wrap gap-2">
                        @php
                            $bobots = [
                                ['label' => 'Kapasitas Ruangan', 'pct' => '35%', 'color' => 'bg-blue-100 text-blue-700'],
                                ['label' => 'Efisiensi Waktu', 'pct' => '25%', 'color' => 'bg-purple-100 text-purple-700'],
                                ['label' => 'Beban Dosen', 'pct' => '20%', 'color' => 'bg-amber-100 text-amber-700'],
                                ['label' => 'Tipe Ruangan', 'pct' => '15%', 'color' => 'bg-emerald-100 text-emerald-700'],
                                ['label' => 'Preferensi Hari', 'pct' => '5%', 'color' => 'bg-gray-100 text-gray-700'],
                            ];
                        @endphp
                        @foreach($bobots as $b)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium {{ $b['color'] }}">
                                {{ $b['label'] }} <span class="font-bold">{{ $b['pct'] }}</span>
                            </span>
                        @endforeach
                    </div>
                </div>

                @if($rekomendasi->isEmpty())
                    <div class="px-6 py-12 text-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-gray-500 font-medium">Tidak ada slot alternatif yang tersedia</p>
                        <p class="text-gray-400 text-sm mt-1">Semua ruangan dan waktu sudah terisi. Silakan coba hari atau ruangan lain secara manual.</p>
                        <a href="{{ route('schedules.edit', $schedule->id) }}"
                           class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 transition">
                            Edit Manual
                        </a>
                    </div>
                @else
                    <div class="divide-y divide-gray-50">
                        @foreach($rekomendasi as $index => $rek)
                            @php
                                $isTop = $index === 0;
                                $skor  = $rek->skor;
                                $detail = $rek->detail_skor ?? [];
                                $skorPct = min(100, $skor);
                                $skorColor = $skor >= 70 ? 'text-emerald-600' : ($skor >= 45 ? 'text-amber-600' : 'text-red-500');
                                $barColor  = $skor >= 70 ? 'bg-emerald-500' : ($skor >= 45 ? 'bg-amber-500' : 'bg-red-500');
                            @endphp
                            <div class="px-6 py-5 {{ $isTop ? 'bg-emerald-50/50' : '' }} hover:bg-gray-50/70 transition">
                                <form action="{{ route('schedules.apply-recommendation', $schedule->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="rekomendasi_id" value="{{ $rek->id }}">

                                    <div class="flex items-start gap-4">
                                        {{-- Ranking Badge --}}
                                        <div class="flex flex-col items-center gap-1 flex-shrink-0 w-14">
                                            @if($isTop)
                                                <div class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center shadow-sm">
                                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                    </svg>
                                                </div>
                                                <span class="text-xs font-bold text-emerald-700">TERBAIK</span>
                                            @else
                                                <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center">
                                                    <span class="text-sm font-bold text-gray-500">#{{ $index + 1 }}</span>
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Detail Rekomendasi --}}
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-3 mb-2 flex-wrap">
                                                <span class="font-semibold text-gray-800 text-base">
                                                    {{ $rek->ruangAlternatif->name ?? $schedule->room->name }}
                                                </span>
                                                <span class="text-gray-400">•</span>
                                                <span class="text-sm text-gray-600">
                                                    {{ $rek->hari_alternatif }}
                                                    {{ $rek->jam_mulai_alternatif ? \Carbon\Carbon::parse($rek->jam_mulai_alternatif)->format('H:i') : '' }}
                                                    –
                                                    {{ $rek->jam_selesai_alternatif ? \Carbon\Carbon::parse($rek->jam_selesai_alternatif)->format('H:i') : '' }}
                                                </span>
                                                @if($rek->ruangAlternatif)
                                                    <span class="text-xs px-2 py-0.5 bg-blue-50 text-blue-600 rounded-full">
                                                        Kapasitas: {{ $rek->ruangAlternatif->capacity }} kursi
                                                    </span>
                                                    <span class="text-xs px-2 py-0.5 bg-gray-50 text-gray-500 rounded-full">
                                                        {{ ucfirst($rek->ruangAlternatif->type ?? 'Kelas') }}
                                                    </span>
                                                @endif
                                            </div>

                                            {{-- Alasan --}}
                                            <p class="text-sm text-gray-500 mb-3">{{ $rek->alasan }}</p>

                                            {{-- Skor Bar --}}
                                            <div class="flex items-center gap-3">
                                                <div class="flex-1 bg-gray-100 rounded-full h-2 max-w-xs">
                                                    <div class="{{ $barColor }} h-2 rounded-full transition-all" style="width: {{ $skorPct }}%"></div>
                                                </div>
                                                <span class="text-sm font-bold {{ $skorColor }}">{{ number_format($skor, 1) }} / 100</span>
                                            </div>

                                            {{-- Detail Skor per Kriteria --}}
                                            @if(!empty($detail))
                                                <div class="mt-3 grid grid-cols-2 md:grid-cols-5 gap-2">
                                                    @php
                                                        $criteriaLabels = [
                                                            'kapasitas_ruangan' => ['label' => 'Kapasitas', 'max' => 35, 'icon' => '🏫'],
                                                            'efisiensi_waktu'   => ['label' => 'Waktu', 'max' => 25, 'icon' => '⏰'],
                                                            'beban_dosen'       => ['label' => 'Beban Dosen', 'max' => 20, 'icon' => '👨‍🏫'],
                                                            'tipe_ruangan'      => ['label' => 'Tipe Ruang', 'max' => 15, 'icon' => '📋'],
                                                            'preferensi_hari'   => ['label' => 'Pref. Hari', 'max' => 5, 'icon' => '📅'],
                                                        ];
                                                    @endphp
                                                    @foreach($criteriaLabels as $key => $meta)
                                                        @if(isset($detail[$key]))
                                                            <div class="text-center bg-gray-50 rounded-lg px-2 py-1.5">
                                                                <div class="text-base">{{ $meta['icon'] }}</div>
                                                                <div class="text-xs font-medium text-gray-500">{{ $meta['label'] }}</div>
                                                                <div class="text-xs font-bold text-gray-700">
                                                                    {{ number_format($detail[$key], 1) }} / {{ $meta['max'] }}
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Tombol Pilih --}}
                                        <div class="flex-shrink-0">
                                            <button type="submit"
                                                    onclick="return confirm('Terapkan rekomendasi ini? Jadwal akan diupdate sesuai slot alternatif.')"
                                                    class="px-5 py-2.5 text-sm font-semibold rounded-xl transition-all
                                                        {{ $isTop
                                                            ? 'bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm shadow-emerald-200'
                                                            : 'bg-white text-gray-700 border border-gray-200 hover:border-blue-300 hover:text-blue-600' }}">
                                                @if($isTop) ✓ @endif Pilih Ini
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- === OPSI LAIN === --}}
            <div class="bg-gray-50 rounded-2xl border border-gray-200 p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-gray-700">Tidak ada rekomendasi yang cocok?</p>
                    <p class="text-xs text-gray-500 mt-0.5">Anda dapat mengedit jadwal secara manual atau membatalkan jadwal draft ini.</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('schedules.edit', $schedule->id) }}"
                       class="px-4 py-2 text-sm font-medium text-blue-600 bg-white border border-blue-200 rounded-lg hover:bg-blue-50 transition">
                        ✏️ Edit Manual
                    </a>
                    <form action="{{ route('schedules.destroy', $schedule->id) }}" method="POST"
                          onsubmit="return confirm('Hapus jadwal draft ini?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-red-600 bg-white border border-red-200 rounded-lg hover:bg-red-50 transition">
                            🗑️ Hapus Draft
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
