@extends('layouts.app')

@section('title', 'Pengumuman')
@section('meta_description', 'Pengumuman resmi Universitas Jarak Jauh Nusantara (fiktif): jadwal akademik, pembayaran, dan beasiswa.')

@section('content')
    <section class="border-b border-line bg-white">
        <div class="mx-auto max-w-[1240px] px-4 py-10 sm:px-6 lg:px-8">
            <nav aria-label="Jejak navigasi" class="flex items-center gap-2 text-sm font-semibold text-ink-soft">
                <a href="{{ route('home') }}" class="hover:text-navy-900">Beranda</a>
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                <span class="text-navy-900">Pengumuman</span>
            </nav>
            <h1 class="mt-4 font-display text-4xl font-bold text-navy-900">Pengumuman Resmi</h1>
            <p class="mt-2.5 max-w-2xl text-ink-soft">Informasi resmi seputar jadwal akademik, pembayaran SPP, dan program beasiswa.</p>
        </div>
    </section>

    <section class="mx-auto max-w-[1240px] px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-5 lg:grid-cols-2">
            @foreach ($announcements as $announcement)
                <x-announcement-card :announcement="$announcement" />
            @endforeach
        </div>
        <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-5">
            <p class="text-sm text-ink-soft">Menampilkan {{ $announcements->firstItem() ?? 0 }}–{{ $announcements->lastItem() ?? 0 }} dari {{ $announcements->total() }} pengumuman</p>
            {{ $announcements->links() }}
        </div>
    </section>

    <x-help-cta />
@endsection
