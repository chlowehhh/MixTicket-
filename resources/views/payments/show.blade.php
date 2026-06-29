@extends('layouts.app')

@section('title', 'Payment')

@section('content')
<div class="max-w-2xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('events.show', $booking->event) }}" class="text-sm text-red-400 hover:text-red-300">
            &larr; Back to event
        </a>
    </div>

    {{-- Order summary --}}
    <div class="bg-gray-900 rounded-xl border border-gray-800 p-6 mb-6">
        <h2 class="font-semibold text-lg mb-4">Order Summary</h2>

        <div class="flex items-start gap-4">
            <div class="w-16 h-16 rounded-lg bg-red-900/30 flex items-center justify-center text-2xl shrink-0">
                Tickets
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-gray-100">{{ $booking->event->title }}</p>
                <p class="text-sm text-gray-400">{{ $booking->event->event_date->format('D, M j, Y \\a\\t g:i A') }}</p>
                <p class="text-sm text-gray-500">{{ $booking->event->venue }}</p>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $booking->ticketTier->name }} &times; {{ $booking->quantity }}
                </p>
            </div>
            <div class="text-right shrink-0">
                <p class="font-bold text-lg text-gray-100">&#8369;{{ number_format($booking->total_price, 2) }}</p>
            </div>
        </div>
    </div>

    {{-- Payment methods --}}
    <div class="bg-gray-900 rounded-xl border border-gray-800 p-6">
        <h2 class="font-semibold text-lg mb-1">Choose Payment Method</h2>
        <p class="text-sm text-gray-400 mb-6">Select how you'd like to pay for your tickets.</p>

        <form action="{{ route('payments.process', $booking) }}" method="POST" id="payment-form">
            @csrf

            {{-- E-wallet options --}}
            <div class="mb-6">
                <p class="text-sm font-medium text-gray-300 mb-3">E-Wallets</p>
                <div class="space-y-3">
                    <label class="payment-option block relative cursor-pointer">
                        <input type="radio" name="payment_method" value="ewallet_gcash" required
                               class="peer sr-only">
                        <div class="flex items-center gap-4 p-4 rounded-xl border-2 border-gray-700 peer-checked:border-red-500 peer-checked:bg-red-900/20 hover:border-gray-600 transition">
                            <div class="w-10 h-10 rounded-lg bg-blue-950/40 flex items-center justify-center text-lg shrink-0 text-blue-400">
                                GCash
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-100">GCash</p>
                                <p class="text-sm text-gray-400">Pay with GCash wallet</p>
                            </div>
                            <div class="w-5 h-5 rounded-full border-2 border-gray-300 peer-checked:border-red-500 peer-checked:bg-red-500 flex items-center justify-center">
                                <div class="w-2 h-2 rounded-full bg-white hidden peer-checked:block"></div>
                            </div>
                        </div>
                    </label>

                    <label class="payment-option block relative cursor-pointer">
                        <input type="radio" name="payment_method" value="ewallet_grabpay" required
                               class="peer sr-only">
                        <div class="flex items-center gap-4 p-4 rounded-xl border-2 border-gray-700 peer-checked:border-red-500 peer-checked:bg-red-900/20 hover:border-gray-600 transition">
                            <div class="w-10 h-10 rounded-lg bg-green-950/40 flex items-center justify-center text-lg shrink-0 text-green-400">
                                GrabPay
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-100">GrabPay</p>
                                <p class="text-sm text-gray-400">Pay with GrabPay wallet</p>
                            </div>
                            <div class="w-5 h-5 rounded-full border-2 border-gray-300 peer-checked:border-red-500 peer-checked:bg-red-500 flex items-center justify-center">
                                <div class="w-2 h-2 rounded-full bg-white hidden peer-checked:block"></div>
                            </div>
                        </div>
                    </label>

                    <label class="payment-option block relative cursor-pointer">
                        <input type="radio" name="payment_method" value="ewallet_maya" required
                               class="peer sr-only">
                        <div class="flex items-center gap-4 p-4 rounded-xl border-2 border-gray-700 peer-checked:border-red-500 peer-checked:bg-red-900/20 hover:border-gray-600 transition">
                            <div class="w-10 h-10 rounded-lg bg-purple-950/40 flex items-center justify-center text-lg shrink-0 text-purple-400">
                                Maya
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-100">Maya</p>
                                <p class="text-sm text-gray-400">Pay with Maya wallet</p>
                            </div>
                            <div class="w-5 h-5 rounded-full border-2 border-gray-300 peer-checked:border-red-500 peer-checked:bg-red-500 flex items-center justify-center">
                                <div class="w-2 h-2 rounded-full bg-white hidden peer-checked:block"></div>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Divider --}}
            <div class="flex items-center gap-3 mb-6">
                <div class="flex-1 border-t border-gray-800"></div>
                <span class="text-sm text-gray-500">or</span>
                <div class="flex-1 border-t border-gray-800"></div>
            </div>

            {{-- Card option --}}
            <div class="mb-6">
                <p class="text-sm font-medium text-gray-300 mb-3">Card Payments</p>
                <label class="payment-option block relative cursor-pointer">
                    <input type="radio" name="payment_method" value="card" required
                           class="peer sr-only">
                    <div class="flex items-center gap-4 p-4 rounded-xl border-2 border-gray-700 peer-checked:border-red-500 peer-checked:bg-red-900/20 hover:border-gray-600 transition">                            <div class="w-10 h-10 rounded-lg bg-yellow-950/40 flex items-center justify-center text-lg shrink-0 text-yellow-400">
                                Card
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-100">Credit / Debit Card</p>
                            <p class="text-sm text-gray-500">Visa, Mastercard, JCB</p>
                        </div>
                        <div class="w-5 h-5 rounded-full border-2 border-gray-300 peer-checked:border-red-500 peer-checked:bg-red-500 flex items-center justify-center">
                            <div class="w-2 h-2 rounded-full bg-white hidden peer-checked:block"></div>
                        </div>
                    </div>
                </label>

                {{-- Card details (shown when card is selected) --}}
                <div id="card-fields" class="mt-4 space-y-3 hidden">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Card Number</label>
                        <input type="text" placeholder="4242 4242 4242 4242" maxlength="19"class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500"
                                                               disabled>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Expiry</label>
                            <input type="text" placeholder="MM/YY" maxlength="5"
                                   class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500"
                                   disabled>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">CVV</label>
                            <input type="text" placeholder="123" maxlength="4"
                                   class="w-full rounded-lg border-gray-700 bg-gray-800 text-gray-300 text-sm focus:ring-red-500 focus:border-red-500"
                                   disabled>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 italic">Demo mode — no real payment will be processed.</p>
                </div>
            </div>

            @error('payment_method')
                <p class="text-sm text-red-400 mb-4">{{ $message }}</p>
            @enderror

            {{-- Pay button --}}
            <button type="submit" id="pay-button"
                    class="w-full bg-red-600 text-white font-semibold py-3 rounded-xl hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed transition"
                    disabled>
                Pay &#8369;{{ number_format($booking->total_price, 2) }}
            </button>

            <p class="text-xs text-gray-500 text-center mt-3">
                Demo mode — no real payment will be processed.
            </p>
        </form>
    </div>
</div>

<script>
    // Enable pay button when a payment method is selected
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.getElementById('pay-button').disabled = false;

            // Show/hide card fields
            const cardFields = document.getElementById('card-fields');
            if (this.value === 'card') {
                cardFields.classList.remove('hidden');
                cardFields.querySelectorAll('input').forEach(inp => inp.removeAttribute('disabled'));
            } else {
                cardFields.classList.add('hidden');
                cardFields.querySelectorAll('input').forEach(inp => inp.setAttribute('disabled', ''));
            }
        });
    });

    // Loading state on form submit
    document.getElementById('payment-form').addEventListener('submit', function() {
        const btn = document.getElementById('pay-button');
        btn.disabled = true;
        btn.innerHTML = '<span class="inline-flex items-center gap-2"><svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg> Processing...</span>';
    });
</script>
@endsection
