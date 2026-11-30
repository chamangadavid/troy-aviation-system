<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>New Troy Aviation Booking</title>
</head>

<body style="font-family: Arial, sans-serif; background:#f4f6f9; padding:25px; color:#1f2937;">

    <div style="max-width:650px; margin:auto; background:#ffffff; border-radius:8px; overflow:hidden;">

        <div style="background:#0B1F3A; color:#ffffff; padding:25px;">
            <h2 style="margin:0;">TROY AVIATION</h2>
            <p style="margin:8px 0 0;">New Booking Request Received</p>
        </div>

        <div style="padding:25px;">

            <h3 style="color:#0B1F3A;">Booking Information</h3>

            <p>
                A new booking request has been submitted through the Troy Aviation website.
            </p>

            <p>
                <strong>Booking Reference:</strong>
                {{ $booking->booking_reference }}
            </p>

            <p>
                <strong>Service Type:</strong>
                {{ ucfirst($booking->service_type) }}
            </p>

            <p>
                <strong>Departure:</strong>
                {{ $booking->departure_location }}
            </p>

            <p>
                <strong>Destination:</strong>
                {{ $booking->destination_location }}
            </p>

            <p>
                <strong>Departure Date:</strong>
                {{ $booking->departure_date?->format('d M Y') }}
            </p>

            @if($booking->service_type === 'passenger')

                <hr>

                <h3 style="color:#0B1F3A;">Passenger Details</h3>

                <p><strong>Flight Scope:</strong> {{ ucfirst($booking->flight_scope) }}</p>
                <p><strong>Trip Type:</strong> {{ str_replace('_', ' ', ucfirst($booking->trip_type)) }}</p>
                <p><strong>Passengers:</strong> {{ $booking->passenger_count }}</p>

            @else

                <hr>

                <h3 style="color:#0B1F3A;">Cargo Details</h3>

                <p><strong>Cargo Description:</strong> {{ $booking->cargo_description }}</p>
                <p><strong>Weight:</strong> {{ $booking->cargo_weight_kg }} KG</p>
                <p><strong>Dimensions:</strong> {{ $booking->cargo_dimensions ?: 'Not provided' }}</p>
                <p><strong>Packages:</strong> {{ $booking->cargo_package_count ?: 'Not provided' }}</p>

            @endif

            <hr>

            <h3 style="color:#0B1F3A;">Customer Contact Details</h3>

            <p><strong>Name:</strong> {{ $booking->full_name }}</p>
            <p><strong>Company:</strong> {{ $booking->company ?: 'Not provided' }}</p>
            <p><strong>Email:</strong> {{ $booking->email }}</p>
            <p><strong>Phone:</strong> {{ $booking->phone }}</p>

            <p>
                <strong>Preferred Aircraft:</strong>
                {{ $booking->preferred_aircraft ?: 'Not specified' }}
            </p>

            <p>
                <strong>Additional Notes:</strong><br>
                {{ $booking->notes ?: 'No additional notes' }}
            </p>

            <div style="margin-top:25px; padding:15px; background:#f3f4f6; border-radius:6px;">
                <strong>Booking Status:</strong>
                <span style="color:#d97706;">Pending</span>
            </div>

            <p style="margin-top:25px;">
                Please log in to the Troy Aviation administration dashboard
                to review this booking and issue a quotation.
            </p>

        </div>

        <div style="background:#0B1F3A; color:#ffffff; text-align:center; padding:15px; font-size:12px;">
            Troy Aviation | Booking Management System
        </div>

    </div>

</body>

</html>