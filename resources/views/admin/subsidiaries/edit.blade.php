@extends('admin.layouts.admin')

@section('title', 'Edit Anak Perusahaan - Admin SAGIA')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.subsidiaries.index') }}" class="text-blue-600 hover:underline">&larr; Kembali</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Edit Anak Perusahaan</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.subsidiaries.update', $subsidiary) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="mb-4">
                <label for="business_sector_id" class="block text-sm font-medium text-gray-700 mb-1">Bidang Bisnis</label>
                <select name="business_sector_id" id="business_sector_id" class="w-full px-3 py-2 border rounded-md" required>
                    <option value="">-- Pilih --</option>
                    @foreach ($businessSectors as $sector)
                        <option value="{{ $sector->id }}" {{ old('business_sector_id', $subsidiary->business_sector_id) == $sector->id ? 'selected' : '' }}>{{ $sector->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                <input type="text" name="name" id="name" value="{{ old('name', $subsidiary->name) }}" class="w-full px-3 py-2 border rounded-md" required>
            </div>

            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" id="description" rows="4" class="w-full px-3 py-2 border rounded-md">{{ old('description', $subsidiary->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="website_url" class="block text-sm font-medium text-gray-700 mb-1">Website URL</label>
                <input type="text" name="website_url" id="website_url" value="{{ old('website_url', $subsidiary->website_url) }}" placeholder="https://example.com" class="w-full px-3 py-2 border rounded-md">
            </div>

            <div class="mb-4">
                <label for="logo" class="block text-sm font-medium text-gray-700 mb-1">Logo</label>
                @if ($subsidiary->logo_path)
                    <div class="mb-2"><img src="{{ asset('storage/' . $subsidiary->logo_path) }}" alt="" class="h-16 rounded"></div>
                @endif
                <input type="file" name="logo" id="logo" class="w-full">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="order" class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                    <input type="number" name="order" id="order" value="{{ old('order', $subsidiary->order) }}" class="w-full px-3 py-2 border rounded-md">
                </div>
                <div>
                    <label class="flex items-center mt-6">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $subsidiary->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600">
                        <span class="ml-2 text-sm text-gray-700">Aktif</span>
                    </label>
                </div>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Simpan</button>
        </form>
    </div>
@endsection
