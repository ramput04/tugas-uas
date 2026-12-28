<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\ClubEvent;
use App\Models\Facility;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $sambutan = Page::where('key', 'sambutan')->first();

        $latestNews = Post::where('type', 'berita')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        $latestAnnouncements = Post::where('type', 'pengumuman')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        $upcomingEvents = ClubEvent::with('club')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->limit(4)
            ->get();

        $featuredClubs = Club::where('is_active', true)
            ->orderBy('name')
            ->limit(4)
            ->get();

        return view('public.home', compact(
            'sambutan',
            'latestNews',
            'latestAnnouncements',
            'upcomingEvents',
            'featuredClubs',
        ));
    }

    public function posts(Request $request): View
    {
        $type = $request->string('type')->toString();
        $search = trim($request->string('q')->toString());

        $posts = Post::query()
            ->when(in_array($type, ['berita', 'pengumuman'], true), function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->whereLike('title', "%{$search}%");
            })
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->paginate(9)
            ->withQueryString();

        return view('public.posts.index', compact('posts', 'type', 'search'));
    }

    public function postShow(string $slug): View
    {
        $post = Post::where('slug', $slug)->firstOrFail();

        $relatedPosts = Post::where('type', $post->type)
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('public.posts.show', compact('post', 'relatedPosts'));
    }

    public function profile(): View
    {
        $visiMisi = Page::where('key', 'visi-misi')->first();
        $studyPrograms = StudyProgram::orderBy('name')->get();
        $facilities = Facility::orderBy('name')->get();

        return view('public.profile', compact('visiMisi', 'studyPrograms', 'facilities'));
    }

    public function clubs(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $category = trim($request->string('category')->toString());

        $categories = Club::where('is_active', true)
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $clubs = Club::where('is_active', true)
            ->when($search !== '', function ($query) use ($search) {
                $query->whereLike('name', "%{$search}%");
            })
            ->when($category !== '', function ($query) use ($category) {
                $query->where('category', $category);
            })
            ->orderBy('name')
            ->paginate(8)
            ->withQueryString();

        return view('public.clubs.index', compact('clubs', 'categories', 'search', 'category'));
    }

    public function clubShow(string $slug): View
    {
        $club = Club::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $events = $club->events()
            ->orderByDesc('starts_at')
            ->paginate(6);

        return view('public.clubs.show', compact('club', 'events'));
    }

    public function events(Request $request): View
    {
        $clubSlug = trim($request->string('club')->toString());
        $month = trim($request->string('month')->toString());

        $clubs = Club::where('is_active', true)
            ->orderBy('name')
            ->get();

        $baseQuery = ClubEvent::with('club')
            ->when($clubSlug !== '', function ($query) use ($clubSlug) {
                $query->whereHas('club', function ($clubQuery) use ($clubSlug) {
                    $clubQuery->where('slug', $clubSlug);
                });
            });

        if (preg_match('/^\d{4}-\d{2}$/', $month) === 1) {
            $startOfMonth = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
            $endOfMonth = $startOfMonth->copy()->endOfMonth();
            $baseQuery->whereBetween('starts_at', [$startOfMonth, $endOfMonth]);
        }

        $now = now();

        $upcomingEvents = (clone $baseQuery)
            ->where('starts_at', '>=', $now)
            ->orderBy('starts_at')
            ->paginate(6, ['*'], 'upcoming_page')
            ->withQueryString();

        $pastEvents = (clone $baseQuery)
            ->where('starts_at', '<', $now)
            ->orderByDesc('starts_at')
            ->paginate(6, ['*'], 'past_page')
            ->withQueryString();

        return view('public.events.index', compact(
            'clubs',
            'clubSlug',
            'month',
            'upcomingEvents',
            'pastEvents',
        ));
    }

    public function eventShow(string $slug): View
    {
        $event = ClubEvent::with('club')->where('slug', $slug)->firstOrFail();

        return view('public.events.show', compact('event'));
    }
}
