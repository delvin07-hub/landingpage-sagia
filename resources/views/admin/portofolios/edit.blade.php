@extends('admin.layouts.admin')

@section('title', 'Edit Portofolio - Admin SAGIA')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.portofolios.index') }}" class="text-blue-600 hover:underline">&larr; Kembali</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Edit Portofolio</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.portofolios.update', $portofolio) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                <input type="text" name="title" id="title" value="{{ old('title', $portofolio->title) }}" class="w-full px-3 py-2 border rounded-md @error('title') border-red-500 @enderror" required>
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $portofolio->slug) }}" class="w-full px-3 py-2 border rounded-md @error('slug') border-red-500 @enderror" required>
                @error('slug') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <input type="hidden" name="description" id="description" value="{{ old('description', $portofolio->description) }}">
                <trix-editor input="description" class="trix-content @error('description') border-red-500 @enderror"></trix-editor>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Konten</label>
                <input type="hidden" name="content" id="content" value="{{ old('content', $portofolio->content) }}">
                <trix-editor input="content" class="trix-content @error('content') border-red-500 @enderror"></trix-editor>
                @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                @if ($portofolio->image_path)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $portofolio->image_path) }}" alt="" class="h-32 rounded">
                    </div>
                @endif
                <input type="file" name="image" id="image" class="w-full @error('image') border-red-500 @enderror">
                @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="order" class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                    <input type="number" name="order" id="order" value="{{ old('order', $portofolio->order) }}" class="w-full px-3 py-2 border rounded-md @error('order') border-red-500 @enderror">
                    @error('order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="flex items-center mt-6">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $portofolio->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600">
                        <span class="ml-2 text-sm text-gray-700">Aktif</span>
                    </label>
                </div>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Simpan</button>
        </form>
    </div>
@endsection
