@extends('layouts.admin')

@section('title', 'Sunting '.$label)

@section('content')
    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.halaman.update', $page) }}"
          class="max-w-3xl rounded-xl border border-line bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @method('PUT')

        <div class="space-y-5">
            <p class="rounded-lg bg-surface-low px-4 py-3 text-sm text-ink-soft">
                Kunci halaman: <span class="font-mono font-bold text-navy-900">{{ $page->key }}</span>
            </p>
            <x-admin.field name="title" label="Judul" required :value="$page->title" />
            <x-admin.field name="body" label="Isi Halaman" type="textarea" :rows="12" required :value="$page->body" />
            <x-admin.field name="image" label="Gambar Halaman" type="file" accept="image/*" hint="Format JPG, PNG, atau WebP. Ukuran maksimal 2 MB. Kosongkan bila tidak ingin mengganti gambar." />
            @if ($page->image_url)
                <div>
                    <p class="mb-2 text-sm font-bold text-ink">Gambar saat ini</p>
                    <img src="{{ $page->image_url }}" alt="" class="aspect-video w-full max-w-sm rounded-lg border border-line object-cover">
                </div>
            @endif
        </div>

        <div class="mt-7 flex flex-wrap justify-end gap-3 border-t border-line pt-5">
            <a href="{{ route('admin.halaman.index') }}" class="rounded-lg border border-line bg-white px-5 py-3 font-bold text-navy-900 hover:bg-navy-50">Batal</a>
            <button type="submit" class="rounded-lg bg-navy-900 px-6 py-3 font-bold text-white hover:bg-navy-700">Simpan Perubahan</button>
        </div>
    </form>
@endsection
