<!DOCTYPE html>
<html>
<head>
    <title>Test Payment - MIQI</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow mx-auto" style="max-width:600px">

        <div class="card-body p-4">

            <h1 class="mb-4">Test Payment</h1>

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-4">
                <p>
                    <strong>Booking #{{ $booking->id }}</strong>
                </p>

                <p>
                    Service: {{ $booking->service->name }}
                </p>

                <h3>
                    €{{ number_format($booking->price, 2) }}
                </h3>
            </div>

            <hr>

            <p class="text-muted">
                This is a simulated payment for the MIQI assignment.
            </p>

            <form
                method="POST"
                action="{{ route('booking.payment.process') }}"
            >
                @csrf

                <button
                    type="submit"
                    name="payment_result"
                    value="success"
                    class="btn btn-success w-100 mb-3"
                >
                    Simulate Successful Payment
                </button>

                <button
                    type="submit"
                    name="payment_result"
                    value="failed"
                    class="btn btn-outline-danger w-100"
                >
                    Simulate Failed Payment
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>