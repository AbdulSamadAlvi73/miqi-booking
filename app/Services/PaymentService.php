<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentService
{
    public function processTestPayment(
        Booking $booking,
        bool $successful
    ): Booking {
        return DB::transaction(function () use ($booking, $successful) {

            $status = $successful ? 'paid' : 'failed';

            $payment = $booking->payment()->create([
                'amount' => $booking->price,
                'status' => $status,
                'transaction_reference' => 'TEST-' . Str::upper(Str::random(10)),
                'paid_at' => $successful ? now() : null,
            ]);

            $booking->update([
                'payment_status' => $status,
                'booking_status' => $successful
                    ? 'confirmed'
                    : 'payment_failed',
            ]);

            return $booking->fresh([
                'service',
                'schoolLevel',
                'subject',
                'slot',
                'payment',
            ]);
        });
    }
}