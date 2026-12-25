<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Faq;
use App\Models\News;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'Total Berita Terbit' => News::published()->count(),
                'Pengumuman Aktif' => Announcement::published()->count(),
                'Pertanyaan FAQ' => Faq::published()->count(),
                'Pengguna' => User::count(),
            ],
            'latestNews' => News::published()->with('user')->latest('published_at')->take(5)->get(),
        ]);
    }
}
