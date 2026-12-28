<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Support\MediaStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());

        $facilities = Facility::query()
            ->when($search !== '', fn ($q) => $q->whereLike('name', "%{$search}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', compact('facilities', 'search'));
    }

    public function create(): View
    {
        return view('admin.facilities.form', ['facility' => new Facility()]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = SlugGenerator::unique(Facility::class, $data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = MediaStorage::store($request->file('image'), 'facilities');
        }

        Facility::create($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', compact('facility'));
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = SlugGenerator::unique(Facility::class, $data['name'], $facility->id);

        if ($request->hasFile('image')) {
            MediaStorage::delete($facility->image);
            $data['image'] = MediaStorage::store($request->file('image'), 'facilities');
        }

        $facility->update($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        MediaStorage::delete($facility->image);
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}
