<nav x-data class="fixed left-0 top-0 h-screen border-r border-line bg-paper flex flex-col z-40 transition-all duration-[350ms] ease-[var(--ease-smooth)] overflow-hidden"
    style="width: var(--sidebar-width, 16rem)"
    :style="$store.sidebar.open ? 'width:16rem' : 'width:5rem'">
    <!-- Brand -->
    <div class="h-[73px] border-b border-line flex items-center shrink-0">
        <div class="flex items-center w-full mx-[14px]">
            <div class="flex items-center justify-center shrink-0 w-[52px] cursor-pointer" @click="$store.sidebar.toggle()">
                <img src="{{ asset('images/LOGO ITICM.png') }}" alt="ITICM" class="w-10 h-10 rounded-full object-cover">
            </div>
            <div class="transition-all duration-[350ms] overflow-hidden whitespace-nowrap font-serif font-bold text-[14px] text-ink-navy tracking-wide"
                 style="opacity: var(--sb-opacity, 1); max-width: var(--sb-max-width, 150px); margin-left: var(--sb-margin, 8px);"
                 :style="$store.sidebar.open ? 'opacity: 1; max-width: 150px; margin-left: 8px;' : 'opacity: 0; max-width: 0px; margin-left: 0px;'">
                Smart Academic
            </div>
        </div>
    </div>

    <!-- Navigation Links -->
    <div class="flex-1 overflow-y-auto py-4 overflow-x-hidden">
        <div class="space-y-1">
            @php
            $isStudent = auth()->user()->isStudent();
            $isLecturer = auth()->user()->isLecturer();
            $myLabel = $isStudent ? 'Jadwal Angkatan & Prodi' : ($isLecturer ? 'Jadwal Mengajar' : 'Jadwal Saya');

            $navItems = [
                // Utama
                ['route' => 'dashboard', 'name' => 'Dasbor', 'icon' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>', 'roles' => null],
                ['route' => 'calendar.index', 'name' => 'Kalender Akademik', 'icon' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>', 'roles' => null],
                ['route' => 'notifications.index', 'name' => 'Notifikasi', 'icon' => '<path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>', 'roles' => null],
                [
                    'route' => 'schedules.index', 
                    'name' => 'Jadwal Perkuliahan', 
                    'icon' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>', 
                    'roles' => null,
                    'children' => auth()->user()->hasRole('admin') ? [] : [
                        ['route' => 'schedules.index', 'params' => ['filter' => 'my'], 'name' => $myLabel, 'icon' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>'],
                        ['route' => 'schedules.index', 'params' => ['filter' => 'all'], 'name' => 'Semua Jadwal', 'icon' => '<rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/>'],
                    ]
                ],
                ['route' => 'courses.index', 'name' => 'Mata Kuliah', 'icon' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>', 'roles' => ['admin']],
                ['route' => 'auto-schedule.index', 'name' => 'Penyusunan Otomatis', 'icon' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="m9 16 2 2 4-4"/>', 'roles' => ['admin']],
                ['route' => 'buildings.index', 'name' => 'Gedung', 'icon' => '<path d="M3 21V8l9-5 9 5v13"/><path d="M9 21v-8h6v8"/>', 'roles' => ['admin']],
                ['route' => 'rooms.index', 'name' => 'Ruangan', 'icon' => '<rect x="4" y="3" width="16" height="18" rx="1.5"/><path d="M9 8h6M9 12h6M9 16h3"/>', 'roles' => ['admin']],
                ['route' => 'faculties.index', 'name' => 'Dosen & Staf', 'icon' => '<path d="M22 10 12 4 2 10l10 6 10-6z"/><path d="M6 12v5c0 1.5 2.7 3 6 3s6-1.5 6-3v-5"/>', 'roles' => ['admin']],
                ['route' => 'announcements.index', 'name' => 'Pengumuman', 'icon' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>', 'roles' => ['admin']],
                ['route' => 'reports.index', 'name' => 'Laporan', 'icon' => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>', 'roles' => ['admin']],
            ];
            @endphp

            @foreach($navItems as $item)
                @if(!isset($item['roles']) || !$item['roles'] || auth()->user()->hasAnyRole($item['roles']))
                    @php
                        $isActive = request()->routeIs($item['route'] . '.*') || request()->routeIs($item['route']);
                        $hasChildren = !empty($item['children']);
                    @endphp
                    
                    @if($hasChildren)
                    <div x-data="{ expanded: {{ $isActive ? 'true' : 'false' }} }" class="flex flex-col relative mb-1">
                        <button type="button" @click="expanded = !expanded"
                           class="group relative flex items-center h-[42px] rounded-lg text-[13.5px] font-medium transition-colors duration-150 mx-[14px] {{ $isActive ? 'bg-gold-pale text-cendekia-gold' : 'text-slate hover:bg-gold-pale/50 hover:text-cendekia-gold' }}"
                           title="{{ $item['name'] }}">
                            @if($isActive)
                                <span class="absolute left-0 top-2 bottom-2 w-[3px] rounded-r-full bg-cendekia-gold"></span>
                            @endif
                            <div class="flex items-center justify-center shrink-0 w-[52px]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-[17px] w-[17px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg>
                            </div>
                            <div class="transition-all duration-[350ms] overflow-hidden whitespace-nowrap flex-1 flex justify-between items-center"
                                 style="opacity: var(--sb-opacity, 1); max-width: var(--sb-max-width, 150px);"
                                 :style="$store.sidebar.open ? 'opacity: 1; max-width: 150px;' : 'opacity: 0; max-width: 0px;'">
                                <span>{{ $item['name'] }}</span>
                                <svg class="w-4 h-4 transition-transform duration-200" :class="expanded ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </div>
                        </button>
                        
                        <div x-show="expanded && $store.sidebar.open" x-collapse class="relative py-1 space-y-1" {!! !$isActive ? 'style="display: none;"' : '' !!}>
                            <!-- Vertical Tree Line -->
                            <div class="absolute top-1 bottom-1 bg-line/60 rounded-full" style="left: 40px; width: 1.5px;"></div>
                            
                            @foreach($item['children'] as $child)
                                @php
                                    $filterParam = $child['params']['filter'] ?? '';
                                    $isChildActive = request()->query('filter') === $filterParam;
                                @endphp
                                <a href="{{ route($child['route'], $child['params'] ?? []) }}"
                                   class="group relative flex items-center rounded-lg text-[13px] font-medium transition-colors duration-150 px-3 {{ $isChildActive ? 'bg-gold-pale/60 text-cendekia-gold font-bold' : 'text-slate-light hover:text-cendekia-gold hover:bg-gold-pale/30' }}"
                                   style="height: 34px; margin-left: 54px; margin-right: 14px;"
                                   title="{{ $child['name'] }}">
                                    <div class="transition-all duration-[350ms] overflow-hidden whitespace-nowrap flex-1"
                                         style="opacity: var(--sb-opacity, 1); max-width: var(--sb-max-width, 150px);"
                                         :style="$store.sidebar.open ? 'opacity: 1; max-width: 150px;' : 'opacity: 0; max-width: 0px;'">
                                        {{ $child['name'] }}
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @else
                    <a href="{{ route($item['route']) }}"
                       class="group relative flex items-center h-[42px] rounded-lg text-[13.5px] font-medium transition-colors duration-150 mx-[14px] mb-1 {{ $isActive ? 'bg-gold-pale text-cendekia-gold' : 'text-slate hover:bg-gold-pale/50 hover:text-cendekia-gold' }}"
                       title="{{ $item['name'] }}">
                        @if($isActive)
                            <span class="absolute left-0 top-2 bottom-2 w-[3px] rounded-r-full bg-cendekia-gold"></span>
                        @endif
                        <div class="flex items-center justify-center shrink-0 w-[52px]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-[17px] w-[17px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg>
                        </div>
                        <div class="transition-all duration-[350ms] overflow-hidden whitespace-nowrap"
                             style="opacity: var(--sb-opacity, 1); max-width: var(--sb-max-width, 150px);"
                             :style="$store.sidebar.open ? 'opacity: 1; max-width: 150px;' : 'opacity: 0; max-width: 0px;'">
                            {{ $item['name'] }}
                        </div>
                    </a>
                    @endif
                @endif
            @endforeach

            @if(auth()->user()->hasRole('admin'))
            <div class="transition-all duration-[350ms] overflow-hidden whitespace-nowrap"
                 style="opacity: var(--sb-opacity, 1); max-height: var(--sb-max-height, 20px); margin-top: var(--sb-margin-top, 16px); margin-bottom: var(--sb-margin-bottom, 8px);"
                 :style="$store.sidebar.open ? 'opacity: 1; max-height: 20px; margin-top: 16px; margin-bottom: 8px;' : 'opacity: 0; max-height: 0px; margin-top: 0px; margin-bottom: 0px;'">
                <div class="text-[10px] uppercase tracking-widest font-bold px-[14px] ml-[14px] text-slate-light">
                    Sistem
                </div>
            </div>
            
            <a href="{{ route('settings.index') }}"
               class="group relative flex items-center h-[42px] rounded-lg text-[13.5px] font-medium transition-colors duration-150 mx-[14px] {{ request()->routeIs('settings.*') ? 'bg-gold-pale text-cendekia-gold' : 'text-slate hover:bg-gold-pale/50 hover:text-cendekia-gold' }}"
               title="Settings">
                @if(request()->routeIs('settings.*'))
                    <span class="absolute left-0 top-2 bottom-2 w-[3px] rounded-r-full bg-institute-blue"></span>
                @endif
                <div class="flex items-center justify-center shrink-0 w-[52px]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[17px] w-[17px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.6 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.6a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                </div>
                <div class="transition-all duration-[350ms] overflow-hidden whitespace-nowrap"
                     style="opacity: var(--sb-opacity, 1); max-width: var(--sb-max-width, 150px);"
                     :style="$store.sidebar.open ? 'opacity: 1; max-width: 150px;' : 'opacity: 0; max-width: 0px;'">
                    Pengaturan
                </div>
            </a>
            @endif
        </div>
    </div>

    <!-- User Profile & Logout -->
    <div class="flex-shrink-0 border-t border-line py-4">
        <div class="flex items-center mx-[14px]">
            <div class="flex items-center justify-center shrink-0 w-[52px]">
                <a href="{{ route('profile.edit') }}" title="Profile">
                    @if(auth()->user()->avatar)
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}?v={{ time() }}" alt="{{ auth()->user()->name }}" class="w-9 h-9 rounded-full object-cover border border-gray-100 shadow-sm">
                    @else
                        <span class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold text-white shadow-sm"
                              style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </span>
                    @endif
                </a>
            </div>
            <div class="transition-all duration-[350ms] overflow-hidden whitespace-nowrap flex-1"
                 style="opacity: var(--sb-opacity, 1); max-width: var(--sb-max-width-profile, 160px); margin-left: var(--sb-margin, 8px);"
                 :style="$store.sidebar.open ? 'opacity: 1; max-width: 160px; margin-left: 8px;' : 'opacity: 0; max-width: 0px; margin-left: 0px;'">
                <div class="text-[13px] font-semibold text-ink-navy truncate">{{ auth()->user()->name }}</div>
                <div class="text-[11px] text-slate-light truncate">{{ auth()->user()->email }}</div>
            </div>
        </div>
        
        <div class="mt-3 space-y-1 mx-[14px]">
            <a href="{{ route('profile.edit') }}" class="flex items-center h-[36px] rounded-lg text-[12.5px] font-medium text-slate hover:text-ink-navy hover:bg-parchment transition-colors duration-150" title="Profile">
                <div class="flex items-center justify-center shrink-0 w-[52px]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </div>
                <div class="transition-all duration-[350ms] overflow-hidden whitespace-nowrap"
                     style="opacity: var(--sb-opacity, 1); max-width: var(--sb-max-width-small, 100px);"
                     :style="$store.sidebar.open ? 'opacity: 1; max-width: 100px;' : 'opacity: 0; max-width: 0px;'">
                    Profil
                </div>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center w-full text-left h-[36px] rounded-lg text-[12.5px] font-medium text-terracotta hover:bg-red-50 transition-colors duration-150" title="Log Out">
                    <div class="flex items-center justify-center shrink-0 w-[52px]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </div>
                    <div class="transition-all duration-[350ms] overflow-hidden whitespace-nowrap"
                         style="opacity: var(--sb-opacity, 1); max-width: var(--sb-max-width-small, 100px);"
                         :style="$store.sidebar.open ? 'opacity: 1; max-width: 100px;' : 'opacity: 0; max-width: 0px;'">
                        Keluar
                    </div>
                </button>
            </form>
        </div>
    </div>
</nav>
