@extends('layouts.admin')

@section('title', $faq->exists ? 'Sunting FAQ' : 'Tambah FAQ Baru')

@section('content')
    <form method="POST" action="{{ $faq->exists ? route('admin.faq.update', $faq) : route('admin.faq.store') }}"
          class="max-w-3xl rounded-xl border border-line bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @if ($faq->exists) @method('PUT') @endif

        <div class="space-y-5">
            <x-admin.field name="question" label="Pertanyaan" required :value="$faq->question" placeholder="Tulis pertanyaan…" />
            <x-admin.field name="slug" label="Slug (URL)" :value="$faq->slug" hint="Kosongkan untuk dibuat otomatis dari pertanyaan. Slug harus unik." placeholder="pertanyaan-singkat" />

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="faq_category_id" class="text-sm font-bold text-ink">Kategori FAQ <span class="text-gold-600">*</span></label>
                    <select id="faq_category_id" name="faq_category_id" class="mt-1.5 w-full rounded-lg border border-line bg-white px-4 py-3 focus:border-navy-600 focus:ring-2 focus:ring-navy-900/10">
                        <option value="">Pilih kategori…</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('faq_category_id', $faq->faq_category_id) === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('faq_category_id')<p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                </div>
                <x-admin.field name="sort_order" label="Urutan Tampil" type="number" :value="$faq->sort_order ?? 0" hint="Angka lebih kecil tampil lebih dulu." />
            </div>

            <x-admin.field name="answer" label="Jawaban Lengkap" type="textarea" :rows="10" required :value="$faq->answer" placeholder="Tulis jawaban lengkap di sini…" />

            <label class="flex items-center gap-2.5 text-sm font-semibold text-ink">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $faq->is_published))
                       class="h-4 w-4 rounded border-line accent-navy-900 focus:ring-navy-900/20">
                Tampilkan di halaman publik (terbit)
            </label>
        </div>

        <div class="mt-7 flex flex-wrap justify-end gap-3 border-t border-line pt-5">
            <a href="{{ route('admin.faq.index') }}" class="rounded-lg border border-line bg-white px-5 py-3 font-bold text-navy-900 hover:bg-navy-50">Batal</a>
            <button type="submit" class="rounded-lg bg-navy-900 px-6 py-3 font-bold text-white hover:bg-navy-700">{{ $faq->exists ? 'Simpan Perubahan' : 'Simpan FAQ' }}</button>
        </div>
    </form>
@endsection
