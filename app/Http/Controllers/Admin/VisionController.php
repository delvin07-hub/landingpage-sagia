<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vision;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisionController extends Controller
{
    public function edit(): View
    {
        $vision = Vision::firstOrCreate(['is_active' => true]);

        return view('admin.visions.edit', compact('vision'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'content' => ['required', 'string'],
            'is_active' => ['boolean'],
        ]);

        $vision = Vision::firstOrFail();
        $vision->update($data);

        return redirect()->route('admin.visions.edit')
            ->with('success', 'Visi berhasil diperbarui.');
    }
}
