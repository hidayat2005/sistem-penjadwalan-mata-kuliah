<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-xl text-gray-800">Laporan & Analitik</h2>
                <p class="text-sm text-gray-500">Dashboard analitik penggunaan akademik</p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Statistik Ringkasan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 border-l-4 border-blue-500">
                    <div class="text-xs text-gray-500 font-medium uppercase">Total Dosen</div>
                    <div class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($statistics['total_lecturers']) }}</div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 border-l-4 border-green-500">
                    <div class="text-xs text-gray-500 font-medium uppercase">Total Mahasiswa</div>
                    <div class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($statistics['total_students']) }}</div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 border-l-4 border-purple-500">
                    <div class="text-xs text-gray-500 font-medium uppercase">Total Mata Kuliah</div>
                    <div class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($statistics['total_courses']) }}</div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 border-l-4 border-orange-500">
                    <div class="text-xs text-gray-500 font-medium uppercase">Total Jadwal</div>
                    <div class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($statistics['total_schedules']) }}</div>
                </div>
            </div>

            <!-- Grafik -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Jadwal Per Hari -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Distribusi Jadwal Per Hari</h3>
                    <div class="space-y-3">
                        @foreach($scheduleStats as $stat)
                            <div class="flex items-center gap-3">
                                <span class="w-16 text-xs text-gray-600">{{ substr($stat['day'], 0, 3) }}</span>
                                <div class="flex-1 h-6 bg-gray-100 rounded">
                                    <div class="h-full bg-gray-800 rounded" style="width: {{ $stat['percentage'] }}%"></div>
                                </div>
                                <span class="w-8 text-xs text-right text-gray-600">{{ $stat['count'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Status Ruangan -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Status Ruangan</h3>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <div class="text-2xl font-bold text-green-700">{{ $roomStats['available'] }}</div>
                            <div class="text-xs text-green-600">Kosong</div>
                        </div>
                        <div class="text-center p-4 bg-red-50 rounded-lg">
                            <div class="text-2xl font-bold text-red-700">{{ $roomStats['in_use'] }}</div>
                            <div class="text-xs text-red-600">Dipakai</div>
                        </div>
                        <div class="text-center p-4 bg-yellow-50 rounded-lg">
                            <div class="text-2xl font-bold text-yellow-700">{{ $roomStats['maintenance'] }}</div>
                            <div class="text-xs text-yellow-600">Maintenance</div>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Total Ruangan</span>
                            <span class="font-semibold">{{ $roomStats['total_rooms'] }}</span>
                        </div>
                        <div class="flex justify-between text-sm mt-1">
                            <span class="text-gray-600">Tingkat Ketersediaan</span>
                            <span class="font-semibold">{{ $roomStats['available_percentage'] }}%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistik Teaching Load -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="font-bold text-gray-800 mb-4">Ringkasan Beban Mengajar</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <div class="text-2xl font-bold text-gray-900">{{ $teachingLoad['total_lecturers'] }}</div>
                        <div class="text-xs text-gray-600">Dosen Aktif</div>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <div class="text-2xl font-bold text-gray-900">{{ $teachingLoad['total_courses'] }}</div>
                        <div class="text-xs text-gray-600">Mata Kuliah</div>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <div class="text-2xl font-bold text-gray-900">{{ $teachingLoad['total_schedules'] }}</div>
                        <div class="text-xs text-gray-600">Total Jadwal</div>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <div class="text-2xl font-bold text-gray-900">{{ number_format($teachingLoad['total_students']) }}</div>
                        <div class="text-xs text-gray-600">Mahasiswa Aktif</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>