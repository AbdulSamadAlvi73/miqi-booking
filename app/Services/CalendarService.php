<?php

namespace App\Services;

use App\Models\Booking;
use Carbon\Carbon;

class CalendarService
{
    public function googleCalendarUrl(Booking $booking): string
    {
        $booking->loadMissing('service', 'slot', 'subject');

        $start = Carbon::createFromFormat(
            'Y-m-d H:i:s',
            $booking->slot->date->format('Y-m-d') . ' ' . $booking->slot->start_time
        );

        $end = Carbon::createFromFormat(
            'Y-m-d H:i:s',
            $booking->slot->date->format('Y-m-d') . ' ' . $booking->slot->end_time
        );

        $params = http_build_query([
            'action' => 'TEMPLATE',
            'text' => 'MIQI Tutoring - ' . $booking->subject->name,
            'dates' => $start->format('Ymd\THis') . '/' . $end->format('Ymd\THis'),
            'details' => 'Tutoring session for ' . $booking->student_name,
        ]);

        return 'https://calendar.google.com/calendar/render?' . $params;
    }

    public function icsContent(Booking $booking): string
    {
        $booking->loadMissing('service', 'slot', 'subject');

        $start = Carbon::createFromFormat(
            'Y-m-d H:i:s',
            $booking->slot->date->format('Y-m-d') . ' ' . $booking->slot->start_time
        );

        $end = Carbon::createFromFormat(
            'Y-m-d H:i:s',
            $booking->slot->date->format('Y-m-d') . ' ' . $booking->slot->end_time
        );

        return implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//MIQI Huiswerkbegeleiding//Booking//EN',
            'BEGIN:VEVENT',
            'UID:miqi-booking-' . $booking->id . '@miqi.local',
            'DTSTAMP:' . now()->utc()->format('Ymd\THis\Z'),
            'DTSTART:' . $start->utc()->format('Ymd\THis\Z'),
            'DTEND:' . $end->utc()->format('Ymd\THis\Z'),
            'SUMMARY:MIQI Tutoring - ' . $booking->subject->name,
            'DESCRIPTION:Tutoring session for ' . $booking->student_name,
            'END:VEVENT',
            'END:VCALENDAR',
            '',
        ]);
    }
}