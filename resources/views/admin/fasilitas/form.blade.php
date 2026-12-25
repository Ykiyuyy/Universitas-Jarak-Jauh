@extends('layouts.admin')

@section('title', $facility->exists ? 'Sunting Fasilitas' : 'Buat Fasilitas Baru')

@section('content')
    <form method="POST" enctype="multipart/form-data" action="{{ $facility->exists ? route('admin.fasilitas.update', $facility) : route('admin.fasilitas.store') }}"
          class="max-w-3xl rounded-xl border border-line bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @if ($facility->exists) @method('PUT') @endif

        <div class="space-y-5">
            <x-admin.field name="name" label="Nama Fasilitas" required :value="$facility->name" placeholder="Nama fasilitas" />
            <x-admin.field name="slug" label="Slug (URL)" :value="$facility->slug" hint="Kosongkan untuk dibuat otomatis dari nama. Slug harus unik." />
            <x-admin.field name="description" label="Deskripsi" type="textarea" :rows="6" required :value="$facility->description" placeholder="Deskripsi fasilitas…" />
            <x-admin.field name="image" label="Gambar Fasilitas" type="file" accept="image/*" hint="Format JPG, PNG, atau WebP. Ukuran maksimal 2 MB." />
            @if ($facility->image_url)
                <div><p class="mb-2 text-sm font-bold text-ink">Gambar saat ini</p><img src="{{ $facility->image_url }}" alt="" class="aspect-video w-full max-w-sm rounded-lg border border-line object-cover"></div>
            @endif
        </div>

        <div class="mt-7 flex flex-wrap justify-end gap-3 border-t border-line pt-5">
            <a href="{{ route('admin.fasilitas.index') }}" class="rounded-lg border border-line bg-white px-5 py-3 font-bold text-navy-900 hover:bg-navy-50">Batal</a>
            <button type="submit" class="rounded-lg bg-navy-900 px-6 py-3 font-bold text-white hover:bg-navy-700">{{ $facility->exists ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}</button>
        </div>
    </form>
@endsection
