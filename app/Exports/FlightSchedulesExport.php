<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\MyTroyAviation\FlightSchedule;

class FlightSchedulesExport implements FromCollection
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = FlightSchedule::query();

        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('flight_number', 'like', "%{$search}%")
                    ->orWhere('schedule_code', 'like', "%{$search}%")
                    ->orWhere('departure_airport', 'like', "%{$search}%")
                    ->orWhere('destination_airport', 'like', "%{$search}%")
                    ->orWhere('departure_airport_code', 'like', "%{$search}%")
                    ->orWhere('destination_airport_code', 'like', "%{$search}%");
            });
        }

        if (!empty($this->filters['schedule_type'])) {
            $query->where('schedule_type', $this->filters['schedule_type']);
        }

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        return $query->orderBy('departure_time')->get();
    }

    public function headings(): array
    {
        return [
            'Flight Number',
            'Schedule Code',
            'Schedule Type',
            'Aircraft Type',
            'Departure Airport',
            'Departure Code',
            'Destination Airport',
            'Destination Code',
            'Departure Time',
            'Arrival Time',
            'Arrival Day Offset',
            'Operating Days',
            'Flight Date',
            'Effective From',
            'Effective Until',
            'Duration (Minutes)',
            'Total Seats',
            'Time Zone',
            'Status',
            'Description',
        ];
    }

    public function map($schedule): array
    {
        $days = $schedule->days_of_week ?? [];

        if (is_string($days)) {
            $days = json_decode($days, true) ?? [];
        }

        return [
            $schedule->flight_number,
            $schedule->schedule_code,
            ucfirst($schedule->schedule_type),
            $schedule->aircraft_type,
            $schedule->departure_airport,
            $schedule->departure_airport_code,
            $schedule->destination_airport,
            $schedule->destination_airport_code,
            $schedule->departure_time,
            $schedule->arrival_time,
            $schedule->arrival_day_offset,
            implode(', ', $days),
            $schedule->flight_date,
            $schedule->effective_from,
            $schedule->effective_until,
            $schedule->flight_duration_minutes,
            $schedule->total_seats,
            $schedule->timezone,
            ucfirst($schedule->status),
            $schedule->description,
        ];
    }
}
