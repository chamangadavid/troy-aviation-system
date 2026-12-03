<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\MyTroyAviation\Booking;
use App\Models\MyTroyAviation\Aircrafts;
use Inertia\Inertia;
use Carbon\Carbon;


class ReportsController extends Controller
{
    

    // public function reportIndex(Request $request)
    // {
        
    //     return Inertia::render('MyTroy-Aviation/Reports/Index', [


    //     ]);
    // }

      /**
     * Main reports dashboard.
     */
    public function reportIndex(Request $request)
    {
        $startDate = $request->input(
            'start_date',
            now()->startOfYear()->format('Y-m-d')
        );

        $endDate = $request->input(
            'end_date',
            now()->format('Y-m-d')
        );

        $status = $request->input('status');

        $bookingQuery = Booking::query()
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        if ($status && $status !== 'all') {
            $bookingQuery->where('status', $status);
        }

        /*
        |--------------------------------------------------------------------------
        | BOOKING STATISTICS
        |--------------------------------------------------------------------------
        */

        $totalBookings = (clone $bookingQuery)->count();

        $pendingBookings = (clone $bookingQuery)
            ->where('status', 'pending')->count();

        $confirmedBookings = (clone $bookingQuery)
            ->where('status', 'confirmed')->count();

        $completedBookings = (clone $bookingQuery)
            ->where('status', 'completed')->count();

        $cancelledBookings = (clone $bookingQuery)
            ->where('status', 'cancelled')->count();

        /*
        |--------------------------------------------------------------------------
        | REVENUE BY CURRENCY
        |--------------------------------------------------------------------------
        */

        $revenueByCurrency = (clone $bookingQuery)
            ->whereIn('status', ['confirmed', 'completed'])
            ->whereNotNull('quotation_amount')
            ->selectRaw('
                quotation_currency,
                SUM(quotation_amount) as total
            ')
            ->groupBy('quotation_currency')
            ->get()
            ->map(fn ($item) => [
                'currency' => $item->quotation_currency ?: 'N/A',
                'total' => (float) $item->total,
            ])
            ->values();

        /*
        |--------------------------------------------------------------------------
        | MONTHLY BOOKING TRENDS
        |--------------------------------------------------------------------------
        */

        $monthlyData = (clone $bookingQuery)
            ->selectRaw("
                MONTH(created_at) as month_number,
                COUNT(*) as total
            ")
            ->groupByRaw('MONTH(created_at)')
            ->orderByRaw('MONTH(created_at)')
            ->get();

        $monthlyBookings = collect(range(1, 12))
            ->map(function ($month) use ($monthlyData) {
                $record = $monthlyData->firstWhere(
                    'month_number',
                    $month
                );

                return [
                    'month' => Carbon::create()
                        ->month($month)
                        ->format('M'),

                    'total' => (int) ($record->total ?? 0),
                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | BOOKINGS BY STATUS
        |--------------------------------------------------------------------------
        */

        $bookingStatusChart = [
            [
                'label' => 'Pending',
                'value' => $pendingBookings,
            ],
            [
                'label' => 'Confirmed',
                'value' => $confirmedBookings,
            ],
            [
                'label' => 'Completed',
                'value' => $completedBookings,
            ],
            [
                'label' => 'Cancelled',
                'value' => $cancelledBookings,
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | AIRCRAFT STATISTICS
        |--------------------------------------------------------------------------
        */

        $aircrafts = Aircrafts::query();

        $totalAircraft = (clone $aircrafts)->count();

        $activeAircraft = (clone $aircrafts)
            ->where('status', 'active')->count();

        $maintenanceAircraft = (clone $aircrafts)
            ->where('status', 'maintenance')->count();

        $inactiveAircraft = (clone $aircrafts)
            ->whereNotIn('status', ['active', 'maintenance'])
            ->count();

        /*
        |--------------------------------------------------------------------------
        | AIRCRAFT BY CATEGORY
        |--------------------------------------------------------------------------
        */

        $aircraftByCategory = Aircrafts::query()
            ->selectRaw("
                COALESCE(aircraft_category, 'Unspecified') as category,
                COUNT(*) as total
            ")
            ->groupBy('aircraft_category')
            ->get()
            ->map(fn ($item) => [
                'category' => ucfirst($item->category),
                'total' => (int) $item->total,
            ])
            ->values();

        /*
        |--------------------------------------------------------------------------
        | CLIENT STATISTICS
        |--------------------------------------------------------------------------
        */

        $totalClients = (clone $bookingQuery)
            ->whereNotNull('email')
            ->distinct()
            ->count('email');

        /*
        |--------------------------------------------------------------------------
        | RECENT BOOKINGS
        |--------------------------------------------------------------------------
        */

        $recentBookings = (clone $bookingQuery)
            ->latest()
            ->take(10)
            ->get()
            ->map(fn ($booking) => [
                'id' => $booking->id,
                'booking_number' => $booking->booking_reference,
                'customer_name' => $booking->full_name,
                'email' => $booking->email,
                'aircraft' => $booking->preferred_aircraft,
                'service_type' => $booking->service_type,
                'departure_location' => $booking->departure_location,
                'destination_location' => $booking->destination_location,
                'departure_date' => $booking->departure_date,
                'status' => $booking->status,
                'amount' => $booking->quotation_amount,
                'currency' => $booking->quotation_currency,
                'created_at' => $booking->created_at?->format('d M Y'),
            ]);

        /*
        |--------------------------------------------------------------------------
        | RETURN REPORT DASHBOARD
        |--------------------------------------------------------------------------
        */

        return Inertia::render(
            'MyTroy-Aviation/Reports/Index',
            [
                'statistics' => [
                    'total_bookings' => $totalBookings,
                    'pending_bookings' => $pendingBookings,
                    'confirmed_bookings' => $confirmedBookings,
                    'completed_bookings' => $completedBookings,
                    'cancelled_bookings' => $cancelledBookings,

                    'total_aircraft' => $totalAircraft,
                    'active_aircraft' => $activeAircraft,
                    'maintenance_aircraft' => $maintenanceAircraft,
                    'inactive_aircraft' => $inactiveAircraft,

                    'total_clients' => $totalClients,
                ],

                'charts' => [
                    'monthly_bookings' => $monthlyBookings,
                    'booking_status' => $bookingStatusChart,
                    'aircraft_categories' => $aircraftByCategory,
                    'revenue_by_currency' => $revenueByCurrency,
                ],

                'recentBookings' => $recentBookings,

                'filters' => [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'status' => $status ?: 'all',
                ],
            ]
        );
    }

}
