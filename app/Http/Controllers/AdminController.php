<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Event;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalEvents   = Event::count();
        $totalBookings = Booking::count();
        $totalUsers    = User::count();
        $totalRevenue  = Booking::where('status', 'confirmed')->sum('total_price');
        $recentBookings = Booking::with('user', 'event')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalEvents',
            'totalBookings',
            'totalUsers',
            'totalRevenue',
            'recentBookings'
        ));
    }

}