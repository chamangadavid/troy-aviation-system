<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MyTroyAviation\Booking;
use App\Models\MyTroyAviation\Aircrafts;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class DashboardController extends Controller
{
    


public function dashboard(Request $request)
{
    $user = $request->user();

    /*
    |--------------------------------------------------------------------------
    | USER ROLES AND PERMISSIONS
    |--------------------------------------------------------------------------
    */

    $roles = method_exists($user, 'getRoleNames')
        ? $user->getRoleNames()->values()->toArray()
        : [];

    $permissions = method_exists($user, 'getAllPermissions')
        ? $user->getAllPermissions()->pluck('name')->values()->toArray()
        : [];

    $isUser = in_array('Users', $roles, true);

    $isSuperAdmin = in_array('Super Admin', $roles, true);

    $isAdminOrStaff = $isSuperAdmin ||
        in_array('manage access control', $permissions, true) ||
        in_array('manage staff access control', $permissions, true);

    /*
    |--------------------------------------------------------------------------
    | BOOKING STATISTICS
    |--------------------------------------------------------------------------
    */

    $totalBookings = Booking::count();

    $pendingBookings = Booking::where('status', 'pending')->count();

    $confirmedBookings = Booking::where('status', 'confirmed')->count();

    $completedBookings = Booking::where('status', 'completed')->count();

    /*
    |--------------------------------------------------------------------------
    | REVENUE
    |--------------------------------------------------------------------------
    | Only confirmed ZMW quotations are included in this figure.
    | Other currencies should not be added together without conversion.
    */

    $totalRevenue = Booking::where('status', 'confirmed')
        ->where('quotation_currency', 'ZMW')
        ->sum('quotation_amount');

    $revenueByCurrency = Booking::where('status', 'confirmed')
        ->whereNotNull('quotation_amount')
        ->selectRaw('quotation_currency, SUM(quotation_amount) as total')
        ->groupBy('quotation_currency')
        ->get();

    /*
    |--------------------------------------------------------------------------
    | CLIENT STATISTICS
    |--------------------------------------------------------------------------
    | Count unique customer email addresses from booking records.
    */

    $totalClients = Booking::whereNotNull('email')
        ->distinct('email')
        ->count('email');

    /*
    |--------------------------------------------------------------------------
    | AIRCRAFT STATISTICS
    |--------------------------------------------------------------------------
    */

    $totalAircraft = Aircrafts::count();

    $activeAircraft = Aircrafts::where('status', 'active')->count();

    $maintenanceAircraft = Aircrafts::where('status', 'maintenance')->count();

    /*
    |--------------------------------------------------------------------------
    | RECENT BOOKINGS
    |--------------------------------------------------------------------------
    */

    $bookings = Booking::latest()
        ->take(5)
        ->get()
        ->map(function ($booking) {
            return [
                'id' => $booking->id,
                'booking_number' => $booking->booking_reference,
                'customer_name' => $booking->full_name,
                'email' => $booking->email,
                'phone' => $booking->phone,
                'aircraft' => $booking->preferred_aircraft,
                'service_type' => $booking->service_type,
                'departure_location' => $booking->departure_location,
                'destination_location' => $booking->destination_location,
                'departure_date' => $booking->departure_date,
                'status' => $booking->status,
                'amount' => $booking->quotation_amount,
                'currency' => $booking->quotation_currency,
                'created_at' => $booking->created_at?->format('d M Y'),
            ];
        });

    /*
    |--------------------------------------------------------------------------
    | RECENT AIRCRAFT
    |--------------------------------------------------------------------------
    */

    /*
|--------------------------------------------------------------------------
| RECENT AIRCRAFT
|--------------------------------------------------------------------------
*/

$aircrafts = Aircrafts::latest()
    ->take(4)
    ->get()
    ->map(function ($aircraft) {
        return [
            'id' => $aircraft->id,
            'name' => $aircraft->aircraft_name
                ?: trim($aircraft->manufacturer . ' ' . $aircraft->model),

            'manufacturer' => $aircraft->manufacturer,
            'model' => $aircraft->model,
            'registration' => $aircraft->registration,
            'category' => $aircraft->aircraft_category,

            // Aircraft image URL
            'image_url' => $aircraft->image_path
                ? asset('storage/' . ltrim($aircraft->image_path, '/'))
                : null,

            'passenger_capacity' => $aircraft->passenger_capacity,
            'year_manufactured' => $aircraft->year_manufactured,
            'home_base' => $aircraft->home_base,
            'status' => $aircraft->status,
        ];
    })
    ->values();

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD RESPONSE
    |--------------------------------------------------------------------------
    */

    return Inertia::render('Dashboard', [
        'auth' => [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'roles' => $roles,
            'permissions' => $permissions,
        ],

        'dashboard_type' => $isUser
            ? 'user'
            : ($isAdminOrStaff ? 'admin' : 'none'),

        'stats' => [
            'total_bookings' => $totalBookings,
            'pending_bookings' => $pendingBookings,
            'confirmed_bookings' => $confirmedBookings,
            'completed_bookings' => $completedBookings,
            'total_revenue' => $totalRevenue,
            'total_clients' => $totalClients,
            'total_aircraft' => $totalAircraft,
            'active_aircraft' => $activeAircraft,
            'maintenance_aircraft' => $maintenanceAircraft,
            'revenue_by_currency' => $revenueByCurrency,
        ],

        'bookings' => $bookings,

        'aircrafts' => $aircrafts,

        // Connect this when you provide your reports model.
        'reports' => [],
    ]);
}




}
