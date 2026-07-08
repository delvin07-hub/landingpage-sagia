@extends('admin.layouts.admin')

@section('title', 'Edit Portofolio Layanan - Admin SAGIA')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.service-portfolios.index') }}" class="text-blue-600 hover:underline">&larr; Kembali</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Edit Portofolio Layanan</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.service-portfolios.update', $servicePortfolio) }}" enctype="multipart/form-data" data-loading>
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="subsidiary_id" class="block text-sm font-medium text-gray-700 mb-1">Anak Perusahaan</label>
                <select name="subsidiary_id" id="subsidiary_id" class="w-full px-3 py-2 border rounded-md @error('subsidiary_id') border-red-500 @enderror" required>
                    <option value="">— Pilih —</option>
                    @foreach ($subsidiaries as $sub)
                        <option value="{{ $sub->id }}" {{ old('subsidiary_id', $servicePortfolio->subsidiary_id) == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                    @endforeach
                </select>
                @error('subsidiary_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Foto Utama</label>
                <div class="upload-zone-single relative flex flex-col items-center justify-center border-2 border-dashed border-gray-300 rounded-lg p-6 cursor-pointer hover:border-blue-400 hover:bg-blue-50/30 transition-all duration-200 @error('main_image') border-red-400 @enderror"
                     onclick="document.getElementById('main_image').click()"
                     ondragover="event.preventDefault(); this.classList.add('border-blue-500', 'bg-blue-50')"
                     ondragleave="this.classList.remove('border-blue-500', 'bg-blue-50')"
                     ondrop="event.preventDefault(); this.classList.remove('border-blue-500', 'bg-blue-50'); document.getElementById('main_image').files=event.dataTransfer.files; previewSingleImage(event.dataTransfer.files[0]);">
                    <div id="single-preview" class="{{ $servicePortfolio->main_image_path ? '' : 'hidden' }} mb-3">
                        <img src="{{ $servicePortfolio->main_image_path ? asset('storage/' . $servicePortfolio->main_image_path) : '' }}" alt="preview" class="h-40 w-full object-cover rounded-lg border">
                    </div>
                    <div id="single-placeholder" class="{{ $servicePortfolio->main_image_path ? 'hidden' : '' }} flex flex-col items-center text-gray-400">
                        <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="text-sm">Klik atau seret gambar ke sini</p>
                        <p class="text-xs mt-1">JPEG, PNG, WebP. Maks. 5 MB</p>
                    </div>
                    <button type="button" id="single-remove" class="mt-2 text-xs text-red-600 hover:text-red-700 font-medium" onclick="removeSingleImage()">Hapus</button>
                </div>
                <input type="file" name="main_image" id="main_image" accept="image/*" class="hidden" onchange="previewSingleImage(this.files[0])">
                @error('main_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" id="description" rows="4" class="w-full px-3 py-2 border rounded-md @error('description') border-red-500 @enderror">{{ old('description', $servicePortfolio->description) }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Foto Galeri</label>

                @if ($servicePortfolio->images->isNotEmpty())
                    <div class="mb-4">
                        <p class="text-sm text-gray-500 mb-2">{{ $servicePortfolio->images->count() }} foto tersimpan</p>
                        <div class="grid grid-cols-4 gap-3">
                            @foreach ($servicePortfolio->images as $img)
                                <div class="relative group">
                                    <img src="{{ asset('storage/' . $img->image_path) }}" alt="" class="h-28 w-full object-cover rounded-lg border shadow-sm group-hover:shadow-md transition-shadow">
                                    <form method="POST" action="{{ route('admin.service-portfolios.images.destroy', $img) }}" onsubmit="return confirm('Hapus gambar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="absolute top-1.5 right-1.5 bg-white/80 hover:bg-red-600 text-gray-600 hover:text-white rounded-full w-6 h-6 flex items-center justify-center text-xs shadow transition-all duration-200">&times;</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="upload-zone-gallery relative flex flex-col items-center justify-center border-2 border-dashed border-gray-300 rounded-lg p-6 cursor-pointer hover:border-blue-400 hover:bg-blue-50/30 transition-all duration-200 @error('gallery_images.*') border-red-400 @enderror"
                     onclick="document.getElementById('gallery_images').click()"
                     ondragover="event.preventDefault(); this.classList.add('border-blue-500', 'bg-blue-50')"
                     ondragleave="this.classList.remove('border-blue-500', 'bg-blue-50')"
                     ondrop="event.preventDefault(); this.classList.remove('border-blue-500', 'bg-blue-50'); document.getElementById('gallery_images').files=event.dataTransfer.files; previewGalleryImages();">
                    <div id="gallery-placeholder" class="flex flex-col items-center text-gray-400">
                        <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="text-sm">Klik atau seret foto galeri baru di sini</p>
                        <p class="text-xs mt-1">Foto baru akan ditambahkan ke galeri. JPEG, PNG, WebP. Maks. 5 MB per foto</p>
                    </div>
                    <div id="gallery-preview" class="hidden w-full mt-3">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-sm font-medium text-gray-700" id="gallery-count">0 foto dipilih</span>
                            <button type="button" class="text-xs text-red-600 hover:text-red-700 font-medium ml-auto" onclick="removeAllGallery()">Hapus semua</button>
                        </div>
                        <div id="gallery-thumbs" class="grid grid-cols-4 gap-2"></div>
                    </div>
                </div>
                <input type="file" name="gallery_images[]" id="gallery_images" accept="image/*" multiple class="hidden" onchange="previewGalleryImages()">
                @error('gallery_images.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="order" class="block text-sm font-medium text-gray-700 mb-1">Order</label>
                    <input type="number" name="order" id="order" value="{{ old('order', $servicePortfolio->order) }}" class="w-full px-3 py-2 border rounded-md @error('order') border-red-500 @enderror">
                    @error('order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Publikasi</label>
                    <label class="relative inline-flex items-center cursor-pointer gap-3">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1"
                               class="sr-only peer"
                               {{ old('is_active', $servicePortfolio->is_active) ? 'checked' : '' }}>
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

@section('scripts')
<script>
function previewSingleImage(file) {
    var zone = document.querySelector('.upload-zone-single');
    var preview = document.getElementById('single-preview');
    var placeholder = document.getElementById('single-placeholder');
    if (!file) { return; }
    var reader = new FileReader();
    reader.onload = function(e) {
        preview.querySelector('img').src = e.target.result;
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
        zone.classList.add('border-blue-400', 'bg-blue-50/30');
    };
    reader.readAsDataURL(file);
}
function removeSingleImage() {
    var input = document.getElementById('main_image');
    input.value = '';
    document.getElementById('single-preview').classList.add('hidden');
    document.getElementById('single-placeholder').classList.remove('hidden');
    var zone = document.querySelector('.upload-zone-single');
    zone.classList.remove('border-blue-400', 'bg-blue-50/30');
}
function previewGalleryImages() {
    var files = document.getElementById('gallery_images').files;
    var container = document.getElementById('gallery-thumbs');
    var previewDiv = document.getElementById('gallery-preview');
    var placeholder = document.getElementById('gallery-placeholder');
    var countSpan = document.getElementById('gallery-count');
    container.innerHTML = '';
    if (files.length === 0) {
        previewDiv.classList.add('hidden');
        placeholder.classList.remove('hidden');
        return;
    }
    previewDiv.classList.remove('hidden');
    placeholder.classList.add('hidden');
    countSpan.textContent = files.length + ' foto baru dipilih';
    Array.from(files).forEach(function(file, index) {
        var reader = new FileReader();
        var col = document.createElement('div');
        col.className = 'relative group';
        var img = document.createElement('img');
        img.className = 'h-24 w-full object-cover rounded-lg border';
        col.appendChild(img);
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'absolute -top-1.5 -right-1.5 bg-red-600 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity hover:bg-red-700';
        btn.innerHTML = '&times;';
        btn.onclick = function() { removeGalleryItem(index); };
        col.appendChild(btn);
        reader.onload = function(e) { img.src = e.target.result; };
        reader.readAsDataURL(file);
        container.appendChild(col);
    });
}
function removeGalleryItem(index) {
    var input = document.getElementById('gallery_images');
    var dt = new DataTransfer();
    Array.from(input.files).forEach(function(file, i) {
        if (i !== index) { dt.items.add(file); }
    });
    input.files = dt.files;
    previewGalleryImages();
}
function removeAllGallery() {
    document.getElementById('gallery_images').value = '';
    previewGalleryImages();
}
</script>
@endsection