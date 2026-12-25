<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    use AuthorizesRequests;

    private const LABELS = [
        'hero' => 'Hero Beranda',
        'sambutan' => 'Sambutan Pimpinan',
        'visi_misi' => 'Visi & Misi',
    ];

    public function index(): View
    {
        $this->authorize('viewAny', Page::class);

        return view('admin.halaman.index', [
            'pages' => Page::orderBy('key')->get(),
            'labels' => self::LABELS,
        ]);
    }

    public function edit(Page $page): View
    {
        $this->authorize('update', $page);

        return view('admin.halaman.edit', [
            'page' => $page,
            'label' => self::LABELS[$page->key] ?? $page->title,
        ]);
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $page->deleteImageFile();
            $data['image_path'] = $request->file('image')->store('pages', config('filesystems.default'));
        } else {
            unset($data['image_path']);
        }

        $page->update($data);

        return redirect()->route('admin.halaman.index')->with('success', 'Halaman berhasil diperbarui.');
    }
}
