@extends('layouts.app')

@section('content')
<!-- HERO SECTION -->
<div class="relative bg-[#1b263b] overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1596402184320-417e7178b2cd?q=80&w=2000&auto=format&fit=crop" alt="Candi" class="w-full h-full object-cover opacity-40">
        <div class="absolute inset-0 bg-gradient-to-r from-[#1b263b] via-[#1b263b]/80 to-transparent"></div>
    </div>

    <div class="relative container mx-auto px-8 py-32 max-w-6xl z-10">
        <h1 class="text-5xl md:text-6xl font-serif font-bold text-white mb-6 leading-tight">
            Explore Every Era.
        </h1>
        <p class="text-lg text-gray-300 mb-10 max-w-xl leading-relaxed">
            Jelajahi sejarah dan budaya dunia melalui pengalaman belajar yang interaktif.
        </p>
        
        <!-- FORM PENCARIAN -->
        <form action="/" method="GET" class="relative max-w-xl">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari peristiwa, tokoh, atau budaya..." class="w-full bg-white/10 backdrop-blur-md border border-white/20 text-white placeholder-gray-300 px-6 py-4 rounded-full focus:outline-none focus:border-[#b48c4b] transition">
            <button type="submit" class="absolute right-2 top-2 bg-[#b48c4b] text-white p-2.5 rounded-full hover:bg-[#9a763d] transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </button>
        </form>

        <!-- HASIL PENCARIAN (Muncul jika ada input) -->
        @if(request('q'))
        <div class="mt-8 max-w-xl bg-white rounded-2xl p-6 shadow-2xl text-gray-800 relative z-20">
            <h3 class="font-bold text-lg mb-4 border-b pb-2">Hasil Pencarian untuk: "{{ request('q') }}"</h3>
            
            @if(isset($figures) && count($figures) > 0)
                <div class="mb-4">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Tokoh Sejarah</p>
                    @foreach($figures as $fig)
                        <a href="/figures/{{ $fig->id }}" class="block p-2 hover:bg-gray-50 rounded-lg transition">
                            <span class="font-semibold text-navy">{{ $fig->name }}</span>
                            <span class="text-xs text-gray-500 block line-clamp-1">{{ $fig->description }}</span>
                        </a>
                    @endforeach
                </div>
            @endif

            @if(isset($cultures) && count($cultures) > 0)
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Budaya</p>
                    @foreach($cultures as $cult)
                        <a href="/cultures/{{ $cult->id }}" class="block p-2 hover:bg-gray-50 rounded-lg transition">
                            <span class="font-semibold text-navy">{{ $cult->name }}</span>
                            <span class="text-xs text-gray-500 block line-clamp-1">{{ $cult->description }}</span>
                        </a>
                    @endforeach
                </div>
            @endif

            @if((!isset($figures) || count($figures) == 0) && (!isset($cultures) || count($cultures) == 0))
                <p class="text-gray-500 text-sm">Tidak ada hasil yang ditemukan. Coba kata kunci lain.</p>
            @endif
        </div>
        @endif
    </div>
</div>

<!-- FITUR CARDS SECTION -->
<div class="container mx-auto px-8 -mt-16 relative z-10 max-w-6xl">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
        
        <a href="/timeline" class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 hover:-translate-y-2 transition duration-300 text-center flex flex-col items-center group">
            <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center text-[#b48c4b] mb-4 group-hover:bg-[#b48c4b] group-hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h3 class="font-serif font-bold text-navy mb-2">Interactive Timeline</h3>
            <p class="text-xs text-gray-500">Telusuri perjalanan sejarah dunia.</p>
        </a>

        <a href="/map" class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 hover:-translate-y-2 transition duration-300 text-center flex flex-col items-center group">
            <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center text-[#b48c4b] mb-4 group-hover:bg-[#b48c4b] group-hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>
            <h3 class="font-serif font-bold text-navy mb-2">Historical Map</h3>
            <p class="text-xs text-gray-500">Jelajahi lokasi bersejarah.</p>
        </a>

        <a href="/figures" class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 hover:-translate-y-2 transition duration-300 text-center flex flex-col items-center group">
            <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center text-[#b48c4b] mb-4 group-hover:bg-[#b48c4b] group-hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <h3 class="font-serif font-bold text-navy mb-2">Historical Figures</h3>
            <p class="text-xs text-gray-500">Kenali tokoh-tokoh penting.</p>
        </a>

        <a href="/cultures" class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 hover:-translate-y-2 transition duration-300 text-center flex flex-col items-center group">
            <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center text-[#b48c4b] mb-4 group-hover:bg-[#b48c4b] group-hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
            <h3 class="font-serif font-bold text-navy mb-2">Culture Explorer</h3>
            <p class="text-xs text-gray-500">Temukan kekayaan budaya.</p>
        </a>

        <a href="/quiz" class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 hover:-translate-y-2 transition duration-300 text-center flex flex-col items-center group">
            <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center text-[#b48c4b] mb-4 group-hover:bg-[#b48c4b] group-hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h3 class="font-serif font-bold text-navy mb-2">History Quiz</h3>
            <p class="text-xs text-gray-500">Uji pengetahuanmu.</p>
        </a>

    </div>
</div>

<!-- SECTION PERJALANAN SEJARAH -->
<div class="container mx-auto px-8 py-24 max-w-6xl">
    <div class="bg-[#1b263b] rounded-3xl overflow-hidden flex flex-col md:flex-row relative">
        <!-- Teks Kiri -->
        <div class="p-12 md:w-1/2 flex flex-col justify-center relative z-10">
            <h2 class="text-4xl font-serif font-bold text-white mb-6 leading-tight">
                Perjalanan Sejarah<br>Dalam Satu Platform
            </h2>
            <p class="text-gray-300 mb-8 leading-relaxed">
                Dari peradaban kuno hingga masa modern, semua ada di sini untukmu!
            </p>
            <div>
                <a href="/timeline" class="inline-flex items-center gap-2 bg-[#b48c4b] text-white px-8 py-3 rounded-full font-semibold hover:bg-[#9a763d] transition">
                    Mulai Eksplorasi
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>
        
        <!-- Gambar Kanan (Peta & Kompas) -->
        <div class="md:w-1/2 relative min-h-[300px]">
            <div class="absolute inset-0 bg-gradient-to-r from-[#1b263b] to-transparent z-10"></div>
            <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?q=80&w=1000&auto=format&fit=crop" 
                 alt="Peta Kuno dan Kompas" 
                 class="w-full h-full object-cover">
        </div>
    </div>
</div>
@endsection