
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <title>Troy Aviation Flight Schedules</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #1f2937;
        }

        h1 {
            color: #142B4A;
            font-size: 20px;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #142B4A;
            color: white;
            padding: 8px 5px;
            text-align: left;
        }

        td {
            border: 1px solid #ddd;
            padding: 7px 5px;
        }

        tr:nth-child(even) {
            background: #f1f5f9;
        }

        .footer {
            margin-top: 20px;
            color: #64748b;
        }
    </style>
</head>

<body>

    <h1>TROY AVIATION</h1>

    <div class="subtitle">
        Flight Schedule Report |
        Generated: {{ now()->format('d M Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Flight</th>
                <th>Route</th>
                <th>Type</th>
                <th>Aircraft</th>
                <th>Departure</th>
                <th>Arrival</th>
                <th>Operating Days / Date</th>
                <th>Seats</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($schedules as $schedule)
                @php
                    $days = $schedule->days_of_week ?? [];

                    if (is_string($days)) {
                        $days = json_decode($days, true) ?? [];
                    }
                @endphp

                <tr>
                    <td>{{ $schedule->flight_number }}</td>

                    <td>
                        {{ $schedule->departure_airport_code ?: $schedule->departure_airport }}
                        -
                        {{ $schedule->destination_airport_code ?: $schedule->destination_airport }}
                    </td>

                    <td>{{ ucfirst($schedule->schedule_type) }}</td>

                    <td>{{ $schedule->aircraft_type ?: '—' }}</td>

                    <td>{{ substr($schedule->departure_time ?? '', 0, 5) }}</td>

                    <td>{{ substr($schedule->arrival_time ?? '', 0, 5) }}</td>

                    <td>
                        @if($schedule->schedule_type === 'recurring')
                            {{ implode(', ', $days) }}
                        @else
                            {{ $schedule->flight_date }}
                        @endif
                    </td>

                    <td>{{ $schedule->total_seats ?? '—' }}</td>

                    <td>{{ ucfirst($schedule->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">No flight schedules found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total flight schedules: {{ $schedules->count() }}
    </div>

</body>
</html>
