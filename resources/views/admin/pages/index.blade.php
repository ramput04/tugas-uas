@extends('layouts.admin')

@section('title', 'Halaman Profil — Admin')
@section('header', 'Halaman Profil')

@section('content')
    <div class="flex justify-end mb-5">
        <a href="{{ route('admin.pages.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-light-secondary text-white text-sm font-semibold hover:opacity-95">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah Halaman</span>
        </a>
    </div>

    <div class="rounded-xl bg-white border border-light-outline-variant overflow-x-auto shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-light-surface-container-low border-b border-light-outline-variant text-xs uppercase text-light-on-surface-variant">
                <tr>
                    <th class="px-4 py-3">Key</th>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($pages as $page)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs text-light-secondary">{{ $page->key }}</td>
                        <td class="px-4 py-3 font-medium text-light-primary">{{ $page->title }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.pages.edit', $page) }}" class="text-light-primary font-semibold hover:underline mr-3">Ubah</a>
                            <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" class="inline" onsubmit="return confirm('Hapus halaman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 font-semibold hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-6 text-center text-light-on-surface-variant">Belum ada halaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $pages->links() }}</div>
@endsection
