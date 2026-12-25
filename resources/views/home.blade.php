@extends('layouts.app')

@section('title', 'Beranda')
@section('meta_description', 'Portal resmi Universitas Jarak Jauh Nusantara (fiktif): hero, sambutan rektor, berita dan pengumuman terbaru, serta akses ke Pusat Bantuan.')

@section('content')
    {{-- Hero --}}
    <section class="bg-navy-900 text-white">
        <div class="mx-auto grid max-w-[1240px] items-center gap-10 px-4 py-14 sm:px-6 sm:py-20 lg:grid-cols-2 lg:px-8">
            <div>
                <p class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/5 px-3.5 py-1.5 text-xs font-bold text-gold-500">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Terakreditasi Unggul &middot; Pendidikan Jarak Jauh
                </p>
                <h1 class="mt-5 font-display text-[30px] font-bold leading-[38px] sm:text-[44px] sm:leading-[52px]">{{ $hero['title'] }}</h1>
                <p class="mt-4 max-w-xl text-[17px] leading-relaxed text-navy-100">{{ $hero['subtitle'] }}</p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('program-studi') }}" class="inline-flex items-center gap-2 rounded-lg bg-gold-500 px-6 py-3.5 font-bold text-[#130200] hover:bg-gold-400">
                        Jelajahi Program Studi
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                    <a href="{{ route('bantuan.index') }}" class="inline-flex items-center rounded-lg border border-white/40 px-6 py-3.5 font-bold text-white hover:bg-white/10">Buka Pusat Bantuan</a>
                </div>
                <dl class="mt-10 flex flex-wrap gap-x-12 gap-y-4">
                    @foreach (array_slice($hero['stats'], 0, 3) as $stat)
                        <div>
                            <dd class="font-mono text-2xl font-medium text-white">{{ $stat['value'] }}</dd>
                            <dt class="mt-0.5 text-sm text-navy-100/85">{{ $stat['label'] }}</dt>
                        </div>
                    @endforeach
                </dl>
            </div>
            <img src="{{ $hero['image'] ?? asset('img/stitch/image_1.jpg') }}" alt="Gedung pusat pembelajaran digital Universitas Jarak Jauh Nusantara" class="aspect-[16/10] w-full rounded-xl border border-white/20 object-cover shadow-2xl">
        </div>
    </section>

    {{-- Sambutan pimpinan --}}
    <section class="mx-auto max-w-[1240px] px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid items-center gap-10 lg:grid-cols-5">
            <img src="{{ $sambutan?->image_url ?? asset('img/stitch/image_2.jpg') }}" alt="Foto rektor Universitas Jarak Jauh Nusantara" loading="lazy" class="aspect-[4/5] max-h-[460px] w-full rounded-xl border border-line object-cover lg:col-span-2">
            <div class="lg:col-span-3">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-gold-600">Sambutan Pimpinan</p>
                <h2 class="mt-2 font-display text-[28px] font-bold leading-tight text-navy-900">Membuka Akses Pendidikan Tinggi yang Setara bagi Seluruh Anak Bangsa</h2>
                <blockquote class="mt-5">
                    <p class="italic leading-relaxed text-ink-soft">“{{ $sambutan?->body }}”</p>
                </blockquote>
            </div>
        </div>
    </section>

    {{-- Berita + pengumuman --}}
    <section class="border-y border-line bg-surface-low/60">
        <div class="mx-auto grid max-w-[1240px] gap-10 px-4 py-14 sm:px-6 lg:grid-cols-3 lg:px-8">
            <div class="lg:col-span-2">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <x-section-heading eyebrow="Kabar Kampus" title="Berita Terbaru" />
                    <a href="{{ route('berita.index') }}" class="text-sm font-bold text-navy-900 hover:text-gold-600">Semua Berita <span aria-hidden="true">&rarr;</span></a>
                </div>
                <div class="mt-7 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($news as $item)
                        <x-news-card :news="$item" />
                    @endforeach
                </div>
            </div>
            <div>
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <x-section-heading eyebrow="Informasi Penting" title="Pengumuman" />
                    <a href="{{ route('pengumuman.index') }}" class="text-sm font-bold text-navy-900 hover:text-gold-600">Semua <span aria-hidden="true">&rarr;</span></a>
                </div>
                <div class="mt-7 space-y-4">
                    @foreach ($announcements as $announcement)
                        <x-announcement-card :announcement="$announcement" />
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & misi --}}
    <section class="mx-auto max-w-[1240px] px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-5">
            <div class="rounded-xl bg-navy-900 p-8 text-white lg:col-span-2">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-gold-500">Visi Institusi</p>
                <h2 class="mt-2 font-display text-[26px] font-bold">Visi Universitas</h2>
                <p class="mt-4 leading-relaxed text-navy-100">“{{ $visiMisi['visi'] }}”</p>
                <a href="{{ route('profil') }}" class="mt-6 inline-block rounded-lg bg-gold-500 px-5 py-3 text-sm font-bold text-[#130200] hover:bg-gold-400">Profil Kampus</a>
            </div>
            <div class="lg:col-span-3">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-gold-600">Arah Strategis</p>
                <h2 class="mt-2 font-display text-[28px] font-bold text-navy-900">Misi Universitas</h2>
                @php
                    $misiIcons = [
                        'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15',
                        'M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z',
                        'M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z',
                        'M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5',
                    ];
                    $misiTitles = ['Akses Pendidikan yang Merata', 'Inovasi Teknologi Pembelajaran', 'Kemitraan yang Luas', 'Riset &amp; Pengabdian Masyarakat'];
                @endphp
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    @foreach ($visiMisi['misi'] as $index => $misi)
                        <article class="rounded-xl border border-line bg-white p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-mint text-navy-900">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $misiIcons[$index] ?? $misiIcons[0] }}"/></svg>
                            </span>
                            <h3 class="mt-3 font-bold text-navy-900">{!! $misiTitles[$index] ?? 'Misi Kami' !!}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-ink-soft">{{ $misi }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Program studi --}}
    <section class="border-y border-line bg-surface-low/60">
        <div class="mx-auto max-w-[1240px] px-4 py-14 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <x-section-heading eyebrow="Pilihan Akademik" title="Program Studi Unggulan" />
                <p class="max-w-sm text-sm leading-relaxed text-ink-soft">Kurikulum berbasis capaian pembelajaran dengan pendampingan tutor di setiap mata kuliah.</p>
            </div>
            <div class="mt-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($programs->take(4) as $program)
                    <article class="flex h-full flex-col rounded-xl border border-line bg-surface-low p-6">
                        <span class="w-fit rounded-full bg-mint px-2.5 py-1 text-xs font-bold text-navy-950">{{ $program->level }}</span>
                        <h3 class="mt-3 font-display text-xl font-bold text-navy-900">{{ $program->name }}</h3>
                        <p class="mb-4 mt-2 line-clamp-3 text-sm leading-relaxed text-ink-soft">{{ $program->description }}</p>
                        <a href="{{ route('bantuan.index', ['kategori' => 'pendaftaran']) }}" class="mt-auto block border-t border-line pt-3.5 text-sm font-bold text-navy-900 hover:text-gold-600">
                            Info Pendaftaran <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>
                @endforeach
            </div>
            <a href="{{ route('program-studi') }}" class="mt-6 inline-block font-bold text-navy-900 hover:text-gold-600">Lihat semua program studi <span aria-hidden="true">&rarr;</span></a>
        </div>
    </section>

    {{-- Fasilitas --}}
    <section class="mx-auto max-w-[1240px] px-4 py-14 sm:px-6 lg:px-8">
        <x-section-heading eyebrow="Ekosistem Digital" title="Fasilitas Perkuliahan Daring" />
        @php
            $facilityIcons = [
                'M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25',
                'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3-.512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6-2.292m0-14.25v14.25',
                'M15 10.5a3 3 0 11-6 0 3 3 0 016 0zM19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z',
                'M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21',
            ];
        @endphp
        <div class="mt-8 grid gap-5 md:grid-cols-2">
            @foreach ($facilities as $facility)
                <article class="flex gap-4 rounded-xl border border-line bg-white p-6">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-mint text-navy-900">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $facilityIcons[$loop->index] ?? $facilityIcons[0] }}"/></svg>
                    </span>
                    <div>
                        <h3 class="font-bold text-navy-900">{{ $facility->name }}</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-ink-soft">{{ $facility->description }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <x-help-cta />
@endsection
