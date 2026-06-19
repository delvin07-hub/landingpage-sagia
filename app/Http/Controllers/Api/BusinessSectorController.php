<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BusinessSector;

class BusinessSectorController extends Controller
{
    public function index()
    {
        return response()->json(
            BusinessSector::where('is_active', true)
                ->orderBy('order')
                ->with('subsidiaries')
                ->get()
        );
    }

    public function show($id)
    {
        return response()->json(
            BusinessSector::with('subsidiaries')->findOrFail($id)
        );
    }
}