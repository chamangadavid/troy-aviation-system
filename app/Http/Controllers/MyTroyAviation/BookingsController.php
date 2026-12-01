<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use App\Models\MyTroyAviation\Booking;
use App\Models\MyTroyAviation\CharterRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingQuotationMail;
use App\Exports\BookingsExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Mail\NewBookingNotification;
use Illuminate\Support\Facades\Log;


class BookingsController extends Controller
{
    
    public function bookingsIndex(Request $request)
    {
        $query = Booking::query()
            ->with('processedBy:id,name')
            ->latest();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('booking_reference', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('departure_location', 'like', "%{$search}%")
                    ->orWhere('destination_location', 'like', "%{$search}%");
            });
        }

        // Service filter
        if ($request->filled('service_type')) {
            $query->where('service_type', $request->service_type);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(10)->withQueryString();

        return Inertia::render(
            'MyTroy-Aviation/Products/Bookings/Index',
            [
                'bookings' => $bookings,

                'filters' => [
                    'search' => $request->search,
                    'service_type' => $request->service_type,
                    'status' => $request->status,
                ],

                'statistics' => [
                    'total' => Booking::count(),
                    'pending' => Booking::where('status', 'pending')->count(),
                    'reviewing' => Booking::where('status', 'reviewing')->count(),
                    'quoted' => Booking::where('status', 'quoted')->count(),
                    'confirmed' => Booking::where('status', 'confirmed')->count(),
                    'rejected' => Booking::where('status', 'rejected')->count(),
                ],
            ]
        );
    }

    public function show(Booking $booking)
    {
        return response()->json([
            'success' => true,
            'booking' => $booking->load('processedBy:id,name'),
        ]);
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'reviewing',
                    'confirmed',
                    'rejected',
                    'cancelled',
                ]),
            ],
        ]);

        $booking->update([
            'status' => $validated['status'],
            'processed_by' => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking status updated successfully.',
            'booking' => $booking->fresh(),
        ]);
    }

    public function issueQuotation(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'quotation_amount' => [
                'required',
                'numeric',
                'min:0.01',
                'max:999999999999.99',
            ],

            'quotation_currency' => [
                'required',
                Rule::in(['ZMW', 'USD', 'EUR', 'GBP']),
            ],

            'quotation_valid_until' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'quotation_notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $booking->update([
            'quotation_amount' => $validated['quotation_amount'],
            'quotation_currency' => $validated['quotation_currency'],
            'quotation_valid_until' => $validated['quotation_valid_until'],
            'quotation_notes' => $validated['quotation_notes'] ?? null,
            'quoted_at' => now(),
            'status' => 'quoted',
            'processed_by' => $request->user()->id,
        ]);

        $emailSent = false;

        try {
            Mail::to($booking->email)->send(
                new BookingQuotationMail($booking->fresh())
            );

            $emailSent = true;
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->json([
            'success' => true,
            'message' => $emailSent
                ? 'Quotation issued and emailed to the customer.'
                : 'Quotation saved, but the email could not be sent. Check your mail configuration.',
            'email_sent' => $emailSent,
            'booking' => $booking->fresh(),
        ]);
    }

    public function bookingsSite(Request $request)
    {
        return Inertia::render(
            'Site/Booking',
            [
                'whatsappNumber' => config('services.troy_aviation.whatsapp'),
            ]
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_type' => [
                'required',
                Rule::in(['passenger', 'cargo']),
            ],

            'flight_scope' => [
                'nullable',
                'required_if:service_type,passenger',
                Rule::in(['domestic', 'international']),
            ],

            'trip_type' => [
                'nullable',
                'required_if:service_type,passenger',
                Rule::in(['one_way', 'return', 'multi_leg']),
            ],

            'departure_location' => [
                'required',
                'string',
                'max:255',
            ],

            'destination_location' => [
                'required',
                'string',
                'max:255',
            ],

            'departure_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'return_date' => [
                'nullable',
                'required_if:trip_type,return',
                'date',
                'after_or_equal:departure_date',
            ],

            'passenger_count' => [
                'nullable',
                'required_if:service_type,passenger',
                'integer',
                'min:1',
                'max:500',
            ],

            'cargo_description' => [
                'nullable',
                'required_if:service_type,cargo',
                'string',
                'max:5000',
            ],

            'cargo_weight_kg' => [
                'nullable',
                'required_if:service_type,cargo',
                'numeric',
                'min:0.01',
            ],

            'cargo_dimensions' => [
                'nullable',
                'string',
                'max:255',
            ],

            'cargo_package_count' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'preferred_aircraft' => [
                'nullable',
                'string',
                'max:255',
            ],

            'full_name' => [
                'required',
                'string',
                'max:255',
            ],

            'company' => [
                'nullable',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
            ],

            'phone' => [
                'required',
                'string',
                'max:30',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

      $booking = DB::transaction(function () use ($validated, $request) {

        do {
            $reference = 'TA-' . now()->format('Y') . '-'
                . strtoupper(Str::random(7));

        } while (
            Booking::where('booking_reference', $reference)->exists()
        );

        return Booking::create([
            ...$validated,

            'booking_reference' => $reference,

            'status' => 'pending',

            'user_id' => $request->user()?->id,
        ]);
    });


    /*
    |--------------------------------------------------------------------------
    | SEND NEW BOOKING NOTIFICATION TO ADMINISTRATOR
    |--------------------------------------------------------------------------
    */

    $adminEmail = config('mail.admin_addresses.troy_aviation');

    if ($adminEmail) {
        try {
            Mail::to($adminEmail)->send(
                new NewBookingNotification($booking)
            );

        } catch (\Throwable $e) {

            Log::error('Troy Aviation booking notification email failed.', [
                'booking_reference' => $booking->booking_reference,
                'admin_email' => $adminEmail,
                'error' => $e->getMessage(),
            ]);
        }
    }


    // Return booking response
    return response()->json([
        'success' => true,
        'message' => 'Your booking request has been submitted successfully.',
        'booking' => [
            'id' => $booking->id,
            'reference' => $booking->booking_reference,
            'status' => $booking->status,
        ],
    ], 201);
    }

    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'service_type' => [
    //             'required',
    //             Rule::in(['passenger', 'cargo']),
    //         ],

    //         'flight_scope' => [
    //             'nullable',
    //             'required_if:service_type,passenger',
    //             Rule::in(['domestic', 'international']),
    //         ],

    //         'trip_type' => [
    //             'nullable',
    //             'required_if:service_type,passenger',
    //             Rule::in(['one_way', 'return', 'multi_leg']),
    //         ],

    //         'departure_location' => [
    //             'required',
    //             'string',
    //             'max:255',
    //         ],

    //         'destination_location' => [
    //             'required',
    //             'string',
    //             'max:255',
    //         ],

    //         'departure_date' => [
    //             'required',
    //             'date',
    //             'after_or_equal:today',
    //         ],

    //         'return_date' => [
    //             'nullable',
    //             'required_if:trip_type,return',
    //             'date',
    //             'after_or_equal:departure_date',
    //         ],

    //         'passenger_count' => [
    //             'nullable',
    //             'required_if:service_type,passenger',
    //             'integer',
    //             'min:1',
    //             'max:500',
    //         ],

    //         'cargo_description' => [
    //             'nullable',
    //             'required_if:service_type,cargo',
    //             'string',
    //             'max:5000',
    //         ],

    //         'cargo_weight_kg' => [
    //             'nullable',
    //             'required_if:service_type,cargo',
    //             'numeric',
    //             'min:0.01',
    //         ],

    //         'cargo_dimensions' => [
    //             'nullable',
    //             'string',
    //             'max:255',
    //         ],

    //         'cargo_package_count' => [
    //             'nullable',
    //             'integer',
    //             'min:1',
    //         ],

    //         'preferred_aircraft' => [
    //             'nullable',
    //             'string',
    //             'max:255',
    //         ],

    //         'full_name' => [
    //             'required',
    //             'string',
    //             'max:255',
    //         ],

    //         'company' => [
    //             'nullable',
    //             'string',
    //             'max:255',
    //         ],

    //         'email' => [
    //             'required',
    //             'email',
    //             'max:255',
    //         ],

    //         'phone' => [
    //             'required',
    //             'string',
    //             'max:30',
    //         ],

    //         'notes' => [
    //             'nullable',
    //             'string',
    //             'max:5000',
    //         ],
    //     ]);

    //     $booking = DB::transaction(function () use ($validated, $request) {

    //         do {
    //             $reference = 'TA-' . now()->format('Y') . '-'
    //                 . strtoupper(Str::random(7));
    //         } while (
    //             Booking::where('booking_reference', $reference)->exists()
    //         );

    //         return Booking::create([
    //             ...$validated,

    //             'booking_reference' => $reference,

    //             'status' => 'pending',

    //             'user_id' => $request->user()?->id,
    //         ]);
    //     });

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Your booking request has been submitted successfully.',
    //         'booking' => [
    //             'id' => $booking->id,
    //             'reference' => $booking->booking_reference,
    //             'status' => $booking->status,
    //         ],
    //     ], 201);
    // }


    // public function charterIndex(Request $request)
    // {
    //     return Inertia::render(
    //         'MyTroy-Aviation/Products/Charter/Index'
    //     );
    // }

public function charterIndex(Request $request)
{
    $query = CharterRequest::query();

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('request_reference', 'like', "%{$search}%")
                ->orWhere('full_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('departure_location', 'like', "%{$search}%")
                ->orWhere('destination_location', 'like', "%{$search}%");
        });
    }

    if ($request->filled('charter_type')) {
        $query->where('charter_type', $request->charter_type);
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $charters = $query->latest()
        ->paginate(10)
        ->withQueryString();

    return Inertia::render(
        'MyTroy-Aviation/Products/Charter/Index',
        [
            'charters' => $charters,

            'filters' => $request->only([
                'search',
                'charter_type',
                'status',
            ]),

            'statistics' => [
                'total' => CharterRequest::count(),
                'pending' => CharterRequest::where('status', 'pending')->count(),
                'reviewing' => CharterRequest::where('status', 'reviewing')->count(),
                'quoted' => CharterRequest::where('status', 'quoted')->count(),
                'confirmed' => CharterRequest::where('status', 'confirmed')->count(),
                'rejected' => CharterRequest::where('status', 'rejected')->count(),
            ],
        ]
    );
}


public function showCharter(CharterRequest $charter)
{
    return response()->json([
        'success' => true,
        'charter' => $charter->load(['user', 'processor']),
    ]);
}


public function updateCharterStatus(
    Request $request,
    CharterRequest $charter
) {
    $validated = $request->validate([
        'status' => [
            'required',
            Rule::in([
                'pending',
                'reviewing',
                'quoted',
                'confirmed',
                'rejected',
                'cancelled',
            ]),
        ],
    ]);

    $charter->update([
        'status' => $validated['status'],
        'processed_by' => $request->user()->id,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Charter status updated successfully.',
        'charter' => $charter->fresh(),
    ]);
}


public function issueCharterQuotation(
    Request $request,
    CharterRequest $charter
) {
    $validated = $request->validate([
        'quotation_amount' => 'required|numeric|min:0.01',
        'quotation_currency' => 'required|string|max:10',
        'quotation_valid_until' => 'required|date|after_or_equal:today',
        'quotation_notes' => 'nullable|string|max:5000',
    ]);

    $charter->update([
        ...$validated,
        'status' => 'quoted',
        'quoted_at' => now(),
        'processed_by' => $request->user()->id,
    ]);

    // Customer quotation email can be sent here.

    return response()->json([
        'success' => true,
        'message' => 'Charter quotation saved successfully.',
        'charter' => $charter->fresh(),
    ]);
}

    public function charterSite()
    {
        return Inertia::render('Site/Charter', [
            'whatsappNumber' => config('services.troy_aviation.whatsapp'),
        ]);
    }

    

    public function scheduleIndex(Request $request)
    {
        return Inertia::render(
            'MyTroy-Aviation/Products/Schedules/Index'
        );
    }

    public function exportExcel(Request $request)
    {
        $filters = $request->only([
            'search',
            'service_type',
            'status',
        ]);

        $filename = 'troy-aviation-bookings-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(
            new BookingsExport($filters),
            $filename
        );
    }

    public function exportPdf(Request $request)
    {
        $query = Booking::query();

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('booking_reference', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('departure_location', 'like', "%{$search}%")
                    ->orWhere('destination_location', 'like', "%{$search}%");
            });
        }

        // Service type filter
        if ($request->filled('service_type')) {
            $query->where('service_type', $request->service_type);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->latest()->get();

        $pdf = Pdf::loadView(
            'exports.bookings-pdf',
            compact('bookings')
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'troy-aviation-bookings-' . now()->format('Y-m-d') . '.pdf'
        );
    }

    /*
|--------------------------------------------------------------------------
| DELETE BOOKING
|--------------------------------------------------------------------------
*/

public function destroy(Booking $booking)
{
    try {

        DB::transaction(function () use ($booking) {

            $booking->delete();

        });

        return redirect()
            ->route('troy-aviation.bookings.bookings-index')
            ->with('success', 'Booking deleted successfully.');

    } catch (\Throwable $e) {

        Log::error('Booking deletion failed', [
            'booking_id' => $booking->id,
            'error' => $e->getMessage(),
        ]);

        return back()->with(
            'error',
            'Unable to delete this booking. Please try again.'
        );
    }
}



public function storeCharter(Request $request)
{
   
    $validated = $request->validate([
        'charter_type' => [
            'required',
            Rule::in(['passenger', 'cargo']),
        ],

        'trip_type' => [
            'required',
            Rule::in(['one_way', 'return', 'multi_leg']),
        ],

        'departure_location' => 'required|string|max:255',
        'destination_location' => 'required|string|max:255',

        'departure_date' => 'required|date|after_or_equal:today',

        'return_date' => [
            'nullable',
            'required_if:trip_type,return',
            'date',
            'after_or_equal:departure_date',
        ],

        'passenger_count' => [
            'nullable',
            'required_if:charter_type,passenger',
            'integer',
            'min:1',
            'max:500',
        ],

        'cargo_description' => [
            'nullable',
            'required_if:charter_type,cargo',
            'string',
            'max:5000',
        ],

        'cargo_weight_kg' => [
            'nullable',
            'required_if:charter_type,cargo',
            'numeric',
            'min:0.01',
        ],

        'cargo_dimensions' => 'nullable|string|max:255',
        'cargo_package_count' => 'nullable|integer|min:1',

        'preferred_aircraft' => 'nullable|string|max:255',

        'full_name' => 'required|string|max:255',
        'company' => 'nullable|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:30',
        'notes' => 'nullable|string|max:5000',
    ]);

    $charter = DB::transaction(function () use ($validated, $request) {

        do {
            $reference = 'CH-' . now()->format('Y') . '-'
                . strtoupper(Str::random(7));

        } while (
            CharterRequest::where('request_reference', $reference)->exists()
        );

        return CharterRequest::create([
            ...$validated,

            'request_reference' => $reference,
            'status' => 'pending',
            'user_id' => $request->user()?->id,
        ]);
    });

    return response()->json([
        'success' => true,
        'message' => 'Your charter request has been submitted successfully.',
        'charter' => [
            'id' => $charter->id,
            'reference' => $charter->request_reference,
            'status' => $charter->status,
        ],
    ], 201);
}


public function deleteCharter(CharterRequest $charter)
{
    $charter->delete();

    return response()->json([
        'success' => true,
        'message' => 'Charter request deleted successfully.',
    ]);
}

// public function storeCharter(Request $request)
// {
//     $validated = $request->validate([
//         'departure_location' => [
//             'required',
//             'string',
//             'max:255',
//         ],

//         'destination_location' => [
//             'required',
//             'string',
//             'max:255',
//         ],

//         'departure_date' => [
//             'required',
//             'date',
//             'after_or_equal:today',
//         ],

//         'return_date' => [
//             'nullable',
//             'date',
//             'after_or_equal:departure_date',
//         ],

//         'trip_type' => [
//             'required',
//             Rule::in(['one_way', 'return', 'multi_leg']),
//         ],

//         'passenger_count' => [
//             'required',
//             'integer',
//             'min:1',
//             'max:500',
//         ],

//         'preferred_aircraft' => [
//             'nullable',
//             'string',
//             'max:255',
//         ],

//         'full_name' => [
//             'required',
//             'string',
//             'max:255',
//         ],

//         'company' => [
//             'nullable',
//             'string',
//             'max:255',
//         ],

//         'email' => [
//             'required',
//             'email',
//             'max:255',
//         ],

//         'phone' => [
//             'required',
//             'string',
//             'max:30',
//         ],

//         'notes' => [
//             'nullable',
//             'string',
//             'max:5000',
//         ],
//     ]);

//     $booking = DB::transaction(function () use (
//         $validated,
//         $request
//     ) {
//         do {
//             $reference = 'TA-' . now()->format('Y') . '-'
//                 . strtoupper(Str::random(7));

//         } while (
//             Booking::where('booking_reference', $reference)->exists()
//         );

//         return Booking::create([
//             ...$validated,

//             'booking_reference' => $reference,

//             'booking_type' => 'charter',

//             'service_type' => 'passenger',

//             'flight_scope' => null,

//             'status' => 'pending',

//             'user_id' => $request->user()?->id,
//         ]);
//     });

//     // Send administrator notification here using
//     // the same notification method as your existing booking.

//     return response()->json([
//         'success' => true,
//         'message' => 'Your charter request was submitted successfully.',
//         'booking' => [
//             'id' => $booking->id,
//             'reference' => $booking->booking_reference,
//             'status' => $booking->status,
//         ],
//     ], 201);
// }


}
