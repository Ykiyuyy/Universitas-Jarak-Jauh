<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — Admin UJJN</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface font-sans text-ink antialiased" x-data="{ sidebar: false }">

    <div class="lg:flex">
        {{-- Overlay mobile --}}
        <div x-show="sidebar" x-cloak @click="sidebar = false" class="fixed inset-0 z-40 bg-black/50 lg:hidden"></div>

        {{-- Sidebar --}}
        <aside class="fixed inset-y-0 left-0 z-50 flex w-[260px] -translate-x-full flex-col bg-navy-900 text-navy-100 transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
               x-bind:style="sidebar ? 'transform: translateX(0)' : ''">
            <div class="flex items-center gap-3 px-5 pb-5 pt-5">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-gold-500 text-navy-950">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 9L12 4L2 9l10 5 10-5z"/><path d="M6 11.5V16c0 1.7 2.7 3 6 3s6-1.3 6-3v-4.5"/><path d="M22 9v5"/>
                    </svg>
                </span>
                <div class="leading-tight">
                    <p class="font-display text-lg font-bold text-white">UJJN Admin</p>
                    <p class="text-xs text-navy-100/75">Portal Pengelola</p>
                </div>
            </div>

            <nav class="space-y-1 px-3" aria-label="Navigasi admin">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm font-bold {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 text-gold-500' : 'text-white hover:bg-white/10' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                    Dashboard
                </a>

                <a href="{{ route('admin.berita.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm font-bold {{ request()->routeIs('admin.berita.*') ? 'bg-white/10 text-gold-500' : 'text-white hover:bg-white/10' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V18a1.125 1.125 0 00-1.125-1.125M20.25 7.5V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5"/></svg>
                    Kelola Berita
                </a>
                <a href="{{ route('admin.pengumuman.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm font-bold {{ request()->routeIs('admin.pengumuman.*') ? 'bg-white/10 text-gold-500' : 'text-white hover:bg-white/10' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 001.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73"/></svg>
                    Kelola Pengumuman
                </a>
                <a href="{{ route('admin.faq.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm font-bold {{ request()->routeIs('admin.faq.*') ? 'bg-white/10 text-gold-500' : 'text-white hover:bg-white/10' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/></svg>
                    Kelola FAQ
                </a>
                <a href="{{ route('admin.kategori-faq.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm font-bold {{ request()->routeIs('admin.kategori-faq.*') ? 'bg-white/10 text-gold-500' : 'text-white hover:bg-white/10' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.076-4.076a21.282 21.282 0 015.548-9.437A8.955 8.955 0 0118 3a9.04 9.04 0 01-2.488 1.433A11.906 11.906 0 0112 8.5c-1.042 0-2.053-.144-3-.415V21.5M2.25 5.914c0-1.148.106-2.267.316-3.349a1.724 1.724 0 011.07-1.198l2.028-.723a2.75 2.75 0 002.04-.627l1.16-.71a2.75 2.75 0 012.75 0l1.16.71a2.75 2.75 0 002.04.626l2.03.723a1.724 1.724 0 011.07 1.198c.21 1.082.316 2.2.316 3.348a11.9 11.9 0 01-2.278 6.972 2.25 2.25 0 01-1.657.817M3 5.914c.043-.642.12-1.27.23-1.886M21 5.914c-.043-.641-.12-1.27-.23-1.885"/></svg>
                    Kategori FAQ
                </a>

                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.halaman.index') }}"
                       class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm font-bold {{ request()->routeIs('admin.halaman.*') ? 'bg-white/10 text-gold-500' : 'text-white hover:bg-white/10' }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V18a1.125 1.125 0 00-1.125-1.125M20.25 7.5V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5"/></svg>
                        Halaman Beranda
                    </a>
                    <a href="{{ route('admin.program-studi.index') }}"
                       class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm font-bold {{ request()->routeIs('admin.program-studi.*') ? 'bg-white/10 text-gold-500' : 'text-white hover:bg-white/10' }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-3.375c0-.621-.504-1.125-1.125-1.125h-3.75c-.621 0-1.125.504-1.125 1.125V21M3 10h18M5.25 10.25v6.75M19.5 10.25v6.75M9 10.25v6.75M15 10.25v6.75M8 3h8"/></svg>
                        Program Studi
                    </a>
                    <a href="{{ route('admin.fasilitas.index') }}"
                       class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm font-bold {{ request()->routeIs('admin.fasilitas.*') ? 'bg-white/10 text-gold-500' : 'text-white hover:bg-white/10' }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
                        Fasilitas
                    </a>
                    <a href="{{ route('admin.pengguna.index') }}"
                       class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm font-bold {{ request()->routeIs('admin.pengguna.*') ? 'bg-white/10 text-gold-500' : 'text-white hover:bg-white/10' }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                        Manajemen Pengguna
                    </a>
                @endif

                <div class="mx-2 border-t border-white/10 pt-3"></div>

                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm font-bold text-white hover:bg-white/10">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                    Lihat Portal Publik
                </a>
            </nav>

            <div class="mt-auto border-t border-white/10 px-5 py-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/10 text-sm font-extrabold text-gold-500">
                        {{ collect(explode(' ', auth()->user()->name))->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') }}
                    </span>
                    <div class="min-w-0 leading-tight">
                        <p class="truncate text-sm font-bold text-white">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs text-navy-100/70">{{ auth()->user()->email }}</p>
                        <p class="text-xs text-navy-100/70">{{ auth()->user()->isAdmin() ? 'Administrator' : 'Editor' }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3.5">
                    @csrf
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-white/25 px-4 py-2.5 text-sm font-bold text-white hover:border-gold-500 hover:text-gold-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Konten --}}
        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-30 flex items-center justify-between gap-3 border-b border-line bg-white px-4 py-3.5 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebar = !sidebar" aria-label="Buka menu"
                            class="flex h-10 w-10 items-center justify-center rounded-lg text-navy-900 hover:bg-navy-50 lg:hidden">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/></svg>
                    </button>
                    <p class="font-display text-xl font-bold text-navy-900">@yield('title', 'Dashboard')</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="hidden font-mono text-[13px] text-ink-soft sm:block">{{ now()->translatedFormat('l, d M Y') }}</span>
                    <span class="rounded-full bg-mint px-3 py-1.5 text-xs font-bold text-navy-950">{{ auth()->user()->isAdmin() ? 'Administrator Aktif' : 'Editor Aktif' }}</span>
                </div>
            </header>

            @if (session('success'))
                <div class="mx-4 mt-4 rounded-lg bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 ring-1 ring-emerald-200 sm:mx-6 lg:mx-8" role="status">
                    {{ session('success') }}
                </div>
            @endif

            <main class="px-4 py-6 sm:px-6 lg:px-8">
                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>
