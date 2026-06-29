@extends('layouts.app')

@section('title', 'My Tickets')

@section('content')

    <h1 class="text-2xl font-bold mb-6">My Tickets</h1>

    @if($bookings->isEmpty())

        <div class="text-center py-16 bg-gray-900 rounded-xl border border-gray-800">
            <p class="text-gray-400 mb-4">You haven't booked any tickets yet.</p>
            <a href="{{ route('events.index') }}"
               class="inline-block bg-red-600 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-red-700">
                Browse Events
            </a>
        </div>

    @else

        <div class="space-y-6">
            @foreach($bookings as $booking)

                <div class="bg-gray-900 rounded-xl border border-gray-800 overflow-hidden">
                    {{-- Main booking info --}}
                    <div class="p-5 flex items-start justify-between">

                        <div class="flex-1">
                            <div class="flex items-center space-x-2 mb-1">
                                <h2 class="font-semibold text-lg">
                                    <a href="{{ route('events.show', $booking->event) }}" class="hover:text-red-400">
                                        {{ $booking->event->title }}
                                    </a>
                                </h2>

                                @if($booking->status === 'confirmed')
                                    <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-green-900/30 text-green-400">Confirmed</span>
                                @elseif($booking->status === 'pending')
                                    <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-yellow-900/30 text-yellow-400">Pending</span>
                                @else
                                    <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-gray-800 text-gray-400">{{ ucfirst($booking->status) }}</span>
                                @endif
                            </div>

                            <p class="text-sm text-gray-400">
                                {{ $booking->event->venue }} &middot;
                                {{ $booking->event->event_date->format('M j, Y \a\t g:i A') }}
                            </p>

                            <p class="text-sm text-gray-400">
                                {{ $booking->ticketTier->name }} &times; {{ $booking->quantity }}
                            </p>

                            @if($booking->ticket_reference)
                                <p class="text-xs font-mono text-gray-400 mt-2">
                                    Ref: {{ $booking->ticket_reference }}
                                </p>
                            @endif
                        </div>

                        <div class="text-right ml-4">
                            <p class="font-semibold text-lg text-gray-100">&#8369;{{ number_format($booking->total_price, 2) }}</p>
                            <p class="text-xs text-gray-400">Booked {{ $booking->created_at->format('M j, Y') }}</p>
                        </div>

                    </div>

                    {{-- Pending payment section --}}
                    @if($booking->status === 'pending')
                        <div class="border-t border-amber-900/30 bg-amber-900/10 px-5 py-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <span class="text-lg">⏳</span>
                                    <div>
                                        <p class="text-sm font-medium text-amber-400">Awaiting Payment</p>
                                        <p class="text-xs text-amber-400/80">Complete payment to get your QR code ticket.</p>
                                    </div>
                                </div>
                                <a href="{{ route('payments.show', $booking) }}"
                                   class="text-xs font-medium px-4 py-2 rounded-lg bg-amber-500 text-white hover:bg-amber-600 whitespace-nowrap">
                                    Pay Now
                                </a>
                            </div>
                        </div>
                    @endif

                    {{-- QR Code section (only for paid bookings) --}}
                    @if($booking->isPaid() && $booking->ticket_reference)
                        <div class="border-t border-gray-800 bg-gray-900 px-5 py-4">
                            <div class="flex items-center gap-6">
                                {{-- QR Code --}}
                                <div class="bg-white rounded-lg p-2 shadow-sm shrink-0">
                                    {!! QrCode::size(120)->margin(1)->generate($booking->qrData()) !!}
                                </div>

                                {{-- Ticket info --}}
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-gray-100">{{ $booking->event->title }}</p>
                                    <p class="text-xs text-gray-400">{{ $booking->event->event_date->format('D, M j, Y \a\t g:i A') }}</p>
                                    <p class="text-xs text-gray-500">{{ $booking->event->venue }}</p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $booking->ticketTier->name }} &bull; Qty: {{ $booking->quantity }}
                                        &bull; Paid via {{ $booking->payment_method }}
                                    </p>
                                </div>

                                {{-- Download / Print buttons --}}
                                <div class="flex flex-col gap-2 shrink-0">
                                    <a href="{{ route('bookings.qr', $booking) }}"
                                       class="text-xs font-medium px-3 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 text-center whitespace-nowrap">
                                        Download QR
                                    </a>
                                    <button onclick="window.print()"
                                            class="text-xs font-medium px-3 py-2 rounded-lg border border-gray-700 text-gray-300 hover:bg-gray-800 text-center whitespace-nowrap">
                                        Print Ticket
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

            @endforeach
        </div>

    @endif

@endsection