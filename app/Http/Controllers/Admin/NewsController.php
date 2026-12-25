<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\News;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class NewsController extends Controller
{
    use AuthorizesRequests;

    public function __construct()
    {
        $this->authorizeResource(News::class, 'news');
    }

    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('cari', ''));
        $status = (string) $request->query('status', '');

        $news = News::query()
            ->with('user')
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($search) use ($keyword) {
                    $search->whereLike('title', '%'.$keyword.'%')
                        ->orWhereLike('excerpt', '%'.$keyword.'%');
                });
            })
            ->when($status === 'terbit', fn ($query) => $query->published())
            ->when($status === 'draf', fn ($query) => $query->where(function ($draft) {
                $draft->whereNull('published_at')->orWhere('published_at', '>', now());
            }))
            ->latest('published_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.berita.index', [
            'news' => $news,
            'keyword' => $keyword,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.berita.form', ['news' => new News]);
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['published_at'] = $this->resolvePublishedAt($data);
        $data['image_path'] = $this->storeImage($request);

        News::create($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dibuat.');
    }

    public function edit(News $news): View
    {
        return view('admin.berita.form', ['news' => $news]);
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();
        $data['published_at'] = $this->resolvePublishedAt($data, $news);

        if ($request->hasFile('image')) {
            $news->deleteImageFile();
            $data['image_path'] = $this->storeImage($request);
        } else {
            unset($data['image_path']);
        }

        $news->update($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $news->deleteImageFile();
        $news->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus.');
    }

    private function resolvePublishedAt(array $data, ?News $news = null): ?string
    {
        if (($data['status'] ?? null) !== 'terbit') {
            return null;
        }

        return $data['published_at'] ?? ($news?->published_at?->format('Y-m-d H:i:s') ?? now()->format('Y-m-d H:i:s'));
    }

    private function storeImage(NewsRequest $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        return $request->file('image')->store('news', config('filesystems.default'));
    }
}
