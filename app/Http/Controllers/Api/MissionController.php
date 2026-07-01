<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mission;

class MissionController extends Controller
{
    public function index()
    {
        $missions = Mission::where('is_active', true)
            ->orderBy('order')
            ->get();

        return response()->json($missions);
    }
}
