<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MissionController extends Controller
{
    public function index(): View
    {
        $missions = Mission::orderBy('order')->get();

        return view('admin.missions.index', compact('missions'));
    }

    public function create(): View
    {
        return view('admin.missions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'content' => ['required', 'string'],
            'order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        Mission::create($data);

        return redirect()->route('admin.missions.index')
            ->with('success', 'Misi berhasil ditambahkan.');
    }

    public function edit(Mission $mission): View
    {
        return view('admin.missions.edit', compact('mission'));
    }

    public function update(Request $request, Mission $mission): RedirectResponse
    {
        $data = $request->validate([
            'content' => ['required', 'string'],
            'order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $mission->update($data);

        return redirect()->route('admin.missions.index')
            ->with('success', 'Misi berhasil diperbarui.');
    }

    public function destroy(Mission $mission): RedirectResponse
    {
        $mission->delete();

        return redirect()->route('admin.missions.index')
            ->with('success', 'Misi berhasil dihapus.');
    }
}
