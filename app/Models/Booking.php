<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'event_id',
        'ticket_tier_id',
        'quantity',
        'total_price',
        'status',
        'payment_method',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    /**
     * Boot the model and register a creating event to auto-generate
     * a unique ticket reference for each booking.
     */
    protected static function booted(): void
    {
        static::creating(function (self $booking) {
            $booking->ticket_reference = self::generateUniqueReference();
        });
    }

    /**
     * Generate a unique ticket reference like TKT-XXXXXXXX.
     */
    public static function generateUniqueReference(): string
    {
        do {
            $reference = 'TKT-' . strtoupper(Str::random(8));
        } while (static::where('ticket_reference', $reference)->exists());

        return $reference;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function ticketTier()
    {
        return $this->belongsTo(TicketTier::class);
    }

    /**
     * Check if the booking has been paid.
     */
    public function isPaid(): bool
    {
        return $this->paid_at !== null;
    }

    /**
     * Mark the booking as paid.
     */
    public function markAsPaid(string $paymentMethod): void
    {
        $this->update([
            'status'          => 'confirmed',
            'payment_method'  => $paymentMethod,
            'paid_at'         => now(),
        ]);
    }

    /**
     * Get the data to encode in the QR code.
     */
    public function qrData(): string
    {
        return json_encode([
            'ref'      => $this->ticket_reference,
            'event'    => $this->event_id,
            'tier'     => $this->ticket_tier_id,
            'user'     => $this->user_id,
            'quantity' => $this->quantity,
        ]);
    }
}