<?php

namespace App\Http\Controllers;

use App\Models\Portofolio;
use Illuminate\View\View;

class PortofolioController extends Controller
{
    public function index(): View
    {
        $portofolios = Portofolio::where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('portofolio.index', compact('portofolios'));
    }

    public function show(string $slug): View
    {
        $portofolio = Portofolio::with('images')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('portofolio.show', compact('portofolio'));
    }
}
