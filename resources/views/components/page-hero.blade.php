@props([
    'title',
    'description' => null,
    'eyebrow' => 'UJ Nusantara',
    'breadcrumb' => null,
])

<section class="border-b-4 border-gold-500 bg-navy-900 text-white">
    <div class="mx-auto max-w-[1240px] px-4 py-12 text-center sm:px-6 sm:py-16 lg:px-8">
        @if ($breadcrumb)
            <p class="mb-4 text-sm font-semibold text-navy-100/80">{{ $breadcrumb }}</p>
        @endif
        <p class="inline-block rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wide text-gold-500">{{ $eyebrow }}</p>
        <h1 class="mx-auto mt-4 max-w-3xl font-display text-4xl font-bold tracking-tight sm:text-[44px] sm:leading-[52px]">{{ $title }}</h1>
        @if ($description)
            <p class="mx-auto mt-4 max-w-2xl leading-relaxed text-navy-100">{{ $description }}</p>
        @endif
        <div class="mt-2">
            {{ $slot ?? '' }}
        </div>
    </div>
</section>
