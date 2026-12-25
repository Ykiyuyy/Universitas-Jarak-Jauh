<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — Portal Administrator UJJN</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-surface font-sans text-ink antialiased">

    <main class="flex flex-1 items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <div class="mb-6 text-center">
                <span class="inline-flex h-14 w-14 items-center justify-center rounded-xl border-b-4 border-gold-500 bg-navy-900 text-gold-500">
                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 9L12 4L2 9l10 5 10-5z"/><path d="M6 11.5V16c0 1.7 2.7 3 6 3s6-1.3 6-3v-4.5"/><path d="M22 9v5"/>
                    </svg>
                </span>
                <h1 class="mt-4 font-display text-[28px] font-bold text-navy-900">Portal Administrator UJJN</h1>
                <p class="mt-1.5 text-[15px] leading-relaxed text-ink-soft">Masuk untuk mengelola berita kampus, pengumuman, dan FAQ Pusat Bantuan.</p>
            </div>

            <form method="POST" action="{{ route('login.store') }}" class="rounded-xl border border-line border-t-4 border-t-navy-900 bg-white p-6 shadow-sm sm:p-8">
                @csrf

                @if ($errors->any())
                    <div class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm font-semibold text-red-700 ring-1 ring-red-200" role="alert">
                        <ul class="list-disc ps-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label for="email" class="text-sm font-bold text-ink">Email Institusi</label>
                    <div class="relative mt-1.5">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-ink-soft" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@ujjn.ac.id"
                               class="w-full rounded-lg border border-line bg-white py-3 pl-11 pr-4 text-ink placeholder:text-slate-400 focus:border-navy-600 focus:ring-2 focus:ring-navy-900/10">
                    </div>
                </div>

                <div class="mt-4" x-data="{ show: false }">
                    <label for="password" class="text-sm font-bold text-ink">Kata Sandi</label>
                    <div class="relative mt-1.5">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-ink-soft" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                        <input id="password" name="password" :type="show ? 'text' : 'password'" required autocomplete="current-password"
                               class="w-full rounded-lg border border-line bg-white py-3 pl-11 pr-12 text-ink focus:border-navy-600 focus:ring-2 focus:ring-navy-900/10">
                        <button type="button" @click="show = !show" :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" class="absolute right-3 top-1/2 -translate-y-1/2 text-ink-soft hover:text-navy-900">
                            <svg x-show="!show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <svg x-show="show" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                        </button>
                    </div>
                </div>

                <label class="mt-4 flex items-center gap-2 text-sm text-ink-soft">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-line text-navy-900 accent-navy-900 focus:ring-navy-900/20">
                    Ingat sesi saya
                </label>

                <button type="submit" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-navy-900 px-5 py-3.5 font-bold text-white hover:bg-navy-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                    Masuk ke Dashboard
                </button>
            </form>

            <p class="mt-6 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-bold text-navy-900 hover:text-gold-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                    Kembali ke Beranda Portal
                </a>
            </p>
        </div>
    </main>

    <footer class="border-t border-line bg-white py-4 text-center text-xs text-ink-soft">
        &copy; {{ date('Y') }} Universitas Jarak Jauh Nusantara &middot; Sistem Informasi Administrasi Kampus
    </footer>

</body>
</html>
