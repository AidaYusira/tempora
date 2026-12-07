<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tempora - Explore Every Era</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- LIBRARY AOS (ANIMASI SCROLL) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #fcfaf6; }
        h1, h2, h3, .font-serif { font-family: 'Playfair Display', serif; }
        .text-navy { color: #1b263b; }
        .bg-navy { background-color: #1b263b; }
        
        .dropdown-menu {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            transform: translateY(10px);
            opacity: 0;
            visibility: hidden;
        }
        .group:hover .dropdown-menu {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
        }
    </style>
</head>
<body class="text-gray-800 antialiased flex flex-col min-h-screen">

    <!-- NAVBAR -->
    <nav class="bg-[#fcfaf6]/90 backdrop-blur-md sticky top-0 z-50 border-b border-gray-200/50">
        <div class="container mx-auto px-6 md:px-8 py-4 flex items-center justify-between">
            
            <!-- Logo -->
            <a href="/" class="flex items-center gap-2 z-50 group">
                <svg class="w-9 h-9 text-[#b48c4b] group-hover:rotate-12 transition-transform duration-300" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v6h-2zm0 8h2v2h-2z"/></svg>
                <span class="text-2xl font-serif font-bold text-navy tracking-wider">Tempora</span>
            </a>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center gap-10 text-sm font-medium absolute left-1/2 -translate-x-1/2">
                <a href="/" class="relative group {{ request()->is('/') ? 'text-[#b48c4b]' : 'text-gray-600 hover:text-navy transition' }}">
                    Beranda
                    <span class="absolute -bottom-1 left-0 w-full h-[2px] bg-[#b48c4b] transition-transform duration-300 {{ request()->is('/') ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }}"></span>
                </a>
                
                <div class="relative group py-2">
                    <button class="flex items-center gap-1 text-gray-600 hover:text-navy transition focus:outline-none">
                        Eksplorasi
                        <svg class="w-4 h-4 transition-transform duration-300 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    
                    <div class="dropdown-menu absolute top-full left-0 w-56 bg-white border border-gray-100 rounded-2xl shadow-xl z-50 overflow-hidden mt-2">
                        <div class="p-2">
                            <a href="/timeline" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#fcfaf6] hover:text-[#b48c4b] transition"><div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>Timeline</a>
                            <a href="/map" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#fcfaf6] hover:text-[#b48c4b] transition"><div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg></div>Peta Sejarah</a>
                            <a href="/figures" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#fcfaf6] hover:text-[#b48c4b] transition"><div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg></div>Tokoh Sejarah</a>
                            <a href="/cultures" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#fcfaf6] hover:text-[#b48c4b] transition"><div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg></div>Budaya</a>
                            <a href="/quiz" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#fcfaf6] hover:text-[#b48c4b] transition"><div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>Kuis Sejarah</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ikon Kanan (Search & Profile/Login) -->
            <div class="hidden md:flex items-center gap-4">
                <button class="w-10 h-10 rounded-full flex items-center justify-center text-gray-600 hover:text-navy hover:bg-gray-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>

                @auth
                    <!-- DROPDOWN PROFIL -->
                    <div class="relative group py-2">
                        <button class="flex items-center gap-2 focus:outline-none">
                            <div class="w-10 h-10 rounded-full bg-navy text-white flex items-center justify-center font-bold text-sm border-2 border-[#b48c4b]">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <svg class="w-4 h-4 text-gray-500 group-hover:text-navy transition-transform duration-300 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        
                        <div class="dropdown-menu absolute top-full right-0 w-48 bg-white border border-gray-100 rounded-2xl shadow-xl z-50 overflow-hidden mt-2">
                            <div class="p-2">
                                <div class="px-4 py-3 border-b border-gray-100 mb-2">
                                    <p class="text-sm font-bold text-navy truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                                </div>
                                @if(Auth::user()->role === 'admin')
                                    <a href="/admin/dashboard" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-[#fcfaf6] hover:text-[#b48c4b] rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        Dashboard Admin
                                    </a>
                                @else
                                    <a href="/dashboard" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-[#fcfaf6] hover:text-[#b48c4b] rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                        Dashboard Siswa
                                    </a>
                                @endif
                                <form action="/logout" method="POST" class="mt-1">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Tombol Login -->
                    <a href="/login" class="px-6 py-2.5 text-sm font-semibold border-2 border-navy text-navy rounded-full hover:bg-navy hover:text-white transition duration-300">Masuk</a>
                @endauth
            </div>

            <!-- Tombol Hamburger (Mobile) -->
            <button id="mobile-menu-btn" class="md:hidden z-50 p-2 text-navy focus:outline-none">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path id="menu-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>

        <!-- MENU MOBILE DENGAN DESAIN GRID KOTAK -->
        <div id="mobile-menu" class="hidden md:hidden bg-[#fcfaf6] border-t border-gray-200 absolute w-full left-0 shadow-2xl max-h-[calc(100vh-80px)] overflow-y-auto">
            <div class="px-6 py-6 pb-24">
                
                <!-- Menu Beranda -->
                <a href="/" class="flex items-center gap-3 w-full bg-white px-4 py-3 rounded-xl border border-gray-200 mb-6 hover:border-[#b48c4b] transition">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span class="font-bold text-navy">Beranda</span>
                </a>

                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Eksplorasi</div>

                <!-- Grid Menu -->
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <a href="/timeline" class="flex flex-col items-center justify-center p-4 bg-white rounded-2xl border-2 border-transparent hover:border-[#b48c4b] shadow-sm transition group">
                        <div class="w-14 h-14 rounded-full bg-[#fcfaf6] flex items-center justify-center mb-3 group-hover:bg-[#b48c4b] transition">
                            <svg class="w-6 h-6 text-[#b48c4b] group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="font-bold text-navy text-sm text-center">Timeline</span>
                    </a>

                    <a href="/map" class="flex flex-col items-center justify-center p-4 bg-white rounded-2xl border-2 border-transparent hover:border-[#b48c4b] shadow-sm transition group">
                        <div class="w-14 h-14 rounded-full bg-[#fcfaf6] flex items-center justify-center mb-3 group-hover:bg-[#b48c4b] transition">
                            <svg class="w-6 h-6 text-[#b48c4b] group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <span class="font-bold text-navy text-sm text-center">Peta</span>
                    </a>

                    <a href="/figures" class="flex flex-col items-center justify-center p-4 bg-white rounded-2xl border-2 border-transparent hover:border-[#b48c4b] shadow-sm transition group">
                        <div class="w-14 h-14 rounded-full bg-[#fcfaf6] flex items-center justify-center mb-3 group-hover:bg-[#b48c4b] transition">
                            <svg class="w-6 h-6 text-[#b48c4b] group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <span class="font-bold text-navy text-sm text-center">Tokoh</span>
                    </a>

                    <a href="/cultures" class="flex flex-col items-center justify-center p-4 bg-white rounded-2xl border-2 border-transparent hover:border-[#b48c4b] shadow-sm transition group">
                        <div class="w-14 h-14 rounded-full bg-[#fcfaf6] flex items-center justify-center mb-3 group-hover:bg-[#b48c4b] transition">
                            <svg class="w-6 h-6 text-[#b48c4b] group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <span class="font-bold text-navy text-sm text-center">Budaya</span>
                    </a>

                    <a href="/quiz" class="col-span-2 flex items-center justify-between p-4 bg-[#1b263b] rounded-2xl shadow-sm transition hover:bg-gray-800">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center">
                                <svg class="w-6 h-6 text-[#b48c4b]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <span class="block font-bold text-white text-sm">History Quiz</span>
                                <span class="block text-[10px] text-gray-400">Uji pengetahuanmu</span>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>

                <!-- Auth -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <a href="/admin/dashboard" class="block w-full py-3 text-center bg-[#b48c4b] text-white rounded-xl font-bold hover:bg-[#9a763d] transition mb-3">Ke Dashboard Admin</a>
                        @else
                            <a href="/dashboard" class="block w-full py-3 text-center bg-[#1b263b] text-white rounded-xl font-bold hover:bg-gray-800 transition mb-3">Ke Dashboard Siswa</a>
                        @endif
                        <form action="/logout" method="POST">
                            @csrf
                            <button type="submit" class="block w-full py-3 text-center bg-red-50 text-red-600 rounded-xl font-bold hover:bg-red-100 transition">Logout</button>
                        </form>
                    @else
                        <a href="/login" class="block w-full py-3 text-center bg-[#1b263b] text-white rounded-xl font-bold hover:bg-gray-800 transition">Masuk ke Akun</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main class="flex-grow">
        @yield('content')
    </main>

        <!-- FOOTER (Disederhanakan) -->
    <footer class="bg-[#1b263b] text-white pt-16 pb-8 shrink-0 relative overflow-hidden mt-auto">
        <!-- Garis Gradien Emas di Atas -->
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-[#b48c4b] to-transparent"></div>
        
        <div class="container mx-auto px-6 max-w-4xl text-center">
            <!-- Logo & Nama -->
            <a href="/" class="inline-flex items-center gap-3 mb-6 group justify-center">
                <svg class="w-10 h-10 text-[#b48c4b] group-hover:rotate-12 transition-transform duration-300" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v6h-2zm0 8h2v2h-2z"/></svg>
                <span class="text-3xl font-serif font-bold tracking-wider text-white">Tempora</span>
            </a>
            
            <!-- Deskripsi Singkat -->
            <p class="text-gray-400 leading-relaxed mb-8 max-w-lg mx-auto text-sm">
                Platform edukasi interaktif untuk menjelajahi sejarah dan kekayaan budaya Nusantara dari masa ke masa. <em>Explore Every Era.</em>
            </p>
            
            <!-- Garis Pembatas -->
            <div class="w-full h-[1px] bg-gray-700/50 mb-6"></div>
            
            <!-- Copyright -->
            <div class="text-xs text-gray-500">
                &copy; {{ date('Y') }} Tempora. Hak Cipta Dilindungi. Dibuat dengan 🖤 untuk Pendidikan Indonesia.
            </div>
        </div>
    </footer>


    <!-- Script untuk Hamburger Menu -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            const icon = document.getElementById('menu-icon');

            btn.addEventListener('click', function() {
                menu.classList.toggle('hidden');
                if (menu.classList.contains('hidden')) {
                    icon.setAttribute('d', 'M4 6h16M4 12h16M4 18h16');
                } else {
                    icon.setAttribute('d', 'M6 18L18 6M6 6l12 12');
                }
            });
        });
    </script>

    <!-- SCRIPT AOS UNTUK ANIMASI SCROLL -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800, // Durasi animasi (ms)
            once: true,    // Animasi hanya jalan sekali
            offset: 100,   // Jarak mulai animasi sebelum elemen terlihat
        });
    </script>
</body>
</html>