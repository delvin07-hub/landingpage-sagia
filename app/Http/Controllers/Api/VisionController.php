<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vision;

class VisionController extends Controller
{
    public function index()
    {
        $visions = Vision::where('is_active', true)->get();

        return response()->json($visions);
    }
}
