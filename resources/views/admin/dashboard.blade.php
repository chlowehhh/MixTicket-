@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

    <h1 class="text-2xl font-bold mb-6">Admin Dashboard</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

        <div class="bg-gray-900 rounded-xl border border-gray-800 p-5">
            <p class="text-sm text-gray-400 mb-1">Total Events</p>
            <p class="text-2xl font-bold">{{ $totalEvents }}</p>
        </div>

        <div class="bg-gray-900 rounded-xl border border-gray-800 p-5">
            <p class="text-sm text-gray-400 mb-1">Total Bookings</p>
            <p class="text-2xl font-bold">{{ $totalBookings }}</p>
        </div>

        <div class="bg-gray-900 rounded-xl border border-gray-800 p-5">
            <p class="text-sm text-gray-400 mb-1">Total Users</p>
            <p class="text-2xl font-bold">{{ $totalUsers }}</p>
        </div>

        <div class="bg-gray-900 rounded-xl border border-gray-800 p-5">
            <p class="text-sm text-gray-400 mb-1">Total Revenue</p>
            <p class="text-2xl font-bold">&#8369;{{ number_format($totalRevenue, 2) }}</p>
        </div>

    </div>

    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold">Recent Bookings</h2>
        <a href="{{ route('admin.users.index') }}" class="text-sm font-medium text-red-400 hover:text-red-300">
            Manage Users &rarr;
        </a>
    </div>

    <div class="bg-gray-900 rounded-xl border border-gray-800 overflow-hidden">

        @if($recentBookings->isEmpty())

            <p class="text-sm text-gray-500 p-6 text-center">No bookings yet.</p>

        @else

            <table class="w-full text-sm">
                <thead class="bg-gray-800 text-left text-gray-400">
                    <tr>
                        <th class="px-5 py-3 font-medium">User</th>
                        <th class="px-5 py-3 font-medium">Event</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 font-medium text-right">Total</th>
                        <th class="px-5 py-3 font-medium text-right">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @foreach($recentBookings as $booking)
                        <tr>
                            <td class="px-5 py-3">{{ $booking->user->name }}</td>
                            <td class="px-5 py-3">{{ $booking->event->title }}</td>
                            <td class="px-5 py-3">
                                @if($booking->status === 'confirmed')
                                    <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-green-900/30 text-green-400">Confirmed</span>
                                @elseif($booking->status === 'pending')
                                    <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-yellow-900/30 text-yellow-400">Pending</span>
                                @else
                                    <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-gray-800 text-gray-400">{{ ucfirst($booking->status) }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right">&#8369;{{ number_format($booking->total_price, 2) }}</td>
                            <td class="px-5 py-3 text-right text-gray-400">{{ $booking->created_at->format('M j, Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @endif

    </div>

@endsection