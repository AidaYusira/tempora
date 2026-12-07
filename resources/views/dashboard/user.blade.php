@extends('layouts.app')

@section('content')
<div class="bg-[#fcfaf6] min-h-screen pb-12">
    
    <!-- HERO SECTION DASHBOARD -->
    <div class="relative bg-[#1b263b] overflow-hidden py-16 mb-12">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1596402184320-417e7178b2cd?q=80&w=2000&auto=format&fit=crop" alt="Candi" class="w-full h-full object-cover opacity-20">
            <div class="absolute inset-0 bg-gradient-to-r from-[#1b263b] via-[#1b263b]/80 to-transparent"></div>
        </div>
        <div class="relative container mx-auto px-8 max-w-6xl z-10">
            <h1 class="text-4xl md:text-5xl font-serif font-bold text-white mb-4">
                Halo, {{ Auth::user()->name }}! 👋
            </h1>
            <p class="text-lg text-gray-300 max-w-2xl">
                Selamat datang di markas penjelajah sejarahmu. Lanjutkan petualanganmu dan temukan fakta-fakta baru hari ini.
            </p>
        </div>
    </div>

    <div class="container mx-auto px-8 max-w-6xl">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- KOLOM 1: Materi Disimpan -->
            <div class="bg-white rounded-2xl shadow-md border-t-4 border-t-[#b48c4b] border-x border-b border-gray-100 flex flex-col h-[500px]">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50 rounded-t-2xl">
                    <h2 class="text-xl font-serif font-bold text-navy flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#fcfaf6] flex items-center justify-center text-[#b48c4b]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                        </div>
                        Materi Disimpan
                    </h2>
                </div>
                
                @php 
                    $savedItems = Auth::user()->bookmarks()->latest()->get(); 
                @endphp
                
                <div class="p-4 overflow-y-auto space-y-3 flex-grow">
                    @forelse($savedItems as $b)
                        @if($b->item_type === 'culture')
                            @php $culture = \App\Models\Culture::find($b->item_id); @endphp
                            @if($culture)
                            <a href="/cultures/{{ $culture->id }}" class="flex items-center gap-4 bg-[#fcfaf6] p-3 rounded-xl hover:bg-white transition group border border-gray-100 hover:border-[#b48c4b] hover:shadow-sm">
                                <img src="{{ $culture->foto }}" class="w-14 h-14 rounded-lg object-cover shadow-sm" alt="">
                                <div>
                                    <p class="font-bold text-navy text-sm group-hover:text-[#b48c4b] transition">{{ $culture->name }}</p>
                                    <p class="text-xs text-gray-500 mt-1">{{ $culture->type }}</p>
                                </div>
                            </a>
                            @endif
                        @elseif($b->item_type === 'figure')
                            @php $figure = \App\Models\Figure::find($b->item_id); @endphp
                            @if($figure)
                            <a href="/figures/{{ $figure->id }}" class="flex items-center gap-4 bg-[#fcfaf6] p-3 rounded-xl hover:bg-white transition group border border-gray-100 hover:border-[#b48c4b] hover:shadow-sm">
                                <img src="{{ $figure->foto }}" class="w-14 h-14 rounded-lg object-cover shadow-sm" alt="">
                                <div>
                                    <p class="font-bold text-navy text-sm group-hover:text-[#b48c4b] transition">{{ $figure->name }}</p>
                                    <p class="text-xs text-gray-500 mt-1">Tokoh Sejarah</p>
                                </div>
                            </a>
                            @endif
                        @endif
                    @empty
                        <div class="h-full flex flex-col items-center justify-center text-center">
                            <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            <p class="text-gray-500 text-sm">Belum ada materi disimpan.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- KOLOM 2: Riwayat Kuis -->
            <div class="bg-white rounded-2xl shadow-md border-t-4 border-t-[#1b263b] border-x border-b border-gray-100 flex flex-col h-[500px]">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50 rounded-t-2xl">
                    <h2 class="text-xl font-serif font-bold text-navy flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#fcfaf6] flex items-center justify-center text-navy">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        Riwayat Kuis
                    </h2>
                </div>
                <div class="p-4 overflow-y-auto space-y-3 flex-grow">
                    @forelse(Auth::user()->quizHistories()->latest()->take(10)->get() as $history)
                        <div class="flex justify-between items-center bg-[#f8f9fa] p-4 rounded-xl border border-gray-100">
                            <div>
                                <p class="font-bold text-navy text-2xl">{{ $history->score }}<span class="text-sm text-gray-400 font-normal">/100</span></p>
                                <p class="text-xs text-gray-500">{{ $history->correct_answers }}/{{ $history->total_questions }} Soal Benar</p>
                            </div>
                            <span class="text-xs font-medium text-gray-400 bg-white px-2 py-1 rounded-md border border-gray-100">{{ $history->created_at->diffForHumans() }}</span>
                        </div>
                    @empty
                        <div class="h-full flex flex-col items-center justify-center text-center">
                            <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            <p class="text-gray-500 text-sm">Belum ada riwayat kuis. <a href="/quiz" class="text-[#b48c4b] font-semibold hover:underline block mt-1">Mainkan Kuis</a></p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- KOLOM 3: Riwayat Penjelajahan -->
            <div class="bg-white rounded-2xl shadow-md border-t-4 border-t-gray-300 border-x border-b border-gray-100 flex flex-col h-[500px]">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50 rounded-t-2xl">
                    <h2 class="text-xl font-serif font-bold text-navy flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#fcfaf6] flex items-center justify-center text-gray-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        Terakhir Dijelajahi
                    </h2>
                </div>
                <div class="p-4 overflow-y-auto space-y-3 flex-grow">
                    @forelse(Auth::user()->explorationHistories()->latest()->take(10)->get() as $explore)
                        <div class="bg-[#f8f9fa] p-4 rounded-xl border border-gray-100">
                            <p class="font-bold text-navy text-sm">{{ $explore->title }}</p>
                            <div class="flex justify-between items-center mt-3">
                                <span class="text-[10px] font-bold text-[#b48c4b] uppercase tracking-wider bg-[#fcfaf6] px-2 py-1 rounded-md">{{ $explore->item_type }}</span>
                                <span class="text-xs text-gray-400">{{ $explore->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="h-full flex flex-col items-center justify-center text-center">
                            <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <p class="text-gray-500 text-sm">Belum ada riwayat penjelajahan.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>
@endsection