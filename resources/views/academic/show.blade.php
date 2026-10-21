<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-xl text-gray-800">Detail Jadwal Perkuliahan</h2>
                <p class="text-sm text-gray-500">Detail informasi jadwal</p>
            </div>
            <div class="flex gap-2">
                @if(auth()->user()->hasRole('admin'))
                    @if($schedule->publikasi_status === 'Draft')
                        <a href="{{ route('schedules.conflict', $schedule) }}" class="px-4 py-2 text-sm font-semibold text-white bg-red-600 rounded-lg hover:bg-red-700 transition">Selesaikan Konflik</a>
                    @endif
                    <a href="{{ route('schedules.edit', $schedule) }}" class="px-4 py-2 text-sm text-white bg-yellow-500 rounded-lg hover:bg-yellow-600 transition">Edit</a>
                @endif
                <a href="{{ route('schedules.index') }}" class="px-4 py-2 text-sm text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition">Kembali</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800">Informasi Jadwal</h3>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Mata Kuliah</div>
                        <div class="text-sm font-semibold text-gray-900">{{ $schedule->course?->code }} - {{ $schedule->course?->name }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Dosen</div>
                        <div class="text-sm font-semibold text-gray-900">{{ $schedule->lecturer?->name }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Hari & Jam</div>
                        <div class="text-sm font-semibold text-gray-900">{{ $schedule->day }}, {{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Ruangan</div>
                        <div class="text-sm font-semibold text-gray-900">{{ $schedule->room?->name }} ({{ $schedule->room?->building?->name ?? '-' }})</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Kelas</div>
                        <div class="text-sm font-semibold text-gray-900">{{ $schedule->class_name }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-1">SKS</div>
                        <div class="text-sm font-semibold text-gray-900">{{ $schedule->course?->credit }} SKS</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Semester</div>
                        <div class="text-sm font-semibold text-gray-900">{{ $schedule->semester?->name }} - {{ $schedule->semester?->academicYear?->name }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Status Publikasi</div>
                        <div class="text-sm font-semibold text-gray-900 mb-2">
                            @if($schedule->publikasi_status === 'Draft')
                                <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full font-bold">Draft (Konflik)</span>
                            @elseif($schedule->publikasi_status === 'Final')
                                <span class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded-full font-bold">Belum Dipublikasi</span>
                            @else
                                <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full font-bold">Dipublikasi</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Status Ruangan</div>
                        <div class="text-sm font-semibold text-gray-900">
                            @if($schedule->status == 'Aktif')
                                <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">Aktif</span>
                            @else
                                <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full">Dipesan</span>
                            @endif
                        </div>
                    </div>
                </div>
                @if($schedule->notes)
                    <div class="p-6 border-t border-gray-100">
                        <div class="text-xs text-gray-500 mb-1">Keterangan</div>
                        <div class="text-sm text-gray-900">{{ $schedule->notes }}</div>
                    </div>
                @endif
            </div>
            
            @if(auth()->user()->hasRole('admin') && $schedule->historiJadwal->count() > 0)
            <div class="mt-8 bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex items-center gap-2 bg-slate-50">
                    <svg class="w-5 h-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="font-bold text-gray-800">Riwayat Perubahan (Audit Trail)</h3>
                </div>
                <div class="p-6">
                    <div class="relative border-l border-gray-200 ml-3 space-y-6 pb-4">
                        @foreach($schedule->historiJadwal->sortByDesc('created_at') as $histori)
                            <div class="relative pl-6">
                                <span class="absolute -left-1.5 top-1.5 w-3 h-3 rounded-full bg-blue-500 ring-4 ring-white"></span>
                                <div class="flex justify-between items-start mb-1">
                                    <h4 class="font-bold text-sm text-gray-900">{{ $histori->aksi }}</h4>
                                    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-md">{{ $histori->created_at->format('d M Y, H:i') }}</span>
                                </div>
                                <div class="text-sm text-gray-600 mb-2">
                                    <span class="font-medium text-gray-800">{{ $histori->user?->name ?? 'Sistem' }}</span> melakukan tindakan ini.
                                </div>
                                @if($histori->keterangan && $histori->keterangan !== 'Dilakukan oleh ' . ($histori->user?->name ?? 'Sistem'))
                                    <div class="text-xs text-gray-500 italic mb-2">Catatan: {{ $histori->keterangan }}</div>
                                @endif
                                
                                @if($histori->data_lama && $histori->data_baru && $histori->aksi === 'Diubah')
                                    <div class="bg-gray-50 border border-gray-200 rounded-md p-3 text-xs mt-2 overflow-x-auto">
                                        <div class="font-semibold text-gray-700 mb-2 border-b border-gray-200 pb-1">Perubahan Data:</div>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <div class="text-red-500 font-medium mb-1">Sebelum:</div>
                                                <pre class="text-[10px] text-gray-600">{{ json_encode(array_diff_assoc((array)$histori->data_lama, (array)$histori->data_baru), JSON_PRETTY_PRINT) }}</pre>
                                            </div>
                                            <div>
                                                <div class="text-green-600 font-medium mb-1">Sesudah:</div>
                                                <pre class="text-[10px] text-gray-600">{{ json_encode(array_diff_assoc((array)$histori->data_baru, (array)$histori->data_lama), JSON_PRETTY_PRINT) }}</pre>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>