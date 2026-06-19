<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MediaPost;

class MediaPostController extends Controller
{
    public function index()
    {
        return response()->json(
            MediaPost::where('is_published', true)
                ->orderByDesc('published_at')
                ->get()
        );
    }

    public function show($slug)
    {
        return response()->json(
            MediaPost::where('slug', $slug)
                ->where('is_published', true)
                ->firstOrFail()
        );
    }
}