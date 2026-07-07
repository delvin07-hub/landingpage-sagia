<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\Vision;
use Illuminate\View\View;

class VisionMissionController extends Controller
{
    public function index(): View
    {
        $vision = Vision::where('is_active', true)->first();
        $missions = Mission::where('is_active', true)->orderBy('order')->get();

        return view('vision-mission.index', compact('vision', 'missions'));
    }
}
