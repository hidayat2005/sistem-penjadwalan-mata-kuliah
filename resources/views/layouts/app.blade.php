<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">

        <script defer src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <script>
            const sbOpen = localStorage.getItem('sbOpen') !== 'false';
            document.documentElement.style.setProperty('--sidebar-width', sbOpen ? '16rem' : '5rem');
            document.documentElement.style.setProperty('--sb-opacity', sbOpen ? '1' : '0');
            document.documentElement.style.setProperty('--sb-max-width', sbOpen ? '150px' : '0px');
            document.documentElement.style.setProperty('--sb-margin', sbOpen ? '8px' : '0px');
            document.documentElement.style.setProperty('--sb-max-height', sbOpen ? '20px' : '0px');
            document.documentElement.style.setProperty('--sb-margin-top', sbOpen ? '16px' : '0px');
            document.documentElement.style.setProperty('--sb-margin-bottom', sbOpen ? '8px' : '0px');
            document.documentElement.style.setProperty('--sb-max-width-profile', sbOpen ? '160px' : '0px');
            document.documentElement.style.setProperty('--sb-max-width-small', sbOpen ? '100px' : '0px');
        </script>
        
        <style>
            .page-content-enter {
                animation: pageIn 0.3s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            }
            @keyframes pageIn {
                from { opacity: 0; transform: translateY(12px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-parchment text-ink-navy">
        <div x-data class="min-h-screen">
            @include('layouts.navigation')

            <main class="min-h-screen transition-[margin] duration-[350ms] ease-[var(--ease-smooth)] bg-parchment flex flex-col"
                  style="margin-left: var(--sidebar-width, 16rem)"
                  :style="$store.sidebar.open ? 'margin-left:16rem' : 'margin-left:5rem'">
                  
                {{-- Top Navigation Bar --}}
                <div class="h-[73px] bg-white border-b border-line flex items-center justify-between px-6 sticky top-0 z-30 shadow-sm">
                    {{-- Search --}}
                    <form action="{{ route('search') }}" method="GET" class="relative w-80 lg:w-96">
                        <input type="text" name="q" placeholder="Cari jadwal, ruangan, dosen..." 
                               class="w-full h-[42px] pl-4 pr-10 text-[13px] border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 outline-none transition-colors">
                        <button type="submit" class="absolute right-2 top-2 p-1 text-blue-600 hover:text-blue-700">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </button>
                    </form>

                    {{-- Right Side --}}
                    <div class="flex items-center gap-3">
                        @php
                            $semesterLabel = 'Semester Ganjil 2026/2027';
                            if ($activeSemester) {
                                $academicYearName = $activeSemester->academicYear?->name;
                                $semesterLabel = $academicYearName && ! str_contains($activeSemester->name, $academicYearName)
                                    ? $activeSemester->name . ' ' . $academicYearName
                                    : $activeSemester->name;
                            }
                        @endphp
                        <div class="px-3 py-1.5 border border-gray-300 rounded-lg text-[12px] font-semibold text-gray-700 bg-gray-50 hidden md:block">
                            {{ $semesterLabel }}
                        </div>
                        <div class="px-3 py-1.5 border border-gray-300 rounded-lg text-[12px] font-semibold text-gray-700 bg-gray-50 hidden md:block">
                            {{ now()->translatedFormat('d M Y') }}
                        </div>
                        <a href="{{ route('notifications.index') }}" class="w-[42px] h-[42px] border border-gray-300 rounded-lg flex items-center justify-center relative hover:bg-gray-50 transition-colors">
                            <svg class="w-5 h-5 text-amber-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.63-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.64 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2zm-2 1H8v-6c0-2.48 1.51-4.5 4-4.5s4 2.02 4 4.5v6z"/></svg>
                            @if($unreadNotificationCount > 0)
                                <span class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-ink-navy text-white text-[10px] font-bold flex items-center justify-center rounded-full border-2 border-white">{{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}</span>
                            @endif
                        </a>
                        <div class="w-px h-8 bg-gray-200 mx-2 hidden sm:block"></div>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 cursor-pointer pl-1 hover:opacity-80 transition-opacity">
                            @if(auth()->user()->avatar)
                                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="w-9 h-9 rounded-full border border-gray-200 object-cover">
                            @else
                                <img src="{{ asset('images/image.png') }}" alt="Profile" class="w-9 h-9 rounded-full border border-gray-200 object-cover">
                            @endif
                            <span class="text-[13px] font-bold text-gray-800 hidden sm:block">{{ auth()->user()->name }}</span>
                        </a>
                    </div>
                </div>

                @if (isset($header))
                    <header class="bg-white border-b border-line shadow-sm relative z-10">
                        <div class="py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <div class="page-content-enter">
                    {{ $slot }}
                </div>

                <div id="crudFloatingModal" class="fixed inset-0 z-[110] hidden items-center justify-center p-4 sm:p-6" aria-hidden="true">
                    <div class="absolute inset-0 bg-[#0A0F1E]/70 backdrop-blur-sm" data-crud-modal-close></div>
                    <section role="dialog" aria-modal="true" aria-labelledby="crudFloatingModalTitle" class="relative w-full max-w-2xl max-h-[calc(100vh-2rem)] overflow-y-auto rounded-2xl bg-white shadow-[0_32px_64px_-12px_rgba(0,0,0,0.4)] sm:max-h-[calc(100vh-3rem)]">
                        <header class="sticky top-0 z-10 flex items-center justify-between border-b border-line bg-white px-6 py-4">
                            <h2 id="crudFloatingModalTitle" class="text-lg font-bold text-ink-navy serif">Form</h2>
                            <button type="button" data-crud-modal-close class="flex h-9 w-9 items-center justify-center rounded-lg text-muted hover:bg-parchment hover:text-ink-navy focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2" aria-label="Tutup formulir">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg>
                            </button>
                        </header>
                        <div id="crudFloatingModalContent" class="p-6"></div>
                    </section>
                </div>
            </main>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modal = document.getElementById('crudFloatingModal');
                const modalContent = document.getElementById('crudFloatingModalContent');
                const modalTitle = document.getElementById('crudFloatingModalTitle');

                function closeCrudModal() {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    modal.setAttribute('aria-hidden', 'true');
                    document.body.classList.remove('overflow-y-hidden');
                    modalContent.innerHTML = '';
                }

                document.addEventListener('click', async function (event) {
                    const closeTrigger = event.target.closest('[data-crud-modal-close]');
                    if (closeTrigger) {
                        event.preventDefault();
                        closeCrudModal();
                        return;
                    }

                    const trigger = event.target.closest('[data-crud-modal]');
                    if (!trigger) return;

                    event.preventDefault();
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    modal.setAttribute('aria-hidden', 'false');
                    document.body.classList.add('overflow-y-hidden');
                    modalTitle.textContent = trigger.dataset.crudModalTitle || trigger.textContent.trim();
                    modalContent.innerHTML = '<p class="py-8 text-center text-sm text-muted">Memuat formulir…</p>';

                    try {
                        const response = await fetch(trigger.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                        if (!response.ok) throw new Error('Gagal memuat formulir.');
                        const documentFragment = new DOMParser().parseFromString(await response.text(), 'text/html');
                        const pageContent = documentFragment.querySelector('main .page-content-enter') || documentFragment.querySelector('main');
                        const pageTitle = documentFragment.querySelector('main header h2');
                        if (!pageContent) throw new Error('Formulir tidak ditemukan.');
                        if (pageTitle) modalTitle.textContent = pageTitle.textContent.trim();
                        modalContent.innerHTML = pageContent.innerHTML;
                    } catch (error) {
                        modalContent.innerHTML = '<p class="py-8 text-center text-sm text-red">Formulir tidak dapat dimuat. Silakan coba lagi.</p>';
                    }
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape' && !modal.classList.contains('hidden')) closeCrudModal();
                });
            });
        </script>
    </body>
</html>
