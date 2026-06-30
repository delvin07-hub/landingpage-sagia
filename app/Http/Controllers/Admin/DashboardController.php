<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusinessSector;
use App\Models\ContactMessage;
use App\Models\MediaPost;
use App\Models\Portofolio;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'portofolios' => Portofolio::count(),
            'media_posts' => MediaPost::count(),
            'business_sectors' => BusinessSector::count(),
            'unread_messages' => ContactMessage::where('status', 'unread')->count(),
        ];

        return view('admin.dashboard.index', compact('stats'));
    }
}
