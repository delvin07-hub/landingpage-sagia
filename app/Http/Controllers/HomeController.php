<?php

namespace App\Http\Controllers;

use App\Models\BusinessSector;
use App\Models\CompanyProfile;
use App\Models\Mission;
use App\Models\Subsidiary;
use App\Models\Vision;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $companyProfile = CompanyProfile::first();
        $vision = Vision::where('is_active', true)->first();
        $missions = Mission::where('is_active', true)->orderBy('order')->get();
        $businessSectors = BusinessSector::where('is_active', true)
            ->orderBy('order')
            ->with('subsidiaries')
            ->get();
        $subsidiaries = Subsidiary::where('is_active', true)
            ->orderBy('order')
            ->with('sector')
            ->get();

        return view('home', compact(
            'companyProfile',
            'vision',
            'missions',
            'businessSectors',
            'subsidiaries'
        ));
    }
}
