@extends('layouts.app')

@section('content')
<!-- BACKGROUND COKLAT SOFT & GAMBAR CANDI -->
<div class="relative min-h-screen py-16 bg-[#d4c3b3] overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1596402184320-417e7178b2cd?q=80&w=2000&auto=format&fit=crop" alt="Candi" class="w-full h-full object-cover opacity-40">
        <div class="absolute inset-0 bg-gradient-to-r from-[#f4ebd8] via-[#f4ebd8]/80 to-transparent"></div>
    </div>

    <div class="relative container mx-auto px-8 max-w-5xl z-10">
        
        <a href="/figures" class="inline-flex items-center gap-2 text-[#5c4033] hover:text-[#1b263b] mb-8 transition font-bold">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Tokoh Sejarah
        </a>

        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row border border-[#e8dcc5]">
            
            <!-- Foto Tokoh -->
            <div class="md:w-2/5 h-96 md:h-auto bg-gray-200 relative">
                <img src="{{ $figure->foto }}" alt="{{ $figure->name }}" class="w-full h-full object-cover object-top">
                <div class="absolute top-6 left-6 bg-[#b48c4b] text-white text-xs font-bold px-4 py-1.5 rounded-full shadow-lg tracking-wider">
                    {{ $figure->region }}
                </div>
            </div>

            <!-- Konten -->
            <div class="p-8 md:p-12 md:w-3/5 flex flex-col relative">
                <div class="mb-8 border-b border-gray-200 pb-6">
                    <h1 class="text-4xl md:text-5xl font-serif font-bold text-[#1b263b] mb-2">{{ $figure->name }}</h1>
                    <p class="text-[#b48c4b] font-bold text-lg tracking-wide">{{ $figure->title ?? 'Tokoh Sejarah' }}</p>
                </div>

                <!-- Kotak Biodata (Warna Coklat Gelap) -->
                <div class="bg-[#5c4033] rounded-2xl p-6 md:p-8 mb-6 shadow-xl relative overflow-hidden">
                    <div class="absolute -right-6 -top-6 opacity-10">
                        <svg class="w-32 h-32 text-[#b48c4b]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v6h-2zm0 8h2v2h-2z"/></svg>
                    </div>

                    <h3 class="text-lg font-serif font-bold text-[#b48c4b] mb-6 flex items-center gap-2 border-b border-gray-600/50 pb-3">
                        Biodata Singkat
                    </h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-6 gap-x-8 text-sm relative z-10">
                        <div>
                            <p class="text-gray-300 mb-1 uppercase tracking-wider text-xs font-semibold">Tempat, Tahun Lahir</p>
                            <p class="font-bold text-white text-base">{{ $figure->birth_place ?? '-' }}, {{ $figure->birth_year ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-300 mb-1 uppercase tracking-wider text-xs font-semibold">Tahun Wafat</p>
                            <p class="font-bold text-white text-base">{{ $figure->death_year ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-300 mb-1 uppercase tracking-wider text-xs font-semibold">Nama Ayah</p>
                            <p class="font-bold text-white text-base">{{ $figure->father_name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-300 mb-1 uppercase tracking-wider text-xs font-semibold">Nama Ibu</p>
                            <p class="font-bold text-white text-base">{{ $figure->mother_name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-300 mb-1 uppercase tracking-wider text-xs font-semibold">Pasangan</p>
                            <p class="font-bold text-white text-base">{{ $figure->spouse_name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-300 mb-1 uppercase tracking-wider text-xs font-semibold">Anak</p>
                            <p class="font-bold text-white text-base">{{ $figure->children_names ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <!-- TOMBOL SIMPAN MATERI (Di Bawah Kotak Biodata) -->
                @auth
                <div class="flex justify-end mb-8">
                    <button id="bookmark-btn" data-id="{{ $figure->id }}" data-type="figure" class="flex items-center gap-2 px-6 py-2.5 bg-[#fcfaf6] border border-[#b48c4b] rounded-xl hover:bg-[#b48c4b] hover:text-white transition shadow-sm group">
                        <svg id="bookmark-icon" class="w-5 h-5 text-[#b48c4b] group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                        <span id="bookmark-text" class="text-sm font-bold text-[#b48c4b] group-hover:text-white transition">Simpan Materi</span>
                    </button>
                </div>
                @endauth

                <!-- Biografi Lengkap -->
                <div class="flex-grow">
                    <h3 class="text-xl font-bold text-[#1b263b] mb-4 border-b border-gray-200 pb-2">Biografi Lengkap</h3>
                    <div class="text-gray-600 leading-relaxed text-justify space-y-4 text-[15px]">
                        {!! nl2br(e($figure->description)) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script Logika Simpan & Riwayat Penjelajahan -->
@auth
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. LOGIKA SIMPAN MATERI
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

        // 2. LOGIKA RIWAYAT PENJELAJAHAN
        fetch('/history/save', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ 
                item_id: "{{ $figure->id }}", 
                item_type: 'figure',
                title: "{{ $figure->name }}"
            })
        });
    });
</script>
@endauth
@endsection