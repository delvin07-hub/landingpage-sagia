@extends('admin.layouts.admin')

@section('title', 'Detail Pesan - Admin SAGIA')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.contact-messages.index') }}" class="text-blue-600 hover:underline">&larr; Kembali</a>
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

        @if ($contactMessage->status === 'unread')
            <div class="mt-6">
                <form method="POST" action="{{ route('admin.contact-messages.mark-as-read', $contactMessage) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Tandai Sudah Dibaca</button>
                </form>
            </div>
        @endif
    </div>
@endsection
