<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Show the payment page for a pending booking.
     */
    public function show(Booking $booking)
    {
        // Ensure the user owns this booking
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        // If already paid, redirect to tickets
        if ($booking->isPaid()) {
            return redirect()->route('bookings.index');
        }

        return view('payments.show', compact('booking'));
    }

    /**
     * Process the simulated payment for a booking.
     */
    public function process(Request $request, Booking $booking)
    {
        // Ensure the user owns this booking
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        // If already paid, redirect
        if ($booking->isPaid()) {
            return redirect()->route('bookings.index');
        }

        $request->validate([
            'payment_method' => 'required|in:ewallet_gcash,ewallet_grabpay,ewallet_maya,card',
        ]);

        // Simulate a short payment processing delay
        sleep(1);

        // Mark the booking as paid
        $paymentLabels = [
            'ewallet_gcash'   => 'GCash',
            'ewallet_grabpay' => 'GrabPay',
            'ewallet_maya'    => 'Maya',
            'card'            => 'Credit/Debit Card',
        ];

        $booking->markAsPaid($paymentLabels[$request->payment_method]);

        return redirect()->route('payments.confirmation', $booking)
            ->with('success', 'Payment successful! Your tickets are ready.');
    }

    /**
     * Show the payment confirmation page.
     */
    public function confirmation(Booking $booking)
    {
        // Ensure the user owns this booking
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        // If not paid, redirect back to payment
        if (!$booking->isPaid()) {
            return redirect()->route('payments.show', $booking);
        }

        return view('payments.confirmation', compact('booking'));
    }
}
