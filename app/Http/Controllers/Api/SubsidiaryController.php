<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subsidiary;

class SubsidiaryController extends Controller
{
    public function index()
    {
        return response()->json(
            Subsidiary::where('is_active', true)
                ->orderBy('order')
                ->with('sector')
                ->get()
        );
    }
}