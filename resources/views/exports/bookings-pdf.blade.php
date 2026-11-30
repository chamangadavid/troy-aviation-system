
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Troy Aviation Bookings Report</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #1f2937;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #0B1F3A;
            font-size: 20px;
            margin-bottom: 5px;
        }

        .header p {
            color: #6b7280;
            margin: 3px 0;
        }

        .report-info {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #0B1F3A;
            color: white;
            padding: 7px 5px;
            text-align: left;
        }

        td {
            padding: 6px 5px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: top;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            color: #6b7280;
            font-size: 8px;
        }

        .status {
            text-transform: capitalize;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>TROY AVIATION</h1>
        <h2>Bookings Management Report</h2>
        <p>Bookings and customer requests</p>
    </div>

    <div class="report-info">
        <strong>Total Bookings:</strong> {{ $bookings->count() }}
        &nbsp;&nbsp;&nbsp;
        <strong>Generated:</strong> {{ now()->format('d M Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Reference</th>
                <th>Customer</th>
                <th>Service</th>
                <th>Departure</th>
                <th>Destination</th>
                <th>Date</th>
                <th>Quotation</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($bookings as $booking)
                <tr>
                    <td>{{ $booking->booking_reference }}</td>

                    <td>
                        {{ $booking->full_name }}<br>
                        {{ $booking->email }}<br>
                        {{ $booking->phone }}
                    </td>

                    <td>
                        {{ ucfirst($booking->service_type) }}
                    </td>

                    <td>{{ $booking->departure_location }}</td>

                    <td>{{ $booking->destination_location }}</td>

                    <td>
                        {{ $booking->departure_date
                            ? \Carbon\Carbon::parse($booking->departure_date)->format('d M Y')
                            : '—' }}
                    </td>

                    <td>
                        @if($booking->quotation_amount)
                            {{ $booking->quotation_currency }}
                            {{ number_format((float) $booking->quotation_amount, 2) }}
                        @else
                            Not quoted
                        @endif
                    </td>

                    <td class="status">
                        {{ $booking->status }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No bookings found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Troy Aviation | Bookings Management Report
    </div>

</body>
</html>
