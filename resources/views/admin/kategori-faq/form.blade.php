@extends('layouts.admin')

@section('title', $category->exists ? 'Sunting Kategori FAQ' : 'Buat Kategori FAQ Baru')

@section('content')
    <form method="POST" action="{{ $category->exists ? route('admin.kategori-faq.update', $category) : route('admin.kategori-faq.store') }}"
          class="max-w-2xl rounded-xl border border-line bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @if ($category->exists) @method('PUT') @endif

        <div class="space-y-5">
            <x-admin.field name="name" label="Nama Kategori" required :value="$category->name" placeholder="Nama kategori" />
            <x-admin.field name="slug" label="Slug (URL)" :value="$category->slug" hint="Kosongkan untuk dibuat otomatis dari nama. Slug harus unik." placeholder="nama-kategori" />
            <x-admin.field name="description" label="Deskripsi" type="textarea" :rows="3" :value="$category->description" placeholder="Keterangan singkat kategori (boleh kosong)" />
            <x-admin.field name="sort_order" label="Urutan Tampil" type="number" :value="$category->sort_order ?? 0" hint="Angka lebih kecil tampil lebih dulu di Pusat Bantuan." />
        </div>

        <div class="mt-7 flex flex-wrap justify-end gap-3 border-t border-line pt-5">
            <a href="{{ route('admin.kategori-faq.index') }}" class="rounded-lg border border-line bg-white px-5 py-3 font-bold text-navy-900 hover:bg-navy-50">Batal</a>
            <button type="submit" class="rounded-lg bg-navy-900 px-6 py-3 font-bold text-white hover:bg-navy-700">{{ $category->exists ? 'Simpan Perubahan' : 'Simpan Kategori' }}</button>
        </div>
    </form>
@endsection
