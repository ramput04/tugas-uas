@extends('layouts.public')

@section('title', 'Agenda Kegiatan — Portal Kemahasiswaan')

@section('content')
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-8">
        <div class="max-w-7xl mx-auto px-4 lg:px-8 flex flex-col gap-5">
            <div>
                <h1 class="font-headline font-bold text-2xl sm:text-3xl text-light-primary">Agenda Kegiatan UKM</h1>
                <p class="text-sm sm:text-base text-light-on-surface-variant mt-1">Jadwal kegiatan mahasiswa yang akan datang maupun yang telah terlaksana.</p>
            </div>

            <form method="GET" action="{{ route('events.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <div class="sm:col-span-5">
                    <label for="filter-club" class="block text-xs font-semibold text-light-on-surface-variant mb-1">Filter UKM</label>
                    <select id="filter-club"
                            name="club"
                            class="w-full rounded-md border-light-outline-variant text-sm py-2.5 focus:border-light-primary focus:ring-light-primary">
                        <option value="">Semua UKM</option>
                        @foreach ($clubs as $club)
                            <option value="{{ $club->slug }}" @selected($clubSlug === $club->slug)>{{ $club->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-4">
                    <label for="filter-month" class="block text-xs font-semibold text-light-on-surface-variant mb-1">Filter Bulan</label>
                    <input id="filter-month"
                           type="month"
                           name="month"
                           value="{{ $month }}"
                           class="w-full rounded-md border-light-outline-variant text-sm py-2.5 focus:border-light-primary focus:ring-light-primary">
                </div>

                <div class="sm:col-span-3 flex gap-2">
                    <button type="submit"
                            class="flex-1 px-4 py-2.5 rounded-md bg-light-secondary text-light-on-secondary text-sm font-semibold hover:opacity-95 transition-opacity">
                        Terapkan
                    </button>
                    @if ($clubSlug !== '' || $month !== '')
                        <a href="{{ route('events.index') }}"
                           class="px-4 py-2.5 rounded-md border border-light-outline-variant bg-white text-sm font-medium text-light-on-surface-variant hover:bg-light-surface-container-low">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </section>

    <!-- Agenda Akan Datang -->
    <section class="max-w-7xl mx-auto px-4 lg:px-8 py-10">
        <h2 class="font-headline font-bold text-2xl text-light-primary mb-5">Akan Datang</h2>

        @if ($upcomingEvents->isEmpty())
            <div class="p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant text-sm text-light-on-surface-variant">
                Tidak ada agenda yang akan datang sesuai filter yang dipilih.
            </div>
        @else
            <div class="flex flex-col gap-4">
                @foreach ($upcomingEvents as $event)
                    <x-event-card :event="$event" />
                @endforeach
            </div>

            <div class="mt-6">
                {{ $upcomingEvents->links() }}
            </div>
        @endif
    </section>

    <!-- Agenda Selesai -->
    <section class="max-w-7xl mx-auto px-4 lg:px-8 pb-12">
        <h2 class="font-headline font-bold text-2xl text-light-primary mb-5">Telah Selesai</h2>

        @if ($pastEvents->isEmpty())
            <div class="p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant text-sm text-light-on-surface-variant">
                Belum ada riwayat agenda selesai sesuai filter yang dipilih.
            </div>
        @else
            <div class="flex flex-col gap-4">
                @foreach ($pastEvents as $event)
                    <x-event-card :event="$event" />
                @endforeach
            </div>

            <div class="mt-6">
                {{ $pastEvents->links() }}
            </div>
        @endif
    </section>
@endsection
