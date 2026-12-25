@extends('layouts.admin')

@section('title', $user->exists ? 'Sunting Pengguna' : 'Buat Pengguna Baru')

@section('content')
    <form method="POST" action="{{ $user->exists ? route('admin.pengguna.update', $user) : route('admin.pengguna.store') }}"
          class="max-w-2xl rounded-xl border border-line bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        <div class="space-y-5">
            <x-admin.field name="name" label="Nama Lengkap" required :value="$user->name" placeholder="Nama pengguna" />
            <x-admin.field name="email" label="Email" type="email" required :value="$user->email" placeholder="nama@ujjn.ac.id" />

            <div>
                <label for="role" class="text-sm font-bold text-ink">Peran <span class="text-gold-600">*</span></label>
                <select id="role" name="role" @disabled($user->exists && $user->id === auth()->id())
                        class="mt-1.5 w-full rounded-lg border border-line bg-white px-4 py-3 focus:border-navy-600 focus:ring-2 focus:ring-navy-900/10 disabled:bg-surface-low disabled:text-ink-soft">
                    <option value="admin" @selected(old('role', $user->role ?? 'editor') === 'admin')>Admin — semua modul</option>
                    <option value="editor" @selected(old('role', $user->role ?? 'editor') === 'editor')>Editor — berita, pengumuman, FAQ</option>
                </select>
                @if ($user->exists && $user->id === auth()->id())
                    <p class="mt-1.5 text-xs text-ink-soft">Anda tidak dapat mengubah peran akun yang sedang digunakan.</p>
                    <input type="hidden" name="role" value="{{ $user->role }}">
                @endif
                @error('role')<p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
            </div>

            <x-admin.field name="password" label="Kata Sandi" type="password" :required="! $user->exists"
                           :hint="$user->exists ? 'Kosongkan bila tidak ingin mengganti kata sandi. Minimal 8 karakter.' : 'Minimal 8 karakter.'" />
            <x-admin.field name="password_confirmation" label="Konfirmasi Kata Sandi" type="password" :required="! $user->exists" />
        </div>

        <div class="mt-7 flex flex-wrap justify-end gap-3 border-t border-line pt-5">
            <a href="{{ route('admin.pengguna.index') }}" class="rounded-lg border border-line bg-white px-5 py-3 font-bold text-navy-900 hover:bg-navy-50">Batal</a>
            <button type="submit" class="rounded-lg bg-navy-900 px-6 py-3 font-bold text-white hover:bg-navy-700">{{ $user->exists ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</button>
        </div>
    </form>
@endsection
