<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin — Portal Kemahasiswaan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Wix+Madefor+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            'accent-orange': '#F97316',
                            'light-primary': '#001539',
                            'light-on-primary': '#FFFFFF',
                            'light-primary-container': '#102A56',
                            'light-secondary': '#C2410C',
                            'light-on-secondary': '#FFFFFF',
                            'light-secondary-container': '#FFEDD5',
                            'light-on-secondary-container': '#7C2D12',
                            'light-surface': '#F8FAFC',
                            'light-surface-container-lowest': '#FFFFFF',
                            'light-surface-container-low': '#F1F5F9',
                            'light-surface-container': '#E2E8F0',
                            'light-on-surface': '#0F172A',
                            'light-on-surface-variant': '#475569',
                            'light-outline': '#64748B',
                            'light-outline-variant': '#CBD5E1',
                            'light-inverse-primary': '#B0C6FC',
                        },
                        fontFamily: {
                            'headline': ['"Wix Madefor Display"', 'sans-serif'],
                            'body': ['"Instrument Sans"', 'sans-serif'],
                        },
                    },
                },
            };
        </script>
    @endif
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased" x-data="{ sidebarOpen: false }">
    @php
        $isAdmin = auth()->user()?->role === 'admin';
        $menu = [
            ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard'), 'show' => true],
            ['label' => 'Berita & Pengumuman', 'icon' => 'newspaper', 'route' => 'admin.posts.index', 'active' => request()->routeIs('admin.posts.*'), 'show' => true],
            ['label' => 'Agenda Kegiatan', 'icon' => 'event', 'route' => 'admin.events.index', 'active' => request()->routeIs('admin.events.*'), 'show' => true],
            ['label' => 'Direktori UKM', 'icon' => 'groups', 'route' => 'admin.clubs.index', 'active' => request()->routeIs('admin.clubs.*'), 'show' => $isAdmin],
            ['label' => 'Halaman Profil', 'icon' => 'description', 'route' => 'admin.pages.index', 'active' => request()->routeIs('admin.pages.*'), 'show' => $isAdmin],
            ['label' => 'Program Studi', 'icon' => 'school', 'route' => 'admin.study-programs.index', 'active' => request()->routeIs('admin.study-programs.*'), 'show' => $isAdmin],
            ['label' => 'Fasilitas', 'icon' => 'apartment', 'route' => 'admin.facilities.index', 'active' => request()->routeIs('admin.facilities.*'), 'show' => $isAdmin],
            ['label' => 'Pengguna', 'icon' => 'manage_accounts', 'route' => 'admin.users.index', 'active' => request()->routeIs('admin.users.*'), 'show' => $isAdmin],
        ];
    @endphp

    <div class="min-h-screen flex bg-light-surface">
        <!-- Mobile backdrop -->
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-40 w-64 bg-light-primary text-light-on-primary flex flex-col transition-transform lg:translate-x-0 lg:static lg:inset-auto shrink-0">
            <div class="h-16 px-5 flex items-center justify-between border-b border-light-primary-container">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-accent-orange text-[24px]" aria-hidden="true">admin_panel_settings</span>
                    <div>
                        <p class="font-headline font-bold text-sm leading-tight">Panel Admin</p>
                        <p class="text-[11px] text-light-inverse-primary leading-tight">Portal Kemahasiswaan</p>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden text-white/80 hover:text-white">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <nav class="flex-1 p-3 flex flex-col gap-1 overflow-y-auto">
                @foreach ($menu as $item)
                    @if ($item['show'])
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ $item['active'] ? 'bg-accent-orange text-white' : 'text-light-inverse-primary hover:bg-light-primary-container hover:text-white' }}">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endif
                @endforeach
            </nav>

            <div class="p-4 border-t border-light-primary-container flex flex-col gap-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2 text-xs text-light-inverse-primary hover:text-white">
                    <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                    <span>Lihat Halaman Publik</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-md bg-light-primary-container hover:bg-white/10 text-xs font-semibold text-white transition-colors">
                        <span class="material-symbols-outlined text-[16px]">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-light-surface-container-lowest border-b border-light-outline-variant px-4 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-md border border-light-outline-variant text-light-primary">
                        <span class="material-symbols-outlined text-[20px]">menu</span>
                    </button>
                    <h1 class="font-headline font-bold text-lg text-light-primary truncate">@yield('header', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-2 text-sm">
                    <span class="hidden sm:inline text-light-on-surface-variant">{{ auth()->user()->name }}</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-light-secondary-container text-light-on-secondary-container uppercase">
                        {{ auth()->user()->role }}
                    </span>
                </div>
            </header>

            <main class="flex-1 p-4 lg:p-8">
                @if (session('success'))
                    <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
