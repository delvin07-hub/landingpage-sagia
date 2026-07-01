@extends('admin.layouts.admin')

@section('title', 'Edit Bidang Bisnis - Admin SAGIA')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.business-sectors.index') }}" class="text-blue-600 hover:underline">&larr; Kembali</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Edit Bidang Bisnis</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.business-sectors.update', $businessSector) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                <input type="text" name="name" id="name" value="{{ old('name', $businessSector->name) }}" class="w-full px-3 py-2 border rounded-md" required>
            </div>

            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" id="description" rows="4" class="w-full px-3 py-2 border rounded-md">{{ old('description', $businessSector->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                @if ($businessSector->image_path)
                    <div class="mb-2"><img src="{{ asset('storage/' . $businessSector->image_path) }}" alt="" class="h-32 rounded"></div>
                @endif
                <input type="file" name="image" id="image" class="w-full">
            </div>

            <div class="mb-4">
                <label for="icon" class="block text-sm font-medium text-gray-700 mb-1">Ikon</label>
                @if ($businessSector->icon_path)
                    <div class="mb-2"><img src="{{ asset('storage/' . $businessSector->icon_path) }}" alt="" class="h-16 rounded"></div>
                @endif
                <input type="file" name="icon" id="icon" class="w-full">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="order" class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                    <input type="number" name="order" id="order" value="{{ old('order', $businessSector->order) }}" class="w-full px-3 py-2 border rounded-md">
                </div>
                <div>
                    <label class="flex items-center mt-6">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $businessSector->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600">
                        <span class="ml-2 text-sm text-gray-700">Aktif</span>
                    </label>
                </div>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-all duration-200 hover:shadow-md active:scale-[0.98]">Simpan</button>
        </form>
    </div>
@endsection
