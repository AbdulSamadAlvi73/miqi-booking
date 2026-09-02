<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\CalendarService;

class CalendarController extends Controller
{
    public function google(Booking $booking, CalendarService $calendarService)
    {
        return redirect(
            $calendarService->googleCalendarUrl($booking)
        );
    }

    public function ics(Booking $booking, CalendarService $calendarService)
    {
        return response(
            $calendarService->icsContent($booking)
        )
            ->header('Content-Type', 'text/calendar')
            ->header(
                'Content-Disposition',
                'attachment; filename="miqi-booking-' . $booking->id . '.ics"'
            );
    }
}