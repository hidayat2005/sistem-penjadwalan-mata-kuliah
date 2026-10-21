<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-xl text-gray-800">Pengumuman</h2>
                <p class="text-sm text-gray-500">Kelola pengumuman akademik</p>
            </div>
            <a href="{{ route('announcements.create') }}" data-crud-modal class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">+ Buat Pengumuman</a>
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
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Judul</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kategori</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Prioritas</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($announcements as $announcement)
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm font-semibold">{{ $announcement->title }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $announcement->category }}</td>
                                    <td class="px-6 py-4">
                                        @if($announcement->priority == 'Mendesak')
                                            <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full">Mendesak</span>
                                        @elseif($announcement->priority == 'Penting')
                                            <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full">Penting</span>
                                        @else
                                            <span class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded-full">Normal</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($announcement->status == 'Published')
                                            <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">Published</span>
                                        @else
                                            <span class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded-full">Draft</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex gap-2">
                                            <a href="{{ route('announcements.edit', $announcement) }}" data-crud-modal class="text-xs px-2 py-1 bg-blue-100 text-blue-700 rounded hover:bg-blue-200">Edit</a>
                                            <form action="{{ route('announcements.destroy', $announcement) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-xs px-2 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-6 py-12 text-center text-gray-400 text-sm">Tidak ada pengumuman</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
