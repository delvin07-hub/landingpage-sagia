@extends('admin.layouts.admin')

@section('title', 'Tambah Anak Perusahaan - Admin SAGIA')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.subsidiaries.index') }}" class="text-blue-600 hover:underline">&larr; Kembali</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Tambah Anak Perusahaan</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.subsidiaries.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full px-3 py-2 border rounded-md" required>
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="tagline" class="block text-sm font-medium text-gray-700 mb-1">Tagline</label>
                <input type="text" name="tagline" id="tagline" value="{{ old('tagline') }}" placeholder="Tampil di Beranda sebagai tagline" class="w-full px-3 py-2 border rounded-md">
                @error('tagline') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label>
                <textarea name="description" id="description" rows="3" class="w-full px-3 py-2 border rounded-md">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Lengkap (Konten Detail)</label>
                <textarea name="content" id="content" rows="6" class="w-full px-3 py-2 border rounded-md">{{ old('content') }}</textarea>
                @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="website_url" class="block text-sm font-medium text-gray-700 mb-1">Website URL</label>
                <input type="text" name="website_url" id="website_url" value="{{ old('website_url') }}" placeholder="https://example.com" class="w-full px-3 py-2 border rounded-md">
                @error('website_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="instagram_url" class="block text-sm font-medium text-gray-700 mb-1">Instagram URL</label>
                <input type="text" name="instagram_url" id="instagram_url" value="{{ old('instagram_url') }}" placeholder="https://instagram.com/..." class="w-full px-3 py-2 border rounded-md">
                @error('instagram_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-3 gap-4 mb-4">
                <div>
                    <label for="contact_phone" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                    <input type="text" name="contact_phone" id="contact_phone" value="{{ old('contact_phone') }}" class="w-full px-3 py-2 border rounded-md">
                    @error('contact_phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="contact_email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email') }}" class="w-full px-3 py-2 border rounded-md">
                    @error('contact_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="whatsapp" class="block text-sm font-medium text-gray-700 mb-1">No. WhatsApp</label>
                    <input type="text" name="whatsapp" id="whatsapp" value="{{ old('whatsapp') }}" placeholder="62812xxxx" class="w-full px-3 py-2 border rounded-md">
                    @error('whatsapp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="logo" class="block text-sm font-medium text-gray-700 mb-1">Logo</label>
                <input type="file" name="logo" id="logo" class="w-full">
                @error('logo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="order" class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                <input type="number" name="order" id="order" value="{{ old('order', 0) }}" class="w-full px-3 py-2 border rounded-md">
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-all duration-200 hover:shadow-md active:scale-[0.98]">Simpan</button>
        </form>
    </div>
@endsection
