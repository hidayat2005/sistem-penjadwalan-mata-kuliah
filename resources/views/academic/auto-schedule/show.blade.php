<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <div class="w-9 h-9 bg-blue-100 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <h2 class="font-bold text-xl text-gray-800">Preview Penyusunan #{{ $run->id }}</h2>
                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold
                        {{ $run->status === \App\Enums\AutoScheduleStatus::SAVED ? 'bg-emerald-100 text-emerald-700' : ($run->status === \App\Enums\AutoScheduleStatus::PREVIEW ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-600') }}">
                        {{ $run->status->label() }}
                    </span>
                </div>
                <p class="text-sm text-gray-500 ml-12">
                    {{ $run->semester->name ?? '-' }} — {{ $run->semester->academicYear->name ?? '-' }}
                    · dibuat {{ $run->created_at?->format('d/m/Y H:i') }}
                    oleh {{ $run->user->name ?? '-' }}
                </p>
            </div>
            <a href="{{ route('auto-schedule.index') }}"
               class="px-4 py-2 text-sm text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
        </div>
    </x-slot>

    @php
        $scheduled = $run->items->filter(fn ($item) => $item->status === \App\Enums\AutoScheduleItemStatus::TERJADWAL);
        $failed = $run->items->filter(fn ($item) => $item->status === \App\Enums\AutoScheduleItemStatus::GAGAL);
        $byDay = $scheduled->groupBy('day');
        $summary = $run->summary ?? [];
        $skipped = $summary['skipped'] ?? [];
    @endphp

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="p-4 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Ringkasan --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    @php
                        $cards = [
                            ['label' => 'MK Sasaran', 'value' => $run->total_courses, 'color' => 'text-gray-800'],
                            ['label' => 'Terjadwal', 'value' => $run->scheduled_count, 'color' => 'text-emerald-600'],
                            ['label' => 'Gagal', 'value' => $run->failed_count, 'color' => $run->failed_count > 0 ? 'text-red-600' : 'text-gray-400'],
                            ['label' => 'Draft Diganti', 'value' => $run->replaced_count, 'color' => 'text-amber-600'],
                            ['label' => 'Durasi Proses', 'value' => $run->duration_ms.' ms', 'color' => 'text-gray-800'],
                        ];
                    @endphp
                    @foreach($cards as $card)
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-500 uppercase tracking-wide font-medium">{{ $card['label'] }}</p>
                            <p class="text-2xl font-bold {{ $card['color'] }} mt-1">{{ $card['value'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 flex flex-wrap gap-2 text-xs">
                    <span class="px-2 py-1 bg-blue-50 text-blue-700 rounded-full">
                        MK semester {{ implode(', ', $summary['parity_numbers'] ?? []) }}
                    </span>
                    <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded-full">
                        1 SKS = {{ $summary['minutes_per_sks'] ?? 50 }} menit
                    </span>
                    <span class="px-2 py-1 {{ $run->replace_existing ? 'bg-amber-50 text-amber-700' : 'bg-gray-100 text-gray-600' }} rounded-full">
                        {{ $run->replace_existing ? 'Mode ganti Draft' : 'Mempertahankan jadwal lama' }}
                    </span>
                </div>

                @if($run->status === \App\Enums\AutoScheduleStatus::PREVIEW)
                    <div class="mt-6 pt-6 border-t border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <p class="text-xs text-gray-500">
                            Menyetujui preview akan menyimpan {{ $run->scheduled_count }} jadwal berstatus Final.
                            Jadwal Final/Dipublikasi tidak tersentuh.
                        </p>
                        <div class="flex gap-3">
                            <a href="{{ route('auto-schedule.export', $run->id) }}"
                               class="px-5 py-2.5 text-sm font-semibold rounded-xl bg-white text-gray-700 border border-gray-200 hover:bg-gray-50 transition">
                                Unduh CSV
                            </a>
                            @if($run->scheduled_count > 0)
                                <form method="POST" action="{{ route('auto-schedule.approve', $run->id) }}"
                                      onsubmit="return confirm('Setujui hasil penyusunan ini? Jadwal akan disimpan dan Draft yang diganti akan dihapus.')">
                                    @csrf
                                    <button type="submit"
                                            class="px-5 py-2.5 text-sm font-semibold rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 transition shadow-sm">
                                        Setujui & Simpan
                                    </button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('auto-schedule.discard', $run->id) }}"
                                  onsubmit="return confirm('Batalkan preview ini? Jadwal resmi tidak berubah.')">
                                @csrf
                                <button type="submit"
                                        class="px-5 py-2.5 text-sm font-semibold rounded-xl bg-white text-red-600 border border-red-200 hover:bg-red-50 transition">
                                    Batalkan Preview
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="mt-6 pt-6 border-t border-gray-100 flex justify-end">
                        <a href="{{ route('auto-schedule.export', $run->id) }}"
                           class="px-5 py-2.5 text-sm font-semibold rounded-xl bg-white text-gray-700 border border-gray-200 hover:bg-gray-50 transition">
                            Unduh CSV
                        </a>
                    </div>
                @endif
            </div>

            {{-- Hasil terjadwal per hari --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                    <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Usulan Jadwal</h3>
                        <p class="text-xs text-gray-500">{{ $scheduled->count() }} mata kuliah berhasil ditempatkan</p>
                    </div>
                </div>

                @forelse($byDay as $day => $items)
                    <div class="border-t border-gray-50 first:border-t-0">
                        <div class="px-6 py-2 bg-gray-50/70 text-xs font-bold uppercase tracking-wide text-gray-500">{{ $day }}</div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="text-xs uppercase tracking-wide text-gray-400">
                                    <tr>
                                        <th class="px-6 py-2 text-left">Jam</th>
                                        <th class="px-6 py-2 text-left">Mata Kuliah</th>
                                        <th class="px-6 py-2 text-left">Dosen</th>
                                        <th class="px-6 py-2 text-left">Ruangan</th>
                                        <th class="px-6 py-2 text-left">Kelas</th>
                                        <th class="px-6 py-2 text-right">Skor</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach($items as $item)
                                        <tr class="hover:bg-gray-50/70">
                                            <td class="px-6 py-3 font-medium text-gray-700 whitespace-nowrap">
                                                {{ $item->start_time?->format('H:i') }}–{{ $item->end_time?->format('H:i') }}
                                            </td>
                                            <td class="px-6 py-3">
                                                <div class="font-medium text-gray-800">{{ $item->course->name ?? '-' }}</div>
                                                <div class="text-xs text-gray-400">{{ $item->course->code ?? '' }}</div>
                                            </td>
                                            <td class="px-6 py-3 text-gray-700">{{ $item->lecturer->name ?? '-' }}</td>
                                            <td class="px-6 py-3 text-gray-700">{{ $item->room->name ?? '-' }}</td>
                                            <td class="px-6 py-3 text-gray-700">{{ $item->class_name ?? '-' }}</td>
                                            <td class="px-6 py-3 text-right font-semibold text-gray-700">
                                                {{ $item->skor !== null ? number_format((float) $item->skor, 1) : '-' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-10 text-center text-gray-400">Tidak ada mata kuliah yang berhasil dijadwalkan.</div>
                @endforelse
            </div>

            {{-- Gagal --}}
            @if($failed->isNotEmpty())
                <div class="bg-white rounded-2xl border border-red-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-red-100 flex items-center gap-3">
                        <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Mata Kuliah Gagal</h3>
                            <p class="text-xs text-gray-500">Tidak ditemukan slot yang memenuhi seluruh hard constraint</p>
                        </div>
                    </div>
                    <div class="divide-y divide-gray-50">
                        @foreach($failed as $item)
                            @php
                                [$problem, $advice] = array_pad(explode("\n", (string) $item->alasan_gagal, 2), 2, null);
                            @endphp
                            <div class="px-6 py-4">
                                <div class="font-medium text-gray-800">
                                    {{ $item->course->code ?? '-' }} — {{ $item->course->name ?? '-' }}
                                </div>
                                <p class="text-sm text-red-600 mt-1">{{ $problem }}</p>
                                @if($advice)
                                    <p class="text-sm text-gray-500 mt-1">
                                        <span class="font-medium">Saran:</span> {{ $advice }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Dilewati --}}
            @if(!empty($skipped))
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="font-semibold text-gray-800">Mata Kuliah Dilewati</h3>
                        <p class="text-xs text-gray-500">Tidak diproses pada penyusunan ini</p>
                    </div>
                    <div class="divide-y divide-gray-50">
                        @foreach($skipped as $skip)
                            <div class="px-6 py-3 flex items-center justify-between gap-4">
                                <div class="text-sm text-gray-700">
                                    <span class="font-medium">{{ $skip['code'] ?? '-' }}</span> — {{ $skip['name'] ?? '-' }}
                                </div>
                                <p class="text-xs text-gray-500 text-right">{{ $skip['reason'] ?? '-' }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
