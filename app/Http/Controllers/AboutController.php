<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Vision;
use App\Models\Mission;

class AboutController extends Controller
{
    public function index()
    {
        $companyProfile = CompanyProfile::first();
        $vision         = Vision::where('is_active', true)->first();
        $missions       = Mission::where('is_active', true)->orderBy('order')->get();

        return view('about', compact('companyProfile', 'vision', 'missions'));
    }
}
