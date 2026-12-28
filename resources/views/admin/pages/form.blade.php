@extends('layouts.admin')

@section('title', ($page->exists ? 'Ubah' : 'Tambah') . ' Halaman — Admin')
@section('header', ($page->exists ? 'Ubah' : 'Tambah') . ' Halaman Profil')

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

        <form method="POST" action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}" class="flex flex-col gap-4">
            @csrf
            @if ($page->exists) @method('PUT') @endif

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Key (contoh: sambutan, visi-misi)</label>
                <input type="text" name="key" value="{{ old('key', $page->key) }}" maxlength="100" required class="w-full rounded-md border-light-outline-variant text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Judul</label>
                <input type="text" name="title" value="{{ old('title', $page->title) }}" maxlength="150" required class="w-full rounded-md border-light-outline-variant text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Isi Halaman</label>
                <textarea name="body" rows="8" required class="w-full rounded-md border-light-outline-variant text-sm">{{ old('body', $page->body) }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-md bg-light-primary text-white text-sm font-semibold hover:bg-light-primary-container">Simpan</button>
                <a href="{{ route('admin.pages.index') }}" class="px-4 py-2.5 rounded-md border border-light-outline-variant text-sm font-medium">Batal</a>
            </div>
        </form>
    </div>
@endsection
