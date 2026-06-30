<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusinessSector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BusinessSectorController extends Controller
{
    public function index(): View
    {
        $businessSectors = BusinessSector::withCount('subsidiaries')->orderBy('order')->get();

        return view('admin.business-sectors.index', compact('businessSectors'));
    }

    public function create(): View
    {
        return view('admin.business-sectors.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'icon' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:1024'],
            'is_active' => ['boolean'],
            'order' => ['integer', 'min:0'],
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('business-sectors', 'public');
        }

        if ($request->hasFile('icon')) {
            $data['icon_path'] = $request->file('icon')->store('business-sectors/icons', 'public');
        }

        BusinessSector::create($data);

        return redirect()->route('admin.business-sectors.index')
            ->with('success', 'Bidang bisnis berhasil ditambahkan.');
    }

    public function edit(BusinessSector $businessSector): View
    {
        return view('admin.business-sectors.edit', compact('businessSector'));
    }

    public function update(Request $request, BusinessSector $businessSector): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'icon' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:1024'],
            'is_active' => ['boolean'],
            'order' => ['integer', 'min:0'],
        ]);

        if ($request->hasFile('image')) {
            if ($businessSector->image_path) {
                Storage::disk('public')->delete($businessSector->image_path);
            }
            $data['image_path'] = $request->file('image')->store('business-sectors', 'public');
        }

        if ($request->hasFile('icon')) {
            if ($businessSector->icon_path) {
                Storage::disk('public')->delete($businessSector->icon_path);
            }
            $data['icon_path'] = $request->file('icon')->store('business-sectors/icons', 'public');
        }

        $businessSector->update($data);

        return redirect()->route('admin.business-sectors.index')
            ->with('success', 'Bidang bisnis berhasil diperbarui.');
    }

    public function destroy(BusinessSector $businessSector): RedirectResponse
    {
        if ($businessSector->image_path) {
            Storage::disk('public')->delete($businessSector->image_path);
        }

        if ($businessSector->icon_path) {
            Storage::disk('public')->delete($businessSector->icon_path);
        }

        $businessSector->delete();

        return redirect()->route('admin.business-sectors.index')
            ->with('success', 'Bidang bisnis berhasil dihapus.');
    }
}
