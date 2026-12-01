<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use App\Models\MyTroyAviation\Aircrafts;
use Inertia\Inertia;

class AircraftsController extends Controller
{
    
    // public function aircraftIndex(Request $request)
    // {
        
    //     return Inertia::render('MyTroy-Aviation/Products/Aircrafts/Index', [


    //     ]);
    // }

     /*
    |--------------------------------------------------------------------------
    | AIRCRAFT CATEGORY OPTIONS
    |--------------------------------------------------------------------------
    */

    private const CATEGORIES = [
        'passenger',
        'cargo',
        'private',
        'charter',
        'utility',
        'helicopter',
        'other',
    ];

    /*
    |--------------------------------------------------------------------------
    | AIRCRAFT STATUS OPTIONS
    |--------------------------------------------------------------------------
    */

    private const STATUSES = [
        'active',
        'maintenance',
        'grounded',
        'inactive',
        'retired',
    ];

    /*
    |--------------------------------------------------------------------------
    | OWNERSHIP OPTIONS
    |--------------------------------------------------------------------------
    */

    private const OWNERSHIP_TYPES = [
        'owned',
        'leased',
        'managed',
    ];

    /*
    |--------------------------------------------------------------------------
    | AIRCRAFT LIST / DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function aircraftIndex(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category');
        $status = $request->input('status');
        $ownership = $request->input('ownership_type');

        $query = Aircrafts::query();

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('registration', 'like', "%{$search}%")
                    ->orWhere('aircraft_name', 'like', "%{$search}%")
                    ->orWhere('manufacturer', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%")
                    ->orWhere('serial_number', 'like', "%{$search}%");
            });
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER BY CATEGORY
        |--------------------------------------------------------------------------
        */

        if ($category && in_array($category, self::CATEGORIES, true)) {
            $query->where('aircraft_category', $category);
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER BY STATUS
        |--------------------------------------------------------------------------
        */

        if ($status && in_array($status, self::STATUSES, true)) {
            $query->where('status', $status);
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER BY OWNERSHIP
        |--------------------------------------------------------------------------
        */

        if ($ownership && in_array($ownership, self::OWNERSHIP_TYPES, true)) {
            $query->where('ownership_type', $ownership);
        }

        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */

        $aircrafts = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | FLEET STATISTICS
        |--------------------------------------------------------------------------
        */

        $statistics = [
            'total' => Aircrafts::count(),

            'active' => Aircrafts::where('status', 'active')->count(),

            'maintenance' => Aircrafts::where('status', 'maintenance')->count(),

            'grounded' => Aircrafts::where('status', 'grounded')->count(),

            'inactive' => Aircrafts::where('status', 'inactive')->count(),

            'retired' => Aircrafts::where('status', 'retired')->count(),

            'passenger' => Aircrafts::where(
                'aircraft_category',
                'passenger'
            )->count(),

            'cargo' => Aircrafts::where(
                'aircraft_category',
                'cargo'
            )->count(),
        ];

        return Inertia::render(
            'MyTroy-Aviation/Products/Aircrafts/Index',
            [
                'aircrafts' => $aircrafts,

                'statistics' => $statistics,

                'filters' => [
                    'search' => $search ?? '',
                    'category' => $category ?? '',
                    'status' => $status ?? '',
                    'ownership_type' => $ownership ?? '',
                ],

                'options' => [
                    'categories' => self::CATEGORIES,
                    'statuses' => self::STATUSES,
                    'ownership_types' => self::OWNERSHIP_TYPES,
                ],
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STORE AIRCRAFT
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'registration' => [
                'required',
                'string',
                'max:50',
                'unique:aircrafts,registration',
            ],

            'aircraft_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'manufacturer' => [
                'required',
                'string',
                'max:255',
            ],

            'model' => [
                'required',
                'string',
                'max:255',
            ],

            'serial_number' => [
                'nullable',
                'string',
                'max:255',
                'unique:aircrafts,serial_number',
            ],

            'aircraft_category' => [
                'required',
                Rule::in(self::CATEGORIES),
            ],

            'aircraft_type' => [
                'nullable',
                'string',
                'max:100',
            ],

            'year_manufactured' => [
                'nullable',
                'integer',
                'min:1900',
                'max:' . (date('Y') + 1),
            ],

            'passenger_capacity' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'cargo_payload_kg' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'maximum_takeoff_weight_kg' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'maximum_range_km' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'cruising_speed_kmh' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'engine_count' => [
                'nullable',
                'integer',
                'min:0',
                'max:20',
            ],

            'engine_type' => [
                'nullable',
                'string',
                'max:255',
            ],

            'fuel_type' => [
                'nullable',
                'string',
                'max:100',
            ],

            'ownership_type' => [
                'required',
                Rule::in(self::OWNERSHIP_TYPES),
            ],

            'acquisition_date' => [
                'nullable',
                'date',
            ],

            'home_base' => [
                'nullable',
                'string',
                'max:255',
            ],

            'status' => [
                'required',
                Rule::in(self::STATUSES),
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'remarks' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | UPLOAD AIRCRAFT IMAGE
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request
                ->file('image')
                ->store('aircrafts', 'public');
        }

        unset($validated['image']);

        Aircrafts::create($validated);

        return redirect()
            ->route('aircraft.index')
            ->with('success', 'Aircraft registered successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW AIRCRAFT
    |--------------------------------------------------------------------------
    */

    public function show(Aircrafts $aircraft)
    {
        return Inertia::render(
            'MyTroy-Aviation/Products/Aircrafts/Show',
            [
                'aircraft' => $aircraft,
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE AIRCRAFT
    |--------------------------------------------------------------------------
    */


/*
|--------------------------------------------------------------------------
| UPDATE AIRCRAFT
|--------------------------------------------------------------------------
*/

public function update(Request $request, Aircrafts $aircraft)
{
    $validated = $request->validate([

        'registration' => [
            'required',
            'string',
            'max:50',
            Rule::unique('aircrafts', 'registration')
                ->ignore($aircraft->id),
        ],

        'aircraft_name' => [
            'nullable',
            'string',
            'max:255',
        ],

        'manufacturer' => [
            'required',
            'string',
            'max:255',
        ],

        'model' => [
            'required',
            'string',
            'max:255',
        ],

        'serial_number' => [
            'nullable',
            'string',
            'max:255',
            Rule::unique('aircrafts', 'serial_number')
                ->ignore($aircraft->id),
        ],

        'aircraft_category' => [
            'required',
            Rule::in(self::CATEGORIES),
        ],

        'aircraft_type' => [
            'nullable',
            'string',
            'max:100',
        ],

        'year_manufactured' => [
            'nullable',
            'integer',
            'min:1900',
            'max:' . (date('Y') + 1),
        ],

        'passenger_capacity' => [
            'nullable',
            'integer',
            'min:0',
        ],

        'cargo_payload_kg' => [
            'nullable',
            'numeric',
            'min:0',
        ],

        'maximum_takeoff_weight_kg' => [
            'nullable',
            'numeric',
            'min:0',
        ],

        'maximum_range_km' => [
            'nullable',
            'integer',
            'min:0',
        ],

        'cruising_speed_kmh' => [
            'nullable',
            'integer',
            'min:0',
        ],

        'engine_count' => [
            'nullable',
            'integer',
            'min:0',
            'max:20',
        ],

        'engine_type' => [
            'nullable',
            'string',
            'max:255',
        ],

        'fuel_type' => [
            'nullable',
            'string',
            'max:100',
        ],

        'ownership_type' => [
            'required',
            Rule::in(self::OWNERSHIP_TYPES),
        ],

        'acquisition_date' => [
            'nullable',
            'date',
        ],

        'home_base' => [
            'nullable',
            'string',
            'max:255',
        ],

        'status' => [
            'required',
            Rule::in(self::STATUSES),
        ],

        'image' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120',
        ],

        'remarks' => [
            'nullable',
            'string',
            'max:5000',
        ],
    ]);

    /*
    |--------------------------------------------------------------------------
    | PRESERVE EXISTING IMAGE
    |--------------------------------------------------------------------------
    */

    $oldImage = $aircraft->image_path;

    /*
    |--------------------------------------------------------------------------
    | UPLOAD REPLACEMENT IMAGE
    |--------------------------------------------------------------------------
    */

    if ($request->hasFile('image')) {

        $validated['image_path'] = $request
            ->file('image')
            ->store('aircrafts', 'public');
    }

    /*
    |--------------------------------------------------------------------------
    | REMOVE FILE FROM VALIDATED DATA
    |--------------------------------------------------------------------------
    */

    unset($validated['image']);

    /*
    |--------------------------------------------------------------------------
    | UPDATE DATABASE RECORD
    |--------------------------------------------------------------------------
    */

    $aircraft->update($validated);

    /*
    |--------------------------------------------------------------------------
    | DELETE OLD IMAGE AFTER SUCCESSFUL UPDATE
    |--------------------------------------------------------------------------
    */

    if (
        $request->hasFile('image') &&
        $oldImage &&
        $oldImage !== $aircraft->image_path &&
        Storage::disk('public')->exists($oldImage)
    ) {
        Storage::disk('public')->delete($oldImage);
    }

    return redirect()
        ->route('aircraft.index')
        ->with('success', 'Aircraft updated successfully.');
}


    // public function update(Request $request, Aircrafts $aircraft)
    // {
    //     $validated = $request->validate([
    //         'registration' => [
    //             'required',
    //             'string',
    //             'max:50',
    //             Rule::unique('aircrafts', 'registration')
    //                 ->ignore($aircraft->id),
    //         ],

    //         'aircraft_name' => [
    //             'nullable',
    //             'string',
    //             'max:255',
    //         ],

    //         'manufacturer' => [
    //             'required',
    //             'string',
    //             'max:255',
    //         ],

    //         'model' => [
    //             'required',
    //             'string',
    //             'max:255',
    //         ],

    //         'serial_number' => [
    //             'nullable',
    //             'string',
    //             'max:255',
    //             Rule::unique('aircrafts', 'serial_number')
    //                 ->ignore($aircraft->id),
    //         ],

    //         'aircraft_category' => [
    //             'required',
    //             Rule::in(self::CATEGORIES),
    //         ],

    //         'aircraft_type' => [
    //             'nullable',
    //             'string',
    //             'max:100',
    //         ],

    //         'year_manufactured' => [
    //             'nullable',
    //             'integer',
    //             'min:1900',
    //             'max:' . (date('Y') + 1),
    //         ],

    //         'passenger_capacity' => [
    //             'nullable',
    //             'integer',
    //             'min:0',
    //         ],

    //         'cargo_payload_kg' => [
    //             'nullable',
    //             'numeric',
    //             'min:0',
    //         ],

    //         'maximum_takeoff_weight_kg' => [
    //             'nullable',
    //             'numeric',
    //             'min:0',
    //         ],

    //         'maximum_range_km' => [
    //             'nullable',
    //             'integer',
    //             'min:0',
    //         ],

    //         'cruising_speed_kmh' => [
    //             'nullable',
    //             'integer',
    //             'min:0',
    //         ],

    //         'engine_count' => [
    //             'nullable',
    //             'integer',
    //             'min:0',
    //             'max:20',
    //         ],

    //         'engine_type' => [
    //             'nullable',
    //             'string',
    //             'max:255',
    //         ],

    //         'fuel_type' => [
    //             'nullable',
    //             'string',
    //             'max:100',
    //         ],

    //         'ownership_type' => [
    //             'required',
    //             Rule::in(self::OWNERSHIP_TYPES),
    //         ],

    //         'acquisition_date' => [
    //             'nullable',
    //             'date',
    //         ],

    //         'home_base' => [
    //             'nullable',
    //             'string',
    //             'max:255',
    //         ],

    //         'status' => [
    //             'required',
    //             Rule::in(self::STATUSES),
    //         ],

    //         'image' => [
    //             'nullable',
    //             'image',
    //             'mimes:jpg,jpeg,png,webp',
    //             'max:5120',
    //         ],

    //         'remarks' => [
    //             'nullable',
    //             'string',
    //             'max:5000',
    //         ],
    //     ]);

    //     /*
    //     |--------------------------------------------------------------------------
    //     | REPLACE AIRCRAFT IMAGE
    //     |--------------------------------------------------------------------------
    //     */

    //     if ($request->hasFile('image')) {
    //         if (
    //             $aircraft->image_path &&
    //             Storage::disk('public')->exists($aircraft->image_path)
    //         ) {
    //             Storage::disk('public')->delete($aircraft->image_path);
    //         }

    //         $validated['image_path'] = $request
    //             ->file('image')
    //             ->store('aircrafts', 'public');
    //     }

    //     unset($validated['image']);

    //     $aircraft->update($validated);

    //     return redirect()
    //         ->route('aircraft.index')
    //         ->with('success', 'Aircraft updated successfully.');
    // }

    /*
    |--------------------------------------------------------------------------
    | DELETE AIRCRAFT
    |--------------------------------------------------------------------------
    */

    public function destroy(Aircrafts $aircraft)
    {
        /*
         * Remove the aircraft photograph from storage.
         */

        if (
            $aircraft->image_path &&
            Storage::disk('public')->exists($aircraft->image_path)
        ) {
            Storage::disk('public')->delete($aircraft->image_path);
        }

        $aircraft->delete();

        return redirect()
            ->route('aircraft.index')
            ->with('success', 'Aircraft deleted successfully.');
    }


}
