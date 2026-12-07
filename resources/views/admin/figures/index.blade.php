@extends('layouts.admin')

@section('header_title', 'Kelola Tokoh Sejarah')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <p class="text-gray-500">Daftar semua tokoh sejarah yang ada di dalam sistem.</p>
    <a href="{{ route('admin.figures.create') }}" class="bg-[#b48c4b] text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-[#9a763d] transition shadow-md flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        Tambah Tokoh Baru
    </a>
</div>

@if(session('success'))
<div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6 border border-green-200">
    {{ session('success') }}
</div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-sm border-b border-gray-200">
                    <th class="px-6 py-4 font-semibold">No</th>
                    <th class="px-6 py-4 font-semibold">Foto</th>
                    <th class="px-6 py-4 font-semibold">Nama & Gelar</th>
                    <th class="px-6 py-4 font-semibold">Daerah</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($figures as $index => $figure)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-gray-600">{{ $index + 1 }}</td>
                    <td class="px-6 py-4">
                        @if($figure->image_url)
                            <img src="{{ asset('images/figures/' . $figure->image_url) }}" alt="{{ $figure->name }}" class="w-12 h-12 rounded-lg object-cover border border-gray-200">
                        @else
                            <div class="w-12 h-12 rounded-lg bg-gray-200 flex items-center justify-center text-gray-400 text-xs">No Img</div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-navy">{{ $figure->name }}</div>
                        <div class="text-xs text-gray-500">{{ $figure->title ?? 'Pahlawan' }}</div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $figure->region }}</td>
                    <td class="px-6 py-4 text-right flex justify-end gap-2">
                        <a href="{{ route('admin.figures.edit', $figure->id) }}" class="p-2 text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition" title="Edit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </a>
                        <form action="{{ route('admin.figures.destroy', $figure->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus tokoh ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition" title="Hapus">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada data tokoh.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection