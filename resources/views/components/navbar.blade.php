@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Direktori UKM', 'route' => 'clubs.index', 'active' => request()->routeIs('clubs.*')],
        ['label' => 'Agenda', 'route' => 'events.index', 'active' => request()->routeIs('events.*')],
        ['label' => 'Berita', 'route' => 'posts.index', 'active' => request()->routeIs('posts.*')],
        ['label' => 'Profil', 'route' => 'profile', 'active' => request()->routeIs('profile')],
    ];
@endphp

<header x-data="{ open: false }" class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-4 lg:px-8 h-16 flex items-center justify-between gap-2">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 min-w-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-light-primary rounded-md">
            <div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 rounded-md bg-light-primary flex items-center justify-center text-light-on-primary relative overflow-hidden">
                <span class="material-symbols-outlined text-[20px] sm:text-[22px]" aria-hidden="true">school</span>
                <span class="absolute bottom-0 right-0 w-3 h-3 bg-accent-orange rounded-tl-sm" aria-hidden="true"></span>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-headline font-bold text-base text-light-primary leading-tight truncate">Kemahasiswaan</span>
                <span class="font-body text-xs text-light-on-surface-variant leading-tight truncate">Portal Kampus</span>
            </div>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-2">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   @if ($item['active']) aria-current="page" @endif
                   class="px-4 py-2 rounded-md text-sm font-medium transition-colors {{ $item['active'] ? 'bg-light-surface-container-low text-light-primary font-semibold' : 'text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container-low' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2 shrink-0">
            @auth
                <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin') }}"
                   class="inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 rounded-md bg-light-primary text-light-on-primary text-sm font-medium hover:bg-light-primary-container transition-colors">
                    <span class="material-symbols-outlined text-[18px] hidden sm:inline-block" aria-hidden="true">dashboard</span>
                    <span>Panel Admin</span>
                </a>
            @else
                <a href="{{ Route::has('login') ? route('login') : url('/login') }}"
                   class="inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 rounded-md bg-light-primary text-light-on-primary text-sm font-medium hover:bg-light-primary-container transition-colors">
                    <span class="material-symbols-outlined text-[18px] hidden sm:inline-block" aria-hidden="true">login</span>
                    <span>Masuk Admin</span>
                </a>
            @endauth

            <button type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-controls="mobile-nav"
                    aria-label="Buka menu navigasi"
                    class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-md border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low transition-colors">
                <span class="material-symbols-outlined text-[20px]" x-text="open ? 'close' : 'menu'" aria-hidden="true">menu</span>
            </button>
        </div>
    </div>

    <nav id="mobile-nav"
         x-show="open"
         x-cloak
         x-transition
         @click.outside="open = false"
         aria-label="Navigasi Seluler"
         class="lg:hidden border-t border-light-outline-variant bg-light-surface-container-lowest px-4 py-3">
        <div class="flex flex-col gap-1">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   @if ($item['active']) aria-current="page" @endif
                   class="px-4 py-2.5 rounded-md text-sm font-medium {{ $item['active'] ? 'bg-light-surface-container-low text-light-primary font-semibold' : 'text-light-on-surface-variant hover:bg-light-surface-container-low' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>
    </nav>
</header>
