<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Portal resmi Universitas Jarak Jauh Nusantara (fiktif) — profil, program studi, berita, pengumuman, dan Pusat Bantuan.')">
    <title>@yield('title', 'Universitas Jarak Jauh Nusantara') — UJ Nusantara</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface font-sans text-ink antialiased">

    <x-navbar />

    <main>
        @yield('content')
    </main>

    <x-footer />

</body>
</html>
