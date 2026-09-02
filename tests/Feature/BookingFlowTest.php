<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Service;
use App\Models\SchoolLevel;
use App\Models\Subject;
use App\Models\Slot;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_page_loads(): void
    {
        Service::factory()->create();
        SchoolLevel::factory()->create();
        Subject::factory()->create();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Book Tutoring Session');
    }

    public function test_available_slots_are_returned(): void
    {
        $slot = Slot::factory()->create([
            'date' => '2026-09-10',
        ]);

        $response = $this->getJson(
            '/booking/slots?date=2026-09-10'
        );

        $response->assertStatus(200);

        $response->assertJsonFragment([
            'id' => $slot->id,
            'available' => true,
        ]);
    }

    public function test_booking_can_be_created(): void
    {
        $service = Service::factory()->create([
            'price' => 35,
            'active' => true,
        ]);

        $level = SchoolLevel::factory()->create();

        $subject = Subject::factory()->create();

        $slot = Slot::factory()->create();

        $response = $this->post('/booking', [
            'service_id' => $service->id,
            'school_level_id' => $level->id,
            'subject_id' => $subject->id,
            'slot_id' => $slot->id,
            'parent_name' => 'Test Parent',
            'parent_email' => 'parent@example.com',
            'parent_phone' => '03001234567',
            'student_name' => 'Test Student',
            'student_year' => 'Year 8',
        ]);

        $response->assertRedirect('/booking/review');

        $this->assertDatabaseHas('bookings', [
            'slot_id' => $slot->id,
            'parent_email' => 'parent@example.com',
            'price' => 35,
        ]);
    }

    public function test_same_slot_cannot_be_booked_twice(): void
    {
        $service = Service::factory()->create([
            'price' => 35,
            'active' => true,
        ]);

        $level = SchoolLevel::factory()->create();

        $subject = Subject::factory()->create();

        $slot = Slot::factory()->create();

        Booking::create([
            'service_id' => $service->id,
            'school_level_id' => $level->id,
            'subject_id' => $subject->id,
            'slot_id' => $slot->id,
            'parent_name' => 'Existing Parent',
            'parent_email' => 'existing@example.com',
            'parent_phone' => '03000000000',
            'student_name' => 'Existing Student',
            'student_year' => 'Year 8',
            'price' => 35,
            'booking_status' => 'confirmed',
            'payment_status' => 'paid',
            'email_status' => 'sent',
        ]);

        $response = $this->post('/booking', [
            'service_id' => $service->id,
            'school_level_id' => $level->id,
            'subject_id' => $subject->id,
            'slot_id' => $slot->id,
            'parent_name' => 'Another Parent',
            'parent_email' => 'another@example.com',
            'parent_phone' => '03111111111',
            'student_name' => 'Another Student',
            'student_year' => 'Year 9',
        ]);

        $response->assertSessionHasErrors('slot_id');

        $this->assertDatabaseCount('bookings', 1);
    }
}