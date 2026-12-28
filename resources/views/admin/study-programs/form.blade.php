@extends('layouts.admin')

@section('title', ($program->exists ? 'Ubah' : 'Tambah') . ' Program Studi — Admin')
@section('header', ($program->exists ? 'Ubah' : 'Tambah') . ' Program Studi')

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

        <form method="POST" action="{{ $program->exists ? route('admin.study-programs.update', $program) : route('admin.study-programs.store') }}" class="flex flex-col gap-4">
            @csrf
            @if ($program->exists) @method('PUT') @endif

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Nama Program Studi</label>
                <input type="text" name="name" value="{{ old('name', $program->name) }}" maxlength="150" required class="w-full rounded-md border-light-outline-variant text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Jenjang (contoh: D3, S1, S2)</label>
                <input type="text" name="level" value="{{ old('level', $program->level) }}" maxlength="20" required class="w-full rounded-md border-light-outline-variant text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Deskripsi</label>
                <textarea name="description" rows="4" class="w-full rounded-md border-light-outline-variant text-sm">{{ old('description', $program->description) }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-md bg-light-primary text-white text-sm font-semibold hover:bg-light-primary-container">Simpan</button>
                <a href="{{ route('admin.study-programs.index') }}" class="px-4 py-2.5 rounded-md border border-light-outline-variant text-sm font-medium">Batal</a>
            </div>
        </form>
    </div>
@endsection
