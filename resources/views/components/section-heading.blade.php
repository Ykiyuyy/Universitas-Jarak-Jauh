@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'align' => 'left',
])

<div class="{{ $align === 'center' ? 'text-center mx-auto' : '' }} max-w-2xl">
    @if ($eyebrow)
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-gold-600">{{ $eyebrow }}</p>
    @endif
    <h2 class="mt-2 font-display text-[28px] font-bold leading-tight text-navy-900">{{ $title }}</h2>
    @if ($description)
        <p class="mt-3 leading-relaxed text-ink-soft">{{ $description }}</p>
    @endif
</div>
