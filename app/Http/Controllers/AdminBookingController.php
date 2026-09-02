<?php

namespace App\Http\Controllers;

use App\Models\Booking;

class AdminBookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with([
            'service',
            'schoolLevel',
            'subject',
            'slot',
            'payment',
        ])
            ->latest()
            ->get();

        return view('admin.bookings', compact('bookings'));
    }
}