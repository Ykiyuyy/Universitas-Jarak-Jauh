@extends('layouts.app')

@section('title', $faq->question)
@section('meta_description', \Illuminate\Support\Str::limit($faq->answer, 160))

@section('content')
    <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        <nav aria-label="Jejak navigasi" class="flex flex-wrap items-center gap-2 text-sm font-semibold text-ink-soft">
            <a href="{{ route('home') }}" class="hover:text-navy-900">Beranda</a>
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            <a href="{{ route('bantuan.index') }}" class="hover:text-navy-900">Pusat Bantuan</a>
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            <a href="{{ route('bantuan.index', ['kategori' => $faq->category->slug]) }}" class="hover:text-navy-900">{{ $faq->category?->name }}</a>
        </nav>

        <span class="mt-6 inline-block rounded-full bg-mint px-3 py-1.5 text-xs font-bold text-navy-950">{{ $faq->category?->name }}</span>
        <h1 class="mt-4 font-display text-3xl font-bold leading-tight text-navy-900 sm:text-4xl">{{ $faq->question }}</h1>

        <div class="mt-7 rounded-xl border border-line bg-white p-6 shadow-sm sm:p-8">
            <p class="text-[17px] leading-[1.75] text-ink-soft">{{ $faq->answer }}</p>
        </div>

        <div class="mt-7 flex flex-wrap gap-3">
            <a href="{{ route('bantuan.index', ['kategori' => $faq->category->slug]) }}" class="inline-flex items-center gap-2 rounded-lg bg-navy-900 px-5 py-3 font-bold text-white hover:bg-navy-700">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                Kembali ke kategori {{ $faq->category?->name }}
            </a>
            <a href="{{ route('bantuan.index') }}" class="rounded-lg border border-line bg-white px-5 py-3 font-bold text-navy-900 hover:bg-navy-50">Semua pertanyaan</a>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="border-t border-line bg-surface-low/60">
            <div class="mx-auto max-w-[1240px] px-4 py-12 sm:px-6 lg:px-8">
                <x-section-heading eyebrow="Kategori {{ $faq->category?->name }}" title="Pertanyaan Terkait" />
                <div class="mt-7 grid gap-4 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <x-faq-item :faq="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-help-cta />
@endsection
