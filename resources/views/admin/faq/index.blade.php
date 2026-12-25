@extends('layouts.admin')

@section('title', 'Kelola FAQ Pusat Bantuan')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.faq.index') }}" class="flex w-full max-w-2xl flex-wrap gap-2" role="search">
            <div class="relative min-w-52 flex-1">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-ink-soft" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                <input name="cari" type="search" value="{{ $keyword }}" placeholder="Cari pertanyaan FAQ…" aria-label="Cari pertanyaan FAQ"
                       class="w-full rounded-lg border border-line bg-white py-2.5 pl-11 pr-4 focus:border-navy-600 focus:ring-2 focus:ring-navy-900/10">
            </div>
            <select name="kategori" class="rounded-lg border border-line bg-white px-3 py-2.5 font-semibold focus:border-navy-600" aria-label="Filter kategori">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-lg border border-line bg-white px-3 py-2.5 font-semibold focus:border-navy-600" aria-label="Filter status">
                <option value="">Semua Status</option>
                <option value="terbit" @selected($status === 'terbit')>Aktif</option>
                <option value="draf" @selected($status === 'draf')>Draf</option>
            </select>
            <button type="submit" class="rounded-lg bg-navy-900 px-4 py-2.5 font-bold text-white hover:bg-navy-700">Filter</button>
        </form>
        <a href="{{ route('admin.faq.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-navy-900 px-5 py-3 font-bold text-white hover:bg-navy-700">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Tambah FAQ
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
        <table class="w-full min-w-[720px] text-left text-sm">
            <thead>
                <tr class="border-b border-line bg-surface-low text-ink">
                    <th class="px-5 py-3.5 font-bold">Pertanyaan</th>
                    <th class="px-5 py-3.5 font-bold">Kategori</th>
                    <th class="px-5 py-3.5 font-bold">Status</th>
                    <th class="px-5 py-3.5 text-right font-bold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($faqs as $faq)
                    <tr class="border-b border-line/70 last:border-0">
                        <td class="px-5 py-3.5">
                            <span class="font-semibold text-navy-900">{{ $faq->question }}</span>
                            <span class="mt-0.5 block font-mono text-xs text-ink-soft">/bantuan/{{ $faq->slug }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-ink-soft">{{ $faq->category?->name ?? '—' }}</td>
                        <td class="px-5 py-3.5">
                            @if ($faq->is_published)
                                <span class="inline-block rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-800">Aktif</span>
                            @else
                                <span class="inline-block rounded-full bg-[#fff3cd] px-2.5 py-1 text-xs font-bold text-[#8c5d00]">Draf</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right">
                            <a href="{{ route('admin.faq.edit', $faq) }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-line text-navy-900 hover:bg-navy-50" aria-label="Sunting FAQ">
                                <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                            </a>
                            <form method="POST" action="{{ route('admin.faq.destroy', $faq) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus FAQ ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-line text-red-600 hover:bg-red-50" aria-label="Hapus FAQ">
                                    <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-10 text-center text-ink-soft">Belum ada FAQ yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-ink-soft">Menampilkan {{ $faqs->firstItem() ?? 0 }}–{{ $faqs->lastItem() ?? 0 }} dari {{ $faqs->total() }} pertanyaan</p>
        {{ $faqs->links() }}
    </div>
@endsection
