<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\ClubEvent;
use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'posts' => Post::count(),
            'clubs' => Club::count(),
            'events' => ClubEvent::count(),
            'programs' => StudyProgram::count(),
            'facilities' => Facility::count(),
            'users' => User::count(),
        ];

        $recentPosts = Post::orderByDesc('created_at')->limit(5)->get();
        $upcomingEvents = ClubEvent::with('club')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentPosts', 'upcomingEvents'));
    }
}
