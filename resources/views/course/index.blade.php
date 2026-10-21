<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-xl text-gray-800">Manajemen Mata Kuliah</h2>
                <p class="text-sm text-gray-500">Kelola data mata kuliah</p>
            </div>
            <a href="{{ route('courses.create') }}" data-crud-modal class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">+ Tambah Mata Kuliah</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">{{ session('success') }}</div>
            @endif
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kode</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Mata Kuliah</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Prodi</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Semester</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">SKS</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($courses as $course)
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm font-semibold">{{ $course->code }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $course->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $course->studyProgram?->name ?? '-' }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $course->semester_number }}</td>
                                    <td class="px-6 py-4 text-sm font-semibold">{{ $course->credit }}</td>
                                    <td class="px-6 py-4">
                                        @if($course->status == 'Aktif')
                                            <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">Aktif</span>
                                        @else
                                            <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex gap-2">
                                            <a href="{{ route('courses.edit', $course) }}" data-crud-modal class="text-xs px-2 py-1 bg-blue-100 text-blue-700 rounded hover:bg-blue-200">Edit</a>
                                            <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-xs px-2 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-6 py-12 text-center text-gray-400 text-sm">Tidak ada data mata kuliah</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
