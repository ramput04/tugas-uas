@props(['event'])

@php
    $isUpcoming = $event->starts_at->isFuture() || ($event->ends_at && $event->ends_at->isFuture());
@endphp

<article class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant shadow-sm hover:border-light-primary transition-colors">
    <div class="flex items-start gap-4 min-w-0">
        <div class="w-14 h-14 rounded-lg bg-light-primary text-light-on-primary flex flex-col items-center justify-center shrink-0">
            <span class="text-lg font-bold leading-none">{{ $event->starts_at->format('d') }}</span>
            <span class="text-[11px] uppercase tracking-wider mt-0.5">{{ $event->starts_at->translatedFormat('M') }}</span>
        </div>

        <div class="flex flex-col gap-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                @if ($event->club)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container text-xs font-medium">
                        {{ $event->club->name }}
                    </span>
                @endif
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $isUpcoming ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                    {{ $isUpcoming ? 'Akan Datang' : 'Selesai' }}
                </span>
            </div>

            <h3 class="font-headline font-bold text-base sm:text-lg text-light-primary">
                <a href="{{ route('events.show', $event->slug) }}" class="hover:text-light-secondary transition-colors">
                    {{ $event->title }}
                </a>
            </h3>

            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs sm:text-sm text-light-on-surface-variant">
                <span class="inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">schedule</span>
                    {{ $event->starts_at->translatedFormat('d M Y, H:i') }}
                </span>
                @if ($event->location)
                    <span class="inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">location_on</span>
                        {{ $event->location }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="shrink-0 flex sm:justify-end">
        <a href="{{ route('events.show', $event->slug) }}"
           class="inline-flex items-center justify-center gap-1 px-4 py-2 rounded-md border border-light-outline-variant text-sm font-medium text-light-primary hover:bg-light-surface-container-low transition-colors w-full sm:w-auto">
            <span>Detail Agenda</span>
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
        </a>
    </div>
</article>
