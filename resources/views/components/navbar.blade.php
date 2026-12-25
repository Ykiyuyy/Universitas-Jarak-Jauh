@php
    $links = [
        ['route' => 'home', 'label' => 'Beranda'],
        ['route' => 'profil', 'label' => 'Profil'],
        ['route' => 'program-studi', 'label' => 'Program Studi'],
        ['route' => 'fasilitas', 'label' => 'Fasilitas'],
        ['route' => 'berita.index', 'label' => 'Berita'],
        ['route' => 'pengumuman.index', 'label' => 'Pengumuman'],
        ['route' => 'bantuan.index', 'label' => 'Pusat Bantuan'],
    ];
@endphp

<header class="sticky top-0 z-50 bg-navy-900 shadow-sm" x-data="{ open: false }">
    <div class="mx-auto flex max-w-[1240px] items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-gold-500 text-navy-950">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 9L12 4L2 9l10 5 10-5z"/><path d="M6 11.5V16c0 1.7 2.7 3 6 3s6-1.3 6-3v-4.5"/><path d="M22 9v5"/>
                </svg>
            </span>
            <span class="leading-tight">
                <span class="block font-display text-[17px] font-bold text-white">Universitas Jarak Jauh Nusantara</span>
                <span class="block text-xs font-medium text-navy-100/80">Portal Akademik Resmi</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 xl:flex" aria-label="Navigasi utama">
            @foreach ($links as $link)
                @php $active = request()->routeIs($link['route']) || ($link['route'] === 'bantuan.index' && request()->routeIs('bantuan.show')) || ($link['route'] === 'berita.index' && request()->routeIs('berita.show')) || ($link['route'] === 'pengumuman.index' && request()->routeIs('pengumuman.show')); @endphp
                <a href="{{ route($link['route']) }}"
                   class="rounded-lg px-3 py-2 text-[15px] font-semibold transition {{ $active ? 'bg-white/10 text-gold-500' : 'text-white hover:bg-white/10' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        @guest
            <a href="{{ route('login') }}" class="hidden shrink-0 items-center gap-2 rounded-lg bg-gold-500 px-4 py-2.5 text-sm font-bold text-[#130200] hover:bg-gold-400 lg:inline-flex">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                Masuk
            </a>
        @endguest
        @auth
            <a href="{{ route('admin.dashboard') }}" class="hidden shrink-0 rounded-lg bg-gold-500 px-4 py-2.5 text-sm font-bold text-[#130200] hover:bg-gold-400 lg:inline-block">Dashboard</a>
        @endauth

        <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-label="Buka menu"
                class="flex h-11 w-11 items-center justify-center rounded-lg text-white hover:bg-white/10 xl:hidden">
            <svg x-show="!open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/></svg>
            <svg x-show="open" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <nav x-show="open" x-cloak x-transition class="border-t border-white/10 px-4 pb-4 pt-2 xl:hidden" aria-label="Navigasi seluler">
        @foreach ($links as $link)
            @php $active = request()->routeIs($link['route']); @endphp
            <a href="{{ route($link['route']) }}"
               class="block rounded-lg px-3 py-2.5 text-sm font-semibold {{ $active ? 'bg-white/10 text-gold-500' : 'text-white hover:bg-white/10' }}">
                {{ $link['label'] }}
            </a>
        @endforeach
        @guest
            <a href="{{ route('login') }}" class="mt-2 block rounded-lg bg-gold-500 px-3 py-2.5 text-sm font-bold text-[#130200]">Masuk</a>
        @endguest
        @auth
            <a href="{{ route('admin.dashboard') }}" class="mt-2 block rounded-lg bg-gold-500 px-3 py-2.5 text-sm font-bold text-[#130200]">Dashboard Admin</a>
        @endauth
    </nav>
</header>
