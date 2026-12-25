<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('cari', ''));

        $news = News::published()
            ->when($keyword !== '', function ($query) use ($keyword) {
                // Dikelompokkan agar OR tidak menimpa syarat "sudah terbit".
                $query->where(function ($search) use ($keyword) {
                    $search->whereLike('title', '%'.$keyword.'%')
                        ->orWhereLike('excerpt', '%'.$keyword.'%')
                        ->orWhereLike('body', '%'.$keyword.'%');
                });
            })
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        return view('berita.index', [
            'news' => $news,
            'keyword' => $keyword,
            'total' => $news->total(),
        ]);
    }

    public function show(string $slug): View
    {
        $news = News::published()->with('user')->where('slug', $slug)->firstOrFail();

        $latest = News::published()
            ->whereKeyNot($news->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('berita.show', [
            'news' => $news,
            'latest' => $latest,
        ]);
    }
}
