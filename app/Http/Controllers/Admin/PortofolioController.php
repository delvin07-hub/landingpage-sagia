<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portofolio;
use App\Models\PortofolioImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PortofolioController extends Controller
{
    public function index(): View
    {
        $portofolios = Portofolio::withCount('images')->orderBy('order')->get();

        return view('admin.portofolios.index', compact('portofolios'));
    }

    public function create(): View
    {
        return view('admin.portofolios.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:portofolios,slug'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'gallery_images' => ['nullable', 'array'],
            'gallery_images.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'is_active' => ['boolean'],
            'order' => ['integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('portofolios', 'public');
        }

        $portofolio = Portofolio::create($data);

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $i => $file) {
                $path = $file->store('portofolios/gallery', 'public');
                $portofolio->images()->create([
                    'image_path' => $path,
                    'order' => $i,
                ]);
            }
        }

        return redirect()->route('admin.portofolios.index')
            ->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function edit(Portofolio $portofolio): View
    {
        $portofolio->load('images');

        return view('admin.portofolios.edit', compact('portofolio'));
    }

    public function update(Request $request, Portofolio $portofolio): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:portofolios,slug,'.$portofolio->id],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'gallery_images' => ['nullable', 'array'],
            'gallery_images.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'is_active' => ['boolean'],
            'order' => ['integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($portofolio->image_path) {
                Storage::disk('public')->delete($portofolio->image_path);
            }
            $data['image_path'] = $request->file('image')->store('portofolios', 'public');
        }

        $portofolio->update($data);

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $i => $file) {
                $path = $file->store('portofolios/gallery', 'public');
                $portofolio->images()->create([
                    'image_path' => $path,
                    'order' => $i,
                ]);
            }
        }

        return redirect()->route('admin.portofolios.index')
            ->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Portofolio $portofolio): RedirectResponse
    {
        if ($portofolio->image_path) {
            Storage::disk('public')->delete($portofolio->image_path);
        }

        foreach ($portofolio->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $portofolio->images()->delete();
        $portofolio->delete();

        return redirect()->route('admin.portofolios.index')
            ->with('success', 'Portofolio berhasil dihapus.');
    }

    public function destroyImage(PortofolioImage $image): RedirectResponse
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Gambar berhasil dihapus.');
    }
}
