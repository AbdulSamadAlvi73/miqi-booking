<!DOCTYPE html>
<html>
<head>
    <title>Admin - MIQI Bookings</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-light">

<div class="container-fluid py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>MIQI Admin — Bookings</h1>

        <a href="{{ route('booking.index') }}" class="btn btn-primary">
            New Booking
        </a>
    </div>

    <div class="card shadow">

        <div class="card-body">

            <h5 class="mb-3">
                Total Bookings: {{ $bookings->count() }}
            </h5>

            <div class="table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Parent</th>
                            <th>Service</th>
                            <th>Subject</th>
                            <th>School Level</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Price</th>
                            <th>Booking Status</th>
                            <th>Payment</th>
                            <th>Email</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($bookings as $booking)

                        <tr>

                            <td>
                                #{{ $booking->id }}
                            </td>

                            <td>
                                <strong>{{ $booking->student_name }}</strong>
                                <br>
                                <small>
                                    Year {{ $booking->student_year }}
                                </small>
                            </td>

                            <td>
                                {{ $booking->parent_name }}
                                <br>
                                <small>
                                    {{ $booking->parent_email }}
                                </small>
                                <br>
                                <small>
                                    {{ $booking->parent_phone }}
                                </small>
                            </td>

                            <td>
                                {{ $booking->service->name }}
                            </td>

                            <td>
                                {{ $booking->subject->name }}
                            </td>

                            <td>
                                {{ $booking->schoolLevel->name }}
                            </td>

                            <td>
                                {{ $booking->slot->date->format('d M Y') }}
                            </td>

                            <td>
                                {{ substr($booking->slot->start_time, 0, 5) }}
                                -
                                {{ substr($booking->slot->end_time, 0, 5) }}
                            </td>

                            <td>
                                €{{ number_format($booking->price, 2) }}
                            </td>

                            <td>
                                <span class="badge bg-success">
                                    {{ strtoupper($booking->booking_status) }}
                                </span>
                            </td>

                            <td>
                                @if($booking->payment_status === 'paid')
                                    <span class="badge bg-success">
                                        PAID
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        {{ strtoupper($booking->payment_status) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($booking->email_status === 'sent')
                                    <span class="badge bg-success">
                                        SENT
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ strtoupper($booking->email_status) }}
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="12" class="text-center py-4">
                                No bookings found.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>