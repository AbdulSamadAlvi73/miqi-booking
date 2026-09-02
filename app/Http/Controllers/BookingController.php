<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\SchoolLevel;
use App\Models\Subject;
use App\Models\Slot;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        return view('booking.index', [
            'services' => Service::where('active', true)->get(),
            'schoolLevels' => SchoolLevel::all(),
            'subjects' => Subject::all(),
        ]);
    }

    public function slots(Request $request)
    {
        $request->validate([
            'date' => ['required', 'date'],
        ]);

        $slots = Slot::whereDate('date', $request->date)
            ->with('booking')
            ->get()
            ->map(function ($slot) {
                return [
                    'id' => $slot->id,
                    'start_time' => $slot->start_time,
                    'end_time' => $slot->end_time,
                    'available' => $slot->isAvailable(),
                ];
            });

        return response()->json($slots);
    }

    public function store(Request $request, BookingService $bookingService)
    {
        $data = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'school_level_id' => ['required', 'exists:school_levels,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'slot_id' => ['required', 'exists:slots,id'],
            'parent_name' => ['required', 'string', 'max:255'],
            'parent_email' => ['required', 'email', 'max:255'],
            'parent_phone' => ['required', 'string', 'max:30'],
            'student_name' => ['required', 'string', 'max:255'],
            'student_year' => ['required', 'string', 'max:50'],
        ]);

        $booking = $bookingService->createBooking($data);

        session(['booking_id' => $booking->id]);

        return redirect()->route('booking.review');
    }

    public function review()
    {
        $bookingId = session('booking_id');

        abort_unless($bookingId, 404);

        $booking = \App\Models\Booking::with([
            'service',
            'schoolLevel',
            'subject',
            'slot',
        ])->findOrFail($bookingId);

        return view('booking.review', compact('booking'));
    }
}