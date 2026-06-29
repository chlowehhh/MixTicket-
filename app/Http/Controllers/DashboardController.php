<?php

namespace App\Http\Controllers;

use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        $upcomingBookings = auth()->user()->bookings()
            ->with('event', 'ticketTier')
            ->whereHas('event', function ($q) {
                $q->where('event_date', '>=', now());
            })
            ->latest()
            ->take(5)
            ->get();

        $totalUpcoming = $upcomingBookings->count();

        return view('dashboard', compact(
            'upcomingBookings',
            'totalUpcoming'
        ));
    }
}