@extends('layouts.admin')

@section('header_title', 'Edit Data Budaya')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 max-w-3xl">
    <form action="{{ route('admin.cultures.update', $culture->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        
        <div class="mb-6">
            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Budaya <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ $culture->name }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                <select name="type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none bg-white">
                    @foreach(['Pakaian Adat', 'Tarian', 'Makanan', 'Rumah Adat', 'Tradisi'] as $type)
                        <option value="{{ $type }}" {{ $culture->type == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Asal Daerah <span class="text-red-500">*</span></label>
                <input type="text" name="region" value="{{ $culture->region }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-bold text-gray-700 mb-2">Gambar Saat Ini</label>
            @if($culture->image_url)
                <img src="{{ asset('images/cultures/' . $culture->image_url) }}" class="h-32 object-contain bg-gray-50 rounded-lg border border-gray-200 mb-2">
            @endif
            <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none bg-gray-50">
        </div>

        <div class="mb-8">
            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Lengkap <span class="text-red-500">*</span></label>
            <textarea name="description" rows="5" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#b48c4b] outline-none">{{ $culture->description }}</textarea>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.cultures.index') }}" class="px-6 py-2.5 rounded-xl font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 transition">Batal</a>
            <button type="submit" class="bg-[#b48c4b] text-white px-8 py-2.5 rounded-xl font-semibold hover:bg-[#9a763d] transition shadow-md">Update Budaya</button>
        </div>
    </form>
</div>
@endsection