@extends('layouts.admin')

@section('title', ($event->exists ? 'Ubah' : 'Tambah') . ' Agenda — Admin')
@section('header', ($event->exists ? 'Ubah' : 'Tambah') . ' Agenda Kegiatan')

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

        <form method="POST" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" enctype="multipart/form-data" class="flex flex-col gap-4">
            @csrf
            @if ($event->exists) @method('PUT') @endif

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">UKM Penyelenggara</label>
                <select name="club_id" required class="w-full rounded-md border-light-outline-variant text-sm">
                    <option value="">Pilih UKM</option>
                    @foreach ($clubs as $club)
                        <option value="{{ $club->id }}" @selected((int) old('club_id', $event->club_id) === $club->id)>{{ $club->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Judul Agenda</label>
                <input type="text" name="title" value="{{ old('title', $event->title) }}" maxlength="150" required class="w-full rounded-md border-light-outline-variant text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Lokasi</label>
                <input type="text" name="location" value="{{ old('location', $event->location) }}" maxlength="150" class="w-full rounded-md border-light-outline-variant text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-light-primary mb-1">Waktu Mulai</label>
                    <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}" required class="w-full rounded-md border-light-outline-variant text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-light-primary mb-1">Waktu Selesai</label>
                    <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $event->ends_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded-md border-light-outline-variant text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Poster (JPG/PNG/WebP, maks 2 MB)</label>
                <input type="file" name="poster" accept=".jpg,.jpeg,.png,.webp" class="w-full text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Deskripsi</label>
                <textarea name="description" rows="5" class="w-full rounded-md border-light-outline-variant text-sm">{{ old('description', $event->description) }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-md bg-light-primary text-white text-sm font-semibold hover:bg-light-primary-container">Simpan</button>
                <a href="{{ route('admin.events.index') }}" class="px-4 py-2.5 rounded-md border border-light-outline-variant text-sm font-medium">Batal</a>
            </div>
        </form>
    </div>
@endsection
