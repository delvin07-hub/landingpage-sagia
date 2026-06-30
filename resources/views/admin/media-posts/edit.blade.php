@extends('admin.layouts.admin')

@section('title', 'Edit Media Post - Admin SAGIA')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.media-posts.index') }}" class="text-blue-600 hover:underline">&larr; Kembali</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Edit Media Post</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.media-posts.update', $mediaPost) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                <input type="text" name="title" id="title" value="{{ old('title', $mediaPost->title) }}" class="w-full px-3 py-2 border rounded-md @error('title') border-red-500 @enderror" required>
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $mediaPost->slug) }}" class="w-full px-3 py-2 border rounded-md @error('slug') border-red-500 @enderror" required>
                @error('slug') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
                <select name="type" id="type" class="w-full px-3 py-2 border rounded-md" required>
                    @foreach (['news' => 'News', 'article' => 'Artikel', 'press_release' => 'Press Release', 'gallery' => 'Galeri'] as $val => $label)
                        <option value="{{ $val }}" {{ old('type', $mediaPost->type) == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1">Ringkasan</label>
                <textarea name="excerpt" id="excerpt" rows="3" class="w-full px-3 py-2 border rounded-md">{{ old('excerpt', $mediaPost->excerpt) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Konten</label>
                <textarea name="content" id="content" rows="10" class="w-full px-3 py-2 border rounded-md">{{ old('content', $mediaPost->content) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="thumbnail" class="block text-sm font-medium text-gray-700 mb-1">Thumbnail</label>
                @if ($mediaPost->thumbnail_path)
                    <div class="mb-2"><img src="{{ asset('storage/' . $mediaPost->thumbnail_path) }}" alt="" class="h-32 rounded"></div>
                @endif
                <input type="file" name="thumbnail" id="thumbnail" class="w-full">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="published_at" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Publikasi</label>
                    <input type="datetime-local" name="published_at" id="published_at"
                        value="{{ old('published_at', $mediaPost->published_at ? $mediaPost->published_at->format('Y-m-d\TH:i') : '') }}"
                        class="w-full px-3 py-2 border rounded-md">
                </div>
                <div>
                    <label class="flex items-center mt-6">
                        <input type="checkbox" name="is_published" value="1" {{ old('is_published', $mediaPost->is_published) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600">
                        <span class="ml-2 text-sm text-gray-700">Dipublikasi</span>
                    </label>
                </div>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Simpan</button>
        </form>
    </div>
@endsection
