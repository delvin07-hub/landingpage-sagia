@extends('admin.layouts.admin')

@section('title', 'Company Profile - Admin SAGIA')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Company Profile</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.company-profile.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Perusahaan</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $companyProfile->name) }}" class="w-full px-3 py-2 border rounded-md" required>
                </div>
                <div>
                    <label for="brand_name" class="block text-sm font-medium text-gray-700 mb-1">Brand Name</label>
                    <input type="text" name="brand_name" id="brand_name" value="{{ old('brand_name', $companyProfile->brand_name) }}" class="w-full px-3 py-2 border rounded-md" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="tagline" class="block text-sm font-medium text-gray-700 mb-1">Tagline</label>
                <input type="text" name="tagline" id="tagline" value="{{ old('tagline', $companyProfile->tagline) }}" class="w-full px-3 py-2 border rounded-md">
            </div>

            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" id="description" rows="5" class="w-full px-3 py-2 border rounded-md">{{ old('description', $companyProfile->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $companyProfile->email) }}" class="w-full px-3 py-2 border rounded-md">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $companyProfile->phone) }}" class="w-full px-3 py-2 border rounded-md">
                </div>
            </div>

            <div class="mb-4">
                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                <textarea name="address" id="address" rows="3" class="w-full px-3 py-2 border rounded-md">{{ old('address', $companyProfile->address) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="maps_url" class="block text-sm font-medium text-gray-700 mb-1">Google Maps URL</label>
                <input type="url" name="maps_url" id="maps_url" value="{{ old('maps_url', $companyProfile->maps_url) }}" class="w-full px-3 py-2 border rounded-md">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="instagram_url" class="block text-sm font-medium text-gray-700 mb-1">Instagram URL</label>
                    <input type="url" name="instagram_url" id="instagram_url" value="{{ old('instagram_url', $companyProfile->instagram_url) }}" class="w-full px-3 py-2 border rounded-md">
                </div>
                <div>
                    <label for="linkedin_url" class="block text-sm font-medium text-gray-700 mb-1">LinkedIn URL</label>
                    <input type="url" name="linkedin_url" id="linkedin_url" value="{{ old('linkedin_url', $companyProfile->linkedin_url) }}" class="w-full px-3 py-2 border rounded-md">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4 mb-4">
                <div>
                    <label for="logo" class="block text-sm font-medium text-gray-700 mb-1">Logo</label>
                    @if ($companyProfile->logo_path)
                        <div class="mb-2"><img src="{{ asset('storage/' . $companyProfile->logo_path) }}" alt="" class="h-16 rounded"></div>
                    @endif
                    <input type="file" name="logo" id="logo" class="w-full">
                </div>
                <div>
                    <label for="hero_image" class="block text-sm font-medium text-gray-700 mb-1">Hero Image</label>
                    @if ($companyProfile->hero_image_path)
                        <div class="mb-2"><img src="{{ asset('storage/' . $companyProfile->hero_image_path) }}" alt="" class="h-16 rounded"></div>
                    @endif
                    <input type="file" name="hero_image" id="hero_image" class="w-full">
                </div>
                <div>
                    <label for="about_image" class="block text-sm font-medium text-gray-700 mb-1">About Image</label>
                    @if ($companyProfile->about_image_path)
                        <div class="mb-2"><img src="{{ asset('storage/' . $companyProfile->about_image_path) }}" alt="" class="h-16 rounded"></div>
                    @endif
                    <input type="file" name="about_image" id="about_image" class="w-full">
                </div>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Simpan</button>
        </form>
    </div>
@endsection
