<!DOCTYPE html>
<html>
<head>
    <title>Review Booking - MIQI</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow mx-auto" style="max-width:700px">

        <div class="card-body p-4">

            <h1 class="mb-4">Review Your Booking</h1>

            <div class="mb-4">

                <p>
                    <strong>Service:</strong>
                    {{ $booking->service->name }}
                </p>

                <p>
                    <strong>School Level:</strong>
                    {{ $booking->schoolLevel->name }}
                </p>

                <p>
                    <strong>Subject:</strong>
                    {{ $booking->subject->name }}
                </p>

                <p>
                    <strong>Student:</strong>
                    {{ $booking->student_name }}
                </p>

                <p>
                    <strong>Student Year:</strong>
                    {{ $booking->student_year }}
                </p>

                <p>
                    <strong>Parent:</strong>
                    {{ $booking->parent_name }}
                </p>

                <p>
                    <strong>Email:</strong>
                    {{ $booking->parent_email }}
                </p>

                <p>
                    <strong>Phone:</strong>
                    {{ $booking->parent_phone }}
                </p>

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

            </div>

            <hr>

            <div class="d-flex justify-content-between align-items-center">

                <h3>
                    Total
                </h3>

                <h3>
                    €{{ number_format($booking->price, 2) }}
                </h3>

            </div>

            <a
                href="{{ route('booking.payment') }}"
                class="btn btn-success w-100 mt-4"
            >
                Continue to Payment
            </a>

            <a
                href="{{ route('booking.index') }}"
                class="btn btn-outline-secondary w-100 mt-2"
            >
                Back to Booking
            </a>

        </div>

    </div>

</div>

</body>
</html>