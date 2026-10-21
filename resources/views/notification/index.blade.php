<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-xl text-gray-800">Notifikasi</h2>
                <p class="text-sm text-gray-500">Pemberitahuan sistem</p>
            </div>
            <div class="flex gap-2">
                <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">Tandai Semua Dibaca</button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">{{ session('success') }}</div>
            @endif

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex gap-2">
                        <button class="px-4 py-2 text-sm font-semibold bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">Semua ({{ $notifications->count() }})</button>
                        <button class="px-4 py-2 text-sm text-blue-700 bg-white border border-blue-200 rounded-lg hover:bg-blue-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">Belum Dibaca ({{ $unreadCount }})</button>
                        <button class="px-4 py-2 text-sm text-blue-700 bg-white border border-blue-200 rounded-lg hover:bg-blue-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">Sudah Dibaca</button>
                    </div>
                    <span class="text-sm text-gray-500">{{ $unreadCount }} belum dibaca</span>
                </div>
                @forelse($notifications as $notification)
                    <div class="px-6 py-4 border-b border-gray-100 last:border-b-0 {{ !$notification->read_at ? 'border-l-4 border-blue-500 bg-blue-50' : '' }} hover:bg-gray-50 transition">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-gray-100 border border-gray-200 shrink-0 flex items-center justify-center text-base">
                                @if($notification->type == 'Jadwal') 📅
                                @elseif($notification->type == 'Ruangan') 🏠
                                @elseif($notification->type == 'Pengingat') ⏰
                                @else ℹ️
                                @endif
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <div class="font-semibold text-sm text-gray-900">{{ $notification->title }}</div>
                                    <span class="text-[11px] text-gray-400 whitespace-nowrap">{{ $notification->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="text-xs text-gray-500 mt-1">{{ $notification->message }}</div>
                                <div class="flex gap-2 mt-2">
                                    @if(!$notification->read_at)
                                        <form action="{{ route('notifications.mark-read', $notification) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-[11px] px-2 py-1 bg-blue-100 text-blue-700 rounded hover:bg-blue-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">Tandai Dibaca</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center text-gray-400 text-sm">
                        Tidak ada notifikasi
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
