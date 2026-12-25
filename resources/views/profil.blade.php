@extends('layouts.app')

@section('title', 'Profil')
@section('meta_description', 'Profil, visi, misi, dan nilai Universitas Jarak Jauh Nusantara (fiktif).')

@section('content')
    <section class="border-b border-line bg-white">
        <div class="mx-auto max-w-[1240px] px-4 py-10 sm:px-6 lg:px-8">
            <nav aria-label="Jejak navigasi" class="flex items-center gap-2 text-sm font-semibold text-ink-soft">
                <a href="{{ route('home') }}" class="hover:text-navy-900">Beranda</a>
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                <span class="text-navy-900">Profil Kampus</span>
            </nav>
            <h1 class="mt-4 font-display text-4xl font-bold text-navy-900">Profil UJ Nusantara</h1>
            <p class="mt-2.5 max-w-2xl text-ink-soft">Kampus jarak jauh yang inklusif dan berkualitas — melayani mahasiswa di seluruh Indonesia sejak 2008.</p>
        </div>
    </section>

    <section class="mx-auto max-w-[1240px] px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid items-center gap-10 lg:grid-cols-2">
            <img src="{{ asset('img/stitch/image_5.jpg') }}" alt="Gedung kampus UJ Nusantara" class="aspect-video w-full rounded-xl border border-line object-cover shadow-sm">
            <div>
                <x-section-heading eyebrow="Tentang Kami" title="Sejarah Singkat" />
                <p class="mt-5 leading-[1.75] text-ink-soft">{{ $sejarah }}</p>
                <div class="mt-6 flex flex-wrap gap-2">
                    @foreach ($nilai as $item)
                        <span class="rounded-full bg-mint px-3.5 py-1.5 text-sm font-bold text-navy-950">{{ $item }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="bg-navy-900 text-white">
        <div class="mx-auto grid max-w-[1240px] gap-6 px-4 py-14 sm:px-6 lg:grid-cols-5 lg:px-8">
            <div class="lg:col-span-2">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-gold-500">Visi Institusi</p>
                <h2 class="mt-2 font-display text-[26px] font-bold">Visi Universitas</h2>
                <p class="mt-4 leading-relaxed text-navy-100">“{{ $visiMisi['visi'] }}”</p>
            </div>
            <div class="lg:col-span-3">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-gold-500">Arah Strategis</p>
                <h2 class="mt-2 font-display text-[26px] font-bold">Misi Universitas</h2>
                <ol class="mt-5 grid gap-4 sm:grid-cols-2">
                    @foreach ($visiMisi['misi'] as $index => $misi)
                        <li class="rounded-xl border border-white/15 bg-white/5 p-5">
                            <span class="font-mono text-lg font-medium text-gold-500">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <p class="mt-2 text-sm leading-relaxed text-navy-100">{{ $misi }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-[1240px] px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid items-center gap-10 lg:grid-cols-5">
            <img src="{{ $sambutan?->image_url ?? asset('img/stitch/image_2.jpg') }}" alt="Foto rektor Universitas Jarak Jauh Nusantara" loading="lazy" class="aspect-[4/5] max-h-[460px] w-full rounded-xl border border-line object-cover lg:col-span-2">
            <div class="lg:col-span-3">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-gold-600">Sambutan Pimpinan</p>
                <h2 class="mt-2 font-display text-[28px] font-bold leading-tight text-navy-900">Membuka Akses Pendidikan Tinggi yang Setara bagi Seluruh Anak Bangsa</h2>
                <p class="mt-5 italic leading-[1.75] text-ink-soft">“{{ $sambutan?->body }}”</p>
            </div>
        </div>
    </section>

    <x-help-cta />
@endsection
