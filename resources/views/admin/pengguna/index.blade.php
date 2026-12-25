@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" action="{{ route('admin.pengguna.index') }}" class="relative w-full max-w-md" role="search">
        <label class="sr-only" for="cari">Cari pengguna</label>
        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-ink-soft" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
        <input id="cari" name="cari" type="search" value="{{ $keyword }}" placeholder="Cari nama atau email pengguna…"
               class="w-full rounded-lg border border-line bg-white py-3 pl-11 pr-4 focus:border-navy-600 focus:ring-2 focus:ring-navy-900/10">
    </form>
        <a href="{{ route('admin.pengguna.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-navy-900 px-5 py-3 font-bold text-white hover:bg-navy-700">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Pengguna Baru
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-line bg-white shadow-sm">
        <table class="w-full min-w-[640px] text-left text-sm">
            <thead>
                <tr class="border-b border-line bg-surface-low text-ink">
                    <th class="px-5 py-3.5 font-bold">Nama</th>
                    <th class="px-5 py-3.5 font-bold">Email</th>
                    <th class="px-5 py-3.5 font-bold">Peran</th>
                    <th class="px-5 py-3.5 text-right font-bold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="border-b border-line/70 last:border-0">
                        <td class="px-5 py-3.5 font-semibold text-ink">{{ $user->name }}</td>
                        <td class="px-5 py-3.5 text-ink-soft">{{ $user->email }}</td>
                        <td class="px-5 py-3.5">
                            @if ($user->isAdmin())
                                <span class="inline-block rounded-full bg-mint px-2.5 py-1 text-xs font-bold text-navy-950">Admin</span>
                            @else
                                <span class="inline-block rounded-full bg-surface-low px-2.5 py-1 text-xs font-bold text-ink-soft ring-1 ring-line">Editor</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right">
                            <a href="{{ route('admin.pengguna.edit', $user) }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-line text-navy-900 hover:bg-navy-50" aria-label="Sunting pengguna"><svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg></a>
                            @if ($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.pengguna.destroy', $user) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">@csrf @method('DELETE')
                                    <button type="submit" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-line text-red-600 hover:bg-red-50" aria-label="Hapus pengguna"><svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-10 text-center text-ink-soft">Tidak ada pengguna yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-ink-soft">Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pengguna</p>
        {{ $users->links() }}
    </div>

    <p class="mt-4 text-sm text-ink-soft">Akun hanya dibuat oleh administrator — tidak ada registrasi publik. Admin tidak dapat menghapus akunnya sendiri.</p>
@endsection
