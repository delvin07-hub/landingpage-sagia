<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Mission;
use App\Models\TeamMember;
use App\Models\Vision;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        $companyProfile = CompanyProfile::first();
        $vision = Vision::where('is_active', true)->first();
        $missions = Mission::where('is_active', true)->orderBy('order')->get();
        $teamMembers = TeamMember::where('is_active', true)->orderBy('order')->get();

        return view('about', compact('companyProfile', 'vision', 'missions', 'teamMembers'));
    }
}
