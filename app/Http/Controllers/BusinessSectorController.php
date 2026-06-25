<?php

namespace App\Http\Controllers;

use App\Models\BusinessSector;

class BusinessSectorController extends Controller
{
    public function index()
    {
        $businessSectors = BusinessSector::where('is_active', true)
            ->orderBy('order')
            ->with('subsidiaries')
            ->get();

        return view('business-sectors.index', compact('businessSectors'));
    }

    public function show($id)
    {
        $businessSector = BusinessSector::with('subsidiaries')->findOrFail($id);

        return view('business-sectors.show', compact('businessSector'));
    }
}
