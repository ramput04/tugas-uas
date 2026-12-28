@extends('layouts.public')

@section('title', 'Berita & Pengumuman — Portal Kemahasiswaan')

@section('content')
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-8">
        <div class="max-w-7xl mx-auto px-4 lg:px-8 flex flex-col gap-4">
            <div>
                <h1 class="font-headline font-bold text-2xl sm:text-3xl text-light-primary">Berita &amp; Pengumuman</h1>
                <p class="text-sm sm:text-base text-light-on-surface-variant mt-1">Informasi resmi, liputan kegiatan, dan pengumuman untuk mahasiswa.</p>
            </div>

            <form method="GET" action="{{ route('posts.index') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('posts.index', $search ? ['q' => $search] : []) }}"
                       class="px-4 py-2 rounded-md text-sm font-medium border transition-colors {{ $type === '' ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-white text-light-on-surface-variant border-light-outline-variant hover:bg-light-surface-container-low' }}">
                        Semua
                    </a>
                    <a href="{{ route('posts.index', array_filter(['type' => 'berita', 'q' => $search])) }}"
                       class="px-4 py-2 rounded-md text-sm font-medium border transition-colors {{ $type === 'berita' ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-white text-light-on-surface-variant border-light-outline-variant hover:bg-light-surface-container-low' }}">
                        Berita
                    </a>
                    <a href="{{ route('posts.index', array_filter(['type' => 'pengumuman', 'q' => $search])) }}"
                       class="px-4 py-2 rounded-md text-sm font-medium border transition-colors {{ $type === 'pengumuman' ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-white text-light-on-surface-variant border-light-outline-variant hover:bg-light-surface-container-low' }}">
                        Pengumuman
                    </a>
                </div>

                @if ($type !== '')
                    <input type="hidden" name="type" value="{{ $type }}">
                @endif

                <div class="flex-1 flex gap-2 sm:max-w-md sm:ml-auto">
                    <input type="text"
                           name="q"
                           value="{{ $search }}"
                           placeholder="Cari judul berita atau pengumuman..."
                           class="w-full rounded-md border-light-outline-variant text-sm focus:border-light-primary focus:ring-light-primary">
                    <button type="submit"
                            class="px-4 py-2 rounded-md bg-light-secondary text-light-on-secondary text-sm font-semibold hover:opacity-95 shrink-0">
                        Cari
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 lg:px-8 py-10">
        @if ($posts->isEmpty())
            <div class="p-8 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant text-center text-sm text-light-on-surface-variant">
                Tidak ada berita atau pengumuman yang sesuai dengan filter.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($posts as $post)
                    <x-post-card :post="$post" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $posts->links() }}
            </div>
        @endif
    </section>
@endsection
