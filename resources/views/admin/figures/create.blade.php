@extends('layouts.admin')

@section('header_title', 'Tambah Tokoh Sejarah')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 max-w-4xl">
    <form action="{{ route('admin.figures.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <!-- Baris 1: Nama & Gelar -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Gelar (Opsional)</label>
                <input type="text" name="title" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none" placeholder="Misal: Pahlawan Nasional">
            </div>
        </div>

        <!-- Baris 2: Tahun Lahir & Wafat -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Tahun Lahir</label>
                <input type="number" name="birth_year" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none" placeholder="Contoh: 1901">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Tahun Wafat</label>
                <input type="number" name="death_year" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none" placeholder="Contoh: 1970">
            </div>
        </div>

        <!-- Baris 3: Tempat Lahir & Daerah -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Tempat Lahir</label>
                <input type="text" name="birth_place" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Asal Daerah <span class="text-red-500">*</span></label>
                <input type="text" name="region" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none" placeholder="Misal: Jawa Timur">
            </div>
        </div>

        <!-- Baris 4: Nama Ayah & Ibu -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Ayah</label>
                <input type="text" name="father_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Ibu</label>
                <input type="text" name="mother_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">
            </div>
        </div>

        <!-- Baris 5: Istri & Anak -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Pasangan (Istri/Suami)</label>
                <input type="text" name="spouse_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Anak-anak</label>
                <input type="text" name="children_names" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none" placeholder="Pisahkan dengan koma">
            </div>
        </div>

        <!-- Baris 6: Foto & Deskripsi -->
        <div class="mb-6">
            <label class="block text-sm font-bold text-gray-700 mb-2">Upload Foto (Opsional)</label>
            <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none bg-gray-50">
            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, WEBP. Maks 2MB.</p>
        </div>

        <div class="mb-8">
            <label class="block text-sm font-bold text-gray-700 mb-2">Biografi / Deskripsi Lengkap <span class="text-red-500">*</span></label>
            <textarea name="description" rows="6" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none"></textarea>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.figures.index') }}" class="px-6 py-2.5 rounded-xl font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 transition">Batal</a>
            <button type="submit" class="bg-navy text-white px-8 py-2.5 rounded-xl font-semibold hover:bg-gray-800 transition shadow-md">Simpan Tokoh</button>
        </div>
    </form>
</div>
@endsection