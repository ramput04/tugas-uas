@props(['post'])

@php
    $isAnnouncement = $post->type === 'pengumuman';
    $imageUrl = \App\Support\MediaStorage::url($post->image);
@endphp

<a href="{{ route('posts.show', $post->slug) }}"
   class="group h-full flex flex-col rounded-xl bg-light-surface-container-lowest border border-light-outline-variant shadow-sm hover:shadow-md hover:border-light-primary transition-all overflow-hidden">
    @if ($imageUrl)
        <img src="{{ $imageUrl }}" alt="{{ $post->title }}" class="w-full aspect-video object-cover">
    @else
        <div class="w-full aspect-video bg-light-surface-container-low flex items-center justify-center text-light-primary/40">
            <span class="material-symbols-outlined text-[40px]" aria-hidden="true">
                {{ $isAnnouncement ? 'campaign' : 'newspaper' }}
            </span>
        </div>
    @endif

    <div class="p-5 flex-1 flex flex-col justify-between gap-3">
        <div class="flex flex-col gap-2">
            <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $isAnnouncement ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-surface-container-low text-light-primary' }}">
                    {{ $isAnnouncement ? 'Pengumuman' : 'Berita' }}
                </span>
                @if ($post->published_at)
                    <span class="text-xs text-light-on-surface-variant">
                        {{ $post->published_at->translatedFormat('d M Y') }}
                    </span>
                @endif
            </div>

            <h3 class="font-headline font-bold text-lg text-light-primary group-hover:text-light-secondary transition-colors line-clamp-2">
                {{ $post->title }}
            </h3>

            <p class="text-sm text-light-on-surface-variant line-clamp-3">
                {{ \Illuminate\Support\Str::limit(strip_tags($post->body), 120) }}
            </p>
        </div>

        <div class="pt-3 border-t border-light-outline-variant flex items-center justify-end text-sm font-medium text-light-primary group-hover:text-light-secondary">
            <span>Baca selengkapnya</span>
            <span class="material-symbols-outlined text-[18px] ml-1" aria-hidden="true">arrow_forward</span>
        </div>
    </div>
</a>
