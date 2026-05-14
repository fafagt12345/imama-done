<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | IMAMA MAGETAN</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 text-dark overflow-x-hidden">
    <!-- Glassmorphism Navbar -->
    <nav x-data="{ open: false, scrolled: false }" 
         @scroll.window="scrolled = (window.pageYOffset > 20)"
         :class="scrolled ? 'bg-white/80 backdrop-blur-md shadow-sm border-b' : 'bg-transparent'"
         class="fixed w-full z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="font-bold text-2xl text-emerald-600">IMAMA</div>
                <div class="hidden md:flex space-x-8 font-medium">
                    <a href="/" class="hover:text-emerald-600 transition">Beranda</a>
                    <a href="/tentang" class="hover:text-emerald-600 transition">Tentang</a>
                    <a href="/kegiatan" class="hover:text-emerald-600 transition">Kegiatan</a>
                    <a href="/berita" class="hover:text-emerald-600 transition">Berita</a>
                    <a href="/kontak" class="px-5 py-2 bg-emerald-600 text-white rounded-full hover:bg-emerald-700 transition shadow-lg shadow-emerald-200">Hubungi Kami</a>
                </div>
                <!-- Hamburger Mobile -->
                <div class="md:hidden">
                    <button @click="open = !open" class="p-2"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg></button>
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <!-- Footer implementation here -->
</body>
</html>