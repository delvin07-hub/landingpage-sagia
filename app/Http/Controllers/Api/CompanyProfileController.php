<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;

class CompanyProfileController extends Controller
{
    public function index()
    {
        $companyProfile = CompanyProfile::first();

        if (! $companyProfile) {
            return response()->json(['message' => 'Company profile not found'], 404);
        }

        return response()->json($companyProfile);
    }
}
