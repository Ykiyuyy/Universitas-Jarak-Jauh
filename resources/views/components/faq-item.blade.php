@props(['faq', 'openFirst' => false])

<div class="overflow-hidden rounded-xl border border-line bg-white" x-data="{ open: {{ $openFirst ? 'true' : 'false' }} }">
    <button type="button" @click="open = !open" :aria-expanded="open.toString()"
            class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left">
        <span class="flex flex-wrap items-center gap-3">
            <span class="rounded-full bg-mint px-2.5 py-1 text-xs font-bold text-navy-950">{{ $faq->category?->name }}</span>
            <span class="font-bold text-ink">{{ $faq->question }}</span>
        </span>
        <svg class="h-5 w-5 shrink-0 text-navy-900 transition-transform duration-200" :class="open && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
    </button>
    <div x-show="open" x-cloak x-transition.duration.220ms>
        <div class="border-t border-line px-5 py-4">
            <p class="leading-relaxed text-ink-soft">{{ $faq->answer }}</p>
            <a href="{{ route('bantuan.show', $faq->slug) }}" class="mt-3 inline-block text-sm font-bold text-navy-900 hover:text-gold-600">
                Buka halaman pertanyaan ini <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</div>
