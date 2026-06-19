<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;

class CompanyProfileController extends Controller
{
    public function index()
    {
        return response()->json(CompanyProfile::first());
    }
}