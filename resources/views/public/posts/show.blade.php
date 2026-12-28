@extends('layouts.public')

@section('title', $post->title . ' — Portal Kemahasiswaan')

@section('content')
    @php
        $isAnnouncement = $post->type === 'pengumuman';
        $imageUrl = \App\Support\MediaStorage::url($post->image);
    @endphp

    <article class="max-w-4xl mx-auto px-4 lg:px-8 py-10">
        <a href="{{ route('posts.index', ['type' => $post->type]) }}"
           class="inline-flex items-center gap-1 text-sm font-medium text-light-primary hover:text-light-secondary mb-6">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar {{ $isAnnouncement ? 'Pengumuman' : 'Berita' }}</span>
        </a>

        <div class="rounded-2xl bg-light-surface-container-lowest border border-light-outline-variant p-6 sm:p-8 shadow-sm">
            <div class="flex flex-wrap items-center gap-3 mb-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $isAnnouncement ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-surface-container-low text-light-primary' }}">
                    {{ $isAnnouncement ? 'Pengumuman' : 'Berita' }}
                </span>
                @if ($post->published_at)
                    <span class="text-sm text-light-on-surface-variant">
                        Dipublikasikan {{ $post->published_at->translatedFormat('d F Y') }}
                    </span>
                @endif
            </div>

            <h1 class="font-headline font-bold text-2xl sm:text-4xl text-light-primary leading-tight mb-6">
                {{ $post->title }}
            </h1>

            @if ($imageUrl)
                <img src="{{ $imageUrl }}" alt="{{ $post->title }}" class="w-full rounded-xl max-h-[420px] object-cover mb-6 border border-light-outline-variant">
            @endif

            <div class="text-base text-light-on-surface leading-relaxed whitespace-pre-line">
                {{ $post->body }}
            </div>
        </div>
    </article>

    @if ($relatedPosts->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 lg:px-8 pb-12">
            <h2 class="font-headline font-bold text-xl text-light-primary mb-5">{{ $isAnnouncement ? 'Pengumuman Lainnya' : 'Berita Terkait' }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($relatedPosts as $related)
                    <x-post-card :post="$related" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
