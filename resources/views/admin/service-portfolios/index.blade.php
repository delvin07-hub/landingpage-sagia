@extends('admin.layouts.admin')

@section('title', 'Portofolio Layanan - Admin SAGIA')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Portofolio Layanan</h1>
        <a href="{{ route('admin.service-portfolios.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-all duration-200 hover:shadow-md active:scale-[0.98]">+ Tambah Portofolio</a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Order</th>
                    <th class="text-left px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Anak Perusahaan</th>
                    <th class="text-left px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Gambar Utama</th>
                    <th class="text-center px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Galeri</th>
                    <th class="text-center px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="text-right px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($portfolios as $item)
                    <tr class="hover:bg-gray-50 even:bg-gray-50/50 transition-colors duration-150">
                        <td class="px-4 py-3.5 text-sm text-gray-600">{{ $item->order }}</td>
                        <td class="px-4 py-3.5 text-sm font-medium text-gray-800">{{ $item->subsidiary?->name }}</td>
                        <td class="px-4 py-3.5 text-sm">
                            @if ($item->main_image_path)
                                <img src="{{ asset('storage/' . $item->main_image_path) }}" alt="" class="h-12 w-12 rounded object-cover">
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-sm text-center text-gray-600">{{ $item->images_count ?? 0 }} foto</td>
                        <td class="px-4 py-3.5 text-sm text-center">
                            @if ($item->is_active)
                                <span class="inline-flex items-center gap-1 bg-green-50 text-green-700 px-2.5 py-1 rounded-full text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                    Publik
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-500 px-2.5 py-1 rounded-full text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                    Draft
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-sm text-right">
                            <a href="{{ route('admin.service-portfolios.edit', $item) }}" class="inline-flex items-center gap-1 bg-blue-50 text-blue-600 px-3 py-1.5 rounded-md hover:bg-blue-100 transition-colors text-xs font-medium">Edit</a>
                            <form method="POST" action="{{ route('admin.service-portfolios.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus portofolio ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1 bg-red-50 text-red-600 px-3 py-1.5 rounded-md hover:bg-red-100 transition-colors text-xs font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="flex flex-col items-center justify-center py-12 text-gray-400">
                                <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                <p class="text-sm">Belum ada portofolio layanan.</p>
                                <a href="{{ route('admin.service-portfolios.create') }}" class="text-blue-600 text-sm mt-2 hover:underline">Tambah portofolio pertama</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection