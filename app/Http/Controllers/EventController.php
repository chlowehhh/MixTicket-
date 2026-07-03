<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\TicketTier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $search   = trim((string) $request->query('search', ''));
        $category = $request->query('category', 'All');

        $query = Event::with('ticketTiers')->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('venue', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('ticketTiers', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('user', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($category !== 'All' && in_array($category, Event::CATEGORIES, true)) {
            $query->where('category', $category);
        }

        $events = $query->get();

        return view('events.index', compact(
            'events',
            'search',
            'category'
        ));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'category'    => 'required|string|in:' . implode(',', Event::CATEGORIES),
            'venue'       => 'required|string|max:255',
            'event_date'  => 'required|date',
            'status'      => 'required|in:on_sale,coming_soon,sold_out',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'tier_name'   => 'required|array',
            'tier_price'  => 'required|array',
            'tier_total'  => 'required|array',
        ]);

        $data = $request->only([
            'title', 'description', 'category',
            'venue', 'event_date', 'status',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        $event = Event::create(array_merge($data, ['user_id' => auth()->id()]));

        foreach ($request->tier_name as $index => $name) {
            TicketTier::create([
                'event_id'        => $event->id,
                'name'            => $name,
                'price'           => $request->tier_price[$index],
                'total_seats'     => $request->tier_total[$index],
                'available_seats' => $request->tier_total[$index],
            ]);
        }

        return redirect()->route('events.index')->with('success', 'Event created successfully!');
    }

    public function show(Event $event)
    {
        $event->load('ticketTiers');
        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $this->authorizeEventOwner($event);

        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $this->authorizeEventOwner($event);

        $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'category'      => 'required|string|in:' . implode(',', Event::CATEGORIES),
            'venue'         => 'required|string|max:255',
            'event_date'    => 'required|date',
            'status'        => 'required|in:on_sale,coming_soon,sold_out',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'tier_name'     => 'required|array',
            'tier_price'    => 'required|array',
            'tier_total'    => 'required|array',
            'tier_available'=> 'required|array',
        ]);

        $data = $request->only([
            'title', 'description', 'category',
            'venue', 'event_date', 'status',
        ]);

        if ($request->hasFile('image')) {
            if ($event->image && ! Str::startsWith($event->image, 'http')) {
                Storage::disk('public')->delete($event->image);
            }

            $data['image'] = $request->file('image')->store('events', 'public');
        }

        $event->update($data);

        $submittedIds = [];
        foreach ($request->tier_name as $index => $name) {
            $tierId = $request->tier_id[$index] ?? null;

            if ($tierId && $existingTier = TicketTier::find($tierId)) {
                $existingTier->update([
                    'name'            => $name,
                    'price'           => $request->tier_price[$index],
                    'total_seats'     => $request->tier_total[$index],
                    'available_seats' => $request->tier_available[$index],
                ]);
                $submittedIds[] = $tierId;
            } else {
                $newTier = TicketTier::create([
                    'event_id'        => $event->id,
                    'name'            => $name,
                    'price'           => $request->tier_price[$index],
                    'total_seats'     => $request->tier_total[$index],
                    'available_seats' => $request->tier_available[$index],
                ]);
                $submittedIds[] = $newTier->id;
            }
        }

        $event->ticketTiers()->whereNotIn('id', $submittedIds)->delete();

        return redirect()->route('events.index')->with('success', 'Event updated successfully!');
    }

    public function destroy(Event $event)
    {
        $this->authorizeEventOwner($event);

        if ($event->image && ! Str::startsWith($event->image, 'http')) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();
        return redirect()->route('events.index')->with('success', 'Event deleted successfully!');
    }

    protected function authorizeEventOwner(Event $event): void
    {
        if (auth()->id() !== $event->user_id && ! auth()->user()->isAdmin()) {
            abort(403, 'You are not authorized to manage this event.');
        }
    }
}