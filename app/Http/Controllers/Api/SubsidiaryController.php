<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subsidiary;

class SubsidiaryController extends Controller
{
    public function index()
    {
        $subsidiaries = Subsidiary::where('is_active', true)
            ->orderBy('order')
            ->with('sector')
            ->get();

        return response()->json($subsidiaries);
    }
}
