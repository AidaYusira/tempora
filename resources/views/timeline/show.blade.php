@extends('layouts.app')

@section('content')
<div class="container mx-auto px-8 py-10 max-w-4xl">
    <a href="/timeline" class="inline-flex items-center gap-2 text-gray-500 hover:text-navy mb-8 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Kembali ke Timeline
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        <div class="h-64 relative">
            <img src="https://picsum.photos/seed/{{ $era->id }}-{{ urlencode($era->name) }}/1200/600" alt="{{ $era->name }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/50 flex flex-col justify-end p-8">
                <h1 class="text-4xl font-serif font-bold text-white mb-2">{{ $era->name }}</h1>
                <p class="text-[#b48c4b] font-semibold">({{ $era->start_year }} &ndash; {{ $era->end_year }})</p>
            </div>
        </div>
        <div class="p-8">
            <p class="text-lg text-gray-700 leading-relaxed">{{ $era->description }}</p>
        </div>
    </div>

    <!-- Daftar 7 Materi Sejarah -->
    <h2 class="text-2xl font-serif font-bold text-navy mb-6">Materi Sejarah Singkat</h2>
    <div class="space-y-4">
        @forelse($era->events as $event)
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex gap-6 items-start hover:border-[#b48c4b] transition">
            <div class="bg-[#fcfaf6] text-[#b48c4b] font-bold text-lg px-4 py-2 rounded-lg border border-[#e8dcc5]">
                {{ $event->year }}
            </div>
            <div>
                <h3 class="text-xl font-bold text-navy mb-2">{{ $event->title }}</h3>
                <p class="text-gray-600 leading-relaxed">{{ $event->description }}</p>
            </div>
        </div>
        @empty
        <p class="text-gray-500 italic">Belum ada materi untuk zaman ini.</p>
        @endforelse
    </div>
</div>
@endsection