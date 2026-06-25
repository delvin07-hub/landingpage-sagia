<?php

namespace App\Http\Controllers;

use App\Models\MediaPost;

class MediaController extends Controller
{
    public function index()
    {
        $mediaPosts = MediaPost::where('is_published', true)
            ->orderByDesc('published_at')
            ->get();

        return view('media.index', compact('mediaPosts'));
    }

    public function show($slug)
    {
        $mediaPost = MediaPost::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('media.show', compact('mediaPost'));
    }
}
