@extends('admin.layouts.admin')

@section('title', 'Pesan Masuk - Admin SAGIA')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Pesan Masuk</h1>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 py-3 text-sm font-medium text-gray-500">Nama</th>
                    <th class="text-left px-4 py-3 text-sm font-medium text-gray-500">Email</th>
                    <th class="text-left px-4 py-3 text-sm font-medium text-gray-500">Subjek</th>
                    <th class="text-center px-4 py-3 text-sm font-medium text-gray-500">Status</th>
                    <th class="text-left px-4 py-3 text-sm font-medium text-gray-500">Tanggal</th>
                    <th class="text-right px-4 py-3 text-sm font-medium text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($messages as $message)
                    <tr class="hover:bg-gray-50 {{ $message->status === 'unread' ? 'font-semibold' : '' }}">
                        <td class="px-4 py-3 text-sm">{{ $message->name }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $message->email }}</td>
                        <td class="px-4 py-3 text-sm">{{ $message->subject ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-center">
                            @if ($message->status === 'unread')
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Belum Dibaca</span>
                            @elseif ($message->status === 'read')
                                <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">Sudah Dibaca</span>
                            @else
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Dibalas</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $message->created_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3 text-sm text-right space-x-2">
                            <a href="{{ route('admin.contact-messages.show', $message) }}" class="text-blue-600 hover:underline">Detail</a>
                            @if ($message->status === 'unread')
                                <form method="POST" action="{{ route('admin.contact-messages.mark-as-read', $message) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-gray-600 hover:underline">Tandai Dibaca</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada pesan masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
