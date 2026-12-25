<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FaqCategoryRequest;
use App\Models\FaqCategory;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqCategoryController extends Controller
{
    use AuthorizesRequests;

    public function __construct()
    {
        $this->authorizeResource(FaqCategory::class, 'faqCategory');
    }

    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('cari', ''));

        $categories = FaqCategory::query()
            ->withCount('faqs')
            ->when($keyword !== '', fn ($query) => $query->whereLike('name', '%'.$keyword.'%'))
            ->orderBy('sort_order')->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori-faq.index', [
            'categories' => $categories,
            'keyword' => $keyword,
        ]);
    }

    public function create(): View
    {
        return view('admin.kategori-faq.form', ['category' => new FaqCategory]);
    }

    public function store(FaqCategoryRequest $request): RedirectResponse
    {
        FaqCategory::create($request->validated());

        return redirect()->route('admin.kategori-faq.index')->with('success', 'Kategori FAQ berhasil dibuat.');
    }

    public function edit(FaqCategory $faqCategory): View
    {
        return view('admin.kategori-faq.form', ['category' => $faqCategory]);
    }

    public function update(FaqCategoryRequest $request, FaqCategory $faqCategory): RedirectResponse
    {
        $faqCategory->update($request->validated());

        return redirect()->route('admin.kategori-faq.index')->with('success', 'Kategori FAQ berhasil diperbarui.');
    }

    public function destroy(FaqCategory $faqCategory): RedirectResponse
    {
        $this->authorize('delete', $faqCategory);

        if ($faqCategory->faqs()->exists()) {
            return back()->withErrors([
                'kategori' => "Kategori \"{$faqCategory->name}\" masih berisi FAQ dan tidak dapat dihapus. Pindahkan atau hapus FAQ di dalamnya terlebih dahulu.",
            ]);
        }

        $faqCategory->delete();

        return redirect()->route('admin.kategori-faq.index')->with('success', 'Kategori FAQ berhasil dihapus.');
    }
}
