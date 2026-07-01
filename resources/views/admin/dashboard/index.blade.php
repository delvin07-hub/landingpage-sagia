@extends('admin.layouts.admin')

@section('title', 'Dashboard - Admin SAGIA')

@section('content')
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Dashboard</h1>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-l-blue-500 flex flex-col transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Portofolio</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['portofolios'] }}</p>
                </div>
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-3 rounded-full shadow-sm">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
            </div>
            <a href="{{ route('admin.portofolios.index') }}" class="text-blue-600 text-sm mt-auto inline-block hover:underline font-medium">Kelola Portofolio &rarr;</a>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-l-amber-400 flex flex-col transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Pesan Masuk</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['unread_messages'] }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">Belum dibaca</p>
                </div>
                <div class="bg-gradient-to-br from-amber-400 to-orange-500 p-3 rounded-full shadow-sm">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <a href="{{ route('admin.contact-messages.index') }}" class="text-blue-600 text-sm mt-auto inline-block hover:underline font-medium">Lihat Pesan &rarr;</a>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-l-green-500 flex flex-col transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Anak Perusahaan</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['subsidiaries'] }}</p>
                </div>
                <div class="bg-gradient-to-br from-green-500 to-emerald-600 p-3 rounded-full shadow-sm">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
            </div>
            <a href="{{ route('admin.subsidiaries.index') }}" class="text-blue-600 text-sm mt-auto inline-block hover:underline font-medium">Kelola Anak Perusahaan &rarr;</a>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-l-purple-500 flex flex-col transition-all duration-200 hover:shadow-md hover:-translate-y-0.5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Pesan</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_messages'] }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">Sepanjang waktu</p>
                </div>
                <div class="bg-gradient-to-br from-purple-500 to-violet-600 p-3 rounded-full shadow-sm">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <a href="{{ route('admin.contact-messages.index') }}" class="text-blue-600 text-sm mt-auto inline-block hover:underline font-medium">Lihat Semua Pesan &rarr;</a>
        </div>
    </div>

    {{-- Recent Messages --}}
    <div class="bg-white rounded-lg shadow mt-8 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-800">Pesan Terbaru</h2>
            <a href="{{ route('admin.contact-messages.index') }}" class="text-blue-600 text-sm hover:underline font-medium">Lihat Semua</a>
        </div>
        @if ($recentMessages->count())
            <div class="divide-y divide-gray-100">
                @foreach ($recentMessages as $message)
                    <div class="flex items-center justify-between px-6 py-3.5 hover:bg-gray-50 transition-colors {{ $message->status === 'unread' ? 'bg-blue-50/30' : '' }}">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-gray-800 truncate">{{ $message->name }}</span>
                                @if ($message->status === 'unread')
                                    <span class="w-2 h-2 rounded-full bg-blue-500 shrink-0"></span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-400 truncate mt-0.5">{{ $message->subject ?? 'Tidak ada subjek' }}</p>
                        </div>
                        <div class="flex items-center gap-3 ml-4 shrink-0">
                            <span class="text-xs text-gray-400">{{ $message->created_at->diffForHumans() }}</span>
                            <a href="{{ route('admin.contact-messages.show', $message) }}" class="inline-flex items-center gap-1 bg-blue-50 text-blue-600 px-2.5 py-1 rounded-md hover:bg-blue-100 transition-colors text-xs font-medium">Detail</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="flex flex-col items-center justify-center py-12 text-gray-400">
                <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <p class="text-sm">Belum ada pesan masuk.</p>
            </div>
        @endif
    </div>

    {{-- Quick Actions --}}
    <div class="mt-8">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Aksi Cepat</h2>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.portofolios.create') }}" class="inline-flex items-center gap-2 bg-white border border-gray-200 text-gray-700 px-4 py-2.5 rounded-lg hover:bg-gray-50 hover:border-gray-300 transition-all text-sm font-medium shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Portofolio
            </a>
            <a href="{{ route('admin.subsidiaries.create') }}" class="inline-flex items-center gap-2 bg-white border border-gray-200 text-gray-700 px-4 py-2.5 rounded-lg hover:bg-gray-50 hover:border-gray-300 transition-all text-sm font-medium shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Anak Perusahaan
            </a>
            <a href="{{ route('admin.company-profile.edit') }}" class="inline-flex items-center gap-2 bg-white border border-gray-200 text-gray-700 px-4 py-2.5 rounded-lg hover:bg-gray-50 hover:border-gray-300 transition-all text-sm font-medium shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/></svg>
                Edit Company Profile
            </a>
            <a href="{{ route('admin.visions.edit') }}" class="inline-flex items-center gap-2 bg-white border border-gray-200 text-gray-700 px-4 py-2.5 rounded-lg hover:bg-gray-50 hover:border-gray-300 transition-all text-sm font-medium shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                Edit Visi & Misi
            </a>
        </div>
    </div>
@endsection
