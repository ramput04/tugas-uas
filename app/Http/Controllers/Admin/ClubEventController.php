<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ClubEventRequest;
use App\Models\Club;
use App\Models\ClubEvent;
use App\Support\MediaStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClubEventController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $clubId = $request->integer('club_id');

        $clubs = Club::orderBy('name')->get();

        $events = ClubEvent::with('club')
            ->when($clubId > 0, fn ($q) => $q->where('club_id', $clubId))
            ->when($search !== '', fn ($q) => $q->whereLike('title', "%{$search}%"))
            ->orderByDesc('starts_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.events.index', compact('events', 'clubs', 'search', 'clubId'));
    }

    public function create(): View
    {
        $clubs = Club::orderBy('name')->get();

        return view('admin.events.form', [
            'event' => new ClubEvent(),
            'clubs' => $clubs,
        ]);
    }

    public function store(ClubEventRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = SlugGenerator::unique(ClubEvent::class, $data['title']);

        if ($request->hasFile('poster')) {
            $data['poster'] = MediaStorage::store($request->file('poster'), 'events');
        }

        ClubEvent::create($data);

        return redirect()->route('admin.events.index')->with('success', 'Agenda kegiatan berhasil ditambahkan.');
    }

    public function edit(ClubEvent $event): View
    {
        $clubs = Club::orderBy('name')->get();

        return view('admin.events.form', compact('event', 'clubs'));
    }

    public function update(ClubEventRequest $request, ClubEvent $event): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = SlugGenerator::unique(ClubEvent::class, $data['title'], $event->id);

        if ($request->hasFile('poster')) {
            MediaStorage::delete($event->poster);
            $data['poster'] = MediaStorage::store($request->file('poster'), 'events');
        }

        $event->update($data);

        return redirect()->route('admin.events.index')->with('success', 'Agenda kegiatan berhasil diperbarui.');
    }

    public function destroy(ClubEvent $event): RedirectResponse
    {
        MediaStorage::delete($event->poster);
        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Agenda kegiatan berhasil dihapus.');
    }
}
