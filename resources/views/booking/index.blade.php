<!DOCTYPE html>
<html>
<head>
    <title>MIQI Huiswerkbegeleiding</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-light">

<div class="container py-5">
    <div class="card shadow mx-auto" style="max-width:800px">
        <div class="card-body p-4">

            <h1 class="mb-4">Book Tutoring Session</h1>

            <form method="POST" action="{{ route('booking.store') }}">
                @csrf

                <h4>1. Select Service</h4>

                @foreach($services as $service)
                    <div class="form-check mb-2">
                        <input
                            class="form-check-input"
                            type="radio"
                            name="service_id"
                            value="{{ $service->id }}"
                            required
                        >
                        <label class="form-check-label">
                            <strong>{{ $service->name }}</strong>
                            — €{{ number_format($service->price, 2) }}
                            ({{ $service->duration_minutes }} min)
                        </label>
                    </div>
                @endforeach

                <hr>

                <h4>2. School Details</h4>

                <div class="mb-3">
                    <label>School Level</label>
                    <select name="school_level_id" class="form-select" required>
                        <option value="">Select level</option>
                        @foreach($schoolLevels as $level)
                            <option value="{{ $level->id }}">
                                {{ $level->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Subject</label>
                    <select name="subject_id" class="form-select" required>
                        <option value="">Select subject</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}">
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Student Year</label>
                    <input
                        type="text"
                        name="student_year"
                        class="form-control"
                        placeholder="e.g. Year 8"
                        required
                    >
                </div>

                <hr>

                <h4>3. Select Date & Time</h4>

                <div class="mb-3">
                    <label>Date</label>
                    <input
                        type="date"
                        id="date"
                        class="form-control"
                        min="{{ now()->toDateString() }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label>Available Slot</label>
                    <select
                        name="slot_id"
                        id="slot_id"
                        class="form-select"
                        required
                    >
                        <option value="">Select a date first</option>
                    </select>
                </div>

                <hr>

                <h4>4. Parent & Student Details</h4>

                <div class="mb-3">
                    <label>Parent Name</label>
                    <input name="parent_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Parent Email</label>
                    <input
                        type="email"
                        name="parent_email"
                        class="form-control"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label>Parent Phone</label>
                    <input name="parent_phone" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Student Name</label>
                    <input name="student_name" class="form-control" required>
                </div>

                <button class="btn btn-primary w-100">
                    Review Booking
                </button>

            </form>

        </div>
    </div>
</div>

<script>
document.getElementById('date').addEventListener('change', async function () {

    const date = this.value;
    const select = document.getElementById('slot_id');

    select.innerHTML = '<option>Loading...</option>';

    const response = await fetch(
        "{{ route('booking.slots') }}?date=" + date
    );

    const slots = await response.json();

    select.innerHTML = '<option value="">Select a slot</option>';

    slots.forEach(slot => {

        const option = document.createElement('option');

        option.value = slot.id;

        option.textContent =
            slot.start_time.substring(0, 5) +
            ' - ' +
            slot.end_time.substring(0, 5) +
            (slot.available ? '' : ' (Booked)');

        option.disabled = !slot.available;

        select.appendChild(option);
    });
});
</script>

</body>
</html>