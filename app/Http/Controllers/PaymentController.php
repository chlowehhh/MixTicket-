<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function show(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        if ($booking->isPaid()) {
            return redirect()->route('bookings.index');
        }

        return view('payments.show', compact('booking'));
    }

    public function process(Request $request, Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        if ($booking->isPaid()) {
            return redirect()->route('bookings.index');
        }

        $request->validate([
            'payment_method' => 'required|in:ewallet_gcash,ewallet_grabpay,ewallet_maya,card',
        ]);

        sleep(1);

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

    public function confirmation(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$booking->isPaid()) {
            return redirect()->route('payments.show', $booking);
        }

        return view('payments.confirmation', compact('booking'));
    }
}
