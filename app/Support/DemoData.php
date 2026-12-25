<?php

namespace App\Support;

/**
 * Data contoh statis untuk frontend publik (tahap ini belum memakai database).
 * Pada tahap backend, data yang sama akan digantikan Eloquent di kolom yang sama.
 */
class DemoData
{
    public static function hero(): array
    {
        return [
            'title' => 'Belajar dari Mana Saja, Lulus dengan Kualitas Nyata',
            'subtitle' => 'Universitas Jarak Jauh Nusantara menghadirkan pendidikan tinggi yang fleksibel, terjangkau, dan tetap unggul — dirancang khusus untuk mahasiswa yang tidak bisa hadir tetap di kampus.',
            'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80',
            'stats' => [
                ['value' => '25.000+', 'label' => 'Mahasiswa aktif'],
                ['value' => '5', 'label' => 'Program studi'],
                ['value' => '34', 'label' => 'Provinsi jangkauan'],
                ['value' => '92%', 'label' => 'Kepuasan mahasiswa'],
            ],
        ];
    }

    public static function sambutan(): array
    {
        return [
            'name' => 'Prof. Dr. Ratna Widuri, M.Sc.',
            'role' => 'Rektor Universitas Jarak Jauh Nusantara',
            'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=800&q=80',
            'body' => 'Selamat datang di portal resmi Universitas Jarak Jauh Nusantara. Universitas ini lahir dari keyakinan bahwa pendidikan tinggi yang berkualitas tidak boleh hanya dinikmati oleh mereka yang tinggal di kota-kota besar. Dengan pembelajaran daring yang terstruktur, bimbingan tutor yang responsif, dan sistem ujian yang aman, kami mendampingi setiap mahasiswa — dari Aceh hingga Papua — untuk meraih gelar sarjananya tanpa harus meninggalkan pekerjaan dan keluarga.',
        ];
    }

    public static function visiMisi(): array
    {
        return [
            'visi' => 'Menjadi universitas jarak jauh terkemuka di Asia Tenggara yang inklusif, inovatif, dan berdampak luas bagi pembangunan bangsa melalui pendidikan tinggi yang fleksibel dan berkualitas.',
            'misi' => [
                'Menyelenggarakan pembelajaran jarak jauh yang berkualitas, mudah diakses, dan berpusat pada mahasiswa.',
                'Mengembangkan budaya belajar mandiri, kolaboratif, dan berintegritas melalui teknologi digital.',
                'Menjalin kemitraan dengan pemerintah, industri, dan masyarakat untuk memperluas akses pendidikan.',
                'Melakukan penelitian terapan yang memberi manfaat nyata bagi masyarakat di berbagai daerah.',
            ],
            'image' => 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1400&q=80',
        ];
    }

    public static function sejarah(): string
    {
        return 'Universitas Jarak Jauh Nusantara (fiktif) didirikan pada tahun 2008 sebagai respons atas tingginya permintaan pendidikan tinggi di daerah yang belum terjangkau perguruan tinggi konvensional. Berawal dari 3 program studi dengan 850 mahasiswa, universitas ini kini melayani lebih dari 25.000 mahasiswa aktif di seluruh Indonesia dan perwakilan di luar negeri. Seluruh layanan akademik — registrasi, perkuliahan, ujian, hingga wisuda — dirancang agar dapat diakses sepenuhnya secara daring.';
    }

    public static function nilai(): array
    {
        return ['Inklusif', 'Berkualitas', 'Fleksibel', 'Berintegritas', 'Kolaboratif'];
    }

    public static function news(): array
    {
        return [
            [
                'slug' => 'ujn-resmi-buka-pendaftaran-2026',
                'title' => 'UJ Nusantara Resmi Membuka Pendaftaran Mahasiswa Baru Tahun Akademik 2026/2027',
                'excerpt' => 'Pendaftaran mahasiswa baru UJ Nusantara Gelombang 1 telah dibuka. Calon mahasiswa dapat mendaftar sepenuhnya secara daring tanpa perlu datang ke kampus.',
                'body' => "Universitas Jarak Jauh Nusantara resmi membuka pendaftaran mahasiswa baru untuk Tahun Akademik 2026/2027. Pendaftaran Gelombang 1 berlangsung mulai 1 Februari sampai 31 Mei 2026 dan sepenuhnya dilakukan secara daring melalui portal penerimaan mahasiswa baru.\n\nPada tahun akademik ini UJ Nusantara membuka lima program studi: Manajemen, Akuntansi, Ilmu Hukum, Pendidikan Guru Sekolah Dasar (PGSD), dan Sistem Informasi. Seluruh proses — mulai dari pembuatan akun, unggah berkas, sampai pembayaran biaya pendidikan — dapat dilakukan dari rumah.\n\nCalon mahasiswa yang terkendala biaya dapat mengajukan keringanan melalui program beasiswa prestasi dan beasiswa afirmasi daerah. Informasi lengkap mengenai persyaratan dan jadwal dapat dilihat pada halaman pengumuman resmi dan Pusat Bantuan kami.",
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80',
                'published_at' => '2026-02-01',
                'author' => 'Humas UJN',
            ],
            [
                'slug' => 'uji-coba-sistem-ujian-daring-proctored',
                'title' => 'Ujian Akhir Semester Berbasis Daring Terproktor Sukses Digelar di 120 Kota',
                'excerpt' => 'Sistem ujian daring dengan pengawasan kamera berjalan lancar. Sebanyak 18.450 mahasiswa mengikuti UAS serentak dari rumah masing-masing.',
                'body' => "UJ Nusantara sukses menggelar Ujian Akhir Semester (UAS) berbasis daring dengan sistem proctoring di 120 kota di seluruh Indonesia. Sebanyak 18.450 mahasiswa mengikuti ujian dari rumah dengan pengawasan kamera dan deteksi kecurangan otomatis.\n\nHasil evaluasi menunjukkan tingkat kelancaran teknis mencapai 99,2 persen. Kendala yang tersisa didominasi oleh koneksi internet peserta, yang langsung ditangani melalui mekanisme ujian susulan.",
                'image' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1200&q=80',
                'published_at' => '2026-01-18',
                'author' => 'Humas UJN',
            ],
            [
                'slug' => 'kerjasama-beasiswa-daerah-tertinggal',
                'title' => 'UJ Nusantara Perluas Beasiswa untuk Daerah 3T Tahun 2026',
                'excerpt' => 'Sebanyak 500 kuota beasiswa penuh disediakan bagi pelajar berprestasi dari daerah tertinggal, terdepan, dan terluar.',
                'body' => "UJ Nusantara memperluas program beasiswa afirmasi bagi daerah tertinggal, terdepan, dan terluar (3T). Tahun ini tersedia 500 kuota beasiswa penuh yang mencakup biaya pendidikan selama delapan semester.\n\nProgram ini merupakan hasil kerja sama dengan pemerintah daerah dan mitra swasta. Pendaftaran beasiswa dibuka bersamaan dengan penerimaan mahasiswa baru Gelombang 1.",
                'image' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1200&q=80',
                'published_at' => '2026-01-10',
                'author' => 'Humas UJN',
            ],
            [
                'slug' => 'lms-baru-ujn-mulai-semester-genap',
                'title' => 'Learning Management System Baru UJN Resmi Digunakan Mulai Semester Genap',
                'excerpt' => 'LMS versi terbaru menghadirkan tampilan lebih ringan, unduhan materi hemat kuota, dan pengingat tenggat tugas otomatis.',
                'body' => "Mulai Semester Genap 2025/2026, seluruh mahasiswa UJ Nusantara menggunakan Learning Management System (LMS) versi terbaru. Pembaruan ini menghadirkan halaman materi yang lebih ringan sehingga hemat kuota internet, fitur unduh bahan ajar untuk belajar luring, serta pengingat otomatis sebelum tenggat tugas.\n\nMahasiswa yang mengalami kesulitan berpindah platform dapat menghubungi tutor atau membaca panduan yang tersedia di Pusat Bantuan.",
                'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1200&q=80',
                'published_at' => '2025-12-15',
                'author' => 'Tim LMS UJN',
            ],
            [
                'slug' => 'wisuda-ujn-2025-terbesar',
                'title' => 'Wisuda UJ Nusantara 2025: 3.200 Lulusan dari 34 Provinsi',
                'excerpt' => 'Wisuda tahun ini diikuti 3.200 lulusan dari 34 provinsi. Acara digelar secara hibrida dan dapat disaksikan keluarga dari rumah.',
                'body' => "UJ Nusantara mewisuda 3.200 lulusan pada Wisuda ke-XVII yang digelar secara hibrida. Sebagian wisudawan hadir langsung di kampus utama, sementara keluarga dapat menyaksikan acara melalui siaran langsung.\n\nLulusan terbaik tahun ini diraih oleh mahasiswa Program Studi PGSD asal Nusa Tenggara Timur dengan indeks prestasi kumulatif 3,98.",
                'image' => 'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?auto=format&fit=crop&w=1200&q=80',
                'published_at' => '2025-11-30',
                'author' => 'Humas UJN',
            ],
            [
                'slug' => 'tim-sistem-informasi-juara-hackathon',
                'title' => 'Tim Sistem Informasi UJN Juara Pertama Hackathon Pendidikan Nasional',
                'excerpt' => 'Tim mahasiswa Sistem Informasi memenangkan hackathon nasional dengan aplikasi pendamping belajar hemat kuota untuk daerah 3T.',
                'body' => "Tim mahasiswa Program Studi Sistem Informasi UJ Nusantara meraih Juara Pertama pada Hackathon Pendidikan Nasional 2025. Aplikasi karya mereka membantu siswa di daerah 3T belajar dengan paket data yang sangat kecil.\n\nPrestasi ini menjadi bukti bahwa mahasiswa jarak jauh tetap mampu bersaing dan berkarya di tingkat nasional.",
                'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1200&q=80',
                'published_at' => '2025-11-08',
                'author' => 'Humas UJN',
            ],
        ];
    }

    public static function announcements(): array
    {
        return [
            [
                'slug' => 'jadwal-registrasi-semester-genap-2026',
                'title' => 'Jadwal Registrasi Mata Kuliah Semester Genap 2025/2026',
                'body' => "Registrasi mata kuliah Semester Genap 2025/2026 dibuka pada 19 Januari 2026 pukul 08.00 WIB sampai 6 Februari 2026 pukul 23.59 WIB.\n\nMahasiswa wajib melakukan registrasi melalui portal akademik dan memastikan pembayaran SPP telah terverifikasi sebelum memilih mata kuliah. Keterlambatan registrasi dikenakan ketentuan sesuai buku panduan akademik.\n\nBagi mahasiswa yang mengalami kendala teknis, silakan hubungi Pusat Bantuan atau tutor wilayah masing-masing.",
                'published_at' => '2026-01-15',
            ],
            [
                'slug' => 'batas-akhir-pembayaran-spp',
                'title' => 'Batas Akhir Pembayaran SPP Semester Genap 2025/2026',
                'body' => "Batas akhir pembayaran SPP Semester Genap 2025/2026 adalah 30 Januari 2026. Pembayaran dilakukan melalui kanal resmi (bank mitra, e-wallet, dan virtual account) dengan nomor tagihan yang tertera di portal akademik.\n\nMahasiswa yang belum membayar sampai batas akhir tidak dapat mengikuti perkuliahan pada semester berjalan dan dapat mengajukan cuti akademik sesuai ketentuan.",
                'published_at' => '2026-01-12',
            ],
            [
                'slug' => 'libur-dan-perkuliahan-pengganti',
                'title' => 'Kalender Libur dan Jadwal Perkuliahan Pengganti',
                'body' => "Memasuki masa libur semester, seluruh kegiatan perkuliahan daring diliburkan mulai 24 Desember 2025 sampai 2 Januari 2026. Perkuliahan pengganti dijadwalkan pada dua minggu pertama semester berikutnya sesuai pengumuman tutor masing-masing kelas.\n\nLayanan administrasi tetap beroperasi secara terbatas melalui kanal daring.",
                'published_at' => '2025-12-20',
            ],
            [
                'slug' => 'seleksi-beasiswa-prestasi-2026',
                'title' => 'Seleksi Beasiswa Prestasi Akademik Tahun 2026 Dibuka',
                'body' => "Program beasiswa prestasi akademik tahun 2026 dibuka untuk mahasiswa aktif dengan IPK minimal 3,50. Beasiswa diberikan dalam bentuk potongan SPP sebesar 50 persen untuk dua semester.\n\nPengajuan dilakukan melalui portal akademik dengan melampirkan transkrip nilai terbaru. Hasil seleksi diumumkan pada 20 Maret 2026.",
                'published_at' => '2025-12-05',
            ],
        ];
    }

    public static function programs(): array
    {
        return [
            ['name' => 'Manajemen', 'slug' => 'manajemen', 'level' => 'S1', 'duration' => '8 semester', 'description' => 'Mempelajari pengelolaan organisasi, pemasaran, keuangan, dan kewirausahaan dengan pendekatan studi kasus bisnis Indonesia.', 'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80'],
            ['name' => 'Akuntansi', 'slug' => 'akuntansi', 'level' => 'S1', 'duration' => '8 semester', 'description' => 'Fokus pada akuntansi keuangan, perpajakan, dan audit berbasis sistem informasi modern, disertai latihan software akuntansi.', 'image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1200&q=80'],
            ['name' => 'Ilmu Hukum', 'slug' => 'ilmu-hukum', 'level' => 'S1', 'duration' => '8 semester', 'description' => 'Memahami hukum perdata, pidana, tata negara, dan hukum bisnis melalui diskusi kasus dan klinik hukum daring.', 'image' => 'https://images.unsplash.com/photo-1505664194779-8beaceb93744?auto=format&fit=crop&w=1200&q=80'],
            ['name' => 'Pendidikan Guru Sekolah Dasar', 'slug' => 'pgsd', 'level' => 'S1', 'duration' => '8 semester', 'description' => 'Menyiapkan guru SD profesional dengan praktik mengajar terbimbing di sekolah mitra dekat tempat tinggal mahasiswa.', 'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=80'],
            ['name' => 'Sistem Informasi', 'slug' => 'sistem-informasi', 'level' => 'S1', 'duration' => '8 semester', 'description' => 'Menggabungkan ilmu komputer dan manajemen: pengembangan perangkat lunak, basis data, jaringan, dan tata kelola TI.', 'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1200&q=80'],
        ];
    }

    public static function facilities(): array
    {
        return [
            ['name' => 'Learning Management System (LMS)', 'slug' => 'lms', 'description' => 'Platform perkuliahan daring terpusat: materi, tugas, kuis, diskusi, dan nilai dalam satu tempat yang dapat diakses 24 jam dari perangkat apa pun.', 'image' => 'https://images.unsplash.com/photo-1501504905252-473c47e087f8?auto=format&fit=crop&w=1200&q=80'],
            ['name' => 'Perpustakaan Digital', 'slug' => 'perpustakaan-digital', 'description' => 'Koleksi lebih dari 85.000 judul buku elektronik, jurnal, dan prosiding yang dapat dipinjam secara daring oleh seluruh mahasiswa.', 'image' => 'https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1200&q=80'],
            ['name' => 'Kelas Daring Interaktif', 'slug' => 'kelas-daring-interaktif', 'description' => 'Sesi sinkronus mingguan bersama tutor melalui konferensi video, termasuk rekaman yang dapat ditonton ulang kapan saja.', 'image' => 'https://images.unsplash.com/photo-1588196749597-9ff075ee6b5b?auto=format&fit=crop&w=1200&q=80'],
            ['name' => 'Pusat Ujian Daerah', 'slug' => 'pusat-ujian-daerah', 'description' => 'Jejaring 120 pusat ujian di berbagai kota dan kabupaten untuk ujian berbasis komputer yang aman dan terstandar.', 'image' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1200&q=80'],
        ];
    }

    public static function faqCategories(): array
    {
        return [
            ['name' => 'Pendaftaran', 'slug' => 'pendaftaran', 'description' => 'Syarat, jadwal, dan cara mendaftar sebagai mahasiswa baru UJ Nusantara.', 'sort_order' => 1],
            ['name' => 'Perkuliahan Daring', 'slug' => 'perkuliahan-daring', 'description' => 'Cara mengikuti kelas, mengerjakan tugas, dan menggunakan LMS.', 'sort_order' => 2],
            ['name' => 'Ujian', 'slug' => 'ujian', 'description' => 'Jenis ujian, jadwal, teknis pelaksanaan, dan ujian susulan.', 'sort_order' => 3],
            ['name' => 'Pembayaran', 'slug' => 'pembayaran', 'description' => 'Biaya pendidikan, cara membayar SPP, dan beasiswa.', 'sort_order' => 4],
        ];
    }

    public static function faqs(): array
    {
        $items = [
            ['pendaftaran', 'Apa saja syarat pendaftaran mahasiswa baru?', 'Calon mahasiswa harus memiliki ijazah SMA/MA/SMK atau sederajat, memiliki akses internet dan perangkat untuk belajar daring, serta mengunggah dokumen yang diminta pada portal pendaftaran (KTP, KK, ijazah, dan pas foto). Tidak ada batasan usia maupun tahun ijazah.'],
            ['pendaftaran', 'Kapan pendaftaran mahasiswa baru dibuka dan ditutup?', 'Pendaftaran dibuka dua kali setahun. Gelombang 1 untuk Semester Ganjil dibuka 1 Februari–31 Mei, dan Gelombang 2 untuk Semester Genap dibuka 1 Agustus–30 November. Jadwal persisnya diumumkan pada halaman Pengumuman.'],
            ['pendaftaran', 'Bagaimana cara mendaftar secara daring?', 'Buat akun pada portal penerimaan mahasiswa baru, lengkapi biodata, unggah berkas, lalu lakukan pembayaran biaya pendaftaran melalui virtual account. Setelah terverifikasi, nomor induk mahasiswa dan panduan aktivasi akun LMS akan dikirim melalui email.'],
            ['pendaftaran', 'Apakah bisa pindah kuliah dari kampus lain?', 'Bisa. Mahasiswa pindahan dapat mengajukan pengakuan kredit semester (transfer kredit) dengan melampirkan transkrip resmi dari perguruan tinggi asal. Jumlah mata kuliah yang diakui maksimal 40 SKS setelah melalui penilaian kurikulum.'],
            ['perkuliahan-daring', 'Bagaimana cara mengikuti perkuliahan daring?', 'Seluruh perkuliahan berlangsung di LMS. Setiap minggu Anda mengunduh materi, mengikuti diskusi terarah bersama tutor, mengerjakan tugas, dan bila terjadwal mengikuti sesi kelas langsung melalui konferensi video. Rekaman sesi selalu tersedia untuk ditonton ulang.'],
            ['perkuliahan-daring', 'Apa yang harus dilakukan jika ketinggalan tugas?', 'Mahasiswa dapat mengajukan perpanjangan tenggat melalui tutor kelas sebelum tenggat berakhir, dengan alasan yang jelas (misalnya kendala jaringan). Tugas yang dikumpulkan terlambat tanpa pemberitahuan dapat mengurangi nilai sesuai ketentuan mata kuliah.'],
            ['perkuliahan-daring', 'Apakah ada batas waktu belajar setiap hari?', 'Tidak ada jam belajar tetap. Anda bebas mengatur waktu belajar, selama seluruh tugas, kuis, dan diskusi mingguan diselesaikan sesuai tenggat yang ditetapkan tutor. Konsistensi mingguan sangat disarankan agar tidak tertinggal materi.'],
            ['perkuliahan-daring', 'Bagaimana cara menghubungi tutor?', 'Tutor dapat dihubungi melalui forum diskusi mata kuliah atau pesan pribadi di LMS pada jam layanan yang tercantum di halaman kelas. Untuk hal mendesak administratif, gunakan Pusat Bantuan pada portal ini.'],
            ['ujian', 'Apa saja jenis ujian di UJ Nusantara?', 'Ada tiga jenis: kuis dan tugas pada LMS selama semester, Ujian Tengah Semester yang dapat dilakukan dari rumah dengan pengawasan, serta Ujian Akhir Semester berbasis komputer di pusat ujian daerah atau secara daring terproktor sesuai kebijakan program studi.'],
            ['ujian', 'Bagaimana jika berhalangan mengikuti ujian?', 'Mahasiswa yang berhalangan karena sakit, tugas kedinasan, atau keadaan darurat dapat mengajukan ujian susulan dengan melampirkan bukti pendukung maksimal 7 hari setelah jadwal ujian melalui portal akademik.'],
            ['ujian', 'Kapan hasil ujian diumumkan?', 'Nilai kuis dan tugas tampil bertahap di LMS. Nilai UTS dan UAS diterbitkan setelah proses penilaian dan moderasi selesai, umumnya 2–3 minggu setelah ujian berlangsung, dan dapat dilihat pada portal akademik.'],
            ['ujian', 'Apakah ujian daring diawasi kamera?', 'Ya, untuk UTS dan UAS mahasiswa wajib menyalakan kamera selama ujian. Sistem memeriksa identitas, memantau layar, dan mencatat aktivitas mencurigakan. Pelanggaran dapat berujung pembatalan nilai mata kuliah.'],
            ['pembayaran', 'Berapa biaya pendidikan per semester?', 'Biaya SPP bervariasi per program studi dan jumlah SKS yang diambil, berkisar Rp1.800.000–Rp3.200.000 per semester. Rincian tagihan per mahasiswa selalu tampil pada portal akademik sebelum masa pembayaran dibuka.'],
            ['pembayaran', 'Bagaimana cara membayar SPP?', 'Pembayaran dilakukan melalui virtual account bank mitra, gerai retail, atau e-wallet dengan nomor tagihan pada portal akademik. Simpan bukti pembayaran; verifikasi biasanya masuk otomatis maksimal 1×24 jam pada hari kerja.'],
            ['pembayaran', 'Apa yang terjadi jika terlambat membayar SPP?', 'Keterlambatan sampai batas akhir yang diumumkan tetap dapat dilunasi, tetapi registrasi mata kuliah ditutup otomatis. Mahasiswa yang tidak membayar satu semester penuh dapat mengajukan cuti akademik agar status kemahasiswaan tetap aktif.'],
            ['pembayaran', 'Apakah tersedia beasiswa atau keringanan biaya?', 'Tersedia beasiswa prestasi, beasiswa afirmasi daerah 3T, dan keringanan bagi mahasiswa terdampak bencana. Informasi dan tenggat pengajuan diumumkan pada halaman Pengumuman setiap awal tahun akademik.'],
        ];

        $faqs = [];
        foreach ($items as $i => [$category, $question, $answer]) {
            $faqs[] = [
                'category' => $category,
                'question' => $question,
                'slug' => self::slugify($question),
                'answer' => $answer,
                'is_published' => true,
                'sort_order' => $i + 1,
            ];
        }

        return $faqs;
    }

    public static function findFaq(string $slug): ?array
    {
        foreach (self::faqs() as $faq) {
            if ($faq['slug'] === $slug && $faq['is_published']) {
                return $faq;
            }
        }

        return null;
    }

    public static function categoryBySlug(string $slug): ?array
    {
        foreach (self::faqCategories() as $category) {
            if ($category['slug'] === $slug) {
                return $category;
            }
        }

        return null;
    }

    public static function categoryName(string $slug): string
    {
        return self::categoryBySlug($slug)['name'] ?? $slug;
    }

    public static function slugify(string $text): string
    {
        $text = mb_strtolower($text);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? $text;

        return trim($text, '-');
    }
}
