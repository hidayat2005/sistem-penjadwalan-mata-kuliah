<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <div class="w-9 h-9 bg-blue-100 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h2 class="font-bold text-xl text-gray-800">Penyusunan Jadwal Otomatis</h2>
                </div>
                <p class="text-sm text-gray-500 ml-12">Susun jadwal satu semester dengan algoritma Greedy, lalu tinjau hasilnya sebelum disetujui.</p>
            </div>
            <a href="{{ route('schedules.index') }}"
               class="px-4 py-2 text-sm text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Daftar Jadwal
            </a>
        </div>
    </x-slot>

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

            {{-- Pilih semester --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                @php
                    $parityNumbers = $semester ? range((int) $semester->number % 2 === 1 ? 1 : 2, 8, 2) : [];
                    $chosenNumbers = !empty($selectedNumbers) ? $selectedNumbers : $parityNumbers;
                @endphp
                <form method="GET" action="{{ route('auto-schedule.index') }}" class="space-y-4">
                    <div class="flex flex-col md:flex-row md:items-end gap-4">
                        <div class="flex-1">
                            <label for="semester_id" class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Semester</label>
                            <select id="semester_id" name="semester_id"
                                    onchange="this.form.submit()"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                @foreach($semesters as $option)
                                    <option value="{{ $option->id }}" @selected($semester && $semester->id === $option->id)>
                                        {{ $option->name }} — {{ $option->academicYear->name ?? '-' }} @if($option->is_active)(Aktif)@endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit"
                                class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                            Tampilkan Kesiapan
                        </button>
                    </div>

                    @if(!empty($parityNumbers))
                        <div>
                            <span class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Tingkat MK yang disusun</span>
                            <div class="flex flex-wrap gap-2">
                                @foreach($parityNumbers as $number)
                                    <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-gray-200 bg-gray-50 cursor-pointer text-sm text-gray-700">
                                        <input type="checkbox" name="semester_numbers[]" value="{{ $number }}"
                                               @checked(in_array($number, $chosenNumbers, true))
                                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        Semester {{ $number }}
                                    </label>
                                @endforeach
                            </div>
                            <p class="text-xs text-gray-500 mt-2">
                                Pilih satu atau beberapa tingkat. Biarkan semuanya tercentang untuk menyusun seluruh tingkat
                                ({{ implode(', ', $parityNumbers) }}) pada semester ini.
                            </p>
                        </div>
                    @endif
                </form>
            </div>

            @if($readiness)
                {{-- Kesiapan data --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                        <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Kesiapan Data</h3>
                            <p class="text-xs text-gray-500">
                                Paritas semester: MK semester
                                {{ implode(', ', $readiness['parity_numbers']) }}
                                · 1 SKS = 50 menit
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-6">
                        @php
                            $stats = [
                                ['label' => 'MK Sasaran', 'value' => $readiness['course_total'], 'color' => 'text-gray-800'],
                                ['label' => 'MK Sudah Berjadwal', 'value' => $readiness['course_with_schedule'], 'color' => 'text-blue-600'],
                                ['label' => 'MK Belum Berjadwal', 'value' => $readiness['course_without_schedule'], 'color' => 'text-amber-600'],
                                ['label' => 'Ruangan Layak', 'value' => $readiness['eligible_rooms'], 'color' => 'text-gray-800'],
                                ['label' => 'MK Tanpa Dosen', 'value' => $readiness['courses_without_lecturer'], 'color' => 'text-red-600'],
                                ['label' => 'Jadwal Draft', 'value' => $readiness['draft_schedules'], 'color' => 'text-amber-600'],
                                ['label' => 'Jadwal Final/Dipublikasi', 'value' => $readiness['published_schedules'], 'color' => 'text-emerald-600'],
                            ];
                        @endphp

                        @foreach($stats as $stat)
                            <div class="bg-gray-50 rounded-xl p-4">
                                <p class="text-xs text-gray-500 uppercase tracking-wide font-medium">{{ $stat['label'] }}</p>
                                <p class="text-2xl font-bold {{ $stat['color'] }} mt-1">{{ $stat['value'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    @if($readiness['courses_without_lecturer'] > 0)
                        <div class="mx-6 mb-6 p-4 bg-amber-50 border border-amber-200 rounded-xl text-sm text-amber-800">
                            {{ $readiness['courses_without_lecturer'] }} mata kuliah belum memiliki dosen pengampu (tidak ada riwayat mengampu maupun dosen aktif se-prodi).
                            MK tersebut akan dilaporkan gagal tanpa menggagalkan proses.
                        </div>
                    @endif

                    @if($readiness['course_without_schedule'] === 0 && $readiness['draft_schedules'] > 0)
                        <div class="mx-6 mb-6 p-4 bg-blue-50 border border-blue-200 rounded-xl text-sm text-blue-800">
                            Seluruh mata kuliah semester ini sudah memiliki jadwal. Aktifkan opsi
                            <strong>Ganti jadwal Draft</strong> di bawah bila ingin menyusun ulang seluruh semester.
                        </div>
                    @endif
                </div>

                {{-- Jalankan penyusunan --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                    <h3 class="font-semibold text-gray-800 mb-1">Jalankan Penyusunan</h3>
                    <p class="text-xs text-gray-500 mb-4">
                        Hasil disimpan sebagai preview dan belum mengubah jadwal. Jadwal yang sudah Final/Dipublikasi tidak akan diubah.
                    </p>

                    <form method="POST" action="{{ route('auto-schedule.run') }}" class="space-y-4"
                          onsubmit="return confirm('Jalankan penyusunan otomatis untuk semester ini? Hasil hanya berupa preview.')">
                        @csrf
                        <input type="hidden" name="semester_id" value="{{ $semester->id }}">
                        @foreach($chosenNumbers as $number)
                            <input type="hidden" name="semester_numbers[]" value="{{ $number }}">
                        @endforeach

                        <p class="text-xs text-gray-500">
                            Tingkat yang akan disusun:
                            <strong>{{ implode(', ', array_map(fn ($n) => "Semester {$n}", $chosenNumbers)) }}</strong>.
                            Ubah pilihan pada bagian "Tingkat MK yang disusun" di atas bila perlu.
                        </p>

                        <label class="flex items-start gap-3 p-4 rounded-xl border border-gray-200 bg-gray-50 cursor-pointer">
                            <input type="checkbox" name="replace_existing" value="1"
                                   class="mt-0.5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span>
                                <span class="block text-sm font-medium text-gray-700">Ganti jadwal Draft yang sudah ada</span>
                                <span class="block text-xs text-gray-500 mt-0.5">
                                    {{ $readiness['draft_schedules'] }} jadwal Draft pada semester ini akan diganti setelah preview disetujui.
                                    Biarkan tidak dicentang untuk mempertahankan jadwal yang sudah ada.
                                </span>
                            </span>
                        </label>

                        <button type="submit"
                                class="px-5 py-2.5 text-sm font-semibold rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition shadow-sm">
                            Jalankan Greedy
                        </button>
                    </form>
                </div>
            @else
                <div class="bg-white rounded-2xl border border-gray-200 p-10 text-center text-gray-500">
                    Belum ada data semester. Tambahkan semester terlebih dahulu.
                </div>
            @endif

            {{-- Riwayat preview --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800">Riwayat Penyusunan</h3>
                    <p class="text-xs text-gray-500">8 proses terakhir</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="px-6 py-3 text-left">#</th>
                                <th class="px-6 py-3 text-left">Semester</th>
                                <th class="px-6 py-3 text-left">Status</th>
                                <th class="px-6 py-3 text-right">Terjadwal</th>
                                <th class="px-6 py-3 text-right">Gagal</th>
                                <th class="px-6 py-3 text-right">Diganti</th>
                                <th class="px-6 py-3 text-right">Durasi</th>
                                <th class="px-6 py-3 text-left">Dibuat</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($runs as $run)
                                <tr class="hover:bg-gray-50/70">
                                    <td class="px-6 py-3 font-medium text-gray-700">#{{ $run->id }}</td>
                                    <td class="px-6 py-3 text-gray-700">
                                        {{ $run->semester->name ?? '-' }}
                                        <span class="text-xs text-gray-400">{{ $run->semester->academicYear->name ?? '' }}</span>
                                    </td>
                                    <td class="px-6 py-3">
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $run->status === \App\Enums\AutoScheduleStatus::SAVED ? 'bg-emerald-100 text-emerald-700' : ($run->status === \App\Enums\AutoScheduleStatus::PREVIEW ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-600') }}">
                                            {{ $run->status->label() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-right font-semibold text-emerald-600">{{ $run->scheduled_count }}</td>
                                    <td class="px-6 py-3 text-right font-semibold {{ $run->failed_count > 0 ? 'text-red-600' : 'text-gray-400' }}">{{ $run->failed_count }}</td>
                                    <td class="px-6 py-3 text-right text-amber-600">{{ $run->replaced_count }}</td>
                                    <td class="px-6 py-3 text-right text-gray-500">{{ $run->duration_ms }} ms</td>
                                    <td class="px-6 py-3 text-gray-500 text-xs">{{ $run->created_at?->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-3 text-right">
                                        <a href="{{ route('auto-schedule.show', $run->id) }}"
                                           class="text-blue-600 hover:text-blue-800 font-medium text-xs">
                                            Lihat
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-10 text-center text-gray-400">
                                        Belum ada proses penyusunan otomatis.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
