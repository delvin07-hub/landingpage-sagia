@extends('admin.layouts.admin')

@section('title', 'Tambah Portofolio Layanan - Admin SAGIA')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.service-portfolios.index') }}" class="text-blue-600 hover:underline">&larr; Kembali</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Tambah Portofolio Layanan</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.service-portfolios.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="subsidiary_id" class="block text-sm font-medium text-gray-700 mb-1">Anak Perusahaan</label>
                <select name="subsidiary_id" id="subsidiary_id" class="w-full px-3 py-2 border rounded-md @error('subsidiary_id') border-red-500 @enderror" required>
                    <option value="">— Pilih —</option>
                    @foreach ($subsidiaries as $sub)
                        <option value="{{ $sub->id }}" {{ old('subsidiary_id') == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                    @endforeach
                </select>
                @error('subsidiary_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="main_image" class="block text-sm font-medium text-gray-700 mb-1">Foto Utama</label>
                <input type="file" name="main_image" id="main_image" accept="image/*" class="w-full @error('main_image') border-red-500 @enderror">
                @error('main_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" id="description" rows="4" class="w-full px-3 py-2 border rounded-md @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="gallery_images" class="block text-sm font-medium text-gray-700 mb-1">Foto Galeri (bisa pilih banyak)</label>
                <input type="file" name="gallery_images[]" id="gallery_images" accept="image/*" multiple class="w-full @error('gallery_images.*') border-red-500 @enderror">
                <p class="text-xs text-gray-400 mt-1">Pilih beberapa foto sekaligus untuk ditampilkan di galeri.</p>
                @error('gallery_images.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="order" class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                    <input type="number" name="order" id="order" value="{{ old('order', 0) }}" class="w-full px-3 py-2 border rounded-md @error('order') border-red-500 @enderror">
                    @error('order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Publikasi</label>
                    <label class="relative inline-flex items-center cursor-pointer gap-3">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1"
                               class="sr-only peer"
                               {{ old('is_active', true) ? 'checked' : '' }}>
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