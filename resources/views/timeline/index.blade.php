@extends('layouts.app')

@section('content')
<!-- BACKGROUND UTAMA -->
<div class="bg-[#fcfaf6] min-h-screen relative">
    <div class="container mx-auto px-6 py-12 max-w-7xl">
        
        <!-- Header Utama -->
        <div class="mb-10 flex flex-col md:flex-row justify-between items-end" data-aos="fade-down">
            <div>
                <h1 class="text-4xl md:text-5xl font-serif font-bold text-navy mb-2">Interactive Timeline</h1>
                <p class="text-gray-600">Telusuri urutan peristiwa sejarah dari berbagai zaman.</p>
            </div>
        </div>

        <!-- Layout Utama -->
        <div class="flex flex-col lg:flex-row gap-8 items-start relative">
            
            <!-- SIDEBAR KIRI -->
            <div class="w-full lg:w-1/4 lg:sticky lg:top-28 z-40" data-aos="fade-right">
                <div class="relative rounded-2xl shadow-2xl overflow-hidden border border-[#2a3b5c] bg-[#1b263b]">
                    <!-- Gambar Background -->
                    <img src="https://images.unsplash.com/photo-1596402184320-417e7178b2cd?q=80&w=600&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover opacity-60" alt="Bg Candi">
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1b263b] via-[#1b263b]/80 to-transparent"></div>

                    <div class="relative p-6 z-10">
                        <div class="flex items-center gap-3 mb-6 border-b border-gray-400/30 pb-4">
                            <svg class="w-6 h-6 text-[#b48c4b]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            <h3 class="font-serif font-bold text-white text-xl">Pilih Zaman</h3>
                        </div>
                        
                        <div class="space-y-3">
                            @foreach($eras as $index => $era)
                            <button onclick="changeEra({{ $era->id }}, this)" 
                                    class="era-btn w-full text-left flex items-center gap-3 p-3 rounded-xl transition-all duration-300 backdrop-blur-sm {{ $index == 0 ? 'bg-[#b48c4b] text-white shadow-lg' : 'text-gray-200 hover:bg-white/20 hover:text-white' }}">
                                <div class="text-2xl shrink-0 drop-shadow-md">
                                    @if(str_contains(strtolower($era->name), 'pra')) 🦴
                                    @elseif(str_contains(strtolower($era->name), 'hindu')) 🛕
                                    @elseif(str_contains(strtolower($era->name), 'islam')) 🕌
                                    @elseif(str_contains(strtolower($era->name), 'kolonial')) ⛵
                                    @else 🦅
                                    @endif
                                </div>
                                <span class="font-medium text-sm leading-tight">{{ $era->name }}</span>
                            </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- KONTEN KANAN -->
            <div class="w-full lg:w-3/4">
                @foreach($eras as $index => $era)
                <div id="era-content-{{ $era->id }}" class="era-content {{ $index == 0 ? 'block' : 'hidden' }} animate-fade-in">
                    
                    <!-- Header Era -->
                    <div class="bg-[#1b263b] rounded-2xl shadow-xl overflow-hidden relative mb-6 border border-[#2a3b5c] min-h-[250px] flex items-center" data-aos="fade-left">
                        <div class="absolute inset-0">
                            <img src="https://images.unsplash.com/photo-1596402184320-417e7178b2cd?q=80&w=1200&auto=format&fit=crop" class="w-full h-full object-cover opacity-60" alt="Bg">
                            <div class="absolute inset-0 bg-gradient-to-r from-[#1b263b] via-[#1b263b]/80 to-transparent"></div>
                        </div>
                        
                        <div class="relative p-8 md:p-10 flex flex-col md:flex-row items-center gap-8 w-full">
                            <div class="text-center md:text-left flex-grow">
                                <p class="text-[#b48c4b] font-semibold tracking-widest text-xs uppercase mb-2">Zaman Sejarah</p>
                                <h2 class="text-4xl md:text-5xl font-serif font-bold text-white mb-4">{{ $era->name }}</h2>
                                <p class="text-gray-200 leading-relaxed text-sm md:text-base max-w-xl">
                                    {{ $era->description }}
                                </p>
                            </div>
                            <div class="shrink-0 hidden md:flex items-center justify-center w-32 h-32 bg-black/30 rounded-full backdrop-blur-md border border-white/20 shadow-2xl">
                                <span class="text-6xl drop-shadow-2xl">
                                    @if(str_contains(strtolower($era->name), 'pra')) 🦴
                                    @elseif(str_contains(strtolower($era->name), 'hindu')) 🛕
                                    @elseif(str_contains(strtolower($era->name), 'islam')) 🕌
                                    @elseif(str_contains(strtolower($era->name), 'kolonial')) ⛵
                                    @else 🦅
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- List Materi (DENGAN ANIMASI AOS) -->
                    <div class="space-y-4 pb-12">
                        @foreach($era->events as $event)
                        <!-- ANIMASI AOS -->
                        <div data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}" class="bg-white rounded-2xl border border-gray-200 p-4 md:p-6 shadow-sm hover:shadow-md transition duration-300 flex flex-col md:flex-row items-start md:items-center gap-6 group">
                            
                            <div class="w-20 h-20 rounded-xl bg-gray-50 flex items-center justify-center shrink-0 border border-gray-200 group-hover:border-[#b48c4b] group-hover:bg-[#fcfaf6] transition">
                                <svg class="w-10 h-10 text-[#b48c4b] opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </div>
                            <div class="flex-grow">
                                <h3 class="text-xl font-serif font-bold text-navy mb-2 group-hover:text-[#b48c4b] transition">{{ $event->title }}</h3>
                                <p class="text-gray-600 text-sm leading-relaxed text-justify">{{ $event->description }}</p>
                            </div>
                            <div class="flex flex-col items-end shrink-0 gap-2 w-full md:w-auto mt-4 md:mt-0">
                                <div class="bg-[#fcfaf6] border border-[#b48c4b]/30 text-[#b48c4b] font-bold text-sm px-4 py-1.5 rounded-full flex items-center gap-2 whitespace-nowrap shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    {{ $event->year }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
    function changeEra(eraId, btn) {
        document.querySelectorAll('.era-content').forEach(el => {
            el.classList.add('hidden');
            el.classList.remove('block');
        });

        document.getElementById('era-content-' + eraId).classList.remove('hidden');
        document.getElementById('era-content-' + eraId).classList.add('block');

        document.querySelectorAll('.era-btn').forEach(el => {
            el.classList.remove('bg-[#b48c4b]', 'text-white', 'shadow-lg');
            el.classList.add('text-gray-200', 'hover:bg-white/20', 'hover:text-white');
        });

        btn.classList.remove('text-gray-200', 'hover:bg-white/20', 'hover:text-white');
        btn.classList.add('bg-[#b48c4b]', 'text-white', 'shadow-lg');

        // Refresh AOS agar animasi dihitung ulang saat ganti era
        AOS.refresh();
    }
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