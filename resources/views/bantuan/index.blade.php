@extends('layouts.app')

@section('title', 'Pusat Bantuan')
@section('meta_description', 'Pusat Bantuan UJ Nusantara (fiktif): cari jawaban seputar pendaftaran, perkuliahan daring, ujian, dan pembayaran.')

@section('content')
    <x-page-hero title="Pusat Bantuan &amp; FAQ" eyebrow="Layanan Informasi Mahasiswa"
                 description="Cari jawaban cepat seputar pendaftaran mahasiswa baru, perkuliahan daring, pelaksanaan ujian, dan pembayaran UKT.">
        <form method="GET" action="{{ route('bantuan.index') }}" class="relative mx-auto mt-7 flex max-w-2xl items-center rounded-xl bg-white p-1.5 shadow-lg" role="search">
            @if ($categorySlug !== '')
                <input type="hidden" name="kategori" value="{{ $categorySlug }}">
            @endif
            <svg class="ml-3 h-5 w-5 shrink-0 text-navy-900" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
            <label class="sr-only" for="q">Cari pertanyaan</label>
            <input id="q" name="q" type="search" value="{{ $keyword }}" placeholder="Ketik kata kunci pertanyaan, misalnya: jadwal ujian atau UKT…"
                   class="w-full border-0 bg-transparent px-3 py-2.5 text-[15px] text-ink placeholder:text-slate-400 focus:ring-0">
            <button type="submit" class="shrink-0 rounded-lg bg-gold-500 px-6 py-2.5 font-bold text-[#130200] hover:bg-gold-400">Cari</button>
        </form>
    </x-page-hero>

    <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        {{-- Filter kategori --}}
        <p class="text-sm font-bold text-ink">Filter Kategori Pertanyaan:</p>
        <nav class="mt-3 flex flex-wrap gap-2" aria-label="Filter kategori FAQ">
            <a href="{{ route('bantuan.index', array_filter(['q' => $keyword])) }}"
               class="rounded-full px-4 py-2 text-sm font-bold {{ $categorySlug === '' ? 'bg-navy-900 text-white' : 'border border-line bg-white text-ink hover:bg-navy-50' }}">
                Semua Kategori <span class="ml-1 text-xs opacity-70">({{ $overall }})</span>
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('bantuan.index', array_filter(['kategori' => $category->slug, 'q' => $keyword])) }}"
                   class="rounded-full px-4 py-2 text-sm font-bold {{ $categorySlug === $category->slug ? 'bg-navy-900 text-white' : 'border border-line bg-white text-ink hover:bg-navy-50' }}">
                    {{ $category->name }} <span class="ml-1 text-xs opacity-70">({{ $category->published_count }})</span>
                </a>
            @endforeach
        </nav>

        <div class="mt-3 flex flex-wrap items-baseline justify-between gap-2">
            <h2 class="text-lg font-bold text-navy-900">{{ $activeCategory->name ?? 'Semua Pertanyaan' }}</h2>
            <p class="text-sm text-ink-soft">
                @if ($keyword !== '')
                    {{ $total }} hasil untuk “{{ $keyword }}”
                @else
                    {{ $total }} pertanyaan
                @endif
            </p>
        </div>
        @if ($activeCategory)
            <p class="mt-1 text-ink-soft">{{ $activeCategory->description }}</p>
        @endif

        @if ($faqs->isEmpty())
            <div class="mt-6 rounded-xl border border-dashed border-line bg-white px-6 py-14 text-center">
                <h3 class="font-display text-xl font-bold text-navy-900">Pertanyaan tidak ditemukan</h3>
                <p class="mx-auto mt-2 max-w-md text-ink-soft">
                    Maaf, tidak ada jawaban yang cocok
                    @if ($keyword !== '') untuk kata kunci “{{ $keyword }}”@endif
                    @if ($activeCategory) pada kategori {{ $activeCategory->name }}@endif.
                    Coba gunakan kata yang lebih umum atau pilih kategori lain.
                </p>
                <a href="{{ route('bantuan.index') }}" class="mt-5 inline-block rounded-lg bg-navy-900 px-5 py-3 font-bold text-white hover:bg-navy-700">Lihat semua pertanyaan</a>
            </div>
        @else
            <div class="mt-6 space-y-3">
                @foreach ($faqs as $index => $faq)
                    <x-faq-item :faq="$faq" :open-first="$index === 0 && $faqs->currentPage() === 1" />
                @endforeach
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-5">
                <p class="text-sm text-ink-soft">Menampilkan {{ $faqs->firstItem() }}–{{ $faqs->lastItem() }} dari {{ $total }} pertanyaan</p>
                {{ $faqs->links() }}
            </div>
        @endif

        {{-- Helpdesk --}}
        <section class="mt-8 flex flex-col items-start gap-5 rounded-xl border border-line bg-surface-low p-6 sm:flex-row sm:items-center">
            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-navy-900 text-gold-500">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9.75h4.875a2.625 2.625 0 010 5.25H12M8.25 9.75L10.5 7.5M8.25 9.75L10.5 12m9-7.243V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185z"/></svg>
            </span>
            <div class="min-w-0 flex-1">
                <h2 class="font-display text-xl font-bold text-navy-900">Masih Membutuhkan Bantuan Lanjutan?</h2>
                <p class="mt-1 text-sm text-ink-soft">Tim Helpdesk Akademik siap melayani melalui email halo@ujjn.ac.id pada hari kerja (Senin–Jumat, 08.00–17.00 WIB).</p>
            </div>
            <a href="mailto:halo@ujjn.ac.id" class="shrink-0 rounded-lg bg-navy-900 px-5 py-3 font-bold text-white hover:bg-navy-700">Hubungi Helpdesk</a>
        </section>
    </section>
@endsection
