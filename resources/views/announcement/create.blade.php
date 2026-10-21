<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-xl text-gray-800">Buat Pengumuman Baru</h2>
                <p class="text-sm text-gray-500">Buat pengumuman untuk civitas akademika</p>
            </div>
            <a href="{{ route('announcements.index') }}" class="px-4 py-2 text-sm text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition">Kembali</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                @if($errors->any())
                    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('announcements.store') }}" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                            <select name="category" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                                <option value="">Pilih</option>
                                <option value="Perubahan Jadwal" {{ old('category') == 'Perubahan Jadwal' ? 'selected' : '' }}>Perubahan Jadwal</option>
                                <option value="Perubahan Ruangan" {{ old('category') == 'Perubahan Ruangan' ? 'selected' : '' }}>Perubahan Ruangan</option>
                                <option value="Libur" {{ old('category') == 'Libur' ? 'selected' : '' }}>Libur</option>
                                <option value="Agenda" {{ old('category') == 'Agenda' ? 'selected' : '' }}>Agenda</option>
                                <option value="Akademik" {{ old('category') == 'Akademik' ? 'selected' : '' }}>Akademik</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Prioritas <span class="text-red-500">*</span></label>
                            <select name="priority" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                                <option value="Normal" {{ old('priority', 'Normal') == 'Normal' ? 'selected' : '' }}>Normal</option>
                                <option value="Penting" {{ old('priority') == 'Penting' ? 'selected' : '' }}>Penting</option>
                                <option value="Mendesak" {{ old('priority') == 'Mendesak' ? 'selected' : '' }}>Mendesak</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                            <select name="status" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="Draft" {{ old('status', 'Draft') == 'Draft' ? 'selected' : '' }}>Draft</option>
                                <option value="Published" {{ old('status') == 'Published' ? 'selected' : '' }}>Published</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Isi Pengumuman <span class="text-red-500">*</span></label>
                        <textarea name="content" rows="8" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>{{ old('content') }}</textarea>
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tampilkan Untuk <span class="text-red-500">*</span></label>
                        <div class="flex flex-wrap gap-4">
                            <label class="flex items-center gap-2 p-2 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                                <input type="checkbox" name="target_audience[]" value="mahasiswa" {{ in_array('mahasiswa', old('target_audience', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600">
                                <span class="text-sm text-gray-700">Mahasiswa</span>
                            </label>
                            <label class="flex items-center gap-2 p-2 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                                <input type="checkbox" name="target_audience[]" value="dosen" {{ in_array('dosen', old('target_audience', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600">
                                <span class="text-sm text-gray-700">Dosen</span>
                            </label>
                            <label class="flex items-center gap-2 p-2 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                                <input type="checkbox" name="target_audience[]" value="admin" {{ in_array('admin', old('target_audience', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600">
                                <span class="text-sm text-gray-700">Admin</span>
                            </label>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">Simpan</button>
                        <button type="submit" name="status" value="Draft" formaction="{{ route('announcements.store') }}?draft=1" class="px-4 py-2 text-sm text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">Simpan Draft</button>
                        <a href="{{ route('announcements.index') }}" class="px-4 py-2 text-sm text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>