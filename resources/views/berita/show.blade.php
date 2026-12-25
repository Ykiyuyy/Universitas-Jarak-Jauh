@extends('layouts.app')

@section('title', $news->title)
@section('meta_description', $news->excerpt)

@section('content')
    @php
        $readingMinutes = max(1, (int) ceil(str_word_count(strip_tags($news->body)) / 200));
        $paragraphs = preg_split('/\n\s*\n/', $news->body);
    @endphp

    <div class="mx-auto max-w-[1240px] px-4 py-10 sm:px-6 lg:px-8">
        <nav aria-label="Jejak navigasi" class="flex flex-wrap items-center gap-2 text-sm font-semibold text-ink-soft">
            <a href="{{ route('home') }}" class="hover:text-navy-900">Beranda</a>
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            <a href="{{ route('berita.index') }}" class="hover:text-navy-900">Berita</a>
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            <span class="text-navy-900">{{ \Illuminate\Support\Str::limit($news->title, 60) }}</span>
        </nav>

        <div class="mt-6 grid items-start gap-6 lg:grid-cols-3">
            {{-- Artikel --}}
            <article class="rounded-xl border border-line bg-white p-6 shadow-sm sm:p-8 lg:col-span-2">
                <p class="flex flex-wrap items-center gap-3">
                    <span class="rounded-full bg-mint px-2.5 py-1 text-xs font-bold text-navy-950">Berita</span>
                    <time class="font-mono text-[13px] text-ink-soft" datetime="{{ $news->published_at }}">{{ \Illuminate\Support\Carbon::parse($news->published_at)->translatedFormat('d F Y') }}</time>
                </p>
                <h1 class="mt-4 font-display text-3xl font-bold leading-tight text-navy-900 sm:text-4xl">{{ $news->title }}</h1>
                <p class="mt-4 text-sm text-ink-soft">
                    Oleh <strong class="text-ink">{{ $news->user?->name }}</strong>
                    <span class="mx-1.5" aria-hidden="true">&middot;</span> Waktu baca {{ $readingMinutes }} menit
                </p>

                <figure class="mt-6 border-t border-line pt-6">
                    <img src="{{ $news->image_url }}" alt="" class="aspect-video w-full rounded-xl border border-line object-cover">
                    <figcaption class="mt-2.5 text-sm italic text-ink-soft">{{ $news->excerpt }}</figcaption>
                </figure>

                <div class="mt-6 space-y-5 text-[17px] leading-[1.75] text-ink-soft">
                    <p><strong class="font-bold text-ink">{{ $paragraphs[0] }}</strong></p>
                    @foreach (array_slice($paragraphs, 1) as $paragraph)
                        <p>{{ trim($paragraph) }}</p>
                    @endforeach
                </div>

                <div class="mt-8 flex flex-wrap items-center justify-between gap-3 border-t border-line pt-5">
                    <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-line bg-white px-4 py-2.5 text-sm font-bold text-navy-900 hover:bg-navy-50">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                        Kembali ke Daftar Berita
                    </a>
                    <div class="flex items-center gap-2" x-data="{ copied: false }">
                        <span class="text-sm font-semibold text-ink-soft" x-show="!copied">Bagikan:</span>
                        <span class="text-sm font-semibold text-emerald-700" x-show="copied" x-cloak>Tautan tersalin!</span>
                        <button type="button" aria-label="Salin tautan berita"
                                @click="try { navigator.clipboard.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2000); } catch (e) { copied = false; }"
                                class="flex h-10 w-10 items-center justify-center rounded-lg border border-line bg-white text-navy-900 hover:bg-navy-50">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244"/></svg>
                        </button>
                    </div>
                </div>
            </article>

            {{-- Sidebar --}}
            <aside class="space-y-5 lg:sticky lg:top-24">
                <section class="rounded-xl border border-line bg-white p-6 shadow-sm">
                    <h2 class="font-display text-xl font-bold text-navy-900">Berita Terkait</h2>
                    <ul class="mt-4 divide-y divide-line">
                        @foreach ($latest as $item)
                            <li class="flex gap-3.5 py-4 first:pt-1 last:pb-0">
                                <a href="{{ route('berita.show', $item->slug) }}" class="shrink-0">
                                    <img src="{{ $item->image_url }}" alt="" loading="lazy" class="h-16 w-20 rounded-lg border border-line object-cover">
                                </a>
                                <div class="min-w-0">
                                    <time class="font-mono text-[13px] text-gold-600" datetime="{{ $item->published_at }}">{{ \Illuminate\Support\Carbon::parse($item->published_at)->translatedFormat('d M Y') }}</time>
                                    <h3 class="mt-0.5 line-clamp-2 text-[15px] font-bold leading-snug text-ink">
                                        <a href="{{ route('berita.show', $item->slug) }}" class="hover:text-navy-700">{{ $item->title }}</a>
                                    </h3>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>

                <section class="rounded-xl bg-navy-900 p-6 text-white">
                    <h2 class="font-display text-xl font-bold text-gold-500">Punya Pertanyaan Akademik?</h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-navy-100">Akses panduan resmi terkait pendaftaran, perkuliahan daring, ujian, dan pembayaran di Pusat Bantuan.</p>
                    <a href="{{ route('bantuan.index') }}" class="mt-4 block rounded-lg bg-gold-500 px-5 py-3 text-center font-bold text-[#130200] hover:bg-gold-400">Buka Pusat Bantuan</a>
                </section>
            </aside>
        </div>
    </div>
@endsection
