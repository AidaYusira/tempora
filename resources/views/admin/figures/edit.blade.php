@extends('layouts.admin')

@section('header_title', 'Edit Data Tokoh')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 max-w-4xl">
    <form action="{{ route('admin.figures.update', $figure->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <!-- Baris 1: Nama & Gelar -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ $figure->name }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Gelar</label>
                <input type="text" name="title" value="{{ $figure->title }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">
            </div>
        </div>

        <!-- Baris 2: Tahun Lahir & Wafat -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Tahun Lahir</label>
                <input type="number" name="birth_year" value="{{ $figure->birth_year }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Tahun Wafat</label>
                <input type="number" name="death_year" value="{{ $figure->death_year }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">
            </div>
        </div>

        <!-- Baris 3: Tempat Lahir & Daerah -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Tempat Lahir</label>
                <input type="text" name="birth_place" value="{{ $figure->birth_place }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Asal Daerah <span class="text-red-500">*</span></label>
                <input type="text" name="region" value="{{ $figure->region }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">
            </div>
        </div>

        <!-- Baris 4: Nama Ayah & Ibu -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Ayah</label>
                <input type="text" name="father_name" value="{{ $figure->father_name }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Ibu</label>
                <input type="text" name="mother_name" value="{{ $figure->mother_name }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">
            </div>
        </div>

        <!-- Baris 5: Istri & Anak -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Pasangan (Istri/Suami)</label>
                <input type="text" name="spouse_name" value="{{ $figure->spouse_name }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Anak-anak</label>
                <input type="text" name="children_names" value="{{ $figure->children_names }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none" placeholder="Pisahkan dengan koma">
            </div>
        </div>

        <!-- Baris 6: Foto & Deskripsi -->
        <div class="mb-6">
            <label class="block text-sm font-bold text-gray-700 mb-2">Foto Saat Ini</label>
            @if($figure->image_url)
                <img src="{{ asset('images/figures/' . $figure->image_url) }}" class="h-32 object-contain bg-gray-50 rounded-lg border border-gray-200 mb-2">
            @else
                <p class="text-sm text-gray-400 mb-2">Belum ada foto.</p>
            @endif
            <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none bg-gray-50">
            <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah foto.</p>
        </div>

        <div class="mb-8">
            <label class="block text-sm font-bold text-gray-700 mb-2">Biografi / Deskripsi Lengkap <span class="text-red-500">*</span></label>
            <textarea name="description" rows="6" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">{{ $figure->description }}</textarea>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.figures.index') }}" class="px-6 py-2.5 rounded-xl font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 transition">Batal</a>
            <button type="submit" class="bg-[#b48c4b] text-white px-8 py-2.5 rounded-xl font-semibold hover:bg-[#9a763d] transition shadow-md">Update Tokoh</button>
        </div>
    </form>
</div>
@endsection