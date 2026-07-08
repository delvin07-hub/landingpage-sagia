<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServicePortfolio;
use App\Models\ServicePortfolioImage;
use App\Models\Subsidiary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ServicePortfolioController extends Controller
{
    public function index(): View
    {
        $portfolios = ServicePortfolio::with('subsidiary')->withCount('images')->orderBy('order')->get();

        return view('admin.service-portfolios.index', compact('portfolios'));
    }

    public function create(): View
    {
        $subsidiaries = Subsidiary::orderBy('name')->get();

        return view('admin.service-portfolios.create', compact('subsidiaries'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'subsidiary_id' => ['required', 'exists:subsidiaries,id'],
            'description' => ['nullable', 'string'],
            'main_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'gallery_images' => ['nullable', 'array'],
            'gallery_images.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'order' => ['integer', 'min:0'],
        ]);

        if ($request->hasFile('main_image')) {
            $data['main_image_path'] = $request->file('main_image')->store('service-portfolios', 'public');
        }

        $portfolio = ServicePortfolio::create($data);

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $i => $file) {
                $path = $file->store('service-portfolios/gallery', 'public');
                $portfolio->images()->create([
                    'image_path' => $path,
                    'order' => $i,
                ]);
            }
        }

        return redirect()->route('admin.service-portfolios.index')
            ->with('success', 'Portfolio layanan berhasil ditambahkan.');
    }

    public function edit(ServicePortfolio $servicePortfolio): View
    {
        $subsidiaries = Subsidiary::orderBy('name')->get();
        $servicePortfolio->load('images');

        return view('admin.service-portfolios.edit', compact('servicePortfolio', 'subsidiaries'));
    }

    public function update(Request $request, ServicePortfolio $servicePortfolio): RedirectResponse
    {
        $data = $request->validate([
            'subsidiary_id' => ['required', 'exists:subsidiaries,id'],
            'description' => ['nullable', 'string'],
            'main_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'gallery_images' => ['nullable', 'array'],
            'gallery_images.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'order' => ['integer', 'min:0'],
        ]);

        if ($request->hasFile('main_image')) {
            if ($servicePortfolio->main_image_path) {
                Storage::disk('public')->delete($servicePortfolio->main_image_path);
            }
            $data['main_image_path'] = $request->file('main_image')->store('service-portfolios', 'public');
        }

        $servicePortfolio->update($data);

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $i => $file) {
                $path = $file->store('service-portfolios/gallery', 'public');
                $servicePortfolio->images()->create([
                    'image_path' => $path,
                    'order' => $i,
                ]);
            }
        }

        return redirect()->route('admin.service-portfolios.index')
            ->with('success', 'Portfolio layanan berhasil diperbarui.');
    }

    public function destroy(ServicePortfolio $servicePortfolio): RedirectResponse
    {
        if ($servicePortfolio->main_image_path) {
            Storage::disk('public')->delete($servicePortfolio->main_image_path);
        }

        foreach ($servicePortfolio->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $servicePortfolio->images()->delete();
        $servicePortfolio->delete();

        return redirect()->route('admin.service-portfolios.index')
            ->with('success', 'Portfolio layanan berhasil dihapus.');
    }

    public function destroyImage(ServicePortfolioImage $image): RedirectResponse
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Gambar berhasil dihapus.');
    }
}
