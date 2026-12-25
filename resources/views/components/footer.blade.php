<footer class="border-t-4 border-gold-500 bg-navy-900 text-navy-100">
    <div class="mx-auto grid max-w-[1240px] gap-10 px-4 py-12 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
        <div>
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-gold-500 text-navy-950">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 9L12 4L2 9l10 5 10-5z"/><path d="M6 11.5V16c0 1.7 2.7 3 6 3s6-1.3 6-3v-4.5"/><path d="M22 9v5"/>
                    </svg>
                </span>
                <p class="font-display text-lg font-bold text-white">UJJN</p>
            </div>
            <p class="mt-4 text-sm leading-relaxed text-navy-100/85">
                Universitas Jarak Jauh Nusantara. Jl. Pendidikan Digital No. 88, Jakarta Selatan 12540. <span class="text-navy-100/60">(Fiktif, untuk tugas perkuliahan.)</span>
            </p>
        </div>

        <nav aria-label="Navigasi portal">
            <h2 class="font-bold text-gold-500">Navigasi Portal</h2>
            <ul class="mt-4 space-y-2.5 text-sm">
                <li><a class="hover:text-gold-400" href="{{ route('home') }}">Beranda</a></li>
                <li><a class="hover:text-gold-400" href="{{ route('profil') }}">Profil Kampus</a></li>
                <li><a class="hover:text-gold-400" href="{{ route('program-studi') }}">Program Studi</a></li>
                <li><a class="hover:text-gold-400" href="{{ route('fasilitas') }}">Fasilitas Daring</a></li>
            </ul>
        </nav>

        <nav aria-label="Layanan informasi">
            <h2 class="font-bold text-gold-500">Layanan Informasi</h2>
            <ul class="mt-4 space-y-2.5 text-sm">
                <li><a class="hover:text-gold-400" href="{{ route('berita.index') }}">Berita Kampus</a></li>
                <li><a class="hover:text-gold-400" href="{{ route('pengumuman.index') }}">Pengumuman Resmi</a></li>
                <li><a class="hover:text-gold-400" href="{{ route('bantuan.index') }}">Pusat Bantuan &amp; FAQ</a></li>
                <li><a class="hover:text-gold-400" href="{{ route('login') }}">Portal Admin</a></li>
            </ul>
        </nav>

        <div>
            <h2 class="font-bold text-gold-500">Kontak Resmi</h2>
            <address class="mt-4 space-y-2.5 text-sm not-italic text-navy-100/85">
                <p>halo@ujjn.ac.id</p>
                <p class="font-mono font-medium text-white">(021) 500-889</p>
                <p>Senin–Jumat, 08.00–17.00 WIB</p>
            </address>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-[1240px] flex-wrap items-center justify-between gap-2 px-4 py-5 text-xs text-navy-100/75 sm:px-6 lg:px-8">
            <p>&copy; {{ date('Y') }} Universitas Jarak Jauh Nusantara. Seluruh hak cipta dilindungi.</p>
            <p>Terakreditasi Unggul BAN-PT</p>
        </div>
    </div>
</footer>
