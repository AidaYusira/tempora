@extends('layouts.admin')

@section('header_title', 'Tambah Budaya Baru')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 max-w-3xl">
    <form action="{{ route('admin.cultures.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-6">
            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Budaya <span class="text-red-500">*</span></label>
            <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                <select name="type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none bg-white">
                    <option value="Pakaian Adat">Pakaian Adat</option>
                    <option value="Tarian">Tarian</option>
                    <option value="Makanan">Makanan</option>
                    <option value="Rumah Adat">Rumah Adat</option>
                    <option value="Tradisi">Tradisi</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Asal Daerah <span class="text-red-500">*</span></label>
                <input type="text" name="region" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-bold text-gray-700 mb-2">Upload Gambar (Opsional)</label>
            <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none bg-gray-50">
        </div>

        <div class="mb-8">
            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Lengkap <span class="text-red-500">*</span></label>
            <textarea name="description" rows="5" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none"></textarea>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.cultures.index') }}" class="px-6 py-2.5 rounded-xl font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 transition">Batal</a>
            <button type="submit" class="bg-navy text-white px-8 py-2.5 rounded-xl font-semibold hover:bg-gray-800 transition shadow-md">Simpan Budaya</button>
        </div>
    </form>
</div>
@endsection