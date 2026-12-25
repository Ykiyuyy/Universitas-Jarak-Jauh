@extends('layouts.admin')

@section('title', $announcement->exists ? 'Sunting Pengumuman' : 'Buat Pengumuman Baru')

@section('content')
    @php $selectedStatus = old('status', $announcement->exists ? ($announcement->published_at ? 'terbit' : 'draf') : 'terbit'); @endphp

    <form method="POST" action="{{ $announcement->exists ? route('admin.pengumuman.update', $announcement) : route('admin.pengumuman.store') }}"
          class="max-w-3xl rounded-xl border border-line bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @if ($announcement->exists) @method('PUT') @endif

        <div class="space-y-5">
            <x-admin.field name="title" label="Judul Pengumuman" required :value="$announcement->title" placeholder="Judul pengumuman" />
            <x-admin.field name="slug" label="Slug (URL)" :value="$announcement->slug" hint="Kosongkan untuk dibuat otomatis dari judul. Slug harus unik." placeholder="judul-pengumuman" />

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="status" class="text-sm font-bold text-ink">Status Publikasi <span class="text-gold-600">*</span></label>
                    <select id="status" name="status" class="mt-1.5 w-full rounded-lg border border-line bg-white px-4 py-3 focus:border-navy-600 focus:ring-2 focus:ring-navy-900/10">
                        <option value="terbit" @selected($selectedStatus === 'terbit')>Terbit</option>
                        <option value="draf" @selected($selectedStatus === 'draf')>Draf</option>
                    </select>
                    @error('status')<p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                </div>
                <x-admin.field name="published_at" label="Tanggal Terbit" type="datetime-local"
                               :value="old('published_at', $announcement->published_at?->format('Y-m-d\TH:i'))" hint="Bila status Terbit dan tanggal kosong, memakai waktu sekarang." />
            </div>

            <x-admin.field name="body" label="Isi Pengumuman" type="textarea" :rows="12" required :value="$announcement->body" placeholder="Tulis isi pengumuman lengkap di sini…" />
        </div>

        <div class="mt-7 flex flex-wrap justify-end gap-3 border-t border-line pt-5">
            <a href="{{ route('admin.pengumuman.index') }}" class="rounded-lg border border-line bg-white px-5 py-3 font-bold text-navy-900 hover:bg-navy-50">Batal</a>
            <button type="submit" class="rounded-lg bg-navy-900 px-6 py-3 font-bold text-white hover:bg-navy-700">{{ $announcement->exists ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}</button>
        </div>
    </form>
@endsection
