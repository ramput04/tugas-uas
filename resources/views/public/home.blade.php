@extends('layouts.public')

@section('title', 'Beranda — Portal Kemahasiswaan')

@section('content')
    <!-- Hero -->
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 lg:px-8 py-10 lg:py-16 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 flex flex-col gap-5">
                <div class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                    <span class="w-2 h-2 rounded-full bg-accent-orange" aria-hidden="true"></span>
                    <span class="text-xs font-semibold">Portal Resmi Unit Kemahasiswaan</span>
                </div>

                <h1 class="font-headline font-bold text-3xl sm:text-4xl lg:text-5xl text-light-primary leading-tight">
                    Tumbuh, Berkarya, dan Berprestasi di Kampus
                </h1>

                <p class="text-base sm:text-lg text-light-on-surface-variant max-w-prose">
                    Pusat informasi terpadu layanan kemahasiswaan, direktori Unit Kegiatan Mahasiswa (UKM), agenda kegiatan kampus, serta kabar prestasi terbaru.
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('clubs.index') }}"
                       class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-md bg-light-secondary text-light-on-secondary text-sm font-semibold hover:opacity-95 transition-opacity">
                        <span>Jelajahi Direktori UKM</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>

                    <a href="{{ route('events.index') }}"
                       class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-md border border-light-outline-variant bg-light-surface-container-lowest text-light-primary text-sm font-semibold hover:bg-light-surface-container-low transition-colors">
                        <span>Lihat Agenda Terdekat</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-2xl overflow-hidden bg-light-primary text-light-on-primary p-6 sm:p-8 shadow-sm flex flex-col justify-between gap-6">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-accent-orange text-white flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[28px]" aria-hidden="true">diversity_3</span>
                        </div>
                        <div>
                            <p class="font-headline font-bold text-lg">Layanan Kemahasiswaan</p>
                            <p class="text-xs text-light-inverse-primary">Informasi organisasi, beasiswa, dan kegiatan</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('clubs.index') }}" class="p-3.5 rounded-xl bg-light-primary-container hover:bg-white/10 transition-colors">
                            <span class="material-symbols-outlined text-accent-orange text-[22px]" aria-hidden="true">groups</span>
                            <p class="font-semibold text-sm mt-1">Direktori UKM</p>
                        </a>
                        <a href="{{ route('events.index') }}" class="p-3.5 rounded-xl bg-light-primary-container hover:bg-white/10 transition-colors">
                            <span class="material-symbols-outlined text-accent-orange text-[22px]" aria-hidden="true">event</span>
                            <p class="font-semibold text-sm mt-1">Agenda Kampus</p>
                        </a>
                        <a href="{{ route('posts.index', ['type' => 'pengumuman']) }}" class="p-3.5 rounded-xl bg-light-primary-container hover:bg-white/10 transition-colors">
                            <span class="material-symbols-outlined text-accent-orange text-[22px]" aria-hidden="true">campaign</span>
                            <p class="font-semibold text-sm mt-1">Pengumuman</p>
                        </a>
                        <a href="{{ route('profile') }}" class="p-3.5 rounded-xl bg-light-primary-container hover:bg-white/10 transition-colors">
                            <span class="material-symbols-outlined text-accent-orange text-[22px]" aria-hidden="true">apartment</span>
                            <p class="font-semibold text-sm mt-1">Profil &amp; Fasilitas</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sambutan -->
    @if ($sambutan)
        <section class="max-w-7xl mx-auto px-4 lg:px-8 py-10 lg:py-14">
            <div class="rounded-2xl bg-light-surface-container-low border border-light-outline-variant p-6 sm:p-8 flex flex-col gap-4">
                <span class="text-xs font-semibold text-light-secondary uppercase tracking-wider">Sambutan</span>
                <h2 class="font-headline font-bold text-2xl sm:text-3xl text-light-primary">{{ $sambutan->title }}</h2>
                <div class="text-sm sm:text-base text-light-on-surface-variant space-y-3 max-w-4xl whitespace-pre-line">{{ $sambutan->body }}</div>
                <div class="pt-2">
                    <a href="{{ route('profile') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-light-primary hover:text-light-secondary transition-colors">
                        <span>Baca Visi-Misi &amp; Profil Kemahasiswaan</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
        </section>
    @endif

    <!-- Berita Terbaru -->
    <section class="max-w-7xl mx-auto px-4 lg:px-8 pb-12">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
            <div>
                <h2 class="font-headline font-bold text-2xl lg:text-3xl text-light-primary">Berita Terbaru</h2>
                <p class="text-sm text-light-on-surface-variant mt-1">Liputan prestasi dan kegiatan mahasiswa di lingkungan kampus.</p>
            </div>
            <a href="{{ route('posts.index', ['type' => 'berita']) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-light-primary hover:text-light-secondary transition-colors">
                <span>Lihat Semua Berita</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        @if ($latestNews->isEmpty())
            <p class="text-sm text-light-on-surface-variant">Belum ada berita yang dipublikasikan.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($latestNews as $post)
                    <x-post-card :post="$post" />
                @endforeach
            </div>
        @endif
    </section>

    <!-- Pengumuman & Agenda Terdekat -->
    <section class="bg-light-surface-container-low border-y border-light-outline-variant py-12">
        <div class="max-w-7xl mx-auto px-4 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Pengumuman -->
            <div class="lg:col-span-5 flex flex-col gap-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-headline font-bold text-2xl text-light-primary">Pengumuman</h2>
                    <a href="{{ route('posts.index', ['type' => 'pengumuman']) }}" class="text-sm font-semibold text-light-primary hover:text-light-secondary">Semua</a>
                </div>

                @if ($latestAnnouncements->isEmpty())
                    <p class="text-sm text-light-on-surface-variant">Belum ada pengumuman.</p>
                @else
                    <div class="flex flex-col gap-3">
                        @foreach ($latestAnnouncements as $announcement)
                            <a href="{{ route('posts.show', $announcement->slug) }}"
                               class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary transition-colors flex flex-col gap-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container text-xs font-medium">Pengumuman</span>
                                    @if ($announcement->published_at)
                                        <span class="text-xs text-light-on-surface-variant">{{ $announcement->published_at->translatedFormat('d M Y') }}</span>
                                    @endif
                                </div>
                                <h3 class="font-headline font-bold text-base text-light-primary">{{ $announcement->title }}</h3>
                                <p class="text-xs text-light-on-surface-variant line-clamp-2">{{ \Illuminate\Support\Str::limit(strip_tags($announcement->body), 100) }}</p>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Agenda Terdekat -->
            <div class="lg:col-span-7 flex flex-col gap-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-headline font-bold text-2xl text-light-primary">Agenda Terdekat</h2>
                    <a href="{{ route('events.index') }}" class="text-sm font-semibold text-light-primary hover:text-light-secondary">Semua Agenda</a>
                </div>

                @if ($upcomingEvents->isEmpty())
                    <div class="p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant text-sm text-light-on-surface-variant">
                        Belum ada agenda kegiatan yang akan datang.
                    </div>
                @else
                    <div class="flex flex-col gap-3">
                        @foreach ($upcomingEvents as $event)
                            <x-event-card :event="$event" />
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- UKM Pilihan -->
    <section class="max-w-7xl mx-auto px-4 lg:px-8 py-12">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
            <div>
                <h2 class="font-headline font-bold text-2xl lg:text-3xl text-light-primary">UKM Pilihan</h2>
                <p class="text-sm text-light-on-surface-variant mt-1">Wadah pengembangan minat, bakat, dan kepemimpinan mahasiswa.</p>
            </div>
            <a href="{{ route('clubs.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-light-primary hover:text-light-secondary transition-colors">
                <span>Lihat Direktori UKM</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        @if ($featuredClubs->isEmpty())
            <p class="text-sm text-light-on-surface-variant">Belum ada data UKM aktif.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($featuredClubs as $club)
                    <x-club-card :club="$club" />
                @endforeach
            </div>
        @endif
    </section>
@endsection
