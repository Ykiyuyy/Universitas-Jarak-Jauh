@extends('layouts.app')

@section('title', 'Fasilitas')
@section('meta_description', 'Fasilitas pembelajaran daring Universitas Jarak Jauh Nusantara (fiktif): LMS, perpustakaan digital, kelas interaktif, dan pusat ujian.')

@section('content')
    <section class="border-b border-line bg-white">
        <div class="mx-auto max-w-[1240px] px-4 py-10 sm:px-6 lg:px-8">
            <nav aria-label="Jejak navigasi" class="flex items-center gap-2 text-sm font-semibold text-ink-soft">
                <a href="{{ route('home') }}" class="hover:text-navy-900">Beranda</a>
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                <span class="text-navy-900">Fasilitas</span>
            </nav>
            <h1 class="mt-4 font-display text-4xl font-bold text-navy-900">Fasilitas Perkuliahan Daring</h1>
            <p class="mt-2.5 max-w-2xl text-ink-soft">Kampus tanpa gedung utama tetap membutuhkan fasilitas kelas satu — berikut layanan pembelajaran UJ Nusantara.</p>
        </div>
    </section>

    <section class="mx-auto max-w-[1240px] px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-5 md:grid-cols-2">
            @foreach ($facilities as $facility)
                <article class="overflow-hidden rounded-xl border border-line bg-white shadow-sm sm:flex">
                    <img src="{{ $facility->image_url }}" alt="" loading="lazy" class="aspect-[16/9] w-full object-cover sm:aspect-auto sm:h-auto sm:w-2/5">
                    <div class="p-6">
                        <h2 class="font-display text-xl font-bold text-navy-900">{{ $facility->name }}</h2>
                        <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $facility->description }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <x-help-cta />
@endsection
