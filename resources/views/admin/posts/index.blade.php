@extends('layouts.admin')

@section('title', 'Berita & Pengumuman — Admin')
@section('header', 'Berita & Pengumuman')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <form method="GET" action="{{ route('admin.posts.index') }}" class="flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul..." class="rounded-md border-light-outline-variant text-sm py-2">
            <select name="type" class="rounded-md border-light-outline-variant text-sm py-2">
                <option value="">Semua Tipe</option>
                <option value="berita" @selected($type === 'berita')>Berita</option>
                <option value="pengumuman" @selected($type === 'pengumuman')>Pengumuman</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-md border border-light-outline-variant bg-white text-sm font-medium">Filter</button>
        </form>

        <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-md bg-light-secondary text-white text-sm font-semibold hover:opacity-95">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah Konten</span>
        </a>
    </div>

    <div class="rounded-xl bg-white border border-light-outline-variant overflow-x-auto shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-light-surface-container-low border-b border-light-outline-variant text-xs uppercase text-light-on-surface-variant">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Tipe</th>
                    <th class="px-4 py-3">Tanggal Publikasi</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($posts as $post)
                    <tr>
                        <td class="px-4 py-3 font-medium text-light-primary">{{ $post->title }}</td>
                        <td class="px-4 py-3 uppercase text-xs">{{ $post->type }}</td>
                        <td class="px-4 py-3 text-light-on-surface-variant">{{ $post->published_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.posts.edit', $post) }}" class="text-light-primary font-semibold hover:underline mr-3">Ubah</a>
                            <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="inline" onsubmit="return confirm('Hapus konten ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 font-semibold hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-light-on-surface-variant">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $posts->links() }}</div>
@endsection
