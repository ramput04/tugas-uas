@extends('layouts.public')

@section('title', 'Direktori UKM — Portal Kemahasiswaan')

@section('content')
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-8">
        <div class="max-w-7xl mx-auto px-4 lg:px-8 flex flex-col gap-5">
            <div>
                <h1 class="font-headline font-bold text-2xl sm:text-3xl text-light-primary">Direktori Unit Kegiatan Mahasiswa (UKM)</h1>
                <p class="text-sm sm:text-base text-light-on-surface-variant mt-1">Temukan organisasi dan komunitas minat bakat mahasiswa sesuai minat Anda.</p>
            </div>

            <form method="GET" action="{{ route('clubs.index') }}" class="flex flex-col gap-4">
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1">
                        <label for="club-search" class="sr-only">Cari nama UKM</label>
                        <input id="club-search"
                               type="text"
                               name="q"
                               value="{{ $search }}"
                               placeholder="Cari nama UKM..."
                               class="w-full rounded-md border-light-outline-variant text-sm py-2.5 px-3.5 focus:border-light-primary focus:ring-light-primary">
                    </div>

                    @if ($category !== '')
                        <input type="hidden" name="category" value="{{ $category }}">
                    @endif

                    <div class="flex gap-2">
                        <button type="submit"
                                class="flex-1 sm:flex-none px-5 py-2.5 rounded-md bg-light-secondary text-light-on-secondary text-sm font-semibold hover:opacity-95 transition-opacity">
                            Cari UKM
                        </button>
                        @if ($search !== '' || $category !== '')
                            <a href="{{ route('clubs.index') }}"
                               class="px-4 py-2.5 rounded-md border border-light-outline-variant bg-white text-sm font-medium text-light-on-surface-variant hover:bg-light-surface-container-low">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Filter Kategori (tombol nyaman ditekan di mobile 360px) -->
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('clubs.index', $search !== '' ? ['q' => $search] : []) }}"
                       class="px-4 py-2.5 rounded-md text-sm font-medium border transition-colors {{ $category === '' ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-white text-light-on-surface-variant border-light-outline-variant hover:bg-light-surface-container-low' }}">
                        Semua Kategori
                    </a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('clubs.index', array_filter(['category' => $cat, 'q' => $search])) }}"
                           class="px-4 py-2.5 rounded-md text-sm font-medium border transition-colors {{ $category === $cat ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-white text-light-on-surface-variant border-light-outline-variant hover:bg-light-surface-container-low' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>
            </form>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 lg:px-8 py-10">
        @if ($clubs->isEmpty())
            <div class="p-8 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant text-center text-sm text-light-on-surface-variant">
                Belum ada UKM yang cocok dengan pencarian atau kategori yang dipilih.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($clubs as $club)
                    <x-club-card :club="$club" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $clubs->links() }}
            </div>
        @endif
    </section>
@endsection
