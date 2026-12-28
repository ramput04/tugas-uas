@extends('layouts.public')

@section('title', $event->title . ' — Agenda Kegiatan')

@section('content')
    @php
        $posterUrl = \App\Support\MediaStorage::url($event->poster);
        $isUpcoming = $event->starts_at->isFuture() || ($event->ends_at && $event->ends_at->isFuture());
    @endphp

    <article class="max-w-4xl mx-auto px-4 lg:px-8 py-10">
        <a href="{{ route('events.index') }}"
           class="inline-flex items-center gap-1 text-sm font-medium text-light-primary hover:text-light-secondary mb-6">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar Agenda</span>
        </a>

        <div class="rounded-2xl bg-light-surface-container-lowest border border-light-outline-variant p-6 sm:p-8 shadow-sm">
            <div class="flex flex-wrap items-center gap-2 mb-4">
                @if ($event->club)
                    <a href="{{ route('clubs.show', $event->club->slug) }}"
                       class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container text-xs font-semibold hover:opacity-90">
                        {{ $event->club->name }}
                    </a>
                @endif
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $isUpcoming ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                    {{ $isUpcoming ? 'Akan Datang' : 'Selesai' }}
                </span>
            </div>

            <h1 class="font-headline font-bold text-2xl sm:text-4xl text-light-primary leading-tight mb-6">
                {{ $event->title }}
            </h1>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-xl bg-light-surface-container-low border border-light-outline-variant mb-6 text-sm">
                <div class="flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-light-secondary text-[20px]" aria-hidden="true">schedule</span>
                    <div>
                        <p class="text-xs text-light-on-surface-variant">Waktu Pelaksanaan</p>
                        <p class="font-medium text-light-primary">
                            {{ $event->starts_at->translatedFormat('d F Y, H:i') }}
                            @if ($event->ends_at)
                                – {{ $event->ends_at->translatedFormat('d F Y, H:i') }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-light-secondary text-[20px]" aria-hidden="true">location_on</span>
                    <div>
                        <p class="text-xs text-light-on-surface-variant">Lokasi</p>
                        <p class="font-medium text-light-primary">{{ $event->location ?: 'Akan diinformasikan lebih lanjut' }}</p>
                    </div>
                </div>
            </div>

            @if ($posterUrl)
                <img src="{{ $posterUrl }}" alt="Poster {{ $event->title }}" class="w-full rounded-xl max-h-[460px] object-cover mb-6 border border-light-outline-variant">
            @endif

            <div class="text-base text-light-on-surface leading-relaxed whitespace-pre-line">
                {{ $event->description ?: 'Belum ada rincian kegiatan.' }}
            </div>
        </div>
    </article>
@endsection
