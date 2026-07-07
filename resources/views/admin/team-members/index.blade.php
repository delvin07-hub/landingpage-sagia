@extends('admin.layouts.admin')

@section('title', 'Tim Kami - Admin SAGIA')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Tim Kami</h1>
        <a href="{{ route('admin.team-members.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-all duration-200 hover:shadow-md active:scale-[0.98]">+ Tambah</a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Order</th>
                    <th class="text-left px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="text-left px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Posisi</th>
                    <th class="text-left px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Divisi</th>
                    <th class="text-center px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="text-right px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($teamMembers as $tm)
                    <tr class="hover:bg-gray-50 even:bg-gray-50/50 transition-colors duration-150">
                        <td class="px-4 py-3.5 text-sm text-gray-600">{{ $tm->order }}</td>
                        <td class="px-4 py-3.5 text-sm font-medium text-gray-800">{{ $tm->name }}</td>
                        <td class="px-4 py-3.5 text-sm text-gray-600">{{ $tm->position ?? '-' }}</td>
                        <td class="px-4 py-3.5 text-sm text-gray-600">{{ $tm->division ?? '-' }}</td>
                        <td class="px-4 py-3.5 text-sm text-center">
                            @if ($tm->is_active)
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
                            <a href="{{ route('admin.team-members.edit', $tm) }}" class="inline-flex items-center gap-1 bg-blue-50 text-blue-600 px-3 py-1.5 rounded-md hover:bg-blue-100 transition-colors text-xs font-medium">Edit</a>
                            <form method="POST" action="{{ route('admin.team-members.destroy', $tm) }}" class="inline" onsubmit="return confirm('Hapus anggota tim ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1 bg-red-50 text-red-600 px-3 py-1.5 rounded-md hover:bg-red-100 transition-colors text-xs font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="flex flex-col items-center justify-center py-12 text-gray-400">
                                <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <p class="text-sm">Belum ada anggota tim.</p>
                                <a href="{{ route('admin.team-members.create') }}" class="text-blue-600 text-sm mt-2 hover:underline">Tambah anggota tim pertama</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
