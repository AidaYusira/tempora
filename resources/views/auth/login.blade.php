<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Tempora</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-[#fcfaf6] h-screen flex overflow-hidden">

    <!-- Sisi Kiri: Gambar -->
    <div class="hidden lg:flex w-1/2 relative bg-[#1b263b]">
        <img src="https://images.unsplash.com/photo-1596402184320-417e7178b2cd?q=80&w=2000&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover opacity-60" alt="Candi">
        <div class="absolute inset-0 bg-gradient-to-t from-[#1b263b] to-transparent"></div>
        <div class="relative z-10 p-16 flex flex-col justify-end h-full text-white">
            <h1 class="text-5xl font-serif font-bold mb-4">Explore Every Era.</h1>
            <p class="text-lg text-gray-300 max-w-md">Jelajahi masa lalu, pahami masa kini, dan temukan kekayaan sejarah Nusantara dalam satu platform.</p>
        </div>
    </div>

    <!-- Sisi Kanan: Form -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 relative">
        <a href="/" class="absolute top-8 left-8 flex items-center gap-2 text-navy font-bold text-xl hover:text-[#b48c4b] transition">
            &larr; Kembali ke Beranda
        </a>

        <div class="w-full max-w-md bg-white p-10 rounded-3xl shadow-xl border border-gray-100">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-serif font-bold text-navy mb-2">Selamat Datang</h2>
                <p class="text-gray-500 text-sm">Masuk untuk melanjutkan petualangan sejarahmu.</p>
            </div>

            @if($errors->any())
                <div class="bg-red-50 text-red-500 text-sm p-4 rounded-xl mb-6">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="/login" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#b48c4b] focus:border-[#b48c4b] transition outline-none" placeholder="Masukkan email...">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#b48c4b] focus:border-[#b48c4b] transition outline-none" placeholder="Masukkan password...">
                </div>
                <button type="submit" class="w-full bg-navy text-white font-semibold py-3.5 rounded-xl hover:bg-gray-800 transition shadow-md mt-4">
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-8 text-center text-sm text-gray-500">
                Belum punya akun? <a href="/register" class="text-[#b48c4b] font-semibold hover:underline">Daftar di sini</a>
            </div>
        </div>
    </div>
</body>
</html>