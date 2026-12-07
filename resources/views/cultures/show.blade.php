@extends('layouts.app')

@section('content')
<!-- BACKGROUND COKLAT SOFT & GAMBAR CANDI -->
<div class="relative min-h-screen py-16 bg-[#d4c3b3] overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1596402184320-417e7178b2cd?q=80&w=2000&auto=format&fit=crop" alt="Candi" class="w-full h-full object-cover opacity-40">
        <div class="absolute inset-0 bg-gradient-to-r from-[#f4ebd8] via-[#f4ebd8]/80 to-transparent"></div>
    </div>

    <div class="relative container mx-auto px-8 max-w-5xl z-10">
        
        <a href="/cultures" class="inline-flex items-center gap-2 text-[#5c4033] hover:text-[#1b263b] mb-8 transition font-bold">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Culture Explorer
        </a>

        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col border border-[#e8dcc5]">
            
            <!-- Gambar Header Budaya -->
            <div class="h-[400px] w-full relative bg-gray-200">
                <img src="{{ $culture->foto }}" alt="{{ $culture->name }}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-[#1b263b] via-[#1b263b]/50 to-transparent"></div>
                
                <div class="absolute bottom-8 left-8 md:bottom-12 md:left-12 text-white">
                    <span class="bg-[#b48c4b] text-white text-xs font-bold px-3 py-1 rounded-full shadow-md uppercase tracking-wider mb-3 inline-block">
                        {{ $culture->type }}
                    </span>
                    <h1 class="text-4xl md:text-5xl font-serif font-bold mb-2">{{ $culture->name }}</h1>
                    <p class="text-lg text-gray-200 flex items-center gap-2">
                        <svg class="w-5 h-5 text-[#b48c4b]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        {{ $culture->region }}
                    </p>
                </div>
            </div>

            <!-- Konten Teks & Info -->
            <div class="p-8 md:p-12 flex flex-col relative">
                
                <div class="bg-[#1b263b] rounded-2xl p-6 mb-6 shadow-xl flex flex-wrap gap-8 justify-between relative overflow-hidden">
                    <div class="relative z-10">
                        <p class="text-gray-400 text-xs font-semibold uppercase tracking-wider mb-1">Kategori Budaya</p>
                        <p class="text-white font-bold text-lg">{{ $culture->type }}</p>
                    </div>
                    <div class="relative z-10">
                        <p class="text-gray-400 text-xs font-semibold uppercase tracking-wider mb-1">Asal Daerah</p>
                        <p class="text-white font-bold text-lg">{{ $culture->region }}</p>
                    </div>
                </div>

                <!-- TOMBOL SIMPAN MATERI -->
                @auth
                <div class="flex justify-end mb-8">
                    <button id="bookmark-btn" data-id="{{ $culture->id }}" data-type="culture" class="flex items-center gap-2 px-6 py-2.5 bg-[#fcfaf6] border border-[#b48c4b] rounded-xl hover:bg-[#b48c4b] hover:text-white transition shadow-sm group">
                        <svg id="bookmark-icon" class="w-5 h-5 text-[#b48c4b] group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                        <span id="bookmark-text" class="text-sm font-bold text-[#b48c4b] group-hover:text-white transition">Simpan Materi</span>
                    </button>
                </div>
                @endauth

                <!-- Biografi / Deskripsi -->
                <div class="flex-grow">
                    <h3 class="text-2xl font-serif font-bold text-[#1b263b] mb-6 border-b border-gray-200 pb-3 flex items-center gap-2">
                        <span class="w-8 h-[2px] bg-[#b48c4b]"></span>
                        Tentang {{ $culture->name }}
                    </h3>
                    
                    <div class="text-gray-700 leading-relaxed text-justify space-y-6 text-[16px]">
                        {!! nl2br(e($culture->description)) !!}
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Script Logika Simpan & Riwayat -->
@auth
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Logika Simpan
        const btn = document.getElementById('bookmark-btn');
        const icon = document.getElementById('bookmark-icon');
        const text = document.getElementById('bookmark-text');
        
        if(btn) {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const type = this.getAttribute('data-type');

                fetch('/bookmark', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ item_id: id, item_type: type })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'saved') {
                        icon.setAttribute('fill', '#ffffff'); icon.classList.remove('text-[#b48c4b]'); icon.classList.add('text-white');
                        text.innerText = 'Tersimpan'; text.classList.remove('text-[#b48c4b]'); text.classList.add('text-white');
                        btn.classList.remove('bg-[#fcfaf6]', 'text-[#b48c4b]'); btn.classList.add('bg-[#b48c4b]', 'text-white');
                    } else if (data.status === 'removed') {
                        icon.setAttribute('fill', 'none'); icon.classList.remove('text-white'); icon.classList.add('text-[#b48c4b]');
                        text.innerText = 'Simpan Materi'; text.classList.remove('text-white'); text.classList.add('text-[#b48c4b]');
                        btn.classList.remove('bg-[#b48c4b]', 'text-white'); btn.classList.add('bg-[#fcfaf6]', 'text-[#b48c4b]');
                    }
                });
            });
        }

        // 2. Logika Riwayat
        fetch('/history/save', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ 
                item_id: "{{ $culture->id }}", 
                item_type: 'culture',
                title: "{{ $culture->name }}"
            })
        });
    });
</script>
@endauth
@endsection