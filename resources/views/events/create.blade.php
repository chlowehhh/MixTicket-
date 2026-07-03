@extends('layouts.app')

@section('title', 'Create Event')

@section('content')

    <div class="max-w-2xl mx-auto">

        <h1 class="text-2xl font-bold mb-6">Create Event</h1>

        @if($errors->any())
            <div class="mb-6 rounded-lg bg-red-900/20 border border-red-800 px-4 py-3 text-sm text-red-300">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 bg-gray-900 rounded-xl border border-gray-800 p-6">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Description</label>
                <textarea name="description" rows="4" required
                          class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Category</label>
                    <select name="category" required
                            class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
                        <option value="" disabled @selected(old('category') === null)>Select a category</option>
                        @foreach(\App\Models\Event::CATEGORIES as $cat)
                            <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Status</label>
                    <select name="status" required
                            class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
                        <option value="on_sale" @selected(old('status') === 'on_sale')>On Sale</option>
                        <option value="coming_soon" @selected(old('status') === 'coming_soon')>Coming Soon</option>
                        <option value="sold_out" @selected(old('status') === 'sold_out')>Sold Out</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Venue</label>
                <input type="text" name="venue" value="{{ old('venue') }}" required
                       class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Event Date &amp; Time</label>
                <input type="datetime-local" name="event_date" value="{{ old('event_date') }}" required
                       class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Event Image (optional)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.gif,.webp"
                       class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-red-600 file:text-white hover:file:bg-red-700 cursor-pointer focus:ring-red-500 focus:border-red-500">
                <p class="text-xs text-gray-500 mt-1">Accepted: JPEG, PNG, GIF, WebP &mdash; Max 5MB</p>
            </div>

            <div class="pt-4 border-t border-gray-800">
                <div class="flex items-center justify-between mb-3">
                    <label class="block text-sm font-medium text-gray-300">Ticket Tiers</label>
                    <button type="button" onclick="addTierRow()"
                            class="text-sm font-medium text-red-400 hover:text-red-300">
                        + Add Tier
                    </button>
                </div>

                <div id="tier-rows" class="space-y-3">
                    {{-- Initial tier row --}}
                    <div class="tier-row grid grid-cols-12 gap-2 items-start">
                        <select name="tier_name[]" required
                                class="col-span-5 rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
                            <option value="" disabled selected>Select tier type</option>
                            <option value="General Ad">General Ad</option>
                            <option value="VIP">VIP</option>
                            <option value="Patron">Patron</option>
                        </select>
                        <input type="number" name="tier_price[]" placeholder="Price" step="0.01" min="0" required
                               class="col-span-3 rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
                        <input type="number" name="tier_total[]" placeholder="Seats" min="1" required
                               class="col-span-3 rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
                        <button type="button" onclick="removeTierRow(this)"
                                class="col-span-1 text-gray-500 hover:text-red-400 text-sm pt-2">Remove</button>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('events.index') }}"
                   class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-700 text-gray-300 hover:bg-gray-800">
                    Cancel
                </a>
                <button type="submit"
                        class="px-4 py-2 text-sm font-medium rounded-lg bg-red-600 text-white hover:bg-red-700">
                    Create Event
                </button>
            </div>

        </form>
    </div>

    <script>
        function addTierRow() {
            const container = document.getElementById('tier-rows');
            const row = document.createElement('div');
            row.className = 'tier-row grid grid-cols-12 gap-2 items-start';
            row.innerHTML = `
                <select name="tier_name[]" required
                        class="col-span-5 rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
                    <option value="" disabled selected>Select tier type</option>
                    <option value="General Ad">General Ad</option>
                    <option value="VIP">VIP</option>
                    <option value="Patron">Patron</option>
                </select>
                <input type="number" name="tier_price[]" placeholder="Price" step="0.01" min="0" required
                       class="col-span-3 rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
                <input type="number" name="tier_total[]" placeholder="Seats" min="1" required
                       class="col-span-3 rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
                <button type="button" onclick="removeTierRow(this)"
                        class="col-span-1 text-gray-500 hover:text-red-400 text-sm pt-2">Remove</button>
            `;
            container.appendChild(row);
        }

        function removeTierRow(button) {
            const rows = document.querySelectorAll('.tier-row');
            if (rows.length > 1) {
                button.closest('.tier-row').remove();
            }
        }
    </script>

@endsection