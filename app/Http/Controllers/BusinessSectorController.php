<?php

namespace App\Http\Controllers;

use App\Models\ServicePortfolio;
use App\Models\Subsidiary;
use Illuminate\View\View;

class BusinessSectorController extends Controller
{
    public function index(): View
    {
        $brands = Subsidiary::where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('business-sectors.index', compact('brands'));
    }

    public function show($id): View
    {
        $brand = Subsidiary::with('sector')->findOrFail($id);

        $portfolios = ServicePortfolio::with('images')
            ->where('subsidiary_id', $brand->id)
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('business-sectors.show', compact('brand', 'portfolios'));
    }
}
