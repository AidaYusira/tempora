<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Tempora</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        h1, h2, h3, .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="flex h-screen overflow-hidden bg-gray-50">

    <!-- SIDEBAR ADMIN -->
    <aside class="w-64 bg-[#1b263b] text-white flex flex-col shadow-2xl z-20">
        <div class="h-20 flex items-center justify-center border-b border-gray-700">
            <a href="/admin/dashboard" class="flex items-center gap-2">
                <svg class="w-8 h-8 text-[#b48c4b]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v6h-2zm0 8h2v2h-2z"/></svg>
                <span class="text-xl font-serif font-bold tracking-wider">Tempora Admin</span>
            </a>
        </div>

        <nav class="flex-1 py-6 px-4 space-y-2 overflow-y-auto">
            <!-- Menu Dashboard -->
            <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->is('admin/dashboard') ? 'bg-[#b48c4b] text-white' : 'text-gray-300 hover:bg-white/10' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Dashboard
            </a>
            
            <!-- Menu Kelola Tokoh -->
            <a href="/admin/figures" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->is('admin/figures*') ? 'bg-[#b48c4b] text-white' : 'text-gray-300 hover:bg-white/10' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Kelola Tokoh
            </a>

            <!-- Menu Kelola Budaya -->
            <a href="/admin/cultures" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->is('admin/cultures*') ? 'bg-[#b48c4b] text-white' : 'text-gray-300 hover:bg-white/10' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                Kelola Budaya
            </a>
        </nav>

        <!-- Tombol Kembali ke Web -->
        <div class="p-4 border-t border-gray-700">
            <a href="/" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-white/10 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Web
            </a>
        </div>
    </aside>

    <!-- AREA KONTEN -->
    <main class="flex-1 flex flex-col h-full overflow-hidden">
        <!-- Topbar Admin -->
        <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-8 shrink-0">
            <h2 class="text-2xl font-serif font-bold text-navy">@yield('header_title', 'Dashboard')</h2>
            
            <div class="flex items-center gap-4">
                <span class="text-sm font-medium text-gray-600">Halo, {{ Auth::user()->name }}</span>
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="text-sm font-semibold text-red-600 hover:text-red-800 transition">Logout</button>
                </form>
            </div>
        </header>

        <!-- Area Gulir Konten -->
        <div class="flex-1 overflow-y-auto p-8">
            @yield('content')
        </div>
    </main>

</body>
</html>