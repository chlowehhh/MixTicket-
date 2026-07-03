@extends('layouts.app')

@section('title', 'All Events')

@section('content')

    {{-- Hero / search --}}
    <div class="-mx-4 -mt-8 mb-10 bg-gradient-to-b from-red-950/40 to-transparent px-4 pt-12 pb-10 text-center">

        <h1 class="text-3xl sm:text-4xl font-bold mb-2">Book your next experience</h1>
        <p class="text-gray-400 mb-6">Enjoy variety of shows and events. Book tickets at ease.
        </p>

        <form action="{{ route('events.index') }}" method="GET" class="max-w-xl mx-auto mb-6">
            <input type="hidden" name="category" value="{{ $category }}">
            <div class="flex rounded-lg shadow-sm border border-gray-700 bg-gray-800 overflow-hidden">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search events, artists, venues..."
                       class="flex-1 px-4 py-2.5 text-sm border-0 bg-gray-800 text-gray-300 placeholder-gray-500 focus:ring-0">
                <button type="submit" class="px-5 bg-red-600 text-white hover:bg-red-700">
                    Search
                </button>
            </div>
        </form>

        <div class="flex flex-wrap justify-center gap-2">
            @php
                $pills = array_merge(['All'], \App\Models\Event::CATEGORIES);
            @endphp

            @foreach($pills as $pill)
                <a href="{{ route('events.index', array_filter(['search' => $search, 'category' => $pill])) }}"
                   class="text-sm font-medium px-4 py-1.5 rounded-full border
                          {{ $category === $pill ? 'bg-red-600 text-white border-red-600' : 'bg-gray-800 text-gray-300 border-gray-700 hover:border-red-500' }}">
                    {{ $pill }}
                </a>
            @endforeach
        </div>

    </div>

    {{-- All events --}}
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-bold">
            @if($search !== '' || $category !== 'All')
                Search results
            @else
                All events
            @endif
        </h2>

        @auth
            <a href="{{ route('admin.events.create') }}"
               class="bg-red-600 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-red-700">
                + Create Event
            </a>
        @endauth
    </div>

    @if($events->isEmpty())

        <div class="text-center py-16 bg-gray-900 rounded-xl border border-gray-800">
            <p class="text-gray-500">
                @if($search !== '' || $category !== 'All')
                    No events match your search.
                @else
                    No events have been created yet.
                @endif
            </p>
        </div>

    @else

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($events as $event)

                <div class="group relative bg-gray-900 rounded-xl border border-gray-800 overflow-hidden hover:shadow-md hover:border-gray-700 transition">

                    <a href="{{ route('events.show', $event) }}" class="block">
                        <div class="h-40 bg-gray-800">
                            @if($event->image_url)
                                <img src="{{ $event->image_url }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-500 text-sm">
                                    No image
                                </div>
                            @endif
                        </div>

                        <div class="p-4">

                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-medium uppercase tracking-wide text-red-500">
                                    {{ $event->category }}
                                </span>

                                @if($event->status === 'on_sale')
                                    <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-green-900/30 text-green-400">On Sale</span>
                                @elseif($event->status === 'coming_soon')
                                    <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-yellow-900/30 text-yellow-400">Coming Soon</span>
                                @else
                                    <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-gray-800 text-gray-500">Sold Out</span>
                                @endif
                            </div>

                            <h2 class="font-semibold text-lg mb-1">{{ $event->title }}</h2>

                            <p class="text-sm text-gray-400 mb-1">{{ $event->venue }}</p>
                            <p class="text-sm text-gray-400 mb-3">{{ $event->event_date->format('M j, Y \a\t g:i A') }}</p>

                            @if($event->ticketTiers->isNotEmpty())
                                <p class="text-sm font-medium text-gray-300">
                                    From &#8369;{{ number_format($event->ticketTiers->min('price'), 2) }}
                                </p>
                            @endif

                        </div>
                    </a>

                    @auth
                        @if(auth()->user()->isAdmin())
                            <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <form action="{{ route('admin.events.destroy', $event) }}" method="POST"
                                      onsubmit="return confirm('Delete {{ addslashes($event->title) }}? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-600/90 hover:bg-red-600 text-white text-xs font-medium px-2.5 py-1.5 rounded-lg backdrop-blur-sm transition"
                                            title="Delete event">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth

                </div>

            @endforeach
        </div>

    @endif

@endsection