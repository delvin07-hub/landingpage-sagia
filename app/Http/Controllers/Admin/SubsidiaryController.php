<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusinessSector;
use App\Models\Subsidiary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SubsidiaryController extends Controller
{
    public function index(): View
    {
        $subsidiaries = Subsidiary::with('sector')->orderBy('order')->get();

        return view('admin.subsidiaries.index', compact('subsidiaries'));
    }

    public function create(): View
    {
        $businessSectors = BusinessSector::where('is_active', true)->orderBy('order')->get();

        return view('admin.subsidiaries.create', compact('businessSectors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'business_sector_id' => ['required', 'exists:business_sectors,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'website_url' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'is_active' => ['boolean'],
            'order' => ['integer', 'min:0'],
        ]);

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('subsidiaries', 'public');
        }

        Subsidiary::create($data);

        return redirect()->route('admin.subsidiaries.index')
            ->with('success', 'Anak perusahaan berhasil ditambahkan.');
    }

    public function edit(Subsidiary $subsidiary): View
    {
        $businessSectors = BusinessSector::where('is_active', true)->orderBy('order')->get();

        return view('admin.subsidiaries.edit', compact('subsidiary', 'businessSectors'));
    }

    public function update(Request $request, Subsidiary $subsidiary): RedirectResponse
    {
        $data = $request->validate([
            'business_sector_id' => ['required', 'exists:business_sectors,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'website_url' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'is_active' => ['boolean'],
            'order' => ['integer', 'min:0'],
        ]);

        if ($request->hasFile('logo')) {
            if ($subsidiary->logo_path) {
                Storage::disk('public')->delete($subsidiary->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('subsidiaries', 'public');
        }

        $subsidiary->update($data);

        return redirect()->route('admin.subsidiaries.index')
            ->with('success', 'Anak perusahaan berhasil diperbarui.');
    }

    public function destroy(Subsidiary $subsidiary): RedirectResponse
    {
        if ($subsidiary->logo_path) {
            Storage::disk('public')->delete($subsidiary->logo_path);
        }

        $subsidiary->delete();

        return redirect()->route('admin.subsidiaries.index')
            ->with('success', 'Anak perusahaan berhasil dihapus.');
    }
}
