<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FaqRequest;
use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    use AuthorizesRequests;

    public function __construct()
    {
        $this->authorizeResource(Faq::class, 'faq');
    }

    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('cari', ''));
        $categoryId = $request->query('kategori');
        $status = (string) $request->query('status', '');

        $faqs = Faq::query()
            ->with('category')
            ->search($keyword !== '' ? $keyword : null)
            ->when($categoryId !== null && $categoryId !== '', fn ($query) => $query->where('faq_category_id', $categoryId))
            ->when($status === 'terbit', fn ($query) => $query->published())
            ->when($status === 'draf', fn ($query) => $query->where('is_published', false))
            ->orderBy('sort_order')->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.faq.index', [
            'faqs' => $faqs,
            'keyword' => $keyword,
            'categoryId' => $categoryId,
            'status' => $status,
            'categories' => FaqCategory::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.faq.form', [
            'faq' => new Faq,
            'categories' => FaqCategory::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(FaqRequest $request): RedirectResponse
    {
        Faq::create($request->validated());

        return redirect()->route('admin.faq.index')->with('success', 'FAQ berhasil dibuat.');
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faq.form', [
            'faq' => $faq,
            'categories' => FaqCategory::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function update(FaqRequest $request, Faq $faq): RedirectResponse
    {
        $faq->update($request->validated());

        return redirect()->route('admin.faq.index')->with('success', 'FAQ berhasil diperbarui.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()->route('admin.faq.index')->with('success', 'FAQ berhasil dihapus.');
    }
}
