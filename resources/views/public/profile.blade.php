@extends('layouts.public')

@section('title', 'Profil, Program Studi & Fasilitas — Portal Kemahasiswaan')

@section('content')
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-8">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <h1 class="font-headline font-bold text-2xl sm:text-3xl text-light-primary">Profil Kemahasiswaan</h1>
            <p class="text-sm sm:text-base text-light-on-surface-variant mt-1">Visi-misi unit kemahasiswaan, daftar program studi, dan fasilitas pendukung mahasiswa.</p>
        </div>
    </section>

    <!-- Visi & Misi -->
    <section class="max-w-7xl mx-auto px-4 lg:px-8 py-10">
        <div class="rounded-2xl bg-light-surface-container-lowest border border-light-outline-variant p-6 sm:p-8 shadow-sm">
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container text-xs font-semibold mb-3">
                Visi &amp; Misi
            </span>
            <h2 class="font-headline font-bold text-2xl text-light-primary mb-4">
                {{ $visiMisi?->title ?? 'Visi dan Misi Kemahasiswaan' }}
            </h2>
            <div class="text-sm sm:text-base text-light-on-surface-variant leading-relaxed whitespace-pre-line max-w-4xl">
                {{ $visiMisi?->body ?? 'Informasi visi dan misi belum tersedia.' }}
            </div>
        </div>
    </section>

    <!-- Program Studi -->
    <section class="max-w-7xl mx-auto px-4 lg:px-8 pb-10">
        <div class="mb-6">
            <h2 class="font-headline font-bold text-2xl text-light-primary">Program Studi</h2>
            <p class="text-sm text-light-on-surface-variant mt-1">Daftar program studi yang didukung oleh layanan kemahasiswaan.</p>
        </div>

        @if ($studyPrograms->isEmpty())
            <p class="text-sm text-light-on-surface-variant">Belum ada data program studi.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($studyPrograms as $program)
                    <article class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant shadow-sm flex flex-col gap-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-primary text-light-on-primary text-xs font-semibold">
                                {{ $program->level }}
                            </span>
                            <span class="material-symbols-outlined text-light-secondary text-[20px]" aria-hidden="true">school</span>
                        </div>
                        <h3 class="font-headline font-bold text-lg text-light-primary">{{ $program->name }}</h3>
                        @if ($program->description)
                            <p class="text-sm text-light-on-surface-variant">{{ $program->description }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Fasilitas -->
    <section class="max-w-7xl mx-auto px-4 lg:px-8 pb-12">
        <div class="mb-6">
            <h2 class="font-headline font-bold text-2xl text-light-primary">Fasilitas Kampus</h2>
            <p class="text-sm text-light-on-surface-variant mt-1">Sarana dan prasarana penunjang aktivitas akademik maupun organisasi mahasiswa.</p>
        </div>

        @if ($facilities->isEmpty())
            <p class="text-sm text-light-on-surface-variant">Belum ada data fasilitas.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($facilities as $facility)
                    @php
                        $facilityImage = \App\Support\MediaStorage::url($facility->image);
                    @endphp
                    <article class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant shadow-sm overflow-hidden flex flex-col">
                        @if ($facilityImage)
                            <img src="{{ $facilityImage }}" alt="{{ $facility->name }}" class="w-full aspect-video object-cover">
                        @else
                            <div class="w-full aspect-video bg-light-surface-container-low flex items-center justify-center text-light-primary/40">
                                <span class="material-symbols-outlined text-[40px]" aria-hidden="true">apartment</span>
                            </div>
                        @endif
                        <div class="p-5 flex flex-col gap-2">
                            <h3 class="font-headline font-bold text-lg text-light-primary">{{ $facility->name }}</h3>
                            @if ($facility->description)
                                <p class="text-sm text-light-on-surface-variant">{{ $facility->description }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
