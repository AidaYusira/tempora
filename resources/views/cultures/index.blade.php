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
                <span class="text-[#5c4033] font-semibold tracking-widest text-sm uppercase">Kekayaan Nusantara</span>
            </div>
            
            <h1 class="text-5xl md:text-6xl font-serif font-bold text-[#1b263b] mb-6 leading-tight drop-shadow-sm">
                Culture Explorer
            </h1>
            <p class="text-lg text-[#4a3b2c] leading-relaxed font-medium">
                Kenali dan lestarikan kekayaan budaya Indonesia, mulai dari pakaian adat, tarian, makanan khas, hingga tradisi yang mendunia.
            </p>
        </div>
    </div>
</div>

<!-- KONTEN UTAMA (Background Coklat Soft) -->
<div class="bg-[#d4c3b3] min-h-screen py-12">
    <div class="container mx-auto px-8 max-w-6xl">
        
        <!-- Tab Filter -->
        <div class="flex flex-wrap gap-3 mb-10 border-b border-[#b8a590] pb-6" id="filter-buttons" data-aos="fade-up">
            <button data-filter="all" class="filter-btn active bg-[#1b263b] text-white px-5 py-2.5 rounded-full text-sm font-bold shadow-md transition">Semua Budaya</button>
            @foreach($categories as $category)
                <button data-filter="{{ $category }}" class="filter-btn bg-white/50 border border-[#b8a590] text-[#4a3b2c] hover:border-[#1b263b] hover:text-[#1b263b] px-5 py-2.5 rounded-full text-sm font-semibold transition">
                    {{ $category }}
                </button>
            @endforeach
        </div>

        <!-- Grid Card Budaya (Putih Bersih) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="culture-grid">
            @foreach($cultures as $culture)
            <!-- ANIMASI AOS DITAMBAHKAN DI SINI -->
            <div data-aos="fade-up" data-aos-delay="{{ $loop->index % 3 * 100 }}" class="culture-card bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden hover:shadow-2xl hover:-translate-y-2 transition duration-300 group flex flex-col" data-category="{{ $culture->type }}">
                
                <!-- Gambar Budaya -->
                <div class="h-56 overflow-hidden relative bg-gray-100">
                    <img src="{{ $culture->foto }}" 
                         alt="{{ $culture->name }}" 
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    
                    <!-- Label Kategori -->
                    <div class="absolute top-4 left-4 bg-[#b48c4b] text-white px-3 py-1 rounded-full text-xs font-bold shadow-md">
                        {{ $culture->type }}
                    </div>
                </div>

                <!-- Teks Konten -->
                <div class="p-6 flex flex-col flex-grow">
                    <div class="flex justify-between items-start mb-2">
                        <h2 class="text-2xl font-serif font-bold text-[#1b263b] group-hover:text-[#b48c4b] transition">{{ $culture->name }}</h2>
                    </div>
                    
                    <p class="text-xs text-[#b48c4b] font-bold mb-3 flex items-center gap-1 uppercase tracking-wider">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        {{ $culture->region }}
                    </p>
                    
                    <div class="w-full h-[1px] bg-gray-100 mb-4"></div>

                    <p class="text-gray-600 text-sm leading-relaxed line-clamp-3 mb-6 flex-grow text-justify">
                        {{ $culture->description }}
                    </p>
                    
                    <!-- Tombol Baca Detail (Navy Solid) -->
                    <div class="mt-auto pt-4 border-t border-gray-50">
                        <a href="{{ route('cultures.show', $culture->id) }}" class="inline-flex items-center justify-between w-full text-sm font-bold text-white bg-[#1b263b] hover:bg-[#b48c4b] px-4 py-3 rounded-lg transition-colors duration-300 shadow-md">
                            <span>Baca Detail</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>

            </div>
            @endforeach
        </div>

    </div>
</div>

<!-- Script Filter -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const cards = document.querySelectorAll('.culture-card');

        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Reset gaya tombol
                filterButtons.forEach(btn => {
                    btn.classList.remove('bg-[#1b263b]', 'text-white', 'border-[#1b263b]', 'shadow-md');
                    btn.classList.add('bg-white/50', 'text-[#4a3b2c]', 'border-[#b8a590]');
                });
                
                // Gaya tombol aktif
                this.classList.remove('bg-white/50', 'text-[#4a3b2c]', 'border-[#b8a590]');
                this.classList.add('bg-[#1b263b]', 'text-white', 'border-[#1b263b]', 'shadow-md');

                // Logika Filter
                const filterValue = this.getAttribute('data-filter');
                cards.forEach(card => {
                    if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
                        card.style.display = 'flex';
                        // Animasi fade in
                        card.classList.remove('animate-fade-in');
                        void card.offsetWidth; // trigger reflow
                        card.classList.add('animate-fade-in');
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    });
</script>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fadeIn 0.4s ease-out forwards;
    }
</style>
@endsection