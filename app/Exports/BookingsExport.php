<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use App\Models\MyTroyAviation\Booking;
use Carbon\Carbon;

class BookingsExport implements FromCollection, ShouldAutoSize
{
   
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Booking::query();

        // Search filter
        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('booking_reference', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('departure_location', 'like', "%{$search}%")
                    ->orWhere('destination_location', 'like', "%{$search}%");
            });
        }

        // Passenger / Cargo filter
        if (!empty($this->filters['service_type'])) {
            $query->where(
                'service_type',
                $this->filters['service_type']
            );
        }

        // Booking status filter
        if (!empty($this->filters['status'])) {
            $query->where(
                'status',
                $this->filters['status']
            );
        }

        return $query->latest()->get()->map(function ($booking) {
            return [
                $booking->booking_reference,
                ucfirst($booking->service_type),
                $booking->full_name,
                $booking->company,
                $booking->email,
                $booking->phone,
                $booking->departure_location,
                $booking->destination_location,
                $booking->departure_date
                    ? Carbon::parse($booking->departure_date)->format('d M Y')
                    : '',
                $booking->return_date
                    ? Carbon::parse($booking->return_date)->format('d M Y')
                    : '',
                $booking->passenger_count,
                $booking->cargo_description,
                $booking->cargo_weight_kg,
                $booking->cargo_dimensions,
                $booking->cargo_package_count,
                $booking->preferred_aircraft,
                $booking->quotation_amount,
                $booking->quotation_currency,
                $booking->quotation_valid_until
                    ? Carbon::parse($booking->quotation_valid_until)->format('d M Y')
                    : '',
                ucfirst($booking->status),
                $booking->created_at
                    ? Carbon::parse($booking->created_at)->format('d M Y H:i')
                    : '',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Booking Reference',
            'Service Type',
            'Customer Name',
            'Company',
            'Email',
            'Phone',
            'Departure',
            'Destination',
            'Departure Date',
            'Return Date',
            'Passenger Count',
            'Cargo Description',
            'Cargo Weight (KG)',
            'Cargo Dimensions',
            'Package Count',
            'Preferred Aircraft',
            'Quotation Amount',
            'Currency',
            'Quotation Valid Until',
            'Status',
            'Date Submitted',
        ];
    }
}
