<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Slot;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function createBooking(array $data): Booking
    {
        return DB::transaction(function () use ($data) {
            $slot = Slot::query()
                ->lockForUpdate()
                ->findOrFail($data['slot_id']);

            if (!$slot->isAvailable()) {
                throw ValidationException::withMessages([
                    'slot_id' => 'This time slot has already been booked.',
                ]);
            }

            $service = Service::query()
                ->where('active', true)
                ->findOrFail($data['service_id']);

            $booking = Booking::create([
                'service_id' => $service->id,
                'school_level_id' => $data['school_level_id'],
                'subject_id' => $data['subject_id'],
                'slot_id' => $slot->id,

                'parent_name' => $data['parent_name'],
                'parent_email' => $data['parent_email'],
                'parent_phone' => $data['parent_phone'],

                'student_name' => $data['student_name'],
                'student_year' => $data['student_year'],

                // Price comes from the database, never the browser.
                'price' => $service->price,

                'booking_status' => 'pending',
                'payment_status' => 'pending',
                'email_status' => 'pending',
            ]);

            return $booking->load([
                'service',
                'schoolLevel',
                'subject',
                'slot',
            ]);
        });
    }
}