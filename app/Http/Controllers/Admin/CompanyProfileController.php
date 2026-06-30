<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CompanyProfileController extends Controller
{
    public function edit(): View
    {
        $companyProfile = CompanyProfile::firstOrFail();

        return view('admin.company-profile.edit', compact('companyProfile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'brand_name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'maps_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'hero_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'about_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $companyProfile = CompanyProfile::firstOrFail();

        if ($request->hasFile('logo')) {
            if ($companyProfile->logo_path) {
                Storage::disk('public')->delete($companyProfile->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('company-profile', 'public');
        }

        if ($request->hasFile('hero_image')) {
            if ($companyProfile->hero_image_path) {
                Storage::disk('public')->delete($companyProfile->hero_image_path);
            }
            $data['hero_image_path'] = $request->file('hero_image')->store('company-profile', 'public');
        }

        if ($request->hasFile('about_image')) {
            if ($companyProfile->about_image_path) {
                Storage::disk('public')->delete($companyProfile->about_image_path);
            }
            $data['about_image_path'] = $request->file('about_image')->store('company-profile', 'public');
        }

        $companyProfile->update($data);

        return redirect()->route('admin.company-profile.edit')
            ->with('success', 'Company profile berhasil diperbarui.');
    }
}
