@extends('layouts.admin')

@section('title', ($club->exists ? 'Ubah' : 'Tambah') . ' UKM — Admin')
@section('header', ($club->exists ? 'Ubah' : 'Tambah') . ' Unit Kegiatan Mahasiswa')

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

        <form method="POST" action="{{ $club->exists ? route('admin.clubs.update', $club) : route('admin.clubs.store') }}" enctype="multipart/form-data" class="flex flex-col gap-4">
            @csrf
            @if ($club->exists) @method('PUT') @endif

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Nama UKM</label>
                <input type="text" name="name" value="{{ old('name', $club->name) }}" maxlength="150" required class="w-full rounded-md border-light-outline-variant text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Kategori</label>
                <input type="text" name="category" value="{{ old('category', $club->category) }}" maxlength="100" required placeholder="Olahraga, Seni, Akademik, Organisasi, Kerohanian..." class="w-full rounded-md border-light-outline-variant text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-light-primary mb-1">Pembina</label>
                    <input type="text" name="advisor" value="{{ old('advisor', $club->advisor) }}" maxlength="150" class="w-full rounded-md border-light-outline-variant text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-light-primary mb-1">Kontak</label>
                    <input type="text" name="contact" value="{{ old('contact', $club->contact) }}" maxlength="150" class="w-full rounded-md border-light-outline-variant text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Logo (JPG/PNG/WebP, maks 2 MB)</label>
                <input type="file" name="logo" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Deskripsi</label>
                <textarea name="description" rows="5" class="w-full rounded-md border-light-outline-variant text-sm">{{ old('description', $club->description) }}</textarea>
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-light-primary">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $club->is_active)) class="rounded border-light-outline-variant text-light-primary">
                <span>UKM Aktif</span>
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-md bg-light-primary text-white text-sm font-semibold hover:bg-light-primary-container">Simpan</button>
                <a href="{{ route('admin.clubs.index') }}" class="px-4 py-2.5 rounded-md border border-light-outline-variant text-sm font-medium">Batal</a>
            </div>
        </form>
    </div>
@endsection
