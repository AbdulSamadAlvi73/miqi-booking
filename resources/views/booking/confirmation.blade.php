<!DOCTYPE html>
<html>
<head>
    <title>Booking Confirmed</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-light">

<div class="container py-5">
    <div class="card shadow mx-auto" style="max-width:700px">
        <div class="card-body p-4">

            <div class="alert alert-success">
                <h2>Booking Confirmed!</h2>
                <p>Your tutoring session has been successfully booked.</p>
            </div>

            <p><strong>Booking ID:</strong> #{{ $booking->id }}</p>
            <p><strong>Student:</strong> {{ $booking->student_name }}</p>
            <p><strong>Subject:</strong> {{ $booking->subject->name }}</p>
            <p><strong>Service:</strong> {{ $booking->service->name }}</p>

            <p>
                <strong>Date:</strong>
                {{ $booking->slot->date->format('d M Y') }}
            </p>

            <p>
                <strong>Time:</strong>
                {{ substr($booking->slot->start_time, 0, 5) }}
                -
                {{ substr($booking->slot->end_time, 0, 5) }}
            </p>

            <hr>

            <p>
                <strong>Payment:</strong>
                <span class="badge bg-success">
                    {{ strtoupper($booking->payment_status) }}
                </span>
            </p>

            {{-- <div class="alert alert-info mt-3">
                <strong>Simulated Confirmation Email</strong>
            
                <p class="mb-1 mt-2">
                    A confirmation email has been simulated for:
                </p>
            
                <strong>{{ $booking->parent_email }}</strong>
            
                <hr>
            
                <p class="mb-0">
                    Subject: Your MIQI Tutoring Booking is Confirmed
                </p>
            </div> --}}
            <p>
                <strong>Confirmation Email:</strong>
                <span class="badge bg-success">SIMULATED / SENT</span>
            </p>

            <div class="d-grid gap-2 mt-4">

                <a
                    href="{{ route('calendar.google', $booking) }}"
                    target="_blank"
                    class="btn btn-primary"
                >
                    Add to Google Calendar
                </a>

                <a
                    href="{{ route('calendar.ics', $booking) }}"
                    class="btn btn-outline-primary"
                >
                    Download Apple Calendar (.ics)
                </a>

                <a href="{{ route('booking.index') }}"
                   class="btn btn-secondary">
                    Book Another Session
                </a>

            </div>

        </div>
    </div>
</div>

</body>
</html>