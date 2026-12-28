<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ClubRequest;
use App\Models\Club;
use App\Support\MediaStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClubController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());

        $clubs = Club::withCount('events')
            ->when($search !== '', fn ($q) => $q->whereLike('name', "%{$search}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.clubs.index', compact('clubs', 'search'));
    }

    public function create(): View
    {
        return view('admin.clubs.form', ['club' => new Club(['is_active' => true])]);
    }

    public function store(ClubRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = SlugGenerator::unique(Club::class, $data['name']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            $data['logo'] = MediaStorage::store($request->file('logo'), 'clubs');
        }

        Club::create($data);

        return redirect()->route('admin.clubs.index')->with('success', 'UKM berhasil ditambahkan.');
    }

    public function edit(Club $club): View
    {
        return view('admin.clubs.form', compact('club'));
    }

    public function update(ClubRequest $request, Club $club): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = SlugGenerator::unique(Club::class, $data['name'], $club->id);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            MediaStorage::delete($club->logo);
            $data['logo'] = MediaStorage::store($request->file('logo'), 'clubs');
        }

        $club->update($data);

        return redirect()->route('admin.clubs.index')->with('success', 'UKM berhasil diperbarui.');
    }

    public function destroy(Club $club): RedirectResponse
    {
        foreach ($club->events as $event) {
            MediaStorage::delete($event->poster);
        }
        MediaStorage::delete($club->logo);
        $club->delete();

        return redirect()->route('admin.clubs.index')->with('success', 'UKM beserta agendanya berhasil dihapus.');
    }
}
