---
name: "Nusantara Academic"
description: "Sistem desain resmi, modern, dan bersih untuk portal web Universitas Jarak Jauh Nusantara dengan dominasi hijau zamrud tua dan aksen terakota koral."
---

## Overview

**Nusantara Academic** adalah sistem desain untuk portal web resmi **Universitas Jarak Jauh Nusantara (UJJN)**, sebuah universitas pendidikan jarak jauh modern di Indonesia. Sistem ini dirancang untuk melayani calon mahasiswa, mahasiswa aktif, dosen, dan administrator kampus dengan antarmuka yang berwibawa, terstruktur, dan mudah diakses.

Gaya visualnya memadukan **Corporate / Modern** dengan sentuhan **Editorial** akademik: tata letak grid yang disiplin, ruang putih yang lega, tipografi yang tegas namun ramah dibaca, serta hierarki informasi yang jelas tanpa dekorasi berlebihan.

## Colors

Palet warna menggunakan **Hijau Zamrud Nusantara (`#0D4A3E`)** sebagai warna utama yang melambangkan pertumbuhan intelektual, ketenangan akademik, dan modernitas, dipadukan dengan **Terakota Koral (`#CD4C2E` / `#FF9B82`)** sebagai aksen hangat yang hidup untuk penekanan tombol utama, lencana akreditasi, dan penanda aktif.

- **Primary (`#0D4A3E`):** Digunakan untuk bilah navigasi utama, tajuk hero, tombol aksi utama, dan sidebar admin.
- **Secondary / Accent (`#FF9B82` & `#CD4C2E`):** Digunakan secara terukur untuk tombol ajakan bertindak (CTA) di atas latar hijau zamrud, garis aksen tipis, serta lencana kategori atau status penting.
- **Surface & Neutral:** Latar belakang terang `#F8FAF7` dan kartu putih bersih `#FFFFFF` dengan garis tepi halus `#BFC9C4` menjaga keterbacaan tinggi untuk daftar berita, FAQ, dan tabel admin.

```yaml
colors:
  accent-gold: "#CD4C2E"
  accent-gold-bright: "#FF9B82"
  on-accent-gold: "#130200"
  success: "#146C2E"
  on-success: "#FFFFFF"
  success-container: "#E6F4EA"
  on-success-container: "#0D471E"
  warning: "#8C5D00"
  on-warning: "#FFFFFF"
  warning-container: "#FFF3CD"
  on-warning-container: "#402D00"
  light:
    primary: "#0D4A3E"
    on-primary: "#FFFFFF"
    primary-container: "#C3FDEB"
    on-primary-container: "#00201A"
    secondary: "#AB3418"
    on-secondary: "#FFFFFF"
    secondary-container: "#FF8B6F"
    on-secondary-container: "#3D0700"
    tertiary: "#155043"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#B5EEDD"
    on-tertiary-container: "#00201A"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#F8FAF7"
    on-background: "#191C1B"
    surface: "#F8FAF7"
    surface-dim: "#D9DAD8"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F2F4F1"
    surface-container: "#EDEEEC"
    surface-container-high: "#E7E9E6"
    surface-container-highest: "#E1E3E0"
    on-surface: "#191C1B"
    surface-variant: "#DBE5E0"
    on-surface-variant: "#404945"
    outline: "#707975"
    outline-variant: "#BFC9C4"
    inverse-surface: "#2E3130"
    inverse-on-surface: "#F0F1EF"
    inverse-primary: "#9AD2C1"
  dark:
    primary: "#9AD2C1"
    on-primary: "#00382E"
    primary-container: "#0D4A3E"
    on-primary-container: "#C3FDEB"
    secondary: "#FFB4A3"
    on-secondary: "#621100"
    secondary-container: "#8A1C01"
    on-secondary-container: "#FFDAD2"
    tertiary: "#7FB6A7"
    on-tertiary: "#00201A"
    tertiary-container: "#155043"
    on-tertiary-container: "#B5EEDD"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#111413"
    on-background: "#E1E3E0"
    surface: "#111413"
    surface-dim: "#111413"
    surface-bright: "#373A38"
    surface-container-lowest: "#0C0F0E"
    surface-container-low: "#191C1B"
    surface-container: "#1D201F"
    surface-container-high: "#282B29"
    surface-container-highest: "#323534"
    on-surface: "#E1E3E0"
    surface-variant: "#404945"
    on-surface-variant: "#BFC9C4"
    outline: "#8A938F"
    outline-variant: "#404945"
    inverse-surface: "#E1E3E0"
    inverse-on-surface: "#2E3130"
    inverse-primary: "#31685B"
```

## Typography

Sistem tipografi memadukan **Bitter** untuk judul utama dan editorial guna menghadirkan wibawa institusi pendidikan tinggi, dengan **Instrument Sans** untuk teks antarmuka, paragraf berita, navigasi, dan tabel data agar tetap bersih serta mudah dipindai. **Spline Sans Mono** digunakan untuk kode mata kuliah, NIM, tanggal numerik, dan statistik.

```yaml
typography:
  display-lg:
    fontFamily: "Bitter"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Bitter"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  display-md:
    fontFamily: "Bitter"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.25px
  display-md-mobile:
    fontFamily: "Bitter"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: 0px
  headline-lg:
    fontFamily: "Bitter"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 36px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Bitter"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 30px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Instrument Sans"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0.1px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.4px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 14px
    letterSpacing: 0.4px
  mono-md:
    fontFamily: "Spline Sans Mono"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Portal publik menggunakan **Fixed-Max-Width Grid (maksimal 1240px)** dengan 12 kolom pada layar desktop (`1280px` ke atas) dan jarak antar kolom `24px`. Halaman admin menggunakan **Sidebar Tetap (`260px`)** di sisi kiri dan area konten utama yang fleksibel di sisi kanan. Skala spasi berbasis kelipatan `4px` / `8px` menjaga ritme visual yang rapi antar komponen dan antar bagian halaman.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 32px
```

## Elevation & Depth

Hierarki kedalaman mengandalkan **lapisan tonal permukaan** (`surface` → `surface-container-low` → `surface-container-lowest`) yang dipadukan dengan **garis tepi kontras rendah** (`1px solid outline-variant`) untuk kartu berita, panel FAQ, dan tabel admin. Bayangan lembut (`shadow-sm` / `shadow-md`) hanya digunakan pada elemen mengambang seperti bilah pencarian utama di Pusat Bantuan, kartu login, atau dropdown. Tidak menggunakan efek glassmorphism atau blur latar belakang.

## Shapes

Bahasa bentuk bersifat **tegas namun ramah**: sudut membulat sedang (`8px` hingga `12px`) pada kartu, kolom input, dan kontainer tabel, serta sudut `6px` pada tombol untuk mencerminkan kerapian institusi akademik. Lencana kategori dan tag menggunakan bentuk pil penuh (`9999px`).

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 20px
  full: 9999px
```

## Motion & Micro-interaction

Gerakan bersifat cepat, fungsional, dan tidak mencolok. Perubahan status tombol, tab kategori, dan baris tabel merespons dalam `120ms`, sementara pembukaan panel accordion FAQ atau modal form berdurasi `220ms` dengan kurva perlambatan yang halus. Tidak ada animasi berulang yang mengalihkan fokus dari konten akademik.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada bicara:** Resmi, informatif, dan membantu — seperti staf akademik universitas yang profesional dan ramah. Menghindari bahasa pemasaran yang berlebihan atau slang.
- **Kapitalisasi:** Menggunakan *Title Case* untuk nama menu navigasi, judul program studi, dan judul bagian utama; menggunakan *Sentence case* untuk paragraf, pertanyaan FAQ, dan label kolom formulir.
- **Label aksi:** Selalu menggunakan kata kerja yang jelas dan spesifik, misalnya `"Masuk ke Portal"`, `"Simpan Berita"`, `"Tambah FAQ Baru"`, `"Baca Selengkapnya"`.
- **Format angka dan tanggal:** Tanggal menggunakan format Indonesia standar (`24 Desember 2026`), angka statistik menggunakan pemisah titik ribuan (`18.450 Mahasiswa`), dan angka dalam tabel menggunakan `tabular-nums`.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Accordion** → `@components/accordion.html` — `accordion-single`, `accordion-group`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
