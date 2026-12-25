@extends('layouts.app')

@section('title', 'Berita')
@section('meta_description', 'Berita terbaru Universitas Jarak Jauh Nusantara (fiktif).')

@section('content')
    @php
        $items = $news->getCollection();
        $featured = ($keyword === '' && $news->currentPage() === 1 && $items->count() > 1) ? $items->shift() : null;
    @endphp

    {{-- Kepala halaman --}}
    <section class="border-b border-line bg-white">
        <div class="mx-auto max-w-[1240px] px-4 py-10 sm:px-6 lg:px-8">
            <nav aria-label="Jejak navigasi" class="flex items-center gap-2 text-sm font-semibold text-ink-soft">
                <a href="{{ route('home') }}" class="hover:text-navy-900">Beranda</a>
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                <span class="text-navy-900">Berita</span>
            </nav>
            <div class="mt-4 flex flex-wrap items-end justify-between gap-5">
                <div>
                    <h1 class="font-display text-4xl font-bold text-navy-900">Berita &amp; Liputan Kampus</h1>
                    <p class="mt-2.5 max-w-xl text-ink-soft">Kabar akademik, prestasi mahasiswa, inovasi pembelajaran daring, dan agenda resmi UJJN.</p>
                </div>
                <form method="GET" action="{{ route('berita.index') }}" class="relative w-full max-w-xs" role="search">
                    <label class="sr-only" for="cari">Cari berita</label>
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-ink-soft" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                    <input id="cari" name="cari" type="search" value="{{ $keyword }}" placeholder="Cari judul berita…"
                           class="w-full rounded-xl border border-line bg-white py-3 pl-11 pr-4 text-ink placeholder:text-slate-400 focus:border-navy-600 focus:ring-2 focus:ring-navy-900/10">
                </form>
            </div>
            @if ($keyword !== '')
                <p class="mt-4 text-sm text-ink-soft">
                    Menampilkan <strong class="text-navy-900">{{ $total }} berita</strong> untuk kata kunci “{{ $keyword }}”.
                    <a href="{{ route('berita.index') }}" class="font-bold text-navy-900 hover:text-gold-600">Hapus pencarian</a>
                </p>
            @endif
        </div>
    </section>

    <section class="mx-auto max-w-[1240px] px-4 py-10 sm:px-6 lg:px-8">
        @if ($featured)
            <article class="mb-6 grid overflow-hidden rounded-xl border border-line bg-white shadow-sm lg:grid-cols-2">
                <a href="{{ route('berita.show', $featured->slug) }}" class="block">
                    <img src="{{ $featured->image_url }}" alt="" class="h-64 w-full object-cover lg:h-full">
                </a>
                <div class="flex flex-col justify-center p-6 sm:p-8">
                    <p class="flex flex-wrap items-center gap-3">
                        <span class="rounded-full bg-mint px-2.5 py-1 text-xs font-bold text-navy-950">Berita Utama</span>
                        <time class="font-mono text-[13px] text-ink-soft" datetime="{{ $featured->published_at }}">{{ \Illuminate\Support\Carbon::parse($featured->published_at)->translatedFormat('d M Y') }}</time>
                    </p>
                    <h2 class="mt-3 font-display text-[28px] font-bold leading-tight text-navy-900">
                        <a href="{{ route('berita.show', $featured->slug) }}" class="hover:text-navy-700">{{ $featured->title }}</a>
                    </h2>
                    <p class="mt-3 leading-relaxed text-ink-soft">{{ $featured->excerpt }}</p>
                    <a href="{{ route('berita.show', $featured->slug) }}" class="mt-5 inline-flex w-fit items-center gap-2 rounded-lg bg-navy-900 px-5 py-3 font-bold text-white hover:bg-navy-700">
                        Baca Selengkapnya
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>
            </article>
        @endif

        @if ($items->isNotEmpty())
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($items as $item)
                    <x-news-card :news="$item" />
                @endforeach
            </div>
        @elseif (! $featured)
            <div class="rounded-xl border border-dashed border-line bg-white px-6 py-14 text-center">
                <h2 class="font-display text-xl font-bold text-navy-900">Berita tidak ditemukan</h2>
                <p class="mt-2 text-ink-soft">Tidak ada berita yang cocok dengan kata kunci “{{ $keyword }}”. Coba kata kunci lain yang lebih umum.</p>
                <a href="{{ route('berita.index') }}" class="mt-5 inline-block rounded-lg bg-navy-900 px-5 py-3 font-bold text-white hover:bg-navy-700">Lihat semua berita</a>
            </div>
        @endif

        @if ($total > 0)
            <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-5">
                <p class="text-sm text-ink-soft">Menampilkan {{ $news->firstItem() }}–{{ $news->lastItem() }} dari {{ $total }} berita</p>
                {{ $news->links() }}
            </div>
        @endif
    </section>
@endsection
