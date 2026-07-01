@extends('admin.layouts.admin')

@section('title', 'Bidang Bisnis - Admin SAGIA')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Bidang Bisnis</h1>
        <a href="{{ route('admin.business-sectors.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-all duration-200 hover:shadow-md active:scale-[0.98]">+ Tambah</a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Order</th>
                    <th class="text-left px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="text-center px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Anak Perusahaan</th>
                    <th class="text-center px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="text-right px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($businessSectors as $sector)
                    <tr class="hover:bg-gray-50 even:bg-gray-50/50 transition-colors duration-150">
                        <td class="px-4 py-3.5 text-sm text-gray-600">{{ $sector->order }}</td>
                        <td class="px-4 py-3.5 text-sm font-medium text-gray-800">{{ $sector->name }}</td>
                        <td class="px-4 py-3.5 text-sm text-center">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-gray-100 text-gray-600 text-xs font-semibold">{{ $sector->subsidiaries_count }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-sm text-center">
                            @if ($sector->is_active)
                                <span class="inline-flex items-center gap-1 bg-green-50 text-green-700 px-2.5 py-1 rounded-full text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-500 px-2.5 py-1 rounded-full text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                    Tidak
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-sm text-right">
                            <a href="{{ route('admin.business-sectors.edit', $sector) }}" class="inline-flex items-center gap-1 bg-blue-50 text-blue-600 px-3 py-1.5 rounded-md hover:bg-blue-100 transition-colors text-xs font-medium">Edit</a>
                            <form method="POST" action="{{ route('admin.business-sectors.destroy', $sector) }}" class="inline" onsubmit="return confirm('Hapus bidang bisnis ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1 bg-red-50 text-red-600 px-3 py-1.5 rounded-md hover:bg-red-100 transition-colors text-xs font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="flex flex-col items-center justify-center py-12 text-gray-400">
                                <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                <p class="text-sm">Belum ada bidang bisnis.</p>
                                <a href="{{ route('admin.business-sectors.create') }}" class="text-blue-600 text-sm mt-2 hover:underline">Tambah bidang bisnis pertama</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
