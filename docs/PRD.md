# PRD Portal Institusi Universitas Jarak Jauh Nusantara (fiktif)

## 1. Latar belakang dan tujuan
Portal profil resmi kampus pembelajaran jarak jauh sebagai pusat informasi, yang kontennya dikelola admin. Karena mahasiswa tidak datang ke kampus, portal menyediakan Pusat Bantuan berupa FAQ berkategori.

## 2. Pengguna
- Pengunjung: calon mahasiswa, mahasiswa, orang tua, mitra
- Editor: mengelola berita, pengumuman, dan FAQ
- Admin: mengelola seluruh konten dan pengguna

## 3. Fitur publik
- Beranda: hero, sambutan pimpinan, 3 berita terbaru, 3 pengumuman terbaru, ajakan ke Pusat Bantuan
- Profil (visi-misi), program studi, fasilitas
- Daftar, detail, dan pencarian berita; daftar dan detail pengumuman
- Pusat Bantuan (/bantuan): daftar kategori, pencarian, filter kategori, accordion jawaban, paginasi 10, detail FAQ (/bantuan/{slug})
- Footer: identitas kampus dan kontak (fiktif)

## 4. Fitur admin
Login, dashboard, CRUD: hero, sambutan, visi-misi, berita, pengumuman, program studi, fasilitas, kategori FAQ, FAQ, pengguna.

## 5. Hak akses
Admin: semua modul. Editor: hanya berita, pengumuman, kategori FAQ, dan FAQ (modul lain 403).

## 6. Data
- users (role: admin|editor)
- news (title, slug unik, excerpt, body, image_path, published_at, user_id)
- announcements (title, slug unik, body, published_at, user_id)
- pages (key unik: hero, sambutan, visi_misi; title, body, image_path)
- study_programs (name, slug, level, description, image_path)
- facilities (name, slug, description, image_path)
- faq_categories (name, slug unik, description, sort_order)
- faqs (faq_category_id, question, slug unik, answer, is_published, sort_order)

Data awal: 2 akun, 6 berita, 4 pengumuman, 5 program studi, 4 fasilitas, isi hero, sambutan, dan visi-misi, 4 kategori FAQ (Pendaftaran, Perkuliahan Daring, Ujian, Pembayaran), 16 FAQ. Teks bahasa Indonesia yang wajar.

## 7. Kebutuhan non-fungsional
Responsif, validasi di server, CSRF, hash password, paginasi, slug unik, gambar maksimal 2 MB.

## 8. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal). Kode harus portabel ke PostgreSQL: pakai Eloquent, hindari SQL khusus MySQL. Online: Supabase dan Vercel.

## 9. Di luar lingkup
PMB online, SIAKAD, e-learning, pembayaran, tiket bantuan, chat.

## 10. Kriteria selesai
- Konten yang disimpan admin tampil di halaman publik
- Editor ditolak (403) saat membuka manajemen pengguna
- Tampilan rapi pada lebar 360 px dan 1366 px
- Minimal 5 feature test lulus

### Fitur khas: Pusat Bantuan
- Mencari kata yang ada di pertanyaan atau jawaban menampilkan FAQ terkait
- Memilih kategori hanya menampilkan FAQ kategori itu
- FAQ draf tidak tampil di publik (detailnya 404)
- Kategori yang masih berisi FAQ tidak bisa dihapus dan muncul pesan
- Pencarian tanpa hasil menampilkan "Pertanyaan tidak ditemukan"
