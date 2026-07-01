@extends('admin.layouts.admin')

@section('title', 'Edit Visi - Admin SAGIA')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Visi</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.visions.update') }}">
            @csrf @method('PUT')

            <div class="mb-4">
                <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Konten Visi</label>
                <textarea name="content" id="content" rows="5" class="w-full px-3 py-2 border rounded-md @error('content') border-red-500 @enderror" required>{{ old('content', $vision->content) }}</textarea>
                @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $vision->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600">
                    <span class="ml-2 text-sm text-gray-700">Aktif</span>
                </label>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-all duration-200 hover:shadow-md active:scale-[0.98]">Simpan</button>
        </form>

        <hr class="my-6">

        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Daftar Misi</h2>
            <a href="{{ route('admin.missions.create') }}" class="bg-blue-600 text-white px-3 py-1.5 text-sm rounded-md hover:bg-blue-700">Tambah Misi</a>
        </div>

        @php $missions = App\Models\Mission::orderBy('order')->get(); @endphp
        @forelse ($missions as $mission)
            <div class="flex items-center justify-between py-2 border-b">
                <div class="flex-1">
                    <p class="text-sm">{{ $mission->order }}. {{ $mission->content }}</p>
                </div>
                <div class="flex gap-2 ml-4">
                    <a href="{{ route('admin.missions.edit', $mission) }}" class="inline-flex items-center gap-1 bg-blue-50 text-blue-600 px-3 py-1.5 rounded-md hover:bg-blue-100 transition-colors text-xs font-medium">Edit</a>
                    <form method="POST" action="{{ route('admin.missions.destroy', $mission) }}" class="inline" onsubmit="return confirm('Hapus misi ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1 bg-red-50 text-red-600 px-3 py-1.5 rounded-md hover:bg-red-100 transition-colors text-xs font-medium">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-sm">Belum ada misi.</p>
        @endforelse
    </div>
@endsection
