<?php

namespace App\Http\Controllers;

use App\Models\Subsidiary;

class BusinessSectorController extends Controller
{
    public function index()
    {
        $brands = Subsidiary::where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('business-sectors.index', compact('brands'));
    }

    public function show($id)
    {
        $brand = Subsidiary::findOrFail($id);

        return view('business-sectors.show', compact('brand'));
    }
}
