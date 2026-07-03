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

        <form id="edit-event-form" action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data" class="space-y-6 bg-gray-900 rounded-xl border border-gray-800 p-6">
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

            <div class="pt-4 border-t border-gray-800">
                <div class="flex items-center justify-between mb-3">
                    <label class="block text-sm font-medium text-gray-300">Ticket Tiers</label>
                    <button type="button" onclick="addTierRow()"
                            class="text-sm font-medium text-red-400 hover:text-red-300">
                        + Add Tier
                    </button>
                </div>

                <div id="tier-rows" class="space-y-3">
                    @foreach($event->ticketTiers as $tier)
                        <div class="tier-row grid grid-cols-12 gap-2 items-start">
                            <input type="hidden" name="tier_id[]" value="{{ $tier->id }}">
                            <select name="tier_name[]" required
                                    class="col-span-4 rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
                                <option value="General Ad" @selected($tier->name === 'General Ad')>General Ad</option>
                                <option value="VIP" @selected($tier->name === 'VIP')>VIP</option>
                                <option value="Patron" @selected($tier->name === 'Patron')>Patron</option>
                            </select>
                            <input type="number" name="tier_price[]" placeholder="Price" step="0.01" min="0"
                                   value="{{ old('tier_price.' . $loop->index, $tier->price) }}" required
                                   class="col-span-2 rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
                            <input type="number" name="tier_total[]" placeholder="Total" min="1"
                                   value="{{ old('tier_total.' . $loop->index, $tier->total_seats) }}" required
                                   class="col-span-2 rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
                            <input type="number" name="tier_available[]" placeholder="Avail." min="0"
                                   value="{{ old('tier_available.' . $loop->index, $tier->available_seats) }}" required
                                   class="col-span-2 rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
                            <button type="button" onclick="removeTierRow(this)"
                                    class="col-span-1 text-gray-500 hover:text-red-400 text-sm pt-2">Remove</button>
                        </div>
                    @endforeach
                </div>
                <p class="text-xs text-gray-500 mt-2">Adjust seat counts carefully. Available seats should not exceed total seats.</p>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('events.show', $event) }}"
                   class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-700 text-gray-300 hover:bg-gray-800">
                    Cancel
                </a>
                <button type="button" id="save-changes-btn"
                        class="px-4 py-2 text-sm font-medium rounded-lg bg-red-600 text-white hover:bg-red-700">
                    Save Changes
                </button>
            </div>

        </form>
    </div>

    {{-- Confirmation modal --}}
    <div id="confirm-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm">
        <div class="bg-gray-900 rounded-2xl border border-gray-800 shadow-2xl max-w-md w-full mx-4 p-6 animate-modal-in">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-red-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-100 mb-2">Save Changes?</h3>
                <p class="text-gray-400 text-sm">
                    Are you sure you want to save your changes to <span class="font-semibold text-gray-200">{{ $event->title }}</span>?
                    This will update the event details and ticket tiers.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <button type="button" id="go-back-btn"
                        class="flex-1 px-4 py-3 text-sm font-medium rounded-xl border border-gray-700 text-gray-300 hover:bg-gray-800 transition">
                    Go Back
                </button>
                <button type="button" id="continue-btn"
                        class="flex-1 px-4 py-3 text-sm font-medium rounded-xl bg-red-600 text-white hover:bg-red-700 transition">
                    Continue
                </button>
            </div>
        </div>
    </div>

    <style>
        @keyframes modal-in {
            from { opacity: 0; transform: scale(0.95) translateY(10px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }
        .animate-modal-in {
            animation: modal-in 0.2s ease-out;
        }
    </style>

    <script>
        const saveBtn = document.getElementById('save-changes-btn');
        const confirmModal = document.getElementById('confirm-modal');
        const goBackBtn = document.getElementById('go-back-btn');
        const continueBtn = document.getElementById('continue-btn');
        const form = document.getElementById('edit-event-form');

        // Open confirmation modal on Save click
        saveBtn.addEventListener('click', function() {
            confirmModal.classList.remove('hidden');
            confirmModal.classList.add('flex');
        });

        // Go Back — close the modal
        goBackBtn.addEventListener('click', function() {
            confirmModal.classList.add('hidden');
            confirmModal.classList.remove('flex');
        });

        // Close modal on backdrop click
        confirmModal.addEventListener('click', function(e) {
            if (e.target === confirmModal) {
                confirmModal.classList.add('hidden');
                confirmModal.classList.remove('flex');
            }
        });

        // Continue — submit the form
        continueBtn.addEventListener('click', function() {
            continueBtn.disabled = true;
            continueBtn.innerHTML = '<span class="inline-flex items-center gap-2"><svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg> Saving...</span>';
            form.submit();
        });

        function addTierRow() {
            const container = document.getElementById('tier-rows');
            const row = document.createElement('div');
            row.className = 'tier-row grid grid-cols-12 gap-2 items-start';
            row.innerHTML = `
                <input type="hidden" name="tier_id[]" value="">
                <select name="tier_name[]" required
                        class="col-span-4 rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
                    <option value="" disabled selected>Select tier</option>
                    <option value="General Ad">General Ad</option>
                    <option value="VIP">VIP</option>
                    <option value="Patron">Patron</option>
                </select>
                <input type="number" name="tier_price[]" placeholder="Price" step="0.01" min="0" required
                       class="col-span-2 rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
                <input type="number" name="tier_total[]" placeholder="Total" min="1" required
                       class="col-span-2 rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
                <input type="number" name="tier_available[]" placeholder="Avail." min="0" required
                       class="col-span-2 rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500">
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