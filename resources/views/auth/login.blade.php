@extends('layouts.public')

@section('title', 'Masuk Admin — Portal Kemahasiswaan')

@section('content')
    <div class="max-w-md mx-auto px-4 py-14">
        <div class="rounded-2xl bg-light-surface-container-lowest border border-light-outline-variant p-6 sm:p-8 shadow-sm">
            <div class="flex flex-col gap-1 mb-6">
                <span class="text-xs font-semibold text-light-secondary uppercase tracking-wider">Panel Pengelola</span>
                <h1 class="font-headline font-bold text-2xl text-light-primary">Masuk Admin</h1>
                <p class="text-sm text-light-on-surface-variant">Gunakan akun admin atau editor untuk mengelola konten portal.</p>
            </div>

            @if ($errors->any())
                <div class="mb-4 p-3.5 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-light-primary mb-1">Email</label>
                    <input id="email"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           class="w-full rounded-md border-light-outline-variant text-sm py-2.5 focus:border-light-primary focus:ring-light-primary">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-light-primary mb-1">Kata Sandi</label>
                    <input id="password"
                           type="password"
                           name="password"
                           required
                           class="w-full rounded-md border-light-outline-variant text-sm py-2.5 focus:border-light-primary focus:ring-light-primary">
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-light-on-surface-variant">
                    <input type="checkbox" name="remember" class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                    <span>Ingat saya</span>
                </label>

                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-md bg-light-primary text-light-on-primary text-sm font-semibold hover:bg-light-primary-container transition-colors">
                    Masuk
                </button>
            </form>
        </div>
    </div>
@endsection
