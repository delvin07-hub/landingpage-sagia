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
                    <th class="text-left px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="text-left px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="text-left px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Subjek</th>
                    <th class="text-center px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="text-left px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="text-right px-4 py-3.5 text-sm font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($messages as $message)
                    <tr class="hover:bg-gray-50 even:bg-gray-50/50 transition-colors duration-150 {{ $message->status === 'unread' ? 'font-semibold' : '' }}">
                        <td class="px-4 py-3.5 text-sm {{ $message->status === 'unread' ? 'text-gray-900' : 'text-gray-700' }}">{{ $message->name }}</td>
                        <td class="px-4 py-3.5 text-sm text-gray-400">{{ $message->email }}</td>
                        <td class="px-4 py-3.5 text-sm text-gray-700">{{ $message->subject ?? '-' }}</td>
                        <td class="px-4 py-3.5 text-sm text-center">
                            @if ($message->status === 'unread')
                                <span class="inline-flex items-center gap-1 bg-yellow-50 text-yellow-700 px-2.5 py-1 rounded-full text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
                                    Belum Dibaca
                                </span>
                            @elseif ($message->status === 'read')
                                <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                    Sudah Dibaca
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 bg-green-50 text-green-700 px-2.5 py-1 rounded-full text-xs font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                    Dibalas
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-sm text-gray-400">{{ $message->created_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3.5 text-sm text-right">
                            <a href="{{ route('admin.contact-messages.show', $message) }}" class="inline-flex items-center gap-1 bg-blue-50 text-blue-600 px-3 py-1.5 rounded-md hover:bg-blue-100 transition-colors text-xs font-medium">Detail</a>
                            @if ($message->status === 'unread')
                                <form method="POST" action="{{ route('admin.contact-messages.mark-as-read', $message) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="inline-flex items-center gap-1 bg-gray-100 text-gray-600 px-3 py-1.5 rounded-md hover:bg-gray-200 transition-colors text-xs font-medium">Tandai Dibaca</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.contact-messages.destroy', $message) }}" class="inline" onsubmit="return confirm('Hapus pesan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1 bg-red-50 text-red-600 px-3 py-1.5 rounded-md hover:bg-red-100 transition-colors text-xs font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="flex flex-col items-center justify-center py-12 text-gray-400">
                                <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <p class="text-sm">Belum ada pesan masuk.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if ($messages->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
@endsection
