<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BusinessSector;

class BusinessSectorController extends Controller
{
    public function index()
    {
        $businessSectors = BusinessSector::where('is_active', true)
            ->orderBy('order')
            ->with('subsidiaries')
            ->get();

        return response()->json($businessSectors);
    }

    public function show($id)
    {
        $businessSector = BusinessSector::where('is_active', true)
            ->with('subsidiaries')
            ->findOrFail($id);

        return response()->json($businessSector);
    }
}
