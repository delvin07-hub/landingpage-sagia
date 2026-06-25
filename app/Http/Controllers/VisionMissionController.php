<?php

namespace App\Http\Controllers;

use App\Models\Vision;
use App\Models\Mission;

class VisionMissionController extends Controller
{
    public function index()
    {
        $vision   = Vision::where('is_active', true)->first();
        $missions = Mission::where('is_active', true)->orderBy('order')->get();

        return view('vision-mission.index', compact('vision', 'missions'));
    }
}
