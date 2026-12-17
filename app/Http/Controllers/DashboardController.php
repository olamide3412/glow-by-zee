<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\Service;
use App\Models\Testimony;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'total_bookings' => Booking::count(),
            'contact_messages' => ContactMessage::count(),
            'published_services' => Service::published()->count(),
            'blog_posts' => BlogPost::count(),
            'testimonials' => Testimony::count(),
        ];

        return Inertia::render('Auth/Dashboard', [
            'stats' => $stats,
        ]);
    }
}
