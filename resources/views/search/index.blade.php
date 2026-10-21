<x-app-layout>
    <div class="p-6 lg:p-8 max-w-3xl mx-auto">
        <div class="bg-white rounded-xl border border-line shadow-sm p-6 mb-6">
            <h1 class="text-xl font-bold text-ink-navy mb-1">Hasil Pencarian</h1>
            <p class="text-sm text-slate-light mb-5">
                @if($query)
                    Menampilkan hasil untuk "<strong>{{ $query }}</strong>"
                @else
                    Ketik kata kunci untuk mulai mencari
                @endif
            </p>

            <form action="{{ route('search') }}" method="GET" class="relative mb-4">
                <input type="text" name="q" value="{{ $query }}" placeholder="Cari jadwal, ruangan, dosen..."
                       class="w-full h-11 pl-4 pr-12 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                <button type="submit" class="absolute right-2 top-2 p-1.5 text-blue-600 hover:text-blue-700">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
            </form>
        </div>

        @if($query)
            @if(empty($results))
                <div class="bg-white rounded-xl border border-line shadow-sm p-10 text-center">
                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <p class="text-gray-500 font-medium">Tidak ada hasil ditemukan</p>
                    <p class="text-sm text-gray-400 mt-1">Coba kata kunci lain</p>
                </div>
            @else
                @php $grouped = collect($results)->groupBy('type') @endphp
                @foreach($grouped as $type => $items)
                    <div class="mb-4">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-light mb-2 px-1">{{ $type }}</h2>
                        <div class="bg-white rounded-xl border border-line shadow-sm divide-y divide-gray-100">
                            @foreach($items as $item)
                                <a href="{{ $item['url'] }}" class="block px-4 py-3 hover:bg-gray-50 transition-colors">
                                    <p class="text-sm font-medium text-ink-navy">{{ $item['name'] }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif
        @endif
    </div>
</x-app-layout>
