@extends('admin.layouts.admin')

@section('title', 'Portofolio - Admin SAGIA')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Portofolio</h1>
        <a href="{{ route('admin.portofolios.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Tambah Portofolio</a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 py-3 text-sm font-medium text-gray-500">Order</th>
                    <th class="text-left px-4 py-3 text-sm font-medium text-gray-500">Judul</th>
                    <th class="text-left px-4 py-3 text-sm font-medium text-gray-500">Slug</th>
                    <th class="text-center px-4 py-3 text-sm font-medium text-gray-500">Aktif</th>
                    <th class="text-right px-4 py-3 text-sm font-medium text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($portofolios as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm">{{ $item->order }}</td>
                        <td class="px-4 py-3 text-sm font-medium">{{ $item->title }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $item->slug }}</td>
                        <td class="px-4 py-3 text-sm text-center">
                            @if ($item->is_active)
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Ya</span>
                            @else
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">Tidak</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-right space-x-2">
                            <a href="{{ route('admin.portofolios.edit', $item) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.portofolios.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus portofolio ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada portofolio.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
