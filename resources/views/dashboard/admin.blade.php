@extends('layouts.admin')

@section('header_title', 'Overview Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Statistik -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-[#b48c4b]">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm text-gray-500 font-medium mb-1">Total Tokoh Sejarah</p>
                <h3 class="text-3xl font-bold text-navy">{{ \App\Models\Figure::count() }}</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-[#fcfaf6] flex items-center justify-center text-[#b48c4b]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-blue-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm text-gray-500 font-medium mb-1">Total Budaya</p>
                <h3 class="text-3xl font-bold text-navy">{{ \App\Models\Culture::count() }}</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-green-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-sm text-gray-500 font-medium mb-1">Total Pengguna</p>
                <h3 class="text-3xl font-bold text-navy">{{ \App\Models\User::where('role', 'user')->count() }}</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center text-green-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center mt-12">
    <h2 class="text-2xl font-serif font-bold text-navy mb-4">Selamat Datang di Panel Admin</h2>
    <p class="text-gray-500 max-w-lg mx-auto mb-8">Gunakan menu di sebelah kiri untuk mulai mengelola konten sejarah dan budaya. Mulai dengan mengelola data Tokoh Sejarah.</p>
    <a href="/admin/figures" class="inline-flex items-center gap-2 bg-navy text-white px-6 py-3 rounded-xl font-semibold hover:bg-gray-800 transition">
        Kelola Tokoh Sejarah Sekarang
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
    </a>
</div>
@endsection