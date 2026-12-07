<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Tempora</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-[#fcfaf6] min-h-screen">

    <div class="flex flex-col lg:flex-row min-h-screen">
        <!-- Sisi Kiri: Gambar (Fixed Height di Mobile, Full Height di Desktop) -->
        <div class="hidden lg:flex lg:w-1/2 relative bg-[#1b263b]">
            <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?q=80&w=2000&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover opacity-60" alt="Peta">
            <div class="absolute inset-0 bg-gradient-to-t from-[#1b263b] via-[#1b263b]/50 to-transparent"></div>
            <div class="relative z-10 p-16 flex flex-col justify-end h-full text-white">
                <h1 class="text-5xl font-serif font-bold mb-4">Jadilah Penjelajah.</h1>
                <p class="text-lg text-gray-300 max-w-md">Daftarkan dirimu dan mulai kumpulkan pengetahuan sejarah serta budaya sebanyak mungkin.</p>
            </div>
        </div>

        <!-- Sisi Kanan: Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 lg:p-12 relative bg-[#fcfaf6]">
            <div class="w-full max-w-md bg-white p-8 md:p-10 rounded-3xl shadow-xl border border-gray-100">
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-serif font-bold text-navy mb-2">Buat Akun Baru</h2>
                    <p class="text-gray-500 text-sm">Bergabunglah dengan ribuan pelajar lainnya.</p>
                </div>

                @if($errors->any())
                    <div class="bg-red-50 text-red-500 text-sm p-4 rounded-xl mb-6">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/register" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#b48c4b] focus:border-[#b48c4b] transition outline-none" placeholder="Nama kamu...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#b48c4b] focus:border-[#b48c4b] transition outline-none" placeholder="Email aktif...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" name="password" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#b48c4b] focus:border-[#b48c4b] transition outline-none" placeholder="Minimal 6 karakter...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#b48c4b] focus:border-[#b48c4b] transition outline-none" placeholder="Ulangi password...">
                    </div>
                    <button type="submit" class="w-full bg-[#b48c4b] text-white font-semibold py-3.5 rounded-xl hover:bg-[#9a763d] transition shadow-md mt-4">
                        Daftar & Mulai Eksplorasi
                    </button>
                </form>

                <div class="mt-6 text-center text-sm text-gray-500">
                    Sudah punya akun? <a href="/login" class="text-navy font-semibold hover:underline">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>