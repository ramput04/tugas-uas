@extends('layouts.admin')

@section('title', ($user->exists ? 'Ubah' : 'Tambah') . ' Pengguna — Admin')
@section('header', ($user->exists ? 'Ubah' : 'Tambah') . ' Pengguna')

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

        <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="flex flex-col gap-4">
            @csrf
            @if ($user->exists) @method('PUT') @endif

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" maxlength="150" required class="w-full rounded-md border-light-outline-variant text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-md border-light-outline-variant text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-light-primary mb-1">Role</label>
                <select name="role" required class="w-full rounded-md border-light-outline-variant text-sm">
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                    <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-light-primary mb-1">
                        Kata Sandi {{ $user->exists ? '(kosongkan jika tidak diubah)' : '' }}
                    </label>
                    <input type="password" name="password" {{ $user->exists ? '' : 'required' }} class="w-full rounded-md border-light-outline-variant text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-light-primary mb-1">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" {{ $user->exists ? '' : 'required' }} class="w-full rounded-md border-light-outline-variant text-sm">
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-md bg-light-primary text-white text-sm font-semibold hover:bg-light-primary-container">Simpan</button>
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 rounded-md border border-light-outline-variant text-sm font-medium">Batal</a>
            </div>
        </form>
    </div>
@endsection
