<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Gallery;
use App\Models\Promotion;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBookings  = Booking::count();
        $totalServices  = Service::count();
        $totalPromos    = Promotion::active()->count();
        $totalGalleries = Gallery::count();
        $recentBookings = Booking::with('service')->latest()->take(5)->get();
        $pendingBookings = Booking::where('status', 'pending')->count();

        return view('admin.dashboard', compact(
            'totalBookings', 'totalServices', 'totalPromos',
            'totalGalleries', 'recentBookings', 'pendingBookings'
        ));
    }
}
