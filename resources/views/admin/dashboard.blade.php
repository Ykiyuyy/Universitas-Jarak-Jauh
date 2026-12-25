@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <p class="text-ink-soft">
        Selamat datang kembali, <strong class="text-navy-900">{{ auth()->user()->name }}</strong>
        ({{ auth()->user()->isAdmin() ? 'Administrator' : 'Editor' }}).
    </p>

    <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $label => $value)
            <div class="rounded-xl border border-line bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-sm font-semibold text-ink-soft">{{ $label }}</p>
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-mint text-navy-900">
                        @if ($loop->index === 0)
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V18a1.125 1.125 0 00-1.125-1.125M20.25 7.5V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5"/></svg>
                        @elseif ($loop->index === 1)
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 001.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73"/></svg>
                        @elseif ($loop->index === 2)
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/></svg>
                        @else
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                        @endif
                    </span>
                </div>
                <p class="mt-1 text-[32px] font-extrabold leading-none text-navy-900 tabular-nums">{{ number_format($value, 0, ',', '.') }}</p>
                <p class="mt-2 text-xs font-semibold text-emerald-700">
                    @if ($loop->index === 0) {{ $latestNews->whereNotNull('published_at')->count() }} berita terbaru tampil di portal
                    @elseif ($loop->index === 1) Semester berjalan
                    @elseif ($loop->index === 2) Pada Pusat Bantuan
                    @else Akun admin &amp; editor
                    @endif
                </p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid items-start gap-6 xl:grid-cols-3">
        <section class="xl:col-span-2">
            <h2 class="font-display text-[22px] font-bold text-navy-900">Pembaruan Konten Terbaru</h2>
            <div class="mt-4 overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-line bg-surface-low text-ink">
                            <th class="px-5 py-3.5 font-bold">Judul Konten</th>
                            <th class="px-5 py-3.5 font-bold">Jenis</th>
                            <th class="px-5 py-3.5 font-bold">Tanggal</th>
                            <th class="px-5 py-3.5 font-bold">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestNews as $item)
                            <tr class="border-b border-line/70 last:border-0">
                                <td class="px-5 py-3.5 font-medium text-ink">{{ $item->title }}</td>
                                <td class="px-5 py-3.5 text-ink-soft">Berita</td>
                                <td class="px-5 py-3.5 font-mono text-[13px] text-ink-soft">{{ $item->published_at?->translatedFormat('d M Y') ?? '—' }}</td>
                                <td class="px-5 py-3.5">
                                    @if ($item->published_at && $item->published_at->isPast())
                                        <span class="inline-block rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-800">Terbit</span>
                                    @else
                                        <span class="inline-block rounded-full bg-[#fff3cd] px-2.5 py-1 text-xs font-bold text-[#8c5d00]">Draf</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-10 text-center text-ink-soft">Belum ada berita.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section>
            <h2 class="font-display text-[22px] font-bold text-navy-900">Pintasan Pengelolaan</h2>
            <div class="mt-4 rounded-xl border border-line bg-white p-6 shadow-sm">
                <p class="text-sm leading-relaxed text-ink-soft">Publikasikan informasi akademik terbaru atau perbarui jawaban Pusat Bantuan dengan cepat.</p>
                <div class="mt-5 space-y-3">
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.pengguna.index') }}" class="block rounded-lg bg-navy-900 px-5 py-3.5 text-center font-bold text-white hover:bg-navy-700">Manajemen Pengguna</a>
                    @endif
                    <a href="{{ route('bantuan.index') }}" class="block rounded-lg bg-gold-500 px-5 py-3.5 text-center font-bold text-[#130200] hover:bg-gold-400">Buka Pusat Bantuan</a>
                    <a href="{{ route('home') }}" class="block rounded-lg border border-line px-5 py-3.5 text-center font-bold text-navy-900 hover:bg-navy-50">Lihat Portal Publik</a>
                </div>
                <p class="mt-4 text-xs leading-relaxed text-ink-soft">Kelola berita, pengumuman, dan FAQ melalui menu di sidebar.</p>
            </div>
        </section>
    </div>
@endsection
