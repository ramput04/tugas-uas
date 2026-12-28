@extends('layouts.admin')

@section('title', 'Program Studi — Admin')
@section('header', 'Program Studi')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <form method="GET" action="{{ route('admin.study-programs.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari program studi..." class="rounded-md border-light-outline-variant text-sm py-2">
            <button type="submit" class="px-4 py-2 rounded-md border border-light-outline-variant bg-white text-sm font-medium">Cari</button>
        </form>

        <a href="{{ route('admin.study-programs.create') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-md bg-light-secondary text-white text-sm font-semibold hover:opacity-95">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah Program Studi</span>
        </a>
    </div>

    <div class="rounded-xl bg-white border border-light-outline-variant overflow-x-auto shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-light-surface-container-low border-b border-light-outline-variant text-xs uppercase text-light-on-surface-variant">
                <tr>
                    <th class="px-4 py-3">Nama Program Studi</th>
                    <th class="px-4 py-3">Jenjang</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($programs as $program)
                    <tr>
                        <td class="px-4 py-3 font-medium text-light-primary">{{ $program->name }}</td>
                        <td class="px-4 py-3">{{ $program->level }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.study-programs.edit', $program) }}" class="text-light-primary font-semibold hover:underline mr-3">Ubah</a>
                            <form method="POST" action="{{ route('admin.study-programs.destroy', $program) }}" class="inline" onsubmit="return confirm('Hapus program studi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 font-semibold hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-6 text-center text-light-on-surface-variant">Belum ada program studi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $programs->links() }}</div>
@endsection
