@extends('layouts.admin')

@section('title', 'Dashboard Admin — Portal Kemahasiswaan')
@section('header', 'Dashboard')

@section('content')
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
        <div class="p-5 rounded-xl bg-white border border-light-outline-variant shadow-sm">
            <p class="text-xs font-medium text-light-on-surface-variant">Berita &amp; Pengumuman</p>
            <p class="font-headline font-bold text-3xl text-light-primary mt-1">{{ $stats['posts'] }}</p>
        </div>
        <div class="p-5 rounded-xl bg-white border border-light-outline-variant shadow-sm">
            <p class="text-xs font-medium text-light-on-surface-variant">Agenda Kegiatan</p>
            <p class="font-headline font-bold text-3xl text-light-secondary mt-1">{{ $stats['events'] }}</p>
        </div>
        <div class="p-5 rounded-xl bg-white border border-light-outline-variant shadow-sm">
            <p class="text-xs font-medium text-light-on-surface-variant">Unit Kegiatan Mahasiswa</p>
            <p class="font-headline font-bold text-3xl text-light-primary mt-1">{{ $stats['clubs'] }}</p>
        </div>
        <div class="p-5 rounded-xl bg-white border border-light-outline-variant shadow-sm">
            <p class="text-xs font-medium text-light-on-surface-variant">Program Studi</p>
            <p class="font-headline font-bold text-3xl text-light-primary mt-1">{{ $stats['programs'] }}</p>
        </div>
        <div class="p-5 rounded-xl bg-white border border-light-outline-variant shadow-sm">
            <p class="text-xs font-medium text-light-on-surface-variant">Fasilitas</p>
            <p class="font-headline font-bold text-3xl text-light-primary mt-1">{{ $stats['facilities'] }}</p>
        </div>
        <div class="p-5 rounded-xl bg-white border border-light-outline-variant shadow-sm">
            <p class="text-xs font-medium text-light-on-surface-variant">Pengguna</p>
            <p class="font-headline font-bold text-3xl text-light-primary mt-1">{{ $stats['users'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-xl bg-white border border-light-outline-variant p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-headline font-bold text-lg text-light-primary">Konten Terbaru</h2>
                <a href="{{ route('admin.posts.index') }}" class="text-sm font-medium text-light-secondary hover:underline">Kelola</a>
            </div>
            <div class="divide-y divide-light-outline-variant">
                @forelse ($recentPosts as $post)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-light-primary truncate">{{ $post->title }}</p>
                            <p class="text-xs text-light-on-surface-variant uppercase">{{ $post->type }}</p>
                        </div>
                        <a href="{{ route('admin.posts.edit', $post) }}" class="text-xs font-semibold text-light-primary hover:text-light-secondary shrink-0">Ubah</a>
                    </div>
                @empty
                    <p class="text-sm text-light-on-surface-variant py-2">Belum ada konten.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-xl bg-white border border-light-outline-variant p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-headline font-bold text-lg text-light-primary">Agenda Terdekat</h2>
                <a href="{{ route('admin.events.index') }}" class="text-sm font-medium text-light-secondary hover:underline">Kelola</a>
            </div>
            <div class="divide-y divide-light-outline-variant">
                @forelse ($upcomingEvents as $event)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-light-primary truncate">{{ $event->title }}</p>
                            <p class="text-xs text-light-on-surface-variant">{{ $event->club?->name }} • {{ $event->starts_at->translatedFormat('d M Y H:i') }}</p>
                        </div>
                        <a href="{{ route('admin.events.edit', $event) }}" class="text-xs font-semibold text-light-primary hover:text-light-secondary shrink-0">Ubah</a>
                    </div>
                @empty
                    <p class="text-sm text-light-on-surface-variant py-2">Belum ada agenda mendatang.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
