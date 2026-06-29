@extends('layouts.app')

@section('title', 'Payment Successful')

@section('content')
<div class="max-w-lg mx-auto text-center">

    {{-- Success animation --}}
    <div class="mb-8">
        <div class="w-20 h-20 bg-green-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-10 h-10 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-100 mb-2">Payment Successful!</h1>
        <p class="text-gray-400">Your tickets are confirmed and ready to use.</p>
    </div>

    {{-- Ticket card --}}
    <div class="bg-gray-900 rounded-xl border-2 border-green-800 p-6 mb-8 text-left">
        <div class="flex items-center justify-between mb-4">
            <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-green-900/30 text-green-400">Confirmed</span>
            <span class="text-xs font-mono text-gray-400">{{ $booking->ticket_reference }}</span>
        </div>

        <h2 class="font-bold text-xl text-gray-100 mb-1">{{ $booking->event->title }}</h2>
        <p class="text-sm text-gray-400 mb-1">{{ $booking->event->event_date->format('l, F j, Y \\a\\t g:i A') }}</p>
        <p class="text-sm text-gray-500 mb-1">{{ $booking->event->venue }}</p>
        <p class="text-sm text-gray-400 mb-4">{{ $booking->ticketTier->name }} &times; {{ $booking->quantity }}</p>

        <div class="flex items-center justify-between pt-4 border-t border-gray-800">
            <div>
                <p class="text-xs text-gray-400">Paid via</p>
                <p class="text-sm font-medium text-gray-300">{{ $booking->payment_method }}</p>
            </div>
            <p class="font-bold text-lg text-gray-100">&#8369;{{ number_format($booking->total_price, 2) }}</p>
        </div>
    </div>

    {{-- QR Code preview --}}
    <div class="bg-gray-900 rounded-xl border border-gray-800 p-6 mb-8">
        <p class="text-sm font-medium text-gray-300 mb-3">Your QR Code Ticket</p>
        <div class="flex justify-center mb-4">
            <div class="bg-white rounded-lg p-3 shadow-sm">
                {!! QrCode::size(180)->margin(1)->generate($booking->qrData()) !!}
            </div>
        </div>
        <p class="text-xs text-gray-500 mb-4">
            Show this QR code at the event entrance to get in. You can also download or print it from your tickets page.
        </p>
    </div>

    {{-- Action buttons --}}
    <div class="flex flex-col sm:flex-row gap-3 justify-center">
        <a href="{{ route('bookings.index') }}"
           class="inline-flex items-center justify-center gap-2 bg-red-600 text-white font-medium px-6 py-3 rounded-xl hover:bg-red-700 transition">
            View My Tickets
        </a>
        <a href="{{ route('events.index') }}"
           class="inline-flex items-center justify-center gap-2 border border-gray-700 text-gray-300 font-medium px-6 py-3 rounded-xl hover:bg-gray-800 transition">
            Browse More Events
        </a>
    </div>
</div>
@endsection
