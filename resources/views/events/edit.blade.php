@extends('layouts.app')

@section('title', 'Edit Event')

@section('content')

    <div class="max-w-2xl mx-auto">

        <h1 class="text-2xl font-bold mb-6">Edit Event</h1>

        @if($errors->any())
            <div class="mb-6 rounded-lg bg-red-900/20 border border-red-800 px-4 py-3 text-sm text-red-300">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data" class="space-y-6 bg-gray-900 rounded-xl border border-gray-800 p-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Title</label>
                <input type="text" name="title" value="{{ old('title', $event->title) }}" required
                       class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Description</label>
                <textarea name="description" rows="4" required
                          class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">{{ old('description', $event->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Category</label>
                    <select name="category" required
                            class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
                        @foreach(\App\Models\Event::CATEGORIES as $cat)
                            <option value="{{ $cat }}" @selected(old('category', $event->category) === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Status</label>
                    <select name="status" required
                            class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
                        <option value="on_sale" @selected(old('status', $event->status) === 'on_sale')>On Sale</option>
                        <option value="coming_soon" @selected(old('status', $event->status) === 'coming_soon')>Coming Soon</option>
                        <option value="sold_out" @selected(old('status', $event->status) === 'sold_out')>Sold Out</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Venue</label>
                <input type="text" name="venue" value="{{ old('venue', $event->venue) }}" required
                       class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Event Date &amp; Time</label>
                <input type="datetime-local" name="event_date"
                       value="{{ old('event_date', $event->event_date->format('Y-m-d\TH:i')) }}" required
                       class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Event Image (optional)</label>

                @if($event->image_url)
                    <div class="mb-3">
                        <img src="{{ $event->image_url }}" alt="{{ $event->title }}"
                             class="w-full max-h-48 object-cover rounded-lg border border-gray-700">
                        <p class="text-xs text-gray-500 mt-1">Current image &mdash; upload a new one to replace it</p>
                    </div>
                @endif

                <input type="file" name="image" accept=".jpg,.jpeg,.png,.gif,.webp"
                       class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-red-600 file:text-white hover:file:bg-red-700 cursor-pointer focus:ring-red-500 focus:border-red-500">
                <p class="text-xs text-gray-500 mt-1">Accepted: JPEG, PNG, GIF, WebP &mdash; Max 5MB. Leave empty to keep the current image.</p>
            </div>

            <div class="bg-gray-800 rounded-lg p-4 text-sm text-gray-500">
                Ticket tiers can't be edited from this form yet. Manage seat counts and pricing directly, or extend
                the update logic to support tier edits.
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('events.show', $event) }}"
                   class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-700 text-gray-300 hover:bg-gray-800">
                    Cancel
                </a>
                <button type="submit"
                        class="px-4 py-2 text-sm font-medium rounded-lg bg-red-600 text-white hover:bg-red-700">
                    Save Changes
                </button>
            </div>

        </form>
    </div>

@endsection