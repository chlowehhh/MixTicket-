<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\TicketTier;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = auth()->user()->bookings()->with('event', 'ticketTier')->latest()->get();
        return view('bookings.index', compact('bookings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id'       => 'required|exists:events,id',
            'ticket_tier_id' => 'required|exists:ticket_tiers,id',
            'quantity'       => 'required|integer|min:1|max:4',
        ]);

        $tier = TicketTier::findOrFail($request->ticket_tier_id);

        if ($tier->available_seats < $request->quantity) {
            return back()->with('error', 'Not enough seats available.');
        }

        $totalPrice = $tier->price * $request->quantity;

        $booking = Booking::create([
            'user_id'        => auth()->id(),
            'event_id'       => $request->event_id,
            'ticket_tier_id' => $request->ticket_tier_id,
            'quantity'       => $request->quantity,
            'total_price'    => $totalPrice,
            'status'         => 'pending',
        ]);

        $tier->decrement('available_seats', $request->quantity);

        return redirect()->route('payments.show', $booking)
            ->with('success', 'Booking created! Please complete your payment to get your tickets.');
    }

    /**
     * Download the QR code for a booking as an SVG image.
     * SVG is used instead of PNG because it requires no extra PHP extensions
     * and renders crisply at any size — perfect for printing.
     */
    public function downloadQr(Booking $booking)
    {
        // Ensure the user owns this booking
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        // QR code is only available after payment
        if (!$booking->isPaid()) {
            abort(403, 'Payment required to download QR code.');
        }

        $qrCode = QrCode::format('svg')
            ->size(400)
            ->margin(2)
            ->generate($booking->qrData());

        return response($qrCode)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', 'attachment; filename="ticket-' . $booking->ticket_reference . '.svg"');
    }
}