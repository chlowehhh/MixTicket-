@extends('layouts.app')

@section('title', $event->title)

@section('content')

    <div class="mb-6">
        <a href="{{ route('events.index') }}" class="text-sm text-red-400 hover:text-red-300">
            &larr; Back to all events
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Left: event details --}}
        <div class="lg:col-span-2">

            <div class="h-64 bg-gray-800 rounded-xl overflow-hidden mb-6">
                @if($event->image_url)
                    <img src="{{ $event->image_url }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-500">
                        No image
                    </div>
                @endif
            </div>

            <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-medium uppercase tracking-wide text-red-600">
                {{ $event->category }}
            </span>

                @if($event->status === 'on_sale')
                    <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-green-900/30 text-green-400">On Sale</span>
                @elseif($event->status === 'coming_soon')
                    <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-yellow-900/30 text-yellow-400">Coming Soon</span>
                @else
                    <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-gray-800 text-gray-400">Sold Out</span>
                @endif
            </div>

            <h1 class="text-3xl font-bold mb-3">{{ $event->title }}</h1>

            <div class="space-y-1 text-gray-400 mb-6">
                <p>{{ $event->venue }}</p>
                <p>{{ $event->event_date->format('l, F j, Y \a\t g:i A') }}</p>
                <p>Organized by {{ $event->user->name }}</p>
            </div>

            <h2 class="font-semibold text-lg mb-2">About this event</h2>
            <p class="text-gray-300 whitespace-pre-line mb-8">{{ $event->description }}</p>

            @auth
                @if(auth()->user()->isAdmin())
                    <div class="flex space-x-3 pt-4 border-t border-gray-800">
                        <a href="{{ route('admin.events.edit', $event) }}"
                           class="text-sm font-medium px-4 py-2 rounded-lg border border-gray-700 text-gray-300 hover:bg-gray-800">
                            Edit Event
                        </a>

                        <form action="{{ route('admin.events.destroy', $event) }}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this event?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-sm font-medium px-4 py-2 rounded-lg border border-red-800 text-red-400 hover:bg-red-900/20">
                                Delete Event
                            </button>
                        </form>
                    </div>
                @endif
            @endauth

        </div>

        {{-- Right: ticket tiers / booking --}}
        <div>
            <div class="bg-gray-900 rounded-xl border border-gray-800 p-6 sticky top-6">

                <h2 class="font-semibold text-lg mb-4">Tickets</h2>

                @if($event->status === 'sold_out')

                    <p class="text-sm text-gray-500">This event is sold out.</p>

                @elseif($event->status === 'coming_soon')

                    <p class="text-sm text-gray-500">Tickets aren't on sale yet — check back soon.</p>

                @elseif($event->ticketTiers->isEmpty())

                    <p class="text-sm text-gray-500">No ticket tiers have been set up for this event.</p>

                @else

                    @auth
                        <form action="{{ route('bookings.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="hidden" name="event_id" value="{{ $event->id }}">

                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1">Ticket type</label>
                                <select name="ticket_tier_id" required
                                        class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
                                    @foreach($event->ticketTiers as $tier)
                                        <option value="{{ $tier->id }}" @if($tier->available_seats <= 0) disabled @endif>
                                            {{ $tier->name }} &mdash; &#8369;{{ number_format($tier->price, 2) }}
                                            ({{ $tier->available_seats }} left)
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1">Quantity</label>
                                <input type="number" name="quantity" value="1" min="1" max="4" required
                                       class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
                                <p class="text-xs text-gray-500 mt-1">Max 4 tickets per booking</p>
                            </div>

                            @error('event_id') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
                            @error('ticket_tier_id') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
                            @error('quantity') <p class="text-sm text-red-400">{{ $message }}</p> @enderror

                            <button type="submit"
                                    class="w-full bg-red-600 text-white font-medium py-2.5 rounded-lg hover:bg-red-700">
                                Book Tickets
                            </button>
                        </form>
                    @else
                        <p class="text-sm text-gray-500 mb-4">Log in to book tickets for this event.</p>
                        <a href="{{ route('login') }}"
                           class="block text-center w-full bg-red-600 text-white font-medium py-2.5 rounded-lg hover:bg-red-700">
                            Log In
                        </a>
                    @endauth

                @endif

                @if($event->ticketTiers->isNotEmpty())
                    <div class="mt-6 pt-6 border-t border-gray-800 space-y-2">
                        @foreach($event->ticketTiers as $tier)
                            <div class="flex justify-between text-sm text-gray-500">
                                <span>{{ $tier->name }}</span>
                                <span>{{ $tier->available_seats }} / {{ $tier->total_seats }} left</span>
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>

    </div>

@endsection