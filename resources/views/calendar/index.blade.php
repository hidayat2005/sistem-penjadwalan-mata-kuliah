<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-xl text-gray-800">Kalender Akademik</h2>
                <p class="text-sm text-gray-500">Kelola event dan agenda akademik</p>
            </div>
            <button x-on:click="$dispatch('open-modal', 'create-event')" @disabled(! $academicYear) class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50 transition">
                + Tambah Event
            </button>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Alert --}}
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">{{ session('success') }}</div>
            @endif

            {{-- Events Table --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <span class="text-sm text-gray-500">{{ $events->count() }} event pada {{ $academicYear->name ?? 'tahun ajaran aktif' }}</span>
                    <form method="GET" action="{{ route('calendar.index') }}" class="flex items-center gap-2">
                        <label for="academicYearFilter" class="text-sm text-gray-500">Tahun Ajaran</label>
                        <select id="academicYearFilter" name="academic_year" onchange="this.form.submit()" class="h-9 px-3 text-sm border border-gray-300 rounded-lg bg-white text-gray-700 focus:ring-blue-500 focus:border-blue-500 outline-none">
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}" {{ $academicYear && $academicYear->id == $year->id ? 'selected' : '' }}>{{ $year->name }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Event</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tipe</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Keterangan</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($events as $event)
                                @php
                                    $typeColors = match($event->type) {
                                        'UTS', 'UAS' => ['bg' => 'bg-amber-bg', 'text' => 'text-amber', 'dot' => 'bg-amber'],
                                        'Awal Semester', 'Akhir Semester' => ['bg' => 'bg-blue-soft', 'text' => 'text-institute-blue', 'dot' => 'bg-institute-blue'],
                                        'Wisuda' => ['bg' => 'bg-gold-pale', 'text' => 'text-cendekia-gold', 'dot' => 'bg-cendekia-gold'],
                                        'Libur' => ['bg' => 'bg-green-bg', 'text' => 'text-green', 'dot' => 'bg-green'],
                                        'Registrasi' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700', 'dot' => 'bg-purple-500'],
                                        default => ['bg' => 'bg-gray-100', 'text' => 'text-gray-600', 'dot' => 'bg-gray-400'],
                                    };
                                    $eventPayload = [
                                        'id' => $event->id,
                                        'academic_year_id' => $event->academic_year_id,
                                        'name' => $event->name,
                                        'type' => $event->type,
                                        'start_date' => $event->start_date?->format('Y-m-d'),
                                        'end_date' => $event->end_date?->format('Y-m-d'),
                                        'description' => $event->description,
                                    ];
                                @endphp
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <div class="flex flex-col items-center justify-center w-10 h-10 rounded-lg bg-parchment leading-tight">
                                                <span class="text-[10px] font-bold text-muted uppercase">{{ $event->start_date->format('M') }}</span>
                                                <span class="text-sm font-bold text-ink-navy -mt-0.5">{{ $event->start_date->format('d') }}</span>
                                            </div>
                                            <div class="text-xs text-muted">
                                                {{ $event->start_date->format('d M Y') }}
                                                @if($event->end_date)
                                                    <span class="text-faint">— {{ $event->end_date->format('d M Y') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-ink text-sm">{{ $event->name }}</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-bold {{ $typeColors['bg'] }} {{ $typeColors['text'] }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $typeColors['dot'] }}"></span>
                                            {{ $event->type }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-muted max-w-[200px] truncate">{{ $event->description ?? '—' }}</td>
                                    <td class="px-5 py-4">
                                        <div class="flex gap-2">
                                            <button onclick="editEvent({{ Illuminate\Support\Js::from($eventPayload) }})"
                                                    x-on:click="$dispatch('open-modal', 'edit-event')"
                                                    class="text-xs px-2 py-1 bg-blue-100 text-blue-700 rounded hover:bg-blue-200"
                                                    title="Edit">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </button>
                                            <form action="{{ route('calendar.destroy', $event) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus event ini?')" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-xs px-2 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200" title="Hapus">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="flex flex-col items-center justify-center py-16 text-center">
                                            <div class="w-16 h-16 rounded-2xl bg-parchment flex items-center justify-center mb-4">
                                                <svg class="w-8 h-8 text-faint" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                            </div>
                                            <p class="text-sm font-semibold text-ink mb-1">Belum ada event akademik</p>
                                            <p class="text-xs text-muted mb-4">Tambahkan event kalender untuk tahun ajaran ini</p>
                                            <button x-on:click="$dispatch('open-modal', 'create-event')" @disabled(! $academicYear)
                                                    class="btn-primary text-xs">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                                                Tambah Event
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    {{-- Modal Create Event --}}
    <x-modal name="create-event" maxWidth="lg">
        <div class="bg-paper rounded-xl overflow-hidden">
            <div class="relative px-6 py-5 bg-gradient-to-r from-ink-navy to-institute-blue">
                <h3 class="text-lg font-bold text-white serif">Tambah Event Kalender</h3>
                <p class="text-sm text-white/60 mt-0.5">Buat agenda akademik baru</p>
                <button x-on:click="$dispatch('close-modal', 'create-event')" class="absolute top-4 right-4 text-white/40 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>
            <form action="{{ route('calendar.store') }}" method="POST" class="p-6 space-y-5">
                @csrf
                <input type="hidden" name="academic_year_id" value="{{ $academicYear?->id }}">
                <div>
                    <label class="block text-sm font-semibold text-ink mb-1.5">Nama Event <span class="text-red">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full h-[44px] px-3.5 text-sm border border-line rounded-xl bg-paper text-ink placeholder-faint focus:ring-2 focus:ring-institute-blue/20 focus:border-institute-blue outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-ink mb-1.5">Tipe Event <span class="text-red">*</span></label>
                    <select name="type" required
                            class="w-full h-[44px] px-3.5 text-sm border border-line rounded-xl bg-paper text-ink focus:ring-2 focus:ring-institute-blue/20 focus:border-institute-blue outline-none transition-all">
                        <option value="" class="text-faint">Pilih Tipe</option>
                        <option value="Awal Semester">Awal Semester</option>
                        <option value="Akhir Semester">Akhir Semester</option>
                        <option value="UTS">UTS</option>
                        <option value="UAS">UAS</option>
                        <option value="Wisuda">Wisuda</option>
                        <option value="Libur">Libur</option>
                        <option value="Umum">Umum</option>
                        <option value="Registrasi">Registrasi</option>
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-ink mb-1.5">Tanggal Mulai <span class="text-red">*</span></label>
                        <input type="date" name="start_date" value="{{ old('start_date') }}" required
                               class="w-full h-[44px] px-3.5 text-sm border border-line rounded-xl bg-paper text-ink focus:ring-2 focus:ring-institute-blue/20 focus:border-institute-blue outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-ink mb-1.5">Tanggal Selesai</label>
                        <input type="date" name="end_date" value="{{ old('end_date') }}"
                               class="w-full h-[44px] px-3.5 text-sm border border-line rounded-xl bg-paper text-ink focus:ring-2 focus:ring-institute-blue/20 focus:border-institute-blue outline-none transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-ink mb-1.5">Keterangan</label>
                    <textarea name="description" rows="3"
                              class="w-full px-3.5 py-3 text-sm border border-line rounded-xl bg-paper text-ink placeholder-faint focus:ring-2 focus:ring-institute-blue/20 focus:border-institute-blue outline-none transition-all resize-none">{{ old('description') }}</textarea>
                </div>
                <div class="flex items-center justify-end gap-3 pt-2 border-t border-line">
                    <button type="button" x-on:click="$dispatch('close-modal', 'create-event')"
                            class="px-5 py-2.5 text-sm font-semibold text-muted bg-parchment rounded-xl hover:bg-line transition-all">Batal</button>
                    <button type="submit"
                            class="px-5 py-2.5 text-sm font-semibold text-white bg-institute-blue rounded-xl hover:bg-ink-navy transition-all">Simpan</button>
                </div>
            </form>
        </div>
    </x-modal>

    {{-- Modal Edit Event --}}
    <x-modal name="edit-event" maxWidth="lg">
        <div class="bg-paper rounded-xl overflow-hidden">
            <div class="relative px-6 py-5 bg-gradient-to-r from-ink-navy to-institute-blue">
                <h3 class="text-lg font-bold text-white serif">Edit Event Kalender</h3>
                <p class="text-sm text-white/60 mt-0.5">Perbarui agenda akademik</p>
                <button x-on:click="$dispatch('close-modal', 'edit-event')" class="absolute top-4 right-4 text-white/40 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="editEventForm" method="POST" class="p-6 space-y-5">
                @csrf @method('PUT')
                <input type="hidden" name="academic_year_id" id="edit_academic_year_id" value="">
                <div>
                    <label class="block text-sm font-semibold text-ink mb-1.5">Nama Event <span class="text-red">*</span></label>
                    <input type="text" name="name" id="edit_name" required
                           class="w-full h-[44px] px-3.5 text-sm border border-line rounded-xl bg-paper text-ink placeholder-faint focus:ring-2 focus:ring-institute-blue/20 focus:border-institute-blue outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-ink mb-1.5">Tipe Event <span class="text-red">*</span></label>
                    <select name="type" id="edit_type" required
                            class="w-full h-[44px] px-3.5 text-sm border border-line rounded-xl bg-paper text-ink focus:ring-2 focus:ring-institute-blue/20 focus:border-institute-blue outline-none transition-all">
                        <option value="">Pilih Tipe</option>
                        <option value="Awal Semester">Awal Semester</option>
                        <option value="Akhir Semester">Akhir Semester</option>
                        <option value="UTS">UTS</option>
                        <option value="UAS">UAS</option>
                        <option value="Wisuda">Wisuda</option>
                        <option value="Libur">Libur</option>
                        <option value="Umum">Umum</option>
                        <option value="Registrasi">Registrasi</option>
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-ink mb-1.5">Tanggal Mulai <span class="text-red">*</span></label>
                        <input type="date" name="start_date" id="edit_start_date" required
                               class="w-full h-[44px] px-3.5 text-sm border border-line rounded-xl bg-paper text-ink focus:ring-2 focus:ring-institute-blue/20 focus:border-institute-blue outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-ink mb-1.5">Tanggal Selesai</label>
                        <input type="date" name="end_date" id="edit_end_date"
                               class="w-full h-[44px] px-3.5 text-sm border border-line rounded-xl bg-paper text-ink focus:ring-2 focus:ring-institute-blue/20 focus:border-institute-blue outline-none transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-ink mb-1.5">Keterangan</label>
                    <textarea name="description" id="edit_description" rows="3"
                              class="w-full px-3.5 py-3 text-sm border border-line rounded-xl bg-paper text-ink placeholder-faint focus:ring-2 focus:ring-institute-blue/20 focus:border-institute-blue outline-none transition-all resize-none"></textarea>
                </div>
                <div class="flex items-center justify-end gap-3 pt-2 border-t border-line">
                    <button type="button" x-on:click="$dispatch('close-modal', 'edit-event')"
                            class="px-5 py-2.5 text-sm font-semibold text-muted bg-parchment rounded-xl hover:bg-line transition-all">Batal</button>
                    <button type="submit"
                            class="px-5 py-2.5 text-sm font-semibold text-white bg-institute-blue rounded-xl hover:bg-ink-navy transition-all">Simpan</button>
                </div>
            </form>
        </div>
    </x-modal>

    <script>
        function editEvent(event) {
            document.getElementById('editEventForm').action = '/calendar/' + event.id;
            document.getElementById('edit_academic_year_id').value = event.academic_year_id;
            document.getElementById('edit_name').value = event.name;
            document.getElementById('edit_type').value = event.type;
            document.getElementById('edit_start_date').value = event.start_date;
            document.getElementById('edit_end_date').value = event.end_date || '';
            document.getElementById('edit_description').value = event.description || '';
        }
    </script>
</x-app-layout>
