@extends('layouts.app')

@section('content')
<!-- HERO SECTION (Coklat Soft & Gambar Candi) -->
<div class="relative bg-[#d4c3b3] overflow-hidden border-b border-[#b8a590]">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1596402184320-417e7178b2cd?q=80&w=2000&auto=format&fit=crop" alt="Candi" class="w-full h-full object-cover opacity-30 mix-blend-multiply">
        <div class="absolute inset-0 bg-gradient-to-r from-[#d4c3b3] via-[#d4c3b3]/80 to-transparent"></div>
    </div>

    <div class="relative container mx-auto px-8 py-20 max-w-6xl z-10">
        <div class="max-w-2xl" data-aos="fade-right">
            <div class="flex items-center gap-2 mb-4">
                <span class="w-12 h-[2px] bg-[#5c4033]"></span>
                <span class="text-[#5c4033] font-semibold tracking-widest text-sm uppercase">Tokoh Bangsa</span>
            </div>
            
            <h1 class="text-5xl md:text-6xl font-serif font-bold text-[#1b263b] mb-6 leading-tight drop-shadow-sm">
                Historical Figures
            </h1>
            <p class="text-lg text-[#4a3b2c] leading-relaxed font-medium">
                Kenali lebih dekat tokoh-tokoh penting yang telah mengukir sejarah dan memperjuangkan masa depan Nusantara.
            </p>
        </div>
    </div>
</div>

<!-- KONTEN UTAMA (Background Coklat Soft) -->
<div class="bg-[#d4c3b3] min-h-screen py-16">
    <div class="container mx-auto px-8 max-w-6xl">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($figures as $figure)
            <!-- ANIMASI AOS -->
            <div data-aos="fade-up" data-aos-delay="{{ $loop->index % 3 * 100 }}" class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden hover:shadow-2xl hover:-translate-y-2 transition duration-300 group flex flex-col">
                
                <div class="h-72 overflow-hidden relative bg-gray-100">
                    <img src="{{ $figure->foto }}" 
                         alt="{{ $figure->name }}" 
                         class="w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-110">
                         
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-[#1b263b] shadow-sm">
                        {{ $figure->region }}
                    </div>
                </div>

                <div class="p-6 flex flex-col flex-grow">
                    <h2 class="text-2xl font-serif font-bold text-[#1b263b] mb-1 group-hover:text-[#b48c4b] transition">{{ $figure->name }}</h2>
                    <p class="text-sm text-[#b48c4b] font-semibold mb-4">
                        {{ $figure->birth_year }} &ndash; {{ $figure->death_year }}
                    </p>
                    
                    <div class="w-full h-[1px] bg-gray-100 mb-4"></div>

                    <p class="text-gray-600 text-sm leading-relaxed mb-6 flex-grow line-clamp-3 text-justify">
                        {{ $figure->description }}
                    </p>
                    
                    <!-- Tombol Baca Biografi (Navy Solid) -->
                    <div class="mt-auto pt-4 border-t border-gray-50">
                        <a href="{{ route('figures.show', $figure->id) }}" class="inline-flex items-center justify-between w-full text-sm font-bold text-white bg-[#1b263b] hover:bg-[#b48c4b] px-4 py-3 rounded-lg transition-colors duration-300 shadow-md">
                            <span>Baca Biografi</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>

            </div>
            @endforeach
        </div>

    </div>
</div>
@endsection