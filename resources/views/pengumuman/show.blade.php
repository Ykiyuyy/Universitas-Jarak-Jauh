@extends('layouts.app')

@section('title', $announcement->title)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($announcement->body), 160))

@section('content')
    <div class="mx-auto max-w-[1240px] px-4 py-10 sm:px-6 lg:px-8">
        <nav aria-label="Jejak navigasi" class="flex flex-wrap items-center gap-2 text-sm font-semibold text-ink-soft">
            <a href="{{ route('home') }}" class="hover:text-navy-900">Beranda</a>
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            <a href="{{ route('pengumuman.index') }}" class="hover:text-navy-900">Pengumuman</a>
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            <span class="text-navy-900">{{ \Illuminate\Support\Str::limit($announcement->title, 60) }}</span>
        </nav>

        <article class="mt-6 rounded-xl border border-line bg-white p-6 shadow-sm sm:p-8">
            <p class="flex flex-wrap items-center gap-3">
                <span class="rounded-full bg-mint px-2.5 py-1 text-xs font-bold text-navy-950">Pengumuman</span>
                <time class="font-mono text-[13px] text-ink-soft" datetime="{{ $announcement->published_at }}">{{ \Illuminate\Support\Carbon::parse($announcement->published_at)->translatedFormat('d F Y') }}</time>
            </p>
            <h1 class="mt-4 font-display text-3xl font-bold leading-tight text-navy-900 sm:text-4xl">{{ $announcement->title }}</h1>

            <div class="mt-6 space-y-5 border-t border-line pt-6 text-[17px] leading-[1.75] text-ink-soft">
                @foreach (preg_split('/\n\s*\n/', $announcement->body) as $paragraph)
                    <p>{{ trim($paragraph) }}</p>
                @endforeach
            </div>

            <div class="mt-8 flex flex-wrap gap-3 border-t border-line pt-5">
                <a href="{{ route('pengumuman.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-line bg-white px-4 py-2.5 text-sm font-bold text-navy-900 hover:bg-navy-50">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                    Semua pengumuman
                </a>
                <a href="{{ route('bantuan.index') }}" class="rounded-lg bg-gold-500 px-4 py-2.5 text-sm font-bold text-[#130200] hover:bg-gold-400">Butuh bantuan? Ke Pusat Bantuan</a>
            </div>
        </article>

        @if ($latest->isNotEmpty())
            <section class="mt-10">
                <x-section-heading eyebrow="Informasi Resmi" title="Pengumuman Lainnya" />
                <div class="mt-6 grid gap-5 lg:grid-cols-3">
                    @foreach ($latest as $item)
                        <x-announcement-card :announcement="$item" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
