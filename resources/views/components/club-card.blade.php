@props(['club'])

@php
    $logoUrl = \App\Support\MediaStorage::url($club->logo);
@endphp

<article class="h-full flex flex-col justify-between gap-4 p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant shadow-sm hover:shadow-md hover:border-light-primary transition-all">
    <div class="flex flex-col gap-4">
        <div class="flex items-center justify-between gap-2">
            @if ($logoUrl)
                <img src="{{ $logoUrl }}" alt="Logo {{ $club->name }}" class="w-12 h-12 rounded-lg object-cover border border-light-outline-variant">
            @else
                <div class="w-12 h-12 rounded-lg bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">groups</span>
                </div>
            @endif
            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-light-surface-container-low text-light-primary text-xs font-medium">
                {{ $club->category }}
            </span>
        </div>

        <div class="flex flex-col gap-1.5">
            <h3 class="font-headline font-bold text-lg text-light-primary">{{ $club->name }}</h3>
            <p class="text-sm text-light-on-surface-variant line-clamp-3">
                {{ $club->description ?: 'Unit Kegiatan Mahasiswa aktif di lingkungan kampus.' }}
            </p>
        </div>
    </div>

    <footer class="pt-3 border-t border-light-outline-variant flex items-center justify-between gap-2">
        <span class="text-xs text-light-on-surface-variant truncate">
            {{ $club->advisor ? 'Pembina: ' . $club->advisor : 'UKM Aktif' }}
        </span>
        <a href="{{ route('clubs.show', $club->slug) }}" class="text-sm font-semibold text-light-primary hover:text-light-secondary transition-colors shrink-0">
            Detail
        </a>
    </footer>
</article>
