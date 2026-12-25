@extends('layouts.admin')

@section('title', 'Kelola Halaman Beranda')

@section('content')
    <p class="max-w-2xl text-ink-soft">Tiga halaman ini tampil di beranda dan halaman profil. Sunting judul, isi, dan gambarnya di sini.</p>

    <div class="mt-6 grid gap-5 md:grid-cols-3">
        @foreach ($pages as $page)
            <article class="flex h-full flex-col overflow-hidden rounded-xl border border-line bg-white shadow-sm">
                @if ($page->image_url)
                    <img src="{{ $page->image_url }}" alt="" loading="lazy" class="aspect-[16/9] w-full object-cover">
                @endif
                <div class="flex flex-1 flex-col p-5">
                    <span class="w-fit rounded-full bg-mint px-2.5 py-1 font-mono text-xs font-bold text-navy-950">{{ $page->key }}</span>
                    <h2 class="mt-3 font-display text-xl font-bold text-navy-900">{{ $labels[$page->key] ?? $page->title }}</h2>
                    <p class="mb-4 mt-1 line-clamp-2 text-sm text-ink-soft">{{ $page->title }}</p>
                    <a href="{{ route('admin.halaman.edit', $page) }}" class="mt-auto inline-block rounded-lg bg-navy-900 px-4 py-2.5 text-center text-sm font-bold text-white hover:bg-navy-700">Sunting Halaman</a>
                </div>
            </article>
        @endforeach
    </div>
@endsection
