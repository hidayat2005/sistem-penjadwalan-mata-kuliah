<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-xl text-gray-800">Manajemen Ruangan</h2>
                <p class="text-sm text-gray-500">Kelola data ruangan dan fasilitas</p>
            </div>
            <a href="{{ route('rooms.create') }}" data-crud-modal class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">+ Tambah Ruangan</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">{{ session('success') }}</div>
            @endif
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($rooms as $room)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <div class="text-lg font-bold text-gray-900">{{ $room->name }}</div>
                                <div class="text-xs text-gray-500">{{ $room->building?->name ?? '-' }} • Lantai {{ $room->floor }}</div>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full {{ $room->status == 'Tersedia' ? 'bg-green-100 text-green-700' : ($room->status == 'Dipakai' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                {{ $room->status }}
                            </span>
                        </div>
                        <div class="text-sm text-gray-600 mb-2">Kapasitas: <span class="font-semibold">{{ $room->capacity }}</span></div>
                        <div class="text-xs text-gray-400 mb-2">{{ str_replace(',', ', ', $room->type) }}</div>
                        <div class="flex flex-wrap gap-1 mb-3">
                            @if(is_array($room->facilities))
                                @foreach($room->facilities as $facility)
                                    <span class="px-2 py-0.5 text-[10px] bg-gray-100 text-gray-600 rounded">☑ {{ $facility }}</span>
                                @endforeach
                            @endif
                        </div>
                        <div class="flex gap-2 pt-3 border-t border-gray-100">
                            <a href="{{ route('rooms.edit', $room) }}" data-crud-modal class="text-xs px-3 py-1.5 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200">Edit</a>
                            <form action="{{ route('rooms.destroy', $room) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs px-3 py-1.5 bg-red-100 text-red-700 rounded-lg hover:bg-red-200">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12 text-gray-400 text-sm">Tidak ada data ruangan</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
