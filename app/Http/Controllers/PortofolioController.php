<?php

namespace App\Http\Controllers;

use App\Models\Portofolio;

class PortofolioController extends Controller
{
    public function index()
    {
        $portofolios = Portofolio::where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('portofolio.index', compact('portofolios'));
    }

    public function show(string $slug)
    {
        $portofolio = Portofolio::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('portofolio.show', compact('portofolio'));
    }
}
