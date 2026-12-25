@extends('layouts.admin')

@section('title', $program->exists ? 'Sunting Program Studi' : 'Buat Program Studi Baru')

@section('content')
    <form method="POST" enctype="multipart/form-data" action="{{ $program->exists ? route('admin.program-studi.update', $program) : route('admin.program-studi.store') }}"
          class="max-w-3xl rounded-xl border border-line bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @if ($program->exists) @method('PUT') @endif

        <div class="space-y-5">
            <x-admin.field name="name" label="Nama Program Studi" required :value="$program->name" placeholder="Nama program studi" />
            <x-admin.field name="slug" label="Slug (URL)" :value="$program->slug" hint="Kosongkan untuk dibuat otomatis dari nama. Slug harus unik." />
            <div>
                <label for="level" class="text-sm font-bold text-ink">Jenjang <span class="text-gold-600">*</span></label>
                <select id="level" name="level" class="mt-1.5 w-full rounded-lg border border-line bg-white px-4 py-3 focus:border-navy-600 focus:ring-2 focus:ring-navy-900/10">
                    @foreach (['S1', 'D4', 'D3', 'S2'] as $level)
                        <option value="{{ $level }}" @selected(old('level', $program->level) === $level)>{{ $level }}</option>
                    @endforeach
                </select>
                @error('level')<p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
            </div>
            <x-admin.field name="description" label="Deskripsi" type="textarea" :rows="6" required :value="$program->description" placeholder="Deskripsi program studi…" />
            <x-admin.field name="image" label="Gambar Program Studi" type="file" accept="image/*" hint="Format JPG, PNG, atau WebP. Ukuran maksimal 2 MB." />
            @if ($program->image_url)
                <div><p class="mb-2 text-sm font-bold text-ink">Gambar saat ini</p><img src="{{ $program->image_url }}" alt="" class="aspect-video w-full max-w-sm rounded-lg border border-line object-cover"></div>
            @endif
        </div>

        <div class="mt-7 flex flex-wrap justify-end gap-3 border-t border-line pt-5">
            <a href="{{ route('admin.program-studi.index') }}" class="rounded-lg border border-line bg-white px-5 py-3 font-bold text-navy-900 hover:bg-navy-50">Batal</a>
            <button type="submit" class="rounded-lg bg-navy-900 px-6 py-3 font-bold text-white hover:bg-navy-700">{{ $program->exists ? 'Simpan Perubahan' : 'Simpan Program Studi' }}</button>
        </div>
    </form>
@endsection
