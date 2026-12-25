<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HelpController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('kategori', ''));

        $categories = FaqCategory::query()
            ->withCount(['publishedFaqs as published_count'])
            ->orderBy('sort_order')->orderBy('name')
            ->get();

        $activeCategory = $categorySlug !== ''
            ? FaqCategory::where('slug', $categorySlug)->first()
            : null;

        $faqs = Faq::published()
            ->with('category')
            ->when($activeCategory, fn ($query) => $query->where('faq_category_id', $activeCategory->id))
            ->when($categorySlug !== '' && ! $activeCategory, fn ($query) => $query->where('faq_category_id', 0))
            ->search($keyword !== '' ? $keyword : null)
            ->orderBy('sort_order')->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('bantuan.index', [
            'faqs' => $faqs,
            'categories' => $categories,
            'keyword' => $keyword,
            'categorySlug' => $categorySlug,
            'activeCategory' => $activeCategory,
            'total' => $faqs->total(),
            'overall' => Faq::published()->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $faq = Faq::published()->with('category')->where('slug', $slug)->firstOrFail();

        $related = Faq::published()
            ->with('category')
            ->where('faq_category_id', $faq->faq_category_id)
            ->whereKeyNot($faq->id)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('bantuan.show', [
            'faq' => $faq,
            'related' => $related,
        ]);
    }
}
