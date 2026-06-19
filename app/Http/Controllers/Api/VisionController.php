<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vision;

class VisionController extends Controller
{
    public function index()
    {
        return response()->json(Vision::where('is_active', true)->first());
    }
}