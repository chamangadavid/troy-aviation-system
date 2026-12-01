<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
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
use App\Models\MyTroyAviation\FlightSchedule;
use App\Exports\FlightSchedulesExport;
use Carbon\Carbon;

class FlightScheduleController extends Controller
{

    public function index()
    {
        return Inertia::render(
            'MyTroy-Aviation/Products/Schedules/Index'
        );
    }

    public function data(Request $request)
    {
        $query = FlightSchedule::query()
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('flight_number', 'like', "%{$search}%")
                    ->orWhere('schedule_code', 'like', "%{$search}%")
                    ->orWhere('departure_airport', 'like', "%{$search}%")
                    ->orWhere('destination_airport', 'like', "%{$search}%")
                    ->orWhere('departure_airport_code', 'like', "%{$search}%")
                    ->orWhere('destination_airport_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('schedule_type')) {
            $query->where(
                'schedule_type',
                $request->schedule_type
            );
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('departure')) {
            $query->where(function ($q) use ($request) {
                $q->where('departure_airport_code', 'like', '%' . $request->departure . '%')
                    ->orWhere('departure_airport', 'like', '%' . $request->departure . '%');
            });
        }

        if ($request->filled('destination')) {
            $query->where(function ($q) use ($request) {
                $q->where('destination_airport_code', 'like', '%' . $request->destination . '%')
                    ->orWhere('destination_airport', 'like', '%' . $request->destination . '%');
            });
        }

        $schedules = $query->paginate(
            $request->integer('per_page', 10)
        )->withQueryString();

        return response()->json([
            'success' => true,
            'schedules' => $schedules,
            'statistics' => [
                'total' => FlightSchedule::count(),
                'recurring' => FlightSchedule::where(
                    'schedule_type',
                    'recurring'
                )->count(),
                'dated' => FlightSchedule::where(
                    'schedule_type',
                    'dated'
                )->count(),
                'published' => FlightSchedule::where(
                    'status',
                    'published'
                )->count(),
                'draft' => FlightSchedule::where(
                    'status',
                    'draft'
                )->count(),
            ],
        ]);
    }

    private function scheduleRules(): array
    {
        return [
            'schedule_type' => [
                'required',
                Rule::in(['recurring', 'dated']),
            ],

            'flight_number' => [
                'required',
                'string',
                'max:50',
            ],

            'aircraft_type' => [
                'nullable',
                'string',
                'max:255',
            ],

            'departure_airport' => [
                'required',
                'string',
                'max:255',
            ],

            'departure_airport_code' => [
                'nullable',
                'string',
                'max:10',
            ],

            'destination_airport' => [
                'required',
                'string',
                'max:255',
            ],

            'destination_airport_code' => [
                'nullable',
                'string',
                'max:10',
            ],

            'departure_time' => [
                'required',
                'date_format:H:i',
            ],

            'arrival_time' => [
                'required',
                'date_format:H:i',
            ],

            'arrival_day_offset' => [
                'required',
                'integer',
                'between:0,2',
            ],

            'timezone' => [
                'required',
                'timezone',
            ],

            // Operating days are ONLY required for recurring schedules.
            'days_of_week' => [
                'exclude_unless:schedule_type,recurring',
                'required',
                'array',
                'min:1',
            ],

            'days_of_week.*' => [
                'required',
                Rule::in([
                    'Monday',
                    'Tuesday',
                    'Wednesday',
                    'Thursday',
                    'Friday',
                    'Saturday',
                    'Sunday',
                ]),
            ],

            // Effective dates are ONLY required for recurring schedules.
            'effective_from' => [
                'exclude_unless:schedule_type,recurring',
                'required',
                'date',
            ],

            'effective_until' => [
                'exclude_unless:schedule_type,recurring',
                'nullable',
                'date',
                'after_or_equal:effective_from',
            ],

            // Flight date is ONLY required for dated schedules.
            'flight_date' => [
                'exclude_unless:schedule_type,dated',
                'required',
                'date',
            ],

            'flight_duration_minutes' => [
                'nullable',
                'integer',
                'min:1',
                'max:2000',
            ],

            'total_seats' => [
                'nullable',
                'integer',
                'min:1',
                'max:1000',
            ],

            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'status' => [
                'required',
                Rule::in([
                    'draft',
                    'published',
                    'inactive',
                    'cancelled',
                ]),
            ],
        ];
    }


    private function generateScheduleCode(): string
    {
        do {
            $code = 'SCH-' . now()->format('Y') . '-'
                . strtoupper(Str::random(7));
        } while (
            FlightSchedule::where('schedule_code', $code)->exists()
        );

        return $code;
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->scheduleRules()
        );

        // Do not retain recurring fields for dated flights.
        if ($validated['schedule_type'] === 'dated') {
            $validated['days_of_week'] = null;
            $validated['effective_from'] = null;
            $validated['effective_until'] = null;
        }

        // Do not retain dated-flight fields for recurring schedules.
        if ($validated['schedule_type'] === 'recurring') {
            $validated['flight_date'] = null;
        }

        $validated['schedule_code'] = $this->generateScheduleCode();
        $validated['created_by'] = $request->user()->id;
        $validated['updated_by'] = $request->user()->id;

        $schedule = FlightSchedule::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Flight schedule created successfully.',
            'schedule' => $schedule,
        ], 201);
    }

    public function show(FlightSchedule $schedule)
    {
        return response()->json([
            'success' => true,
            'schedule' => $schedule->load([
                'creator:id,name',
                'updater:id,name',
            ]),
        ]);
    }

    public function update(Request $request, FlightSchedule $schedule) 
    {
        $validated = $request->validate(
            $this->scheduleRules()
        );

        if ($validated['schedule_type'] === 'dated') {
            $validated['days_of_week'] = null;
            $validated['effective_from'] = null;
            $validated['effective_until'] = null;
        }

        if ($validated['schedule_type'] === 'recurring') {
            $validated['flight_date'] = null;
        }

        $validated['updated_by'] = $request->user()->id;

        $schedule->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Flight schedule updated successfully.',
            'schedule' => $schedule->fresh(),
        ]);
    }

    public function updateStatus(Request $request, FlightSchedule $schedule) 
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'draft',
                    'published',
                    'inactive',
                    'cancelled',
                ]),
            ],
        ]);

        $schedule->update([
            'status' => $validated['status'],
            'updated_by' => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Schedule status updated successfully.',
            'schedule' => $schedule->fresh(),
        ]);
    }

    public function destroy(FlightSchedule $schedule) 
    {
        $schedule->delete();

        return response()->json([
            'success' => true,
            'message' => 'Flight schedule deleted successfully.',
        ]);
    }


    public function publicSchedules(Request $request)
    {
        $request->validate([
            'date' => ['nullable', 'date'],
            'departure' => ['nullable', 'string', 'max:255'],
            'destination' => ['nullable', 'string', 'max:255'],
        ]);

        $query = FlightSchedule::query()
            ->where('status', 'published');

        if ($request->filled('departure')) {
            $departure = $request->departure;

            $query->where(function ($q) use ($departure) {
                $q->where('departure_airport_code', $departure)
                    ->orWhere('departure_airport', 'like', "%{$departure}%");
            });
        }

        if ($request->filled('destination')) {
            $destination = $request->destination;

            $query->where(function ($q) use ($destination) {
                $q->where('destination_airport_code', $destination)
                    ->orWhere('destination_airport', 'like', "%{$destination}%");
            });
        }

        if ($request->filled('date')) {
            $date = Carbon::parse($request->date);
            $day = $date->format('l');

            $query->where(function ($q) use ($date, $day) {

                // Individual dated flights
                $q->where(function ($dated) use ($date) {
                    $dated->where('schedule_type', 'dated')
                        ->whereDate('flight_date', $date->toDateString());
                })

                // Recurring weekly schedules
                ->orWhere(function ($recurring) use ($date, $day) {
                    $recurring->where('schedule_type', 'recurring')
                        ->whereJsonContains('days_of_week', $day)
                        ->whereDate('effective_from', '<=', $date->toDateString())
                        ->where(function ($end) use ($date) {
                            $end->whereNull('effective_until')
                                ->orWhereDate(
                                    'effective_until',
                                    '>=',
                                    $date->toDateString()
                                );
                        });
                });
            });
        }

        return response()->json([
            'success' => true,
            'schedules' => $query
                ->orderBy('departure_time')
                ->get(),
        ]);
    }

    public function exportExcel(Request $request)
    {
        $filters = $request->only([
            'search',
            'schedule_type',
            'status',
        ]);

        return Excel::download(
            new FlightSchedulesExport($filters),
            'troy-aviation-flight-schedules-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        $query = FlightSchedule::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('flight_number', 'like', "%{$search}%")
                    ->orWhere('schedule_code', 'like', "%{$search}%")
                    ->orWhere('departure_airport', 'like', "%{$search}%")
                    ->orWhere('destination_airport', 'like', "%{$search}%")
                    ->orWhere('departure_airport_code', 'like', "%{$search}%")
                    ->orWhere('destination_airport_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('schedule_type')) {
            $query->where('schedule_type', $request->schedule_type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $schedules = $query->orderBy('departure_time')->get();

        $pdf = Pdf::loadView(
            'exports.troy-aviation-schedules',
            compact('schedules')
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'troy-aviation-flight-schedules-' . now()->format('Y-m-d') . '.pdf'
        );
    }

    public function schedulesSite(Request $request)
    {
        $today = now()->toDateString();

        $schedules = FlightSchedule::query()
            ->where('status', 'published')
            ->where(function ($query) use ($today) {

                $query->where(function ($q) use ($today) {

                    // Recurring schedules
                    $q->where('schedule_type', 'recurring')
                        ->where(function ($dateQuery) use ($today) {
                            $dateQuery->whereNull('effective_from')
                                ->orWhereDate('effective_from', '<=', $today);
                        })
                        ->where(function ($dateQuery) use ($today) {
                            $dateQuery->whereNull('effective_until')
                                ->orWhereDate('effective_until', '>=', $today);
                        });

                })->orWhere(function ($q) use ($today) {

                    // Individual dated flights
                    $q->where('schedule_type', 'dated')
                        ->whereDate('flight_date', '>=', $today);

                });

            })
            ->orderBy('departure_time')
            ->get();

        return Inertia::render('Site/Schedules', [
            'schedules' => $schedules,
        ]);
    }




}
