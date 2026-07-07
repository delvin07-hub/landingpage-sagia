<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mission;
use App\Models\Vision;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisionController extends Controller
{
    public function edit(): View
    {
        $vision = Vision::firstOrCreate(['is_active' => true]);
        $missions = Mission::orderBy('order')->get();

        return view('admin.visions.edit', compact('vision', 'missions'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'content' => ['required', 'string'],
            'is_active' => ['boolean'],
        ]);

        $vision = Vision::firstOrCreate(['is_active' => true]);
        $vision->update($data);

        return redirect()->route('admin.visions.edit')
            ->with('success', 'Visi berhasil diperbarui.');
    }
}
