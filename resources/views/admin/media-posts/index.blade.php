@extends('admin.layouts.admin')

@section('title', 'Media Posts - Admin SAGIA')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Media Posts</h1>
        <a href="{{ route('admin.media-posts.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Tambah Post</a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 py-3 text-sm font-medium text-gray-500">Judul</th>
                    <th class="text-left px-4 py-3 text-sm font-medium text-gray-500">Tipe</th>
                    <th class="text-center px-4 py-3 text-sm font-medium text-gray-500">Dipublikasi</th>
                    <th class="text-left px-4 py-3 text-sm font-medium text-gray-500">Tanggal</th>
                    <th class="text-right px-4 py-3 text-sm font-medium text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($mediaPosts as $post)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm font-medium">{{ $post->title }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ ucwords(str_replace('_', ' ', $post->type)) }}</td>
                        <td class="px-4 py-3 text-sm text-center">
                            @if ($post->is_published)
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Ya</span>
                            @else
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">Tidak</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $post->published_at ? $post->published_at->format('d M Y') : '-' }}</td>
                        <td class="px-4 py-3 text-sm text-right space-x-2">
                            <a href="{{ route('admin.media-posts.edit', $post) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.media-posts.destroy', $post) }}" class="inline" onsubmit="return confirm('Hapus post ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada media post.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
