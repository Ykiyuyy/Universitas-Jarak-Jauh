@props(['announcement'])

<article class="rounded-xl border border-line bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
    <time class="font-mono text-[13px] font-medium text-gold-600" datetime="{{ $announcement->published_at?->toDateString() }}">{{ $announcement->published_at?->translatedFormat('d M Y') }}</time>
    <h3 class="mt-1.5 font-bold leading-snug text-ink">
        <a href="{{ route('pengumuman.show', $announcement->slug) }}" class="hover:text-navy-700">{{ $announcement->title }}</a>
    </h3>
    <p class="mt-1.5 line-clamp-2 text-sm leading-relaxed text-ink-soft">{{ \Illuminate\Support\Str::limit(strip_tags($announcement->body), 120) }}</p>
</article>
