<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function show()
    {
        $bookingId = session('booking_id');

        if (!$bookingId) {
            return redirect()
                ->route('booking.index')
                ->with('error', 'Booking session expired. Please start again.');
        }

        $booking = Booking::with([
            'service',
            'schoolLevel',
            'subject',
            'slot',
            'payment',
        ])->find($bookingId);

        if (!$booking) {
            return redirect()
                ->route('booking.index')
                ->with('error', 'Booking not found.');
        }

        return view('booking.payment', compact('booking'));
    }

    public function process(
        Request $request,
        PaymentService $paymentService
    ) {
        $request->validate([
            'payment_result' => ['required', 'in:success,failed'],
        ]);

        $bookingId = session('booking_id');

        if (!$bookingId) {
            return redirect()->route('booking.index');
        }

        $booking = Booking::findOrFail($bookingId);

        $booking = $paymentService->processTestPayment(
            $booking,
            $request->payment_result === 'success'
        );

        if ($booking->payment_status === 'paid') {

            $booking->update([
                'email_status' => 'sent',
            ]);

            return redirect()->route(
                'booking.confirmation',
                ['booking' => $booking->id]
            );
        }

        return redirect()
            ->route('booking.payment')
            ->with('error', 'Payment failed. Please try again.');
    }

    public function confirmation(Booking $booking)
    {
        $booking->load([
            'service',
            'schoolLevel',
            'subject',
            'slot',
            'payment',
        ]);

        return view('booking.confirmation', compact('booking'));
    }
}