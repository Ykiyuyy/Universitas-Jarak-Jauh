<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $announcements = Announcement::published()
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        return view('pengumuman.index', [
            'announcements' => $announcements,
        ]);
    }

    public function show(string $slug): View
    {
        $announcement = Announcement::published()->where('slug', $slug)->firstOrFail();

        $latest = Announcement::published()
            ->whereKeyNot($announcement->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pengumuman.show', [
            'announcement' => $announcement,
            'latest' => $latest,
        ]);
    }
}
