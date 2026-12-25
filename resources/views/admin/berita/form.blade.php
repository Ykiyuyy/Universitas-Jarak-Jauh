@extends('layouts.admin')

@section('title', $news->exists ? 'Sunting Berita' : 'Buat Berita Baru')

@section('content')
    @php $selectedStatus = old('status', $news->exists ? ($news->published_at ? 'terbit' : 'draf') : 'terbit'); @endphp

    <form method="POST" enctype="multipart/form-data"
          action="{{ $news->exists ? route('admin.berita.update', $news) : route('admin.berita.store') }}"
          class="max-w-3xl rounded-xl border border-line bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @if ($news->exists) @method('PUT') @endif

        <div class="space-y-5">
            <x-admin.field name="title" label="Judul Berita" required :value="$news->title" placeholder="Judul berita" />

            <x-admin.field name="slug" label="Slug (URL)" :value="$news->slug" hint="Kosongkan untuk dibuat otomatis dari judul. Slug harus unik." placeholder="judul-berita" />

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
                               :value="old('published_at', $news->published_at?->format('Y-m-d\TH:i'))" hint="Bila status Terbit dan tanggal kosong, memakai waktu sekarang." />
            </div>

            <x-admin.field name="excerpt" label="Ringkasan Singkat" type="textarea" :rows="3" :value="$news->excerpt" placeholder="Satu-dua kalimat ringkasan untuk kartu berita" />

            <x-admin.field name="body" label="Isi Berita Lengkap" type="textarea" :rows="12" required :value="$news->body" placeholder="Tulis isi berita lengkap di sini…" />

            <x-admin.field name="image" label="Gambar Berita" type="file" accept="image/*" hint="Format JPG, PNG, atau WebP. Ukuran maksimal 2 MB." />
            @if ($news->image_url)
                <div>
                    <p class="mb-2 text-sm font-bold text-ink">Gambar saat ini</p>
                    <img src="{{ $news->image_url }}" alt="" class="aspect-video w-full max-w-sm rounded-lg border border-line object-cover">
                </div>
            @endif
        </div>

        <div class="mt-7 flex flex-wrap justify-end gap-3 border-t border-line pt-5">
            <a href="{{ route('admin.berita.index') }}" class="rounded-lg border border-line bg-white px-5 py-3 font-bold text-navy-900 hover:bg-navy-50">Batal</a>
            <button type="submit" class="rounded-lg bg-navy-900 px-6 py-3 font-bold text-white hover:bg-navy-700">{{ $news->exists ? 'Simpan Perubahan' : 'Simpan Berita' }}</button>
        </div>
    </form>
@endsection
