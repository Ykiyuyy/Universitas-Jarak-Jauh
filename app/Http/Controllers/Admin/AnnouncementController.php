<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    use AuthorizesRequests;

    public function __construct()
    {
        $this->authorizeResource(Announcement::class, 'announcement');
    }

    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('cari', ''));
        $status = (string) $request->query('status', '');

        $announcements = Announcement::query()
            ->with('user')
            ->when($keyword !== '', fn ($query) => $query->whereLike('title', '%'.$keyword.'%'))
            ->when($status === 'terbit', fn ($query) => $query->published())
            ->when($status === 'draf', fn ($query) => $query->where(function ($draft) {
                $draft->whereNull('published_at')->orWhere('published_at', '>', now());
            }))
            ->latest('published_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengumuman.index', [
            'announcements' => $announcements,
            'keyword' => $keyword,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.pengumuman.form', ['announcement' => new Announcement]);
    }

    public function store(AnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['published_at'] = $this->resolvePublishedAt($data);

        Announcement::create($data);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil dibuat.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.pengumuman.form', ['announcement' => $announcement]);
    }

    public function update(AnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $data = $request->validated();
        $data['published_at'] = $this->resolvePublishedAt($data, $announcement);

        $announcement->update($data);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function resolvePublishedAt(array $data, ?Announcement $announcement = null): ?string
    {
        if (($data['status'] ?? null) !== 'terbit') {
            return null;
        }

        return $data['published_at'] ?? ($announcement?->published_at?->format('Y-m-d H:i:s') ?? now()->format('Y-m-d H:i:s'));
    }
}
