@extends('layouts.public')

@section('title', $club->name . ' — Direktori UKM')

@section('content')
    @php
        $logoUrl = \App\Support\MediaStorage::url($club->logo);
    @endphp

    <section class="max-w-7xl mx-auto px-4 lg:px-8 py-10">
        <a href="{{ route('clubs.index') }}"
           class="inline-flex items-center gap-1 text-sm font-medium text-light-primary hover:text-light-secondary mb-6">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Direktori UKM</span>
        </a>

        <div class="rounded-2xl bg-light-surface-container-lowest border border-light-outline-variant p-6 sm:p-8 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center gap-5 pb-6 border-b border-light-outline-variant">
                @if ($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logo {{ $club->name }}" class="w-20 h-20 rounded-xl object-cover border border-light-outline-variant shrink-0">
                @else
                    <div class="w-20 h-20 rounded-xl bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[36px]" aria-hidden="true">groups</span>
                    </div>
                @endif

                <div class="flex flex-col gap-2">
                    <span class="inline-flex items-center self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container text-xs font-semibold">
                        {{ $club->category }}
                    </span>
                    <h1 class="font-headline font-bold text-2xl sm:text-3xl text-light-primary">{{ $club->name }}</h1>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 pt-6">
                <div class="lg:col-span-8">
                    <h2 class="font-headline font-bold text-lg text-light-primary mb-2">Tentang UKM</h2>
                    <p class="text-sm sm:text-base text-light-on-surface-variant leading-relaxed whitespace-pre-line">
                        {{ $club->description ?: 'Belum ada deskripsi untuk UKM ini.' }}
                    </p>
                </div>

                <div class="lg:col-span-4">
                    <div class="rounded-xl bg-light-surface-container-low border border-light-outline-variant p-5 flex flex-col gap-4">
                        <h2 class="font-headline font-bold text-base text-light-primary">Informasi Pengurus</h2>
                        <div class="flex flex-col gap-3 text-sm">
                            <div>
                                <p class="text-xs text-light-on-surface-variant">Pembina</p>
                                <p class="font-medium text-light-primary">{{ $club->advisor ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-light-on-surface-variant">Kontak</p>
                                <p class="font-medium text-light-primary break-all">{{ $club->contact ?: '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 lg:px-8 pb-12">
        <div class="flex items-center justify-between gap-4 mb-5">
            <h2 class="font-headline font-bold text-2xl text-light-primary">Agenda Kegiatan {{ $club->name }}</h2>
            <a href="{{ route('events.index', ['club' => $club->slug]) }}" class="text-sm font-semibold text-light-primary hover:text-light-secondary">
                Lihat di Halaman Agenda
            </a>
        </div>

        @if ($events->isEmpty())
            <div class="p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant text-sm text-light-on-surface-variant">
                Belum ada agenda kegiatan untuk UKM ini.
            </div>
        @else
            <div class="flex flex-col gap-4">
                @foreach ($events as $event)
                    <x-event-card :event="$event" />
                @endforeach
            </div>

            <div class="mt-6">
                {{ $events->links() }}
            </div>
        @endif
    </section>
@endsection
