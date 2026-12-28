@extends('layouts.admin')

@section('title', ($post->exists ? 'Ubah' : 'Tambah') . ' Konten — Admin')
@section('header', ($post->exists ? 'Ubah' : 'Tambah') . ' Berita / Pengumuman')

@section('content')
    <div class="max-w-3xl rounded-xl bg-white border border-light-outline-variant p-6 shadow-sm">
        @if ($errors->any())
            <div class="mb-4 p-3.5 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" enctype="multipart/form-data" class="flex flex-col gap-4">
            @csrf
            @if ($post->exists) @method('PUT') @endif

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Tipe</label>
                <select name="type" required class="w-full rounded-md border-light-outline-variant text-sm">
                    <option value="berita" @selected(old('type', $post->type) === 'berita')>Berita</option>
                    <option value="pengumuman" @selected(old('type', $post->type) === 'pengumuman')>Pengumuman</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Judul</label>
                <input type="text" name="title" value="{{ old('title', $post->title) }}" maxlength="150" required class="w-full rounded-md border-light-outline-variant text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Tanggal Publikasi</label>
                <input type="datetime-local" name="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded-md border-light-outline-variant text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Gambar (JPG/PNG/WebP, maks 2 MB)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Isi Konten</label>
                <textarea name="body" rows="7" required class="w-full rounded-md border-light-outline-variant text-sm">{{ old('body', $post->body) }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-md bg-light-primary text-white text-sm font-semibold hover:bg-light-primary-container">Simpan</button>
                <a href="{{ route('admin.posts.index') }}" class="px-4 py-2.5 rounded-md border border-light-outline-variant text-sm font-medium">Batal</a>
            </div>
        </form>
    </div>
@endsection
