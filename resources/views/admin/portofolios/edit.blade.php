@extends('admin.layouts.admin')

@section('title', 'Edit Portofolio SAGIA - Admin SAGIA')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.portofolios.index') }}" class="text-blue-600 hover:underline">&larr; Kembali</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Edit Portofolio SAGIA</h1>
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
                <textarea name="description" id="description" rows="4" class="w-full px-3 py-2 border rounded-md @error('description') border-red-500 @enderror">{{ old('description', $portofolio->description) }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Utama</label>
                @if ($portofolio->image_path)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $portofolio->image_path) }}" alt="" class="h-32 rounded object-cover">
                    </div>
                @endif
                <input type="file" name="image" id="image" accept="image/*" class="w-full @error('image') border-red-500 @enderror">
                @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Foto Galeri</label>

                @if ($portofolio->images->isNotEmpty())
                    <div class="flex flex-wrap gap-3 mb-3">
                        @foreach ($portofolio->images as $img)
                            <div class="relative group">
                                <img src="{{ asset('storage/' . $img->image_path) }}" alt="" class="h-24 w-24 rounded object-cover border">
                                <form method="POST" action="{{ route('portofolios.images.destroy', $img) }}" class="absolute top-1 right-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-700" onclick="return confirm('Hapus gambar ini?')">&times;</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-400 mb-3">Belum ada foto galeri.</p>
                @endif

                <label for="gallery_images" class="block text-sm font-medium text-gray-700 mb-1">Tambah Foto Galeri Baru</label>
                <input type="file" name="gallery_images[]" id="gallery_images" accept="image/*" multiple class="w-full @error('gallery_images.*') border-red-500 @enderror">
                <p class="text-xs text-gray-400 mt-1">Pilih beberapa foto sekaligus. Foto baru akan ditambahkan ke galeri.</p>
                @error('gallery_images.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="order" class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                    <input type="number" name="order" id="order" value="{{ old('order', $portofolio->order) }}" class="w-full px-3 py-2 border rounded-md @error('order') border-red-500 @enderror">
                    @error('order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Publikasi</label>
                    <label class="relative inline-flex items-center cursor-pointer gap-3">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1"
                               class="sr-only peer"
                               {{ old('is_active', $portofolio->is_active) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:bg-blue-600 transition-colors"></div>
                        <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow peer-checked:translate-x-5 transition-transform"></div>
                        <span class="text-sm text-gray-600 peer-checked:text-blue-600 font-medium">
                            <span class="peer-checked:hidden">Draft</span>
                            <span class="hidden peer-checked:inline">Publik</span>
                        </span>
                    </label>
                </div>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-all duration-200 hover:shadow-md active:scale-[0.98]">Simpan</button>
        </form>
    </div>
@endsection
