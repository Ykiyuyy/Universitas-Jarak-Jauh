@props(['news', 'badge' => 'Berita'])

<article class="group flex h-full flex-col overflow-hidden rounded-xl border border-line bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
    @if ($news->image_url)
        <a href="{{ route('berita.show', $news->slug) }}" class="block overflow-hidden">
            <img src="{{ $news->image_url }}" alt="" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-300 group-hover:scale-105">
        </a>
    @endif
    <div class="flex flex-1 flex-col p-5">
        <span class="w-fit rounded-full bg-mint px-2.5 py-1 text-xs font-bold text-navy-950">{{ $badge }}</span>
        <h3 class="mt-3 line-clamp-2 text-lg font-bold leading-snug text-ink">
            <a href="{{ route('berita.show', $news->slug) }}" class="hover:text-navy-700">{{ $news->title }}</a>
        </h3>
        <p class="mb-4 mt-2 line-clamp-3 text-sm leading-relaxed text-ink-soft">{{ $news->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($news->body), 150) }}</p>
        <div class="mt-auto flex items-center justify-between border-t border-line/70 pt-3.5">
            <time class="font-mono text-[13px] text-ink-soft" datetime="{{ $news->published_at?->toDateString() }}">{{ $news->published_at?->translatedFormat('d M Y') }}</time>
            <a href="{{ route('berita.show', $news->slug) }}" class="text-sm font-bold text-navy-900 hover:text-gold-600">Baca</a>
        </div>
    </div>
</article>
