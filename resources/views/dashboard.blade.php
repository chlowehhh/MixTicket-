@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <h1 class="text-2xl font-bold mb-1">Welcome back, {{ auth()->user()->name }}</h1>
    <p class="text-sm text-gray-400 mb-8">Here's what's happening with your tickets.</p>

    {{-- Stat cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-1 gap-4 mb-10 max-w-sm">

        <div class="bg-gray-900 rounded-xl border border-gray-800 p-5">
            <p class="text-sm text-gray-400 mb-1">Upcoming Bookings</p>
            <p class="text-2xl font-bold">{{ $totalUpcoming }}</p>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-1 gap-8">

        {{-- Upcoming bookings --}}
        <div>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold">Upcoming Bookings</h2>
                <a href="{{ route('bookings.index') }}" class="text-sm font-medium text-red-400 hover:text-red-300">
                    View all &rarr;
                </a>
            </div>

            @if($upcomingBookings->isEmpty())

                <div class="bg-gray-900 rounded-xl border border-gray-800 p-6 text-center">
                    <p class="text-sm text-gray-500 mb-4">No upcoming bookings yet.</p>
                    <a href="{{ route('events.index') }}"
                       class="inline-block bg-red-600 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-red-700">
                        Browse Events
                    </a>
                </div>

            @else

                <div class="space-y-3">
                    @foreach($upcomingBookings as $booking)
                        <a href="{{ route('events.show', $booking->event) }}"
                           class="block bg-gray-900 rounded-xl border border-gray-800 p-4 hover:shadow-md hover:border-gray-700 transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-semibold">{{ $booking->event->title }}</p>
                                    <p class="text-sm text-gray-400">
                                        {{ $booking->event->event_date->format('M j, Y \a\t g:i A') }}
                                    </p>
                                    <p class="text-sm text-gray-400">
                                        {{ $booking->ticketTier->name }} &times; {{ $booking->quantity }}
                                    </p>
                                </div>
                                <span class="text-sm font-semibold text-gray-300">
                                   ₱ {{ number_format($booking->total_price, 2) }}
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>

            @endif
        </div>

    </div>

@endsection