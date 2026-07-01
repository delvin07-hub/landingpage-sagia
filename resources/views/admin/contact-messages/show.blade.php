@extends('admin.layouts.admin')

@section('title', 'Detail Pesan - Admin SAGIA')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.contact-messages.index') }}" class="inline-flex items-center gap-1.5 bg-gray-100 text-gray-700 px-3 py-1.5 rounded-md hover:bg-gray-200 transition-colors text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
            Kembali
        </a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Detail Pesan</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <dl class="space-y-4">
            <div>
                <dt class="text-sm font-medium text-gray-500">Nama</dt>
                <dd class="text-gray-800">{{ $contactMessage->name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Email</dt>
                <dd class="text-gray-800">{{ $contactMessage->email }}</dd>
            </div>
            @if ($contactMessage->phone)
            <div>
                <dt class="text-sm font-medium text-gray-500">Telepon</dt>
                <dd class="text-gray-800">{{ $contactMessage->phone }}</dd>
            </div>
            @endif
            <div>
                <dt class="text-sm font-medium text-gray-500">Subjek</dt>
                <dd class="text-gray-800">{{ $contactMessage->subject ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Pesan</dt>
                <dd class="text-gray-800 whitespace-pre-wrap">{{ $contactMessage->message }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Status</dt>
                <dd>
                    @if ($contactMessage->status === 'unread')
                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Belum Dibaca</span>
                    @elseif ($contactMessage->status === 'read')
                        <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">Sudah Dibaca</span>
                    @else
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Dibalas</span>
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Dikirim</dt>
                <dd class="text-gray-800">{{ $contactMessage->created_at->format('d M Y H:i') }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex gap-3">
            @if ($contactMessage->status === 'unread')
                <form method="POST" action="{{ route('admin.contact-messages.mark-as-read', $contactMessage) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-all duration-200 hover:shadow-md active:scale-[0.98]">Tandai Sudah Dibaca</button>
                </form>
            @endif
            <form method="POST" action="{{ route('admin.contact-messages.destroy', $contactMessage) }}" onsubmit="return confirm('Hapus pesan ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="bg-red-50 text-red-600 px-4 py-2 rounded-md hover:bg-red-100 transition-all duration-200 text-sm font-medium">Hapus Pesan</button>
            </form>
        </div>
    </div>
@endsection
