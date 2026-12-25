@extends('layouts.app')

@section('title', 'Program Studi')
@section('meta_description', 'Daftar program studi jenjang sarjana di Universitas Jarak Jauh Nusantara (fiktif).')

@section('content')
    <section class="border-b border-line bg-white">
        <div class="mx-auto max-w-[1240px] px-4 py-10 sm:px-6 lg:px-8">
            <nav aria-label="Jejak navigasi" class="flex items-center gap-2 text-sm font-semibold text-ink-soft">
                <a href="{{ route('home') }}" class="hover:text-navy-900">Beranda</a>
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                <span class="text-navy-900">Program Studi</span>
            </nav>
            <h1 class="mt-4 font-display text-4xl font-bold text-navy-900">Program Studi Unggulan</h1>
            <p class="mt-2.5 max-w-2xl text-ink-soft">Pilih jalur studi sarjana yang sesuai dengan rencana karier Anda. Seluruh program dapat ditempuh sepenuhnya secara daring.</p>
        </div>
    </section>

    <section class="mx-auto max-w-[1240px] px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($programs as $program)
                <article class="group flex h-full flex-col overflow-hidden rounded-xl border border-line bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <img src="{{ $program->image_url }}" alt="" loading="lazy" class="aspect-[16/9] w-full object-cover">
                    <div class="flex flex-1 flex-col p-6">
                        <span class="w-fit rounded-full bg-mint px-2.5 py-1 text-xs font-bold text-navy-950">{{ $program->level }}</span>
                        <h2 class="mt-3 font-display text-[22px] font-bold text-navy-900">{{ $program->name }}</h2>
                        <p class="mb-4 mt-2 text-sm leading-relaxed text-ink-soft">{{ $program->description }}</p>
                        <a href="{{ route('bantuan.index', ['kategori' => 'pendaftaran']) }}" class="mt-auto block border-t border-line pt-3.5 text-sm font-bold text-navy-900 hover:text-gold-600">
                            Info Pendaftaran <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <x-help-cta />
@endsection
