@extends('layouts.admin')

@section('title', 'Direktori UKM — Admin')
@section('header', 'Direktori UKM')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <form method="GET" action="{{ route('admin.clubs.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama UKM..." class="rounded-md border-light-outline-variant text-sm py-2">
            <button type="submit" class="px-4 py-2 rounded-md border border-light-outline-variant bg-white text-sm font-medium">Cari</button>
        </form>

        <a href="{{ route('admin.clubs.create') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-md bg-light-secondary text-white text-sm font-semibold hover:opacity-95">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah UKM</span>
        </a>
    </div>

    <div class="rounded-xl bg-white border border-light-outline-variant overflow-x-auto shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-light-surface-container-low border-b border-light-outline-variant text-xs uppercase text-light-on-surface-variant">
                <tr>
                    <th class="px-4 py-3">Nama UKM</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Pembina</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Agenda</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($clubs as $club)
                    <tr>
                        <td class="px-4 py-3 font-medium text-light-primary">{{ $club->name }}</td>
                        <td class="px-4 py-3">{{ $club->category }}</td>
                        <td class="px-4 py-3 text-light-on-surface-variant">{{ $club->advisor ?: '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $club->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $club->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ $club->events_count }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.clubs.edit', $club) }}" class="text-light-primary font-semibold hover:underline mr-3">Ubah</a>
                            <form method="POST" action="{{ route('admin.clubs.destroy', $club) }}" class="inline" onsubmit="return confirm('Hapus UKM beserta seluruh agendanya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 font-semibold hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-light-on-surface-variant">Belum ada data UKM.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $clubs->links() }}</div>
@endsection
