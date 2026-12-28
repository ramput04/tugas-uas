@extends('layouts.admin')

@section('title', 'Agenda Kegiatan — Admin')
@section('header', 'Agenda Kegiatan')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <form method="GET" action="{{ route('admin.events.index') }}" class="flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari agenda..." class="rounded-md border-light-outline-variant text-sm py-2">
            <select name="club_id" class="rounded-md border-light-outline-variant text-sm py-2">
                <option value="">Semua UKM</option>
                @foreach ($clubs as $club)
                    <option value="{{ $club->id }}" @selected($clubId === $club->id)>{{ $club->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-md border border-light-outline-variant bg-white text-sm font-medium">Filter</button>
        </form>

        <a href="{{ route('admin.events.create') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-md bg-light-secondary text-white text-sm font-semibold hover:opacity-95">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah Agenda</span>
        </a>
    </div>

    <div class="rounded-xl bg-white border border-light-outline-variant overflow-x-auto shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-light-surface-container-low border-b border-light-outline-variant text-xs uppercase text-light-on-surface-variant">
                <tr>
                    <th class="px-4 py-3">Judul Agenda</th>
                    <th class="px-4 py-3">UKM</th>
                    <th class="px-4 py-3">Mulai</th>
                    <th class="px-4 py-3">Lokasi</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($events as $event)
                    <tr>
                        <td class="px-4 py-3 font-medium text-light-primary">{{ $event->title }}</td>
                        <td class="px-4 py-3">{{ $event->club?->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-light-on-surface-variant">{{ $event->starts_at->translatedFormat('d M Y H:i') }}</td>
                        <td class="px-4 py-3 text-light-on-surface-variant">{{ $event->location ?: '-' }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.events.edit', $event) }}" class="text-light-primary font-semibold hover:underline mr-3">Ubah</a>
                            <form method="POST" action="{{ route('admin.events.destroy', $event) }}" class="inline" onsubmit="return confirm('Hapus agenda ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 font-semibold hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-light-on-surface-variant">Belum ada data agenda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $events->links() }}</div>
@endsection
