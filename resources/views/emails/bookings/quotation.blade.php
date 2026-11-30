<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Troy Aviation Quotation</title>
</head>

<body style="margin:0;padding:30px;background:#f4f6f9;font-family:Arial,sans-serif;color:#263445;">

    <div style="max-width:650px;margin:auto;background:#ffffff;border:1px solid #e5e7eb;">

        <div style="background:#0B1F3A;padding:30px;color:#ffffff;">
            <h1 style="margin:0;color:#D4AF37;">TROY AVIATION</h1>
            <p style="margin:8px 0 0;">Booking Quotation</p>
        </div>

        <div style="padding:30px;">

            <p>Dear {{ $booking->full_name }},</p>

            <p>
                Thank you for choosing Troy Aviation. We are pleased to provide
                the following quotation for your booking request.
            </p>

            <h3 style="color:#0B1F3A;">Booking Details</h3>

            <table width="100%" cellpadding="9" cellspacing="0"
                style="border-collapse:collapse;border:1px solid #e5e7eb;">

                <tr>
                    <td><strong>Reference</strong></td>
                    <td>{{ $booking->booking_reference }}</td>
                </tr>

                <tr>
                    <td><strong>Service</strong></td>
                    <td>
                        {{ $booking->service_type === 'cargo' ? 'Air Freight / Cargo' : 'Passenger Flight' }}
                    </td>
                </tr>

                <tr>
                    <td><strong>Departure</strong></td>
                    <td>{{ $booking->departure_location }}</td>
                </tr>

                <tr>
                    <td><strong>Destination</strong></td>
                    <td>{{ $booking->destination_location }}</td>
                </tr>

                <tr>
                    <td><strong>Departure Date</strong></td>
                    <td>{{ $booking->departure_date?->format('d M Y') }}</td>
                </tr>

            </table>

            <div style="margin:25px 0;padding:22px;background:#fff9e8;border-left:4px solid #D4AF37;">

                <p style="margin:0;color:#6b7280;">Quotation Amount</p>

                <h2 style="margin:8px 0;color:#0B1F3A;">
                    {{ $booking->quotation_currency }}
                    {{ number_format((float) $booking->quotation_amount, 2) }}
                </h2>

                <p style="margin:0;color:#6b7280;font-size:13px;">
                    Valid until:
                    {{ $booking->quotation_valid_until?->format('d M Y') }}
                </p>

            </div>

            @if($booking->quotation_notes)
                <h3 style="color:#0B1F3A;">Quotation Notes</h3>

                <p style="line-height:1.7;">
                    {!! nl2br(e($booking->quotation_notes)) !!}
                </p>
            @endif

            <p>
                Please contact our team to discuss this quotation and proceed
                with confirmation.
            </p>

            <p>
                Kind regards,<br>
                <strong>Troy Aviation</strong>
            </p>

        </div>

        <div style="padding:18px;text-align:center;background:#0B1F3A;color:#ffffff;font-size:12px;">
            Troy Aviation | Making Aviation Safe & Secure
        </div>

    </div>

</body>

</html>